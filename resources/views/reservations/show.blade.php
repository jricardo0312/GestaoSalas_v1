@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalhes da Reserva</h1>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Sala: {{ $agendamento->sala->nome }}</h5>
            <p class="card-text">
                <strong>Data:</strong> {{ \Carbon\Carbon::parse($agendamento->data)->format('d/m/Y') }} <br>
                <strong>Hora Início:</strong> {{ $agendamento->hora_inicio }} <br>
                <strong>Hora Fim:</strong> {{ $agendamento->hora_fim }} <br>
                <strong>Status:</strong>
                @if ($agendamento->status === 'ativo')
                <span class="badge bg-success">Ativo</span>
                @else
                <span class="badge bg-secondary">Cancelado</span>
                @endif
            </p>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('reservations.index') }}" class="btn btn-primary">Voltar</a>
        @if ($agendamento->status === 'ativo')
        <a href="{{ route('reservations.edit', $agendamento->id) }}" class="btn btn-warning">Editar</a>
        <form action="{{ route('reservations.destroy', $agendamento->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Deseja realmente cancelar esta reserva?')">
                Cancelar
            </button>
        </form>
        @endif
    </div>
</div>
@endsection