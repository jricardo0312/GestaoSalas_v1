@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Minhas Reservas</h1>

    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="mb-3">
        <a href="{{ route('reservations.create') }}" class="btn btn-primary">
            Nova Reserva
        </a>
    </div>

    @if ($agendamentos->isEmpty())
    <p>Você ainda não possui reservas.</p>
    @else
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Sala</th>
                <th>Data</th>
                <th>Hora Início</th>
                <th>Hora Fim</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($agendamentos as $agendamento)
            <tr>
                <td>{{ $agendamento->sala->nome }}</td>
                <td>{{ \Carbon\Carbon::parse($agendamento->data)->format('d/m/Y') }}</td>
                <td>{{ $agendamento->hora_inicio }}</td>
                <td>{{ $agendamento->hora_fim }}</td>
                <td>
                    @if ($agendamento->status === 'ativo')
                    <span class="badge bg-success">Ativo</span>
                    @else
                    <span class="badge bg-secondary">Cancelado</span>
                    @endif
                </td>
                <td>
                    @if ($agendamento->status === 'ativo')
                    <a href="{{ route('reservations.edit', $agendamento->id) }}" class="btn btn-sm btn-warning">
                        Editar
                    </a>

                    <form action="{{ route('reservations.destroy', $agendamento->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Deseja realmente cancelar esta reserva?')">
                            Cancelar
                        </button>
                    </form>
                    @else
                    <em>-</em>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection