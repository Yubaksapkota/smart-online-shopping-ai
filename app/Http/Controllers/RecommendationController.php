<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Product;
use Symfony\Component\Process\Exception\ProcessFailedException;

class RecommendationController extends Controller
{
    /**
     * Get personalized recommendations for the authenticated user
     * GET /api/recommendations
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $user = Auth::user();

            if ($user) {
                // Get personalized recommendations for logged-in user
                $recommendations = $this->getPersonalizedRecommendations($user->id);
            } else {
                // Get popular products for guests (limit to 8 for home page)
                $recommendations = $this->getPopularProducts(8);
            }

            return response()->json([
                'success' => true,
                'data' => $recommendations,
                'user_authenticated' => $user ? true : false,
                'count' => count($recommendations)
            ]);

        } catch (\Exception $e) {
            Log::error('Recommendation API Error: ' . $e->getMessage());

            // Fallback to popular products on error
            $fallback = $this->getPopularProducts(8);

            return response()->json([
                'success' => false,
                'error' => 'Unable to generate recommendations',
                'data' => $fallback,
                'count' => count($fallback)
            ], 500);
        }
    }

    /**
     * Get personalized recommendations using AI model
     */
    private function getPersonalizedRecommendations(int $userId): array
    {
        try {
            // Check if AI model exists
            $modelPath = base_path('ai-recommender/model.pkl');
            $scriptPath = base_path('ai-recommender/predict.py');

            if (!file_exists($modelPath) || !file_exists($scriptPath)) {
                Log::warning('AI model not found, falling back to popular products');
                return $this->getPopularProducts();
            }

            // Run Python prediction script

            $process = new \Symfony\Component\Process\Process([
                'python3',
                $scriptPath,
                (string) $userId
            ]);
            $process->setTimeout(30);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new ProcessFailedException($process);
            }

            $output = $process->getOutput();
            $result = json_decode($output, true);

            if (!$result || !isset($result['recommendations'])) {
                throw new \Exception('Invalid AI response');
            }

            // Format recommendations for frontend
            return array_map(function ($rec) {
                return [
                    'id' => $rec['product_id'],
                    'name' => $rec['name'],
                    'price' => $rec['price'],
                    'image' => $rec['image'] ? asset('storage/' . $rec['image']) : null,
                    'stock' => $rec['stock'],
                    'score' => $rec['score'],
                    'type' => 'personalized'
                ];
            }, $result['recommendations']);

        } catch (\Exception $e) {
            Log::error('AI Recommendation Error: ' . $e->getMessage());
            return $this->getPopularProducts();
        }
    }

    /**
     * Get popular products as fallback
     */
    private function getPopularProducts(int $limit = 10): array
    {

        $products = Product::select([
                'products.id',
                'products.name',
                'products.price',
                'products.image',
                'products.stock',
                DB::raw('COUNT(interactions.id) as interaction_count')
            ])
            ->leftJoin('interactions', 'products.id', '=', 'interactions.product_id')
            ->where('products.stock', '>', 0)
            ->groupBy('products.id', 'products.name', 'products.price', 'products.image', 'products.stock')
            ->orderBy('interaction_count', 'desc')
            ->orderBy('products.id', 'asc')
            ->limit($limit)
            ->get();

        return $products->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image ? asset('storage/' . $product->image) : null,
                'stock' => $product->stock,
                'score' => $product->interaction_count,
                'type' => 'popular'
            ];
        })->toArray();
    }

    /**
     * Get similar products for a specific product (used on product detail page)
     * GET /api/recommendations/similar/{productId}
     */
    public function similar(Request $request, int $productId): JsonResponse
    {
        try {
            $user = Auth::user();
            $userId = $user ? $user->id : null;

            // For now, return products from same category
            // TODO: Implement more sophisticated similarity algorithm
            $product = Product::findOrFail($productId);

            $similarProducts = Product::where('category_id', $product->category_id)
                ->where('id', '!=', $productId)
                ->where('stock', '>', 0)
                ->limit(6)
                ->get();

            $recommendations = $similarProducts->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->image ? asset('storage/' . $product->image) : null,
                    'stock' => $product->stock,
                    'type' => 'similar'
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $recommendations,
                'count' => count($recommendations)
            ]);

        } catch (\Exception $e) {
            Log::error('Similar Products API Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'error' => 'Unable to load similar products',
                'data' => []
            ], 500);
        }
    }
}