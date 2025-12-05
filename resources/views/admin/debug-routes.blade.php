<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Debug Routes</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .section { margin: 20px 0; padding: 15px; background: #f0f0f0; border-radius: 5px; }
        a { color: blue; text-decoration: none; margin: 5px 10px; }
        a:hover { text-decoration: underline; }
        button { padding: 8px 15px; margin: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Debug Admin Management Routes</h1>
    
    <div class="section">
        <h2>List & Check</h2>
        <a href="/admin/force-login">Force Login</a>
        <a href="/admin/check-admins">Check All Admins</a>
        <a href="/admin/admin-management">List Admins (Protected)</a>
    </div>
    
    <div class="section">
        <h2>Create Admin</h2>
        <a href="/admin/admin-management/create">Create Form (Protected)</a>
        <a href="/admin/add-test-admin">Add Test Admin (Direct)</a>
    </div>
    
    <div class="section">
        <h2>Edit Admin #1</h2>
        <a href="/admin/admin-management/1/edit">Edit Form</a>
        <a href="/admin/test-edit/1">Get Admin Data</a>
    </div>
    
    <div class="section">
        <h2>Edit Admin #2</h2>
        <a href="/admin/admin-management/2/edit">Edit Form</a>
        <a href="/admin/test-edit/2">Get Admin Data</a>
    </div>
    
    <div class="section">
        <h2>Test Form Submission</h2>
        <form action="{{ route('admin.admin-management.update', 1) }}" method="POST" style="display: inline;">
            @csrf
            @method('PUT')
            <input type="hidden" name="nama" value="Updated Admin 1">
            <input type="hidden" name="email" value="admin1-updated@test.local">
            <input type="hidden" name="role" value="admin">
            <input type="hidden" name="is_active" value="1">
            <button type="submit">Test Update Admin #1</button>
        </form>
    </div>
    
    <div class="section">
        <h2>Test Delete</h2>
        <form action="{{ route('admin.admin-management.destroy', 3) }}" method="POST" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Delete admin #3?')">Test Delete Admin #3</button>
        </form>
    </div>
    
    <hr>
    
    <div class="section">
        <h2>Route URLs Generated</h2>
        <p>Update Route: <code>{{ route('admin.admin-management.update', 1) }}</code></p>
        <p>Destroy Route: <code>{{ route('admin.admin-management.destroy', 1) }}</code></p>
        <p>Index Route: <code>{{ route('admin.admin-management.index') }}</code></p>
        <p>Create Route: <code>{{ route('admin.admin-management.create') }}</code></p>
        <p>Edit Route: <code>{{ route('admin.admin-management.edit', 1) }}</code></p>
    </div>

</body>
</html>
