@extends('layouts.dashboard')

@section('title', 'Editar Terapeuta')

@section('dashboard-content')
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Editar Terapeuta: {{ $therapist->full_name }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('therapists.update', $therapist->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="crp" class="form-label">CRP *</label>
                            <input type="text" class="form-control" id="crp" name="crp"
                                value="{{ $therapist->crp }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="full_name" class="form-label">Nome Completo *</label>
                            <input type="text" class="form-control" id="full_name" name="full_name"
                                value="{{ $therapist->full_name }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="cpf" class="form-label">CPF *</label>
                            <input type="text" class="form-control" id="cpf" name="cpf"
                                value="{{ $therapist->cpf }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="rg" class="form-label">RG *</label>
                            <input type="text" class="form-control" id="rg" name="rg"
                                value="{{ $therapist->rg }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="email" name="email"
                                value="{{ $therapist->email }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Telefone</label>
                            <input type="text" class="form-control" id="phone" name="phone"
                                value="{{ $therapist->phone }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="dob" class="form-label">Data de Nascimento (DD/MM/AAAA)</label>
                            <input type="text" class="form-control @error('dob') is-invalid @enderror" id="dob"
                                name="dob" value="{{ old('dob', $therapist->dob ?? '') }}" placeholder="DD/MM/AAAA">
                            @error('dob')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="education" class="form-label">Formação</label>
                            <input type="text" class="form-control" id="education" name="education"
                                value="{{ $therapist->education }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Nova Senha</label>
                            <input type="password" class="form-control" id="password" name="password">
                            <small class="form-text text-muted">Deixe em branco para manter a senha atual</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Confirmar Nova Senha</label>
                            <input type="password" class="form-control" id="password_confirmation"
                                name="password_confirmation">
                        </div>

                        <div class="col-12 mb-3">
                            <label for="address" class="form-label">Endereço</label>
                            <textarea class="form-control" id="address" name="address" rows="2">{{ $therapist->address }}</textarea>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="role" class="form-label">Tipo de Usuário</label>
                            <select class="form-select" id="role" name="role">
                                <option value="User" {{ $therapist->role == 'User' ? 'selected' : '' }}>Usuário</option>
                                <option value="Admin" {{ $therapist->role == 'Admin' ? 'selected' : '' }}>Administrador
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-save me-1"></i> Atualizar
                        </button>
                        <a href="{{ route('therapists.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-1"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
