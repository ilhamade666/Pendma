<!DOCTYPE html>
<html>
<head>
    <title>Test Admin Form</title>
</head>
<body>
    <h1>Test Admin Form Submission</h1>
    
    <form method="POST" action="/admin/test-admin-store">
        @csrf
        <input type="hidden" name="_token" id="csrf-token" value="{{ csrf_token() }}">
        
        <div>
            <label>Nama:</label>
            <input type="text" name="nama" value="Test Admin Form" required>
        </div>
        
        <div>
            <label>Email:</label>
            <input type="email" name="email" value="formtest{{ time() }}@test.local" required>
        </div>
        
        <div>
            <label>Password:</label>
            <input type="password" name="password" value="password123" required>
        </div>
        
        <div>
            <label>Confirm Password:</label>
            <input type="password" name="password_confirmation" value="password123" required>
        </div>
        
        <div>
            <label>Role:</label>
            <select name="role" required>
                <option value="admin">Admin</option>
                <option value="moderator">Moderator</option>
            </select>
        </div>
        
        <div>
            <input type="checkbox" name="is_active" value="1" checked>
            <label>Active</label>
        </div>
        
        <button type="submit">Submit</button>
    </form>

    <hr>
    
    <h2>OR Test via JavaScript</h2>
    <button onclick="testViaAPI()">Test via API</button>
    
    <script>
    function testViaAPI() {
        fetch('/admin/test-admin-store', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify({
                nama: 'Test Admin ' + Math.random(),
                email: 'test' + Date.now() + '@test.local',
                password: 'password123',
                password_confirmation: 'password123',
                role: 'admin',
                is_active: true
            })
        })
        .then(r => r.json())
        .then(data => {
            console.log('Response:', data);
            alert(JSON.stringify(data, null, 2));
        })
        .catch(e => {
            console.error('Error:', e);
            alert('Error: ' + e);
        });
    }
    </script>
</body>
</html>
