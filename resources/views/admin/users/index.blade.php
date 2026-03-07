@extends('admin.layouts.app')
@section('title', 'Users – Candlekeep Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-earth">Manage Users</h1>
    
    <div class="d-flex gap-3">
        <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex" style="width: 300px;">
            <input type="text" name="search" class="form-control form-control-sm me-2" placeholder="Search users by name or email..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-maroon btn-sm">Search</button>
            @if(request('search'))
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Clear</a>
            @endif
        </form>
        <a href="{{ route('admin.users.create') }}" class="btn btn-maroon btn-sm">+ Add User</a>
    </div>
</div>

<div class="card shadow-sm border-0 bg-white">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">
                            <a href="{{ route('admin.users.index', ['sort' => 'id', 'order' => request('order') === 'asc' ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark d-flex align-items-center gap-1">
                                ID @if(request('sort') === 'id')<span class="small">{{ request('order') === 'asc' ? '▲' : '▼' }}</span>@endif
                            </a>
                        </th>
                        <th>User</th>
                        <th>
                            <a href="{{ route('admin.users.index', ['sort' => 'role', 'order' => request('order') === 'asc' ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark d-flex align-items-center gap-1">
                                Role @if(request('sort') === 'role')<span class="small">{{ request('order') === 'asc' ? '▲' : '▼' }}</span>@endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ route('admin.users.index', ['sort' => 'status', 'order' => request('order') === 'asc' ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark d-flex align-items-center gap-1">
                                Status @if(request('sort') === 'status')<span class="small">{{ request('order') === 'asc' ? '▲' : '▼' }}</span>@endif
                            </a>
                        </th>
                        <th>
                            <a href="{{ route('admin.users.index', ['sort' => 'updated_at', 'order' => request('order') === 'asc' ? 'desc' : 'asc']) }}" class="text-decoration-none text-dark d-flex align-items-center gap-1">
                                Last Updated @if(request('sort') === 'updated_at')<span class="small">{{ request('order') === 'asc' ? '▲' : '▼' }}</span>@endif
                            </a>
                        </th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="ps-4 text-muted">#{{ $user->id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($user->photo_path)
                                        <img src="{{ asset('storage/'.$user->photo_path) }}" class="rounded-circle border" style="width: 32px; height: 32px; object-fit: cover;">
                                    @else
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center border text-secondary" style="width: 32px; height: 32px; font-size: 12px;">U</div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold text-dark">{{ $user->name }}</div>
                                        <div class="small text-muted">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <form action="{{ route('admin.users.update', $user) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="quick_update" value="1">
                                    <input type="hidden" name="status" value="{{ $user->status }}">
                                    <select name="role" class="form-select form-select-sm {{ $user->role === 'admin' ? 'border-maroon text-maroon fw-bold' : 'text-muted' }}" style="width: 110px; font-size: 0.8rem;" onchange="this.form.submit()" {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                        <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                        <option value="customer" @selected($user->role === 'customer')>Customer</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('admin.users.update', $user) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="quick_update" value="1">
                                    <input type="hidden" name="role" value="{{ $user->role }}">
                                    <select name="status" class="form-select form-select-sm {{ $user->status === 'active' ? 'border-success text-success fw-bold' : 'border-danger text-danger fw-bold' }}" style="width: 100px; font-size: 0.8rem;" onchange="this.form.submit()" {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                        <option value="active" @selected($user->status === 'active')>Active</option>
                                        <option value="inactive" @selected($user->status === 'inactive')>Inactive</option>
                                    </select>
                                </form>
                            </td>
                            <td class="text-muted small">{{ $user->updated_at?->format('M d, Y h:i A') }}</td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-1">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary px-2 py-1" style="font-size: 0.8rem;">Edit</a>
                                    <a href="{{ route('admin.orders.index', ['search' => $user->email]) }}" class="btn btn-sm btn-outline-secondary px-2 py-1" style="font-size: 0.8rem;">Orders</a>
                                    
                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('WARNING: Are you sure you want to delete this user? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" style="font-size: 0.8rem;">Delete</button>
                                        </form>
                                    @else
                                        <button class="btn btn-sm btn-outline-danger px-2 py-1 disabled" style="font-size: 0.8rem;" title="You cannot delete yourself">Delete</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <span class="fs-1 d-block mb-3">👥</span>
                                @if(request('search'))
                                    No users found matching "{{ request('search') }}".
                                @else
                                    No users found.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($users->hasPages())
        <div class="card-footer bg-white border-top-0 pt-3 pb-1 d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users
            </div>
            <div>{{ $users->links('pagination::bootstrap-5') }}</div>
        </div>
    @endif
</div>
@endsection
