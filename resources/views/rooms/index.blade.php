@extends('layouts.dashboard')

@section('title', 'Espaços Disponíveis')

@section('dashboard-content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-md-6">
                <h2>Espaços Disponíveis</h2>
            </div>
            <div class="col-md-6 text-end">
                <a href="{{ route('rooms.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Novo Espaço
                </a>
            </div>
        </div>

        <div class="row">
            @foreach ($rooms as $room)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $room->name }}</h5>
                            <p class="card-text">{{ $room->description }}</p>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">Capacidade: {{ $room->capacity }} pessoas</li>
                                <li class="list-group-item">Recursos: {{ $room->resources ?? 'N/A' }}</li>
                                <li class="list-group-item">Preço por hora: R$
                                    {{ number_format($room->price_per_hour, 2, ',', '.') }}</li>
                            </ul>
                        </div>
                        <div class="card-footer bg-transparent">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('rooms.show', $room) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i> Detalhes
                                </a>
                                <a href="{{ route('reservations.create', ['room_id' => $room->id]) }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-calendar-plus me-1"></i> Reservar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
