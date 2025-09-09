@extends('layouts.app')

@section('title', 'User Management')

@section('content')
    <div>
        <div class="page-header">
            <h1>User Management</h1>
            <a href="{{ route('users.create') }}" class="btn-add-user">Add New User</a>
        </div>
        <div class="table-container">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>CPF</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->fullName }}</td>
                            <td>{{ $user->cpf }}</td>
                            <td>{{ $user->phone }}</td>
                            <td>{{ $user->role }}</td>
                            <td class="actions">
                                <a href="{{ route('users.edit', $user->id) }}" class="btn-edit">Edit</a>
                                <form method="POST" action="{{ route('users.destroy', $user->id) }}" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
