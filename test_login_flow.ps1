# Complete login simulation with session persistence

# Step 1: Get login form to extract CSRF token
Write-Host "Step 1: Getting login form..."
$loginForm = Invoke-WebRequest -Uri "http://127.0.0.1:8000/admin/login" -Method GET
$formContent = $loginForm.Content

# Extract CSRF token using regex
if ($formContent -match '<input\s+type="hidden"\s+name="_token"\s+value="([^"]+)"') {
    $csrfToken = $matches[1]
    Write-Host "✓ CSRF Token extracted: $csrfToken" -ForegroundColor Green
} else {
    Write-Host "✗ Could not find CSRF token" -ForegroundColor Red
    exit 1
}

# Step 2: Create a session object to maintain cookies
Write-Host "`nStep 2: Creating web session..."
$session = New-Object Microsoft.PowerShell.Commands.WebRequestSession
Write-Host "✓ Session created"

# Step 3: Submit login form
Write-Host "`nStep 3: Submitting login form..."
$loginData = @{
    email = "admin@pendma.id"
    password = "password123"
    _token = $csrfToken
} | ConvertTo-Json

try {
    $loginResponse = Invoke-WebRequest -Uri "http://127.0.0.1:8000/admin/login" `
        -Method POST `
        -ContentType "application/json" `
        -Body $loginData `
        -WebSession $session `
        -SkipHttpErrorCheck
    
    Write-Host "✓ Login response: Status " $loginResponse.StatusCode -ForegroundColor Green
    
    if ($loginResponse.StatusCode -eq 200) {
        Write-Host "✓ Logged in successfully (got 200 OK)" -ForegroundColor Green
    }
}
catch {
    Write-Host "✗ Login failed: $_" -ForegroundColor Red
}

# Step 4: Access dashboard with same session
Write-Host "`nStep 4: Accessing dashboard with same session..."
try {
    $dashboardResponse = Invoke-WebRequest -Uri "http://127.0.0.1:8000/admin/dashboard" `
        -Method GET `
        -WebSession $session `
        -SkipHttpErrorCheck
    
    Write-Host "✓ Dashboard response: Status " $dashboardResponse.StatusCode -ForegroundColor Green
    
    if ($dashboardResponse.StatusCode -eq 200) {
        Write-Host "✓ Dashboard loaded successfully!" -ForegroundColor Green
        Write-Host "  Content length: " $dashboardResponse.Content.Length " bytes" -ForegroundColor Green
    }
    elseif ($dashboardResponse.StatusCode -eq 302) {
        Write-Host "✗ Redirected (not authenticated in session)" -ForegroundColor Red
        Write-Host "  Redirect location: " $dashboardResponse.Headers.Location -ForegroundColor Yellow
    }
    elseif ($dashboardResponse.StatusCode -eq 419) {
        Write-Host "✗ Token expired (419)" -ForegroundColor Red
    }
}
catch {
    Write-Host "✗ Dashboard access failed: $_" -ForegroundColor Red
}

# Step 5: Check debug endpoint
Write-Host "`nStep 5: Checking authentication status..."
try {
    $debugResponse = Invoke-WebRequest -Uri "http://127.0.0.1:8000/admin/debug" `
        -Method GET `
        -WebSession $session
    
    $debugData = $debugResponse.Content | ConvertFrom-Json
    Write-Host "✓ Debug endpoint response:" -ForegroundColor Green
    Write-Host "  Auth check: " $debugData.auth_check -ForegroundColor Yellow
    if ($debugData.user) {
        Write-Host "  User email: " $debugData.user.email -ForegroundColor Yellow
    }
    Write-Host "  Session ID: " $debugData.session_id -ForegroundColor Yellow
}
catch {
    Write-Host "✗ Debug check failed: $_" -ForegroundColor Red
}

Write-Host "`nTest completed!" -ForegroundColor Cyan
