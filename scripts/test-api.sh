#!/bin/bash
# NEXUS API Testing Script
# Replace YOUR_API_URL with your Render API URL (e.g., https://nexus-api.onrender.com)

API_URL="https://nexus-api.onrender.com"

echo "=== NEXUS API Test Suite ==="
echo ""

# 1. Health Check
echo "1. Testing Health Check..."
curl -s "$API_URL/api/health" | jq .
echo ""

# 2. Register User
echo "2. Testing User Registration..."
curl -s -X POST "$API_URL/api/auth/register" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "phone": "+447123456789",
    "password": "password123",
    "password_confirmation": "password123"
  }' | jq .
echo ""

# 3. Login
echo "3. Testing Login..."
curl -s -X POST "$API_URL/api/auth/login" \
  -H "Content-Type: application/json" \
  -d '{
    "email": "test@example.com",
    "password": "password123"
  }' | jq .
echo ""

# Note: After login, save the token and use it for authenticated requests:
# TOKEN="your_token_here"
# curl -H "Authorization: Bearer $TOKEN" ...

echo "=== Tests Complete ==="
