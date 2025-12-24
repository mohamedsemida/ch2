<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permissions</title>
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
        .permission-category {
            margin-bottom: 30px;
        }
        .permission-category h2 {
            color: #007bff;
            font-size: 20px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #007bff;
        }
        .permission-item {
            padding: 15px;
            margin-bottom: 10px;
            background-color: #f8f9fa;
            border-left: 4px solid #007bff;
            border-radius: 3px;
        }
        .permission-name {
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
        }
        .permission-description {
            color: #666;
            font-size: 14px;
        }
        .info-box {
            background-color: #e7f3ff;
            border: 1px solid #b3d9ff;
            padding: 15px;
            border-radius: 3px;
            margin-bottom: 20px;
        }
        .info-box p {
            margin: 0;
            color: #004085;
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
            @if(auth()->user()->hasPermission('view_roles'))
                <a href="{{ route('roles.index') }}">Roles</a>
            @endif
            <a href="{{ route('permissions.index') }}">Permissions</a>
            <a href="{{ route('profile.show') }}">My Profile</a>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h1>System Permissions</h1>
            
            <div class="info-box">
                <p><strong>Note:</strong> Permissions are predefined in the system. To assign or revoke permissions, edit the respective role in the <a href="{{ route('roles.index') }}">Roles Management</a> section.</p>
            </div>

            @foreach($permissions as $category => $categoryPermissions)
                <div class="permission-category">
                    <h2>{{ $category }} ({{ $categoryPermissions->count() }})</h2>
                    
                    @foreach($categoryPermissions as $permission)
                        <div class="permission-item">
                            <div class="permission-name">{{ $permission->name }}</div>
                            @if($permission->description)
                                <div class="permission-description">{{ $permission->description }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
