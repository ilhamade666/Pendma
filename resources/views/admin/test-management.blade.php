<!DOCTYPE html>
<html>
<head>
    <title>Admin Management Test</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .test-section { margin: 20px 0; padding: 20px; border: 1px solid #ccc; }
        .status-ok { color: green; }
        .status-error { color: red; }
        button { padding: 10px 20px; margin: 5px; cursor: pointer; }
        pre { background: #f5f5f5; padding: 10px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>Admin Management Testing</h1>
    
    <div class="test-section">
        <h2>1. Check Database</h2>
        <button onclick="checkDB()">Check DB</button>
        <pre id="db-result"></pre>
    </div>
    
    <div class="test-section">
        <h2>2. Force Login</h2>
        <button onclick="forceLogin()">Force Login</button>
        <pre id="login-result"></pre>
    </div>
    
    <div class="test-section">
        <h2>3. List Admins</h2>
        <button onclick="listAdmins()">List Admins</button>
        <pre id="list-result"></pre>
    </div>
    
    <div class="test-section">
        <h2>4. Add Test Admin</h2>
        <button onclick="addAdmin()">Add Admin</button>
        <pre id="add-result"></pre>
    </div>
    
    <div class="test-section">
        <h2>5. Edit Admin Test</h2>
        <button onclick="editAdmin()">Edit Admin #2</button>
        <pre id="edit-result"></pre>
    </div>
    
    <div class="test-section">
        <h2>6. Delete Admin Test</h2>
        <button onclick="deleteAdmin()">Delete Admin #3</button>
        <pre id="delete-result"></pre>
    </div>

    <script>
    function display(elemId, msg) {
        document.getElementById(elemId).textContent = msg;
    }
    
    async function checkDB() {
        const res = await fetch('/admin/check-db');
        const data = await res.json();
        display('db-result', JSON.stringify(data, null, 2));
    }
    
    async function forceLogin() {
        const res = await fetch('/admin/force-login');
        const data = await res.json();
        display('login-result', JSON.stringify(data, null, 2));
    }
    
    async function listAdmins() {
        const res = await fetch('/admin/check-admins');
        const data = await res.json();
        display('list-result', JSON.stringify(data, null, 2));
    }
    
    async function addAdmin() {
        const res = await fetch('/admin/add-test-admin');
        const data = await res.json();
        display('add-result', JSON.stringify(data, null, 2));
    }
    
    async function editAdmin() {
        const newName = 'Edited Admin ' + Date.now();
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        const res = await fetch('/admin/admin-management/2/update', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token || ''
            },
            body: JSON.stringify({
                _method: 'PUT',
                nama: newName,
                email: 'moderator@pendma.id',
                role: 'moderator'
            })
        });
        
        const data = await res.text();
        display('edit-result', 'Status: ' + res.status + '\n' + data.substring(0, 200));
    }
    
    async function deleteAdmin() {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        const res = await fetch('/admin/admin-management/3/destroy', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token || ''
            },
            body: JSON.stringify({
                _method: 'DELETE'
            })
        });
        
        const data = await res.text();
        display('delete-result', 'Status: ' + res.status + '\n' + data.substring(0, 200));
    }
    </script>
</body>
</html>
