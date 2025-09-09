@extends('layouts.app')

@section('title', 'Appointment Management')

@section('content')
    <div>
        <div class="page-header">
            <h1>Appointments</h1>
            <a href="{{ route('appointments.create') }}" class="btn-add-user">New Appointment</a>
        </div>
        <div class="table-container">
            <table class="user-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Time</th>
                        @if (auth()->user()->role === 'Admin')
                            <th>User</th>
                        @endif
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $appointment)
                        <tr>
                            <td>{{ $appointment->title }}</td>
                            <td>{{ $appointment->date }}</td>
                            <td>{{ $appointment->time }}</td>
                            @if (auth()->user()->role === 'Admin')
                                <td>{{ $appointment->user->fullName }}</td>
                            @endif
                            <td class="actions">
                                <a href="{{ route('appointments.edit', $appointment->id) }}" class="btn-edit">Edit</a>
                                <form method="POST" action="{{ route('appointments.destroy', $appointment->id) }}"
                                    style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'Admin' ? 5 : 4 }}">No appointments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
