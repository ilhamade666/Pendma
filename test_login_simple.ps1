Write-Host "Testing complete login flow..." -ForegroundColor Cyan

# Step 1: Get CSRF token
Write-Host "`n[1] Getting login form..." 
$form = Invoke-WebRequest -Uri "http://127.0.0.1:8000/admin/login" -Method GET
if ($form.Content -match 'value="([a-zA-Z0-9\+\/\=]+)"') {
    $token = $matches[1]
    Write-Host "CSRF Token: $token" -ForegroundColor Green
} else {
    Write-Host "Could not extract token" -ForegroundColor Red
    exit
}

# Step 2: Create session
Write-Host "`n[2] Creating session..."
$session = New-Object Microsoft.PowerShell.Commands.WebRequestSession
Write-Host "Session created" -ForegroundColor Green

# Step 3: Login
Write-Host "`n[3] Posting login form..."
$body = @{email="admin@pendma.id"; password="password123"; _token=$token} | ConvertTo-Json
$login = Invoke-WebRequest -Uri "http://127.0.0.1:8000/admin/login" -Method POST -ContentType "application/json" -Body $body -WebSession $session -SkipHttpErrorCheck
Write-Host "Login status: $($login.StatusCode)" -ForegroundColor Green

# Step 4: Access dashboard
Write-Host "`n[4] Accessing dashboard..."
$dashboard = Invoke-WebRequest -Uri "http://127.0.0.1:8000/admin/dashboard" -Method GET -WebSession $session -SkipHttpErrorCheck
Write-Host "Dashboard status: $($dashboard.StatusCode)" -ForegroundColor $(if($dashboard.StatusCode -eq 200) {"Green"} else {"Red"})

# Step 5: Check debug
Write-Host "`n[5] Checking auth state..."
$debug = Invoke-WebRequest -Uri "http://127.0.0.1:8000/admin/debug" -Method GET -WebSession $session
$data = $debug.Content | ConvertFrom-Json
Write-Host "Authenticated: $($data.auth_check)" -ForegroundColor $(if($data.auth_check) {"Green"} else {"Red"})
Write-Host "User: $($data.user.email)" -ForegroundColor Yellow

Write-Host "`nDone!" -ForegroundColor Cyan
