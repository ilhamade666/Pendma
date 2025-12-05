$session = New-Object Microsoft.PowerShell.Commands.WebRequestSession

# Get CSRF token
$form = Invoke-WebRequest -Uri "http://127.0.0.1:8000/admin/login" -WebSession $session
if ($form.Content -match 'value="([a-zA-Z0-9\+\/\=]+)"') {
    $token = $matches[1]
    Write-Host "Got token: $token"
} else {
    Write-Host "No token found"
    exit
}

# Post login as form-urlencoded
$body = "email=admin@pendma.id&password=password123&_token=$token"
Write-Host "Posting login..."

try {
    $result = Invoke-WebRequest -Uri "http://127.0.0.1:8000/admin/login" `
        -Method POST `
        -ContentType "application/x-www-form-urlencoded" `
        -Body $body `
        -WebSession $session
    Write-Host "Login success: $($result.StatusCode)"
} catch [System.Net.WebException] {
    $statusCode = $_.Exception.Response.StatusCode.Value__
    Write-Host "Login got status: $statusCode"
}

# Check dashboard
Write-Host "Accessing dashboard..."
try {
    $dashboard = Invoke-WebRequest -Uri "http://127.0.0.1:8000/admin/dashboard" `
        -WebSession $session
    Write-Host "Dashboard success: $($dashboard.StatusCode)"
    Write-Host "Got dashboard content: $($dashboard.Content.Length) bytes"
} catch [System.Net.WebException] {
    $response = $_.Exception.Response
    $statusCode = $response.StatusCode.Value__
    Write-Host "Dashboard status: $statusCode"
    if ($statusCode -eq 302) {
        Write-Host "Redirected to: $($response.Headers.Location)"
    }
}

# Check debug
Write-Host "`nChecking auth..."
$debug = Invoke-WebRequest -Uri "http://127.0.0.1:8000/admin/debug" -WebSession $session
$data = $debug.Content | ConvertFrom-Json
Write-Host "Auth check: $($data.auth_check)"
Write-Host "Session ID: $($data.session_id)"
if ($data.user) {
    Write-Host "User: $($data.user.email)"
}
