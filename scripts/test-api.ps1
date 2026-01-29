# NEXUS API Testing Script (PowerShell)
# Replace with your Render API URL

$API_URL = "https://nexus-api.onrender.com"

Write-Host "=== NEXUS API Test Suite ===" -ForegroundColor Cyan
Write-Host ""

# 1. Health Check
Write-Host "1. Testing Health Check..." -ForegroundColor Yellow
try {
    $response = Invoke-RestMethod -Uri "$API_URL/api/health" -Method GET
    $response | ConvertTo-Json
} catch {
    Write-Host "Error: $_" -ForegroundColor Red
}
Write-Host ""

# 2. Register User (Placeholder - update auth controller first)
Write-Host "2. Testing Auth Endpoint..." -ForegroundColor Yellow
try {
    $response = Invoke-RestMethod -Uri "$API_URL/api/auth/register" -Method POST -ContentType "application/json"
    $response | ConvertTo-Json
} catch {
    Write-Host "Response: $_" -ForegroundColor Gray
}
Write-Host ""

# 3. Transfer Quote (requires auth)
Write-Host "3. Testing Transfer Quote..." -ForegroundColor Yellow
Write-Host "   (Requires authentication - skipping for now)" -ForegroundColor Gray
Write-Host ""

Write-Host "=== Quick Test Commands ===" -ForegroundColor Cyan
Write-Host ""
Write-Host "Health Check:"
Write-Host "  curl $API_URL/api/health" -ForegroundColor Green
Write-Host ""
Write-Host "KYC Submit (with token):"
Write-Host '  curl -X POST "$API_URL/api/kyc/submit" -H "Authorization: Bearer YOUR_TOKEN" -d "{\"type\":\"bvn\",\"number\":\"12345678901\"}"' -ForegroundColor Green
Write-Host ""
Write-Host "Transfer Quote (with token):"
Write-Host '  curl -X POST "$API_URL/api/transfers/quote" -H "Authorization: Bearer YOUR_TOKEN" -d "{\"amount\":100,\"source_currency\":\"GBP\",\"target_currency\":\"NGN\"}"' -ForegroundColor Green
Write-Host ""

Write-Host "=== Tests Complete ===" -ForegroundColor Cyan
