<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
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
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid;
            border-radius: 3px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #f5c6cb;
        }
        h1 {
            margin-top: 0;
            color: #333;
        }
        h2 {
            color: #555;
            border-bottom: 2px solid #ddd;
            padding-bottom: 10px;
        }
        .badge {
            padding: 4px 10px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-admin {
            background-color: #ffc107;
            color: #000;
        }
        .badge-employee {
            background-color: #17a2b8;
            color: white;
        }
        .badge-user {
            background-color: #6c757d;
            color: white;
        }
        .info-row {
            margin: 10px 0;
            padding: 10px;
            background-color: #f8f9fa;
            border-left: 3px solid #007bff;
        }
        .info-label {
            font-weight: bold;
            color: #555;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 3px;
            box-sizing: border-box;
        }
        .error {
            color: red;
            font-size: 12px;
            margin-top: 3px;
        }
        button, .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 10px;
        }
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div>
            <strong>User Management System</strong>
        </div>
        <div>
            @if(auth()->user()->hasPermission('view_users'))
                <a href="{{ route('users.index') }}">All Users</a>
            @endif
            @if(auth()->user()->hasPermission('view_roles'))
                <a href="{{ route('roles.index') }}">Roles</a>
            @endif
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
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <div class="card">
            <h1>
                {{ $user->name }}
                @if($user->role)
                    @if($user->role->name === 'Admin')
                        <span class="badge badge-admin">{{ $user->role->name }}</span>
                    @elseif($user->role->name === 'Employee')
                        <span class="badge badge-employee">{{ $user->role->name }}</span>
                    @else
                        <span class="badge badge-user">{{ $user->role->name }}</span>
                    @endif
                @endif
            </h1>

            <div class="info-row">
                <span class="info-label">Email:</span> {{ $user->email }}
            </div>
            <div class="info-row">
                <span class="info-label">User ID:</span> #{{ $user->id }}
            </div>
            <div class="info-row">
                <span class="info-label">Role:</span> {{ $user->role ? $user->role->name : 'No Role Assigned' }}
            </div>
            <div class="info-row">
                <span class="info-label">Member Since:</span> {{ $user->created_at->format('F d, Y') }}
            </div>
        </div>

        <div class="card">
            <h2>Change Password</h2>
            <form method="POST" action="{{ route('profile.changePassword') }}">
                @csrf
                <div class="form-group">
                    <label for="old_password">Current Password:</label>
                    <input type="password" id="old_password" name="old_password" required>
                    @error('old_password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="new_password">New Password:</label>
                    <input type="password" id="new_password" name="new_password" required>
                    @error('new_password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="new_password_confirmation">Confirm New Password:</label>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" required>
                </div>
                <button type="submit" class="btn-primary">Change Password</button>
            </form>
        </div>
    </div>
</body>
</html>
