@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Criar Reserva</h1>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('reservations.store') }}">
        @csrf

        <div class="mb-3">
            <label for="sala_id" class="form-label">Sala</label>
            <select name="sala_id" id="sala_id" class="form-select" required>
                <option value="">Selecione...</option>
                @foreach($salas as $sala)
                <option value="{{ $sala->id }}">{{ $sala->nome }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="data" class="form-label">Data</label>
            <input type="date" name="data" id="data" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="hora_inicio" class="form-label">Hora Início</label>
            <input type="time" name="hora_inicio" id="hora_inicio" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="hora_fim" class="form-label">Hora Fim</label>
            <input type="time" name="hora_fim" id="hora_fim" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Salvar</button>
    </form>
</div>
@endsection