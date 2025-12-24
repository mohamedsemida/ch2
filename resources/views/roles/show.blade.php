<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Role Details - {{ $role->name }}</title>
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
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
        }
        .card {
            background: white;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        h1, h2 {
            margin-top: 0;
            color: #333;
        }
        .info-row {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .info-label {
            font-weight: bold;
            color: #666;
            margin-bottom: 5px;
        }
        .info-value {
            color: #333;
        }
        .badge {
            display: inline-block;
            padding: 5px 12px;
            margin: 5px 5px 5px 0;
            background-color: #007bff;
            color: white;
            border-radius: 3px;
            font-size: 13px;
        }
        .permission-category {
            margin-bottom: 20px;
        }
        .permission-category h3 {
            color: #007bff;
            font-size: 16px;
            margin-bottom: 10px;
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
        .btn-edit {
            background-color: #ffc107;
            color: #000;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 3px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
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
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <h1>Role Details: {{ $role->name }}</h1>

            <div class="info-row">
                <div class="info-label">Role Name</div>
                <div class="info-value">{{ $role->name }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Description</div>
                <div class="info-value">{{ $role->description ?? 'N/A' }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Total Users</div>
                <div class="info-value">{{ $role->users->count() }}</div>
            </div>

            <div class="info-row">
                <div class="info-label">Total Permissions</div>
                <div class="info-value">{{ $role->permissions->count() }}</div>
            </div>

            <div style="margin-top: 20px;">
                @if(auth()->user()->hasPermission('edit_roles'))
                    <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-edit">Edit Role</a>
                @endif
                <a href="{{ route('roles.index') }}" class="btn btn-secondary">Back to Roles</a>
            </div>
        </div>

        <div class="card">
            <h2>Assigned Permissions ({{ $role->permissions->count() }})</h2>
            
            @if($role->permissions->count() > 0)
                @php
                    $groupedPermissions = $role->permissions->groupBy('category');
                @endphp

                @foreach($groupedPermissions as $category => $permissions)
                    <div class="permission-category">
                        <h3>{{ $category }}</h3>
                        @foreach($permissions as $permission)
                            <span class="badge">{{ $permission->name }}</span>
                        @endforeach
                    </div>
                @endforeach
            @else
                <p>No permissions assigned to this role.</p>
            @endif
        </div>

        <div class="card">
            <h2>Users with this Role ({{ $role->users->count() }})</h2>
            
            @if($role->users->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($role->users as $user)
                            <tr>
                                <td>#{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->created_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No users assigned to this role.</p>
            @endif
        </div>
    </div>
</body>
</html>
