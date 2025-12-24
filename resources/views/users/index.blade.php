<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Users</title>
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
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        h1 {
            margin-top: 0;
            color: #333;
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f8f9fa;
        }
        .user-link {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }
        .user-link:hover {
            text-decoration: underline;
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
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-right: 5px;
            font-size: 13px;
        }
        .btn-view {
            background-color: #17a2b8;
            color: white;
        }
        .btn-edit {
            background-color: #ffc107;
            color: #000;
        }
        .btn-delete {
            background-color: #dc3545;
            color: white;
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

        <div class="card">
            <h1>All Users ({{ $users->count() }})</h1>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>#{{ $user->id }}</td>
                            <td>
                                <a href="{{ route('profile.show') }}" class="user-link">
                                    {{ $user->name }}
                                </a>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->role)
                                    @if($user->role->name === 'Admin')
                                        <span class="badge badge-admin">{{ $user->role->name }}</span>
                                    @elseif($user->role->name === 'Employee')
                                        <span class="badge badge-employee">{{ $user->role->name }}</span>
                                    @else
                                        <span class="badge badge-user">{{ $user->role->name }}</span>
                                    @endif
                                @else
                                    <span class="badge badge-user">No Role</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td>
                                @if(auth()->user()->hasPermission('edit_users'))
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-edit">Edit</a>
                                @endif
                                @if(auth()->user()->hasPermission('delete_users') && $user->id !== auth()->id())
                                    <form method="POST" action="{{ route('users.destroy', $user->id) }}" style="display: inline;" onsubmit="return confirm('Delete {{ $user->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
