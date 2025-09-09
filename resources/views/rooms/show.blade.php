@extends('layouts.dashboard')

@section('title', 'Detalhes do Espaço')

@section('dashboard-content')
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Detalhes do Espaço: {{ $room->name }}</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Nome:</strong> {{ $room->name }}</p>
                        <p><strong>Capacidade:</strong> {{ $room->capacity }} pessoas</p>
                        <p><strong>Status:</strong>
                            <span class="badge bg-{{ $room->is_active ? 'success' : 'secondary' }}">
                                {{ $room->is_active ? 'Ativo' : 'Inativo' }}
                            </span>
                        </p>
                    </div>

                    <div class="col-md-6">
                        <p><strong>Descrição:</strong> {{ $room->description ?? 'N/A' }}</p>
                        <p><strong>Criado em:</strong> {{ $room->created_at->format('d/m/Y H:i') }}</p>
                        <p><strong>Última atualização:</strong> {{ $room->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('rooms.index') }}" class="btn btn-secondary me-2">
                        <i class="bi bi-arrow-left me-1"></i> Voltar
                    </a>
                    <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-warning me-2">
                        <i class="bi bi-pencil me-1"></i> Editar
                    </a>
                    <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                            onclick="return confirm('Tem certeza que deseja excluir?')">
                            <i class="bi bi-trash me-1"></i> Excluir
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
