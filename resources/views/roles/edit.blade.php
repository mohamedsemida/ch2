<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Role - {{ $role->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .navbar {
            background-color: #333;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
        }
        .navbar a:hover {
            text-decoration: underline;
        }
        .navbar button {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 8px 15px;
            cursor: pointer;
            border-radius: 3px;
        }
        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        h1 {
            margin-top: 0;
            color: #333;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 14px;
            box-sizing: border-box;
        }
        textarea {
            resize: vertical;
            min-height: 80px;
        }
        .permissions-section {
            margin-top: 30px;
        }
        .permission-category {
            margin-bottom: 25px;
        }
        .permission-category h3 {
            color: #007bff;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .permission-item {
            margin-bottom: 8px;
            padding: 8px;
            background-color: #f8f9fa;
            border-radius: 3px;
        }
        .permission-item label {
            font-weight: normal;
            display: flex;
            align-items: center;
            cursor: pointer;
        }
        .permission-item input[type="checkbox"] {
            margin-right: 10px;
            cursor: pointer;
        }
        .permission-description {
            color: #666;
            font-size: 12px;
            margin-left: 25px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
            font-size: 14px;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div>
            <strong>Admin Panel</strong>
        </div>
        <div>
            <a href="{{ route('users.index') }}">All Users</a>
            <a href="{{ route('roles.index') }}">Roles</a>
            @if(auth()->user()->hasPermission('view_permissions'))
                <a href="{{ route('permissions.index') }}">Permissions</a>
            @endif
            <a href="{{ route('profile.show') }}">My Profile</a>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        @if($errors->any())
            <div class="alert-danger">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <div class="card">
            <h1>Edit Role: {{ $role->name }}</h1>

            <form method="POST" action="{{ route('roles.update', $role->id) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Role Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $role->name) }}" required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description', $role->description) }}</textarea>
                </div>

                <div class="permissions-section">
                    <h2>Assign Permissions</h2>
                    
                    @foreach($permissions as $category => $categoryPermissions)
                        <div class="permission-category">
                            <h3>{{ $category }}</h3>
                            @foreach($categoryPermissions as $permission)
                                <div class="permission-item">
                                    <label>
                                        <input type="checkbox" 
                                               name="permissions[]" 
                                               value="{{ $permission->id }}"
                                               {{ in_array($permission->id, $rolePermissionIds) ? 'checked' : '' }}>
                                        {{ $permission->name }}
                                    </label>
                                    @if($permission->description)
                                        <div class="permission-description">{{ $permission->description }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                <div style="margin-top: 30px;">
                    <button type="submit" class="btn btn-primary">Update Role</button>
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
