@extends('layouts.dashboard')

@section('title', 'Cadastro de Terapeutas')

@section('dashboard-content')
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Lista de Terapeutas</h5>
                <a href="{{ route('therapists.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i> Novo Terapeuta
                </a>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>CRP</th>
                                <th>Nome</th>
                                <th>CPF</th>
                                <th>Email</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($therapists as $therapist)
                                <tr>
                                    <td>{{ $therapist->crp }}</td>
                                    <td>{{ $therapist->full_name }}</td>
                                    <td>{{ $therapist->cpf }}</td>
                                    <td>{{ $therapist->email }}</td>
                                    <td>
                                        <a href="{{ route('therapists.show', $therapist->id) }}"
                                            class="btn btn-sm btn-info">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('therapists.edit', $therapist->id) }}"
                                            class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('therapists.destroy', $therapist->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Tem certeza que deseja excluir?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Nenhum terapeuta cadastrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
