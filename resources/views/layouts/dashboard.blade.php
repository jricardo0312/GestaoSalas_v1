@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column" style="min-height: 100vh;">
        <!-- Topbar -->
        <nav class="navbar navbar-expand-lg bg-primary navbar-dark shadow-sm">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="topbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="#">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Relatórios</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Suporte</a>
                        </li>
                    </ul>

                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i> Usuário
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#">Perfil</a></li>
                                <li><a class="dropdown-item" href="#">Configurações</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <!-- <li><a class="dropdown-item" href="#">Sair</a></li> -->

                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="dropdown-item bg-transparent border-0 p-0 w-100 text-start">
                                            <i class="bi bi-box-arrow-right me-2"></i> Sair
                                        </button>
                                    </form>
                                </li>

                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="d-flex flex-grow-1">
            <!-- Sidebar -->
            <div class="bg-dark text-white p-3" style="width: 250px;">
                <h4 class="mb-4 text-center">Menu</h4>
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item mb-2">
                        <a href="#" class="nav-link text-white bg-primary">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="#" class="nav-link text-white">
                            <i class="bi bi-person me-2"></i> Perfil
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="{{ route('therapists.index') }}" class="nav-link text-white">
                            <i class="bi bi-person-plus me-2"></i> Cadastro de Terapeutas
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a href="{{ route('rooms.index') }}" class="nav-link text-white">
                            <i class="bi bi-building me-2"></i> Espaços
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="{{ route('reservations.index') }}" class="nav-link text-white">
                            <i class="bi bi-calendar-event me-2"></i> Minhas Reservas
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="{{ route('reservations.calendar') }}" class="nav-link text-white">
                            <i class="bi bi-calendar-week me-2"></i> Calendário
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a href="#" class="nav-link text-white">
                            <i class="bi bi-gear me-2"></i> Configurações
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="#" class="nav-link text-white">
                            <i class="bi bi-graph-up me-2"></i> Relatórios
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="#" class="nav-link text-white">
                            <i class="bi bi-question-circle me-2"></i> Ajuda
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Conteúdo Principal -->
            <div class="flex-grow-1 p-4 bg-light">
                @yield('dashboard-content')
            </div>
        </div>
    </div>
@endsection
