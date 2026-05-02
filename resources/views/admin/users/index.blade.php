@extends('layouts.admin')

@section('title', 'Users')
@section('subtitle', 'Manage registered users')

@section('content')
    <div class="page-head">
        <h1>Users</h1>
    </div>

    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Daily Goal</th>
                    <th>Admin</th>
                    <th>Joined</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->phone }}</td>
                        <td>{{ $user->email ?? '-' }}</td>
                        <td>{{ $user->daily_goal }}</td>
                        <td>{{ $user->is_admin ? 'Yes' : 'No' }}</td>
                        <td>{{ $user->created_at?->format('M d, Y') }}</td>
                        <td>
                            <div class="actions">
                                <a class="btn secondary" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                                <form method="post" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')">
                                    @csrf
                                    @method('delete')
                                    <button class="btn danger" type="submit">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="muted">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $users->links() }}</div>
    </div>
@endsection
