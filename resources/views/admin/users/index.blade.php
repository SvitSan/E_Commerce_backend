@extends('admin.layouts.app')
@section('title', 'Users')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>👥 Registered Users</h3>
    {{-- Total count badge --}}
    <span class="badge bg-primary fs-6">
        Total: {{ $users->total() }}
    </span>
</div>

<div class="card shadow">
    <table class="table table-hover mb-0">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Joined Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>
                    {{-- Show user avatar initial --}}
                    <span class="badge bg-secondary me-1">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                    {{ $user->name }}
                </td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->created_at->format('d M Y') }}</td>
                <td>
                    <span class="badge bg-success">Active</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted py-4">
                    No users registered yet
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div class="mt-3">{{ $users->links() }}</div>

@endsection