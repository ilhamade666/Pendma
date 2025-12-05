@echo off
setlocal enabledelayedexpansion

REM Test the /admin/test-login endpoint
echo Testing /admin/test-login endpoint...
echo.

curl -X POST http://127.0.0.1:8000/admin/test-login ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"admin@pendma.id\",\"password\":\"password123\"}" ^
  -v

echo.
echo.
echo Testing /admin/debug endpoint...
echo.

curl -X GET http://127.0.0.1:8000/admin/debug -v

pause
