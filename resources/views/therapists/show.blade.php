@extends('layouts.dashboard')

@section('title', 'Detalhes do Terapeuta')

@section('dashboard-content')
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Detalhes do Terapeuta</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>CRP:</strong> {{ $therapist->crp }}</p>
                        <p><strong>Nome Completo:</strong> {{ $therapist->full_name }}</p>
                        <p><strong>CPF:</strong> {{ $therapist->cpf }}</p>
                        <p><strong>RG:</strong> {{ $therapist->rg }}</p>
                        <p><strong>Email:</strong> {{ $therapist->email }}</p>
                    </div>

                    <div class="col-md-6">
                        <p><strong>Telefone:</strong> {{ $therapist->phone ?? 'N/A' }}</p>
                        <p><strong>Data de Nascimento:</strong>
                            @if ($therapist->dob)
                                {{ \Carbon\Carbon::parse($therapist->dob)->format('d/m/Y') }}
                            @else
                                N/A
                            @endif
                        </p>
                        <p><strong>Formação:</strong> {{ $therapist->education ?? 'N/A' }}</p>
                        <p><strong>Endereço:</strong> {{ $therapist->address ?? 'N/A' }}</p>
                        <p><strong>Tipo de Usuário:</strong> {{ $therapist->role }}</p>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <a href="{{ route('therapists.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Voltar
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
