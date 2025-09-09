@extends('layouts.dashboard')

@section('title', 'Editar Espaço')

@section('dashboard-content')
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Editar Espaço: {{ $room->name }}</h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('rooms.update', $room->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nome do Espaço *</label>
                            <input type="text" class="form-control" id="name" name="name" required
                                value="{{ old('name', $room->name) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="capacity" class="form-label">Capacidade *</label>
                            <input type="number" class="form-control" id="capacity" name="capacity" required
                                value="{{ old('capacity', $room->capacity) }}" min="1">
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="description" class="form-label">Descrição</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $room->description) }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                        value="1" checked>
                                    <label class="form-check-label" for="is_active">Espaço Ativo</label>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="name" class="form-label">Valor por Hora *</label>
                                <input type="text" class="form-control" id="price_per_hour" name="price_per_hour"
                                    required value="{{ old('price_per_hour') }}">
                            </div>

                        </div>

                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-save me-1"></i> Atualizar
                        </button>
                        <a href="{{ route('rooms.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
