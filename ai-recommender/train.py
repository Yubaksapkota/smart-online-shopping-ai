#!/usr/bin/env python3
"""
AI Recommendation Engine - Training Script
Trains LightFM model using user-product interactions from MySQL database
"""

import os
import sys
import mysql.connector
import pandas as pd
import numpy as np
from lightfm import LightFM
from lightfm.data import Dataset
from scipy.sparse import csr_matrix
import pickle
import json
from dotenv import load_dotenv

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

# Interaction type weights (from migration)
INTERACTION_WEIGHTS = {
    'view': 0.5,
    'click': 1.0,
    'added_to_cart': 1.5,
    'purchased': 2.0,
    'rated': 1.0,
}

def get_db_connection():
    """Establish MySQL connection"""
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        return conn
    except mysql.connector.Error as err:
        print(f"Database connection failed: {err}")
        sys.exit(1)

def fetch_interactions():
    """Fetch all interactions from database"""
    conn = get_db_connection()
    cursor = conn.cursor(dictionary=True)

    query = """
    SELECT user_id, product_id, type, interaction_strength, created_at
    FROM interactions
    ORDER BY created_at ASC
    """

    cursor.execute(query)
    interactions = cursor.fetchall()
    cursor.close()
    conn.close()

    return interactions

def prepare_data(interactions):
    """Prepare data for LightFM training"""
    # Convert to DataFrame
    df = pd.DataFrame(interactions)

    # Apply weights based on interaction type
    df['weight'] = df['type'].map(INTERACTION_WEIGHTS).fillna(1.0)

    # Override with interaction_strength if provided
    df['weight'] = df['interaction_strength'].fillna(df['weight'])

    # Get unique users and products
    users = df['user_id'].unique()
    products = df['product_id'].unique()

    # Create user-item matrix
    user_item_matrix = df.pivot_table(
        index='user_id',
        columns='product_id',
        values='weight',
        aggfunc='sum',
        fill_value=0
    ).fillna(0)

    return user_item_matrix, users, products

def train_model(user_item_matrix):
    """Train LightFM model"""
    # Convert to sparse matrix
    interactions = csr_matrix(user_item_matrix.values)

    # Initialize LightFM model (hybrid collaborative filtering)
    model = LightFM(loss='warp', random_state=42, learning_rate=0.05, no_components=30)

    # Train the model
    print(f"Training model with {interactions.shape[0]} users and {interactions.shape[1]} items...")
    model.fit(interactions, epochs=30, num_threads=2, verbose=True)

    return model

def save_model(model, user_item_matrix, users, products):
    """Save trained model and mappings"""
    # Create mappings
    user_id_to_idx = {user_id: idx for idx, user_id in enumerate(users)}
    product_id_to_idx = {product_id: idx for idx, product_id in enumerate(products)}

    # Save model
    with open('model.pkl', 'wb') as f:
        pickle.dump(model, f)

    # Save mappings
    mappings = {
        'user_id_to_idx': user_id_to_idx,
        'product_id_to_idx': product_id_to_idx,
        'users': users.tolist(),
        'products': products.tolist(),
    }

    with open('mappings.json', 'w') as f:
        json.dump(mappings, f)

    print("Model and mappings saved successfully!")

def main():
    """Main training function"""
    print("🚀 Starting AI Recommendation Engine Training...")

    # Fetch data
    print("📊 Fetching interaction data from database...")
    interactions = fetch_interactions()

    if not interactions:
        print("❌ No interaction data found. Please ensure users have interacted with products.")
        sys.exit(1)

    print(f"✅ Found {len(interactions)} interactions")

    # Prepare data
    print("🔄 Preparing data for training...")
    user_item_matrix, users, products = prepare_data(interactions)

    print(f"📈 Matrix shape: {user_item_matrix.shape} (users x products)")

    # Train model
    model = train_model(user_item_matrix)

    # Save model and mappings
    save_model(model, user_item_matrix, users, products)

    print("🎉 Training completed successfully!")
    print("📁 Files saved: model.pkl, mappings.json")

if __name__ == "__main__":
    main()