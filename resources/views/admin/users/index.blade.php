@extends('layouts.app')

@section('title', 'Manage Users — ' . config('app.name', 'php-kicks'))

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
        <div>
            <span class="badge bg-dark mb-1">Admin • User Management</span>
            <h1 class="h2 fw-bold mb-0">Registered Users</h1>
            <p class="text-muted mb-0">View registered accounts and remove users when needed</p>
            <!-- ONLY ADMIN CAN DO THIS !! -->
        </div>

        <a href="{{ route('admin.shoes.index') }}" class="btn btn-outline-secondary">
            &larr; Back to Shoe Inventory
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Registered</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td>#{{ $user->id }}</td>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->is_admin)
                                    <span class="badge bg-dark">Admin</span>
                                @else
                                    <span class="badge bg-light text-dark border">User</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $user->created_at?->format('M d, Y') }}</td>
                            <td class="text-end">
                                @if (Auth::id() === $user->id)
                                    <span class="text-muted small fst-italic">Current Session</span>
                                @else
                                    <form
                                        action="{{ route('admin.users.destroy', $user) }}"
                                        method="POST"
                                        onsubmit="return confirm('Remove user {{ addslashes($user->email) }}?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            Remove User
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $users->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection