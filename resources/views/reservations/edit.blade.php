@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Reserva</h1>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('reservations.update', $agendamento->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="sala_id" class="form-label">Sala</label>
            <select name="sala_id" id="sala_id" class="form-select" required>
                @foreach($salas as $sala)
                <option value="{{ $sala->id }}" {{ $sala->id == $agendamento->sala_id ? 'selected' : '' }}>
                    {{ $sala->nome }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="data" class="form-label">Data</label>
            <input type="date" name="data" id="data" class="form-control"
                value="{{ $agendamento->data }}" required>
        </div>

        <div class="mb-3">
            <label for="hora_inicio" class="form-label">Hora Início</label>
            <input type="time" name="hora_inicio" id="hora_inicio" class="form-control"
                value="{{ $agendamento->hora_inicio }}" required>
        </div>

        <div class="mb-3">
            <label for="hora_fim" class="form-label">Hora Fim</label>
            <input type="time" name="hora_fim" id="hora_fim" class="form-control"
                value="{{ $agendamento->hora_fim }}" required>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select">
                <option value="ativo" {{ $agendamento->status === 'ativo' ? 'selected' : '' }}>Ativo</option>
                <option value="cancelado" {{ $agendamento->status === 'cancelado' ? 'selected' : '' }}>Cancelado</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Salvar Alterações</button>
        <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Voltar</a>
    </form>
</div>
@endsection