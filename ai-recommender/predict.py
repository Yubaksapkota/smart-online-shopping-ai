#!/usr/bin/env python3
"""
AI Recommendation Engine - Prediction Script
Accepts user_id and returns top 8-10 recommended product IDs with scores
"""

import os
import sys
import mysql.connector
import json
import pickle
from lightfm import LightFM
from dotenv import load_dotenv
import numpy as np

# Load environment variables from Laravel .env
load_dotenv('../.env')

# Database configuration
DB_CONFIG = {
    'host': os.getenv('DB_HOST', '127.0.0.1'),
    'port': int(os.getenv('DB_PORT', 3306)),
    'database': os.getenv('DB_DATABASE', 'smartshopping'),
    'user': os.getenv('DB_USERNAME', 'root'),
    'password': os.getenv('DB_PASSWORD', ''),
}

def get_db_connection():
    """Establish MySQL connection"""
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        return conn
    except mysql.connector.Error as err:
        print(f"Database connection failed: {err}")
        sys.exit(1)

def load_model():
    """Load trained model and mappings"""
    try:
        with open('model.pkl', 'rb') as f:
            model = pickle.load(f)

        with open('mappings.json', 'r') as f:
            mappings = json.load(f)

        return model, mappings
    except FileNotFoundError:
        print("❌ Model files not found. Please run train.py first.")
        sys.exit(1)

def get_all_products():
    """Fetch all active products from database"""
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)

    query = """
    SELECT id, name, price, image, stock
    FROM products
    WHERE stock > 0
    ORDER BY id ASC
    """

    cursor.execute(query)
    products = cursor.fetchall()
    cursor.close()
    conn.close()

    return products

def get_user_interactions(user_id):
    """Get user's interaction history"""
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)

    query = """
    SELECT product_id, type, interaction_strength
    FROM interactions
    WHERE user_id = %s
    """

    cursor.execute(query, (user_id,))
    interactions = cursor.fetchall()
    cursor.close()
    conn.close()

    return interactions

def get_popular_products(limit=10):
    """Get most popular products for fallback"""
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)

    query = """
    SELECT p.id, p.name, p.price, p.image, p.stock,
           COUNT(i.id) as interaction_count
    FROM products p
    LEFT JOIN interactions i ON p.id = i.product_id
    WHERE p.stock > 0
    GROUP BY p.id, p.name, p.price, p.image, p.stock
    ORDER BY interaction_count DESC, p.id ASC
    LIMIT %s
    """

    cursor.execute(query, (limit,))
    products = cursor.fetchall()
    cursor.close()
    conn.close()

    return products

def predict_recommendations(user_id, model, mappings, all_products):
    """Generate recommendations for user"""
    user_id_to_idx = mappings['user_id_to_idx']
    product_id_to_idx = mappings['product_id_to_idx']

    # Check if user exists in training data
    if user_id not in user_id_to_idx:
        print("⚠️  User not found in training data, using popular products")
        return get_popular_products(10)

    user_idx = user_id_to_idx[user_id]

    # Get all product indices
    all_product_indices = list(range(len(mappings['products'])))

    # Predict scores for all products
    scores = model.predict(
        user_ids=np.array([user_idx] * len(all_product_indices)),
        item_ids=np.array(all_product_indices)
    )

    # Get user's already interacted products to exclude
    user_interactions = get_user_interactions(user_id)
    interacted_product_ids = set([int(i['product_id']) for i in user_interactions])

    # Create product recommendations
    recommendations = []
    for product_idx, score in zip(all_product_indices, scores):
        product_id = mappings['products'][product_idx]

        # Skip if user already interacted with this product
        if product_id in interacted_product_ids:
            continue

        # Find product details
        product_details = next((p for p in all_products if p['id'] == product_id), None)
        if product_details:
            recommendations.append({
                'product_id': product_id,
                'score': float(score),
                'name': product_details['name'],
                'price': float(product_details['price']),
                'image': product_details['image'],
                'stock': product_details['stock']
            })

    # Sort by score (descending) and return top 10
    recommendations.sort(key=lambda x: x['score'], reverse=True)
    return recommendations[:10]

def main():
    """Main prediction function"""
    if len(sys.argv) != 2:
        print("Usage: python predict.py <user_id>")
        sys.exit(1)

    try:
        user_id = int(sys.argv[1])
    except ValueError:
        print("❌ Invalid user_id. Must be an integer.")
        sys.exit(1)

    print(f"🔍 Generating recommendations for user {user_id}...")

    # Load model and mappings
    model, mappings = load_model()

    # Get all products
    all_products = get_all_products()

    # Generate recommendations
    recommendations = predict_recommendations(user_id, model, mappings, all_products)

    # Output as JSON
    output = {
        'user_id': user_id,
        'recommendations': recommendations,
        'count': len(recommendations)
    }

    print(json.dumps(output, indent=2))

if __name__ == "__main__":
    main()