@extends('layouts.dashboard')

@section('title', 'Nova Reserva')

@section('dashboard-content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-md-12">
                <h2>Nova Reserva</h2>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('reservations.store') }}" method="POST" id="reservationForm">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="room_id" class="form-label">Espaço *</label>
                            <select class="form-select" id="room_id" name="room_id" required>
                                <option value="">Selecione um espaço</option>
                                @foreach ($rooms as $room)
                                    <option value="{{ $room->id }}"
                                        {{ old('room_id', request('room_id')) == $room->id ? 'selected' : '' }}>
                                        {{ $room->name }} (R$
                                        {{ number_format($room->price_per_hour, 2, ',', '.') }}/hora)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="date" class="form-label">Data *</label>
                            <input type="date" class="form-control" id="date" name="date"
                                min="{{ date('Y-m-d') }}" value="{{ old('date') }}" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="start_time" class="form-label">Horário de Início *</label>
                            <select class="form-select" id="start_time" name="start_time" required>
                                <option value="">Selecione um horário</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="end_time" class="form-label">Horário de Término *</label>
                            <select class="form-select" id="end_time" name="end_time" required>
                                <option value="">Selecione um horário</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label for="purpose" class="form-label">Finalidade da Reserva</label>
                            <textarea class="form-control" id="purpose" name="purpose" rows="3">{{ old('purpose') }}</textarea>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">Resumo da Reserva</h6>
                                    <div id="reservationSummary">
                                        <p class="mb-1">Selecione um espaço, data e horário para ver o resumo</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i> Confirmar Reserva
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roomSelect = document.getElementById('room_id');
            const dateInput = document.getElementById('date');
            const startTimeSelect = document.getElementById('start_time');
            const endTimeSelect = document.getElementById('end_time');
            const summaryDiv = document.getElementById('reservationSummary');

            let roomPrice = 0;

            // Carregar horários disponíveis quando espaço ou data mudar
            roomSelect.addEventListener('change', updateAvailableTimes);
            dateInput.addEventListener('change', updateAvailableTimes);

            // Atualizar resumo quando os horários mudarem
            startTimeSelect.addEventListener('change', updateReservationSummary);
            endTimeSelect.addEventListener('change', updateReservationSummary);

            async function updateAvailableTimes() {
                const roomId = roomSelect.value;
                const date = dateInput.value;

                if (!roomId || !date) {
                    startTimeSelect.innerHTML = '<option value="">Selecione um horário</option>';
                    endTimeSelect.innerHTML = '<option value="">Selecione um horário</option>';
                    return;
                }

                try {
                    const response = await fetch(`/reservations/availability?room_id=${roomId}&date=${date}`);
                    const data = await response.json();

                    // Preencher select de horários de início
                    startTimeSelect.innerHTML = '<option value="">Selecione um horário</option>';
                    data.available_slots.forEach(slot => {
                        startTimeSelect.innerHTML += `<option value="${slot}">${slot}</option>`;
                    });

                    // Preencher select de horários de término
                    endTimeSelect.innerHTML = '<option value="">Selecione um horário</option>';
                    data.available_slots.forEach(slot => {
                        endTimeSelect.innerHTML += `<option value="${slot}">${slot}</option>`;
                    });

                    // Armazenar preço por hora para cálculos
                    roomPrice = data.price_per_hour;

                } catch (error) {
                    console.error('Erro ao carregar horários disponíveis:', error);
                }
            }

            function updateReservationSummary() {
                const startTime = startTimeSelect.value;
                const endTime = endTimeSelect.value;

                if (!startTime || !endTime) {
                    summaryDiv.innerHTML =
                        '<p class="mb-1">Selecione um espaço, data e horário para ver o resumo</p>';
                    return;
                }

                // Calcular duração e preço
                const start = new Date(`2000-01-01T${startTime}`);
                const end = new Date(`2000-01-01T${endTime}`);
                const duration = (end - start) / (1000 * 60 * 60); // Duração em horas
                const totalPrice = duration * roomPrice;

                summaryDiv.innerHTML = `
            <p class="mb-1"><strong>Duração:</strong> ${duration} hora(s)</p>
            <p class="mb-1"><strong>Preço por hora:</strong> R$ ${roomPrice.toFixed(2).replace('.', ',')}</p>
            <p class="mb-0"><strong>Preço total:</strong> R$ ${totalPrice.toFixed(2).replace('.', ',')}</p>
        `;
            }
        });
    </script>
@endpush
