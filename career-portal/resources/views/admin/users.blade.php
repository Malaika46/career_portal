@extends('layouts.admin')
@section('title', 'Users')
@section('page-title', 'Users')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
    <div>
        <h2 style="font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800">All Users</h2>
        <p style="color:var(--text-muted);font-size:.85rem;margin-top:4px">{{ $users->total() }} registered users</p>
    </div>
    <form action="" method="GET" style="display:flex;gap:10px">
        <input type="text" name="search" class="form-control" placeholder="Search users..." style="width:220px" value="{{ request('search') }}">
        <button type="submit" class="btn btn-ghost btn-sm"><i class="fas fa-search"></i></button>
    </form>
</div>

<div class="card" style="padding:0">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td style="color:var(--text-muted)">{{ $user->id }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <div class="avatar" style="width:34px;height:34px;font-size:.78rem">{{ substr($user->name,0,1) }}</div>
                            <span style="font-weight:600">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td style="color:var(--text-muted)">{{ $user->email }}</td>
                    <td>
                        <span class="badge {{ $user->role=='admin'?'badge-danger':($user->role=='counselor'?'badge-info':'badge-primary') }}">
                            {{ ucfirst($user->role ?? 'student') }}
                        </span>
                    </td>
                    <td style="color:var(--text-muted);font-size:.82rem">{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        <span class="badge badge-success"><span style="width:6px;height:6px;background:currentColor;border-radius:50%;display:inline-block"></span> Active</span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <button class="btn btn-ghost btn-sm" title="View"><i class="fas fa-eye"></i></button>
                            <form action="{{ url('/admin/users/'.$user->id.'/delete') }}" method="POST" onsubmit="return confirm('Delete this user?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="background:rgba(229,62,62,.15);color:#FC8181" title="Delete"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">No users found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($users->hasPages())
<div style="display:flex;justify-content:center;margin-top:20px;gap:6px">
    {{ $users->links() }}
</div>
@endif
@endsection
