<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Tracks user interactions for AI recommendation engine training:
     * - view: user viewed the product
     * - click: user clicked on product
     * - added_to_cart: user added to cart
     * - purchased: user purchased the product
     * - rated: user rated/reviewed the product
     */
    public function up(): void
    {
        Schema::create('interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['view', 'click', 'added_to_cart', 'purchased', 'rated'])->default('view');
            $table->decimal('interaction_strength', 3, 2)->default(1.0)->comment('Weight for AI training: view=0.5, click=1.0, added_to_cart=1.5, purchased=2.0, rated=1.0');
            $table->text('metadata')->nullable()->comment('JSON: duration for views, rating score for ratings, etc');
            $table->timestamps();
            
            // Index for efficient queries
            $table->index(['user_id', 'created_at']);
            $table->index(['product_id', 'type']);
            $table->unique(['user_id', 'product_id', 'type'], 'user_product_type_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interactions');
    }
};
