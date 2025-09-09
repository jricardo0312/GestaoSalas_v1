@extends('layouts.dashboard')

@section('title', 'Calendário de Reservas')

@section('dashboard-content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-md-12">
                <h2>Calendário de Reservas</h2>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
@endpush

@push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/pt-br.js'></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendarEl = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'pt-br',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: '/reservations/calendar-events',
                eventClick: function(info) {
                    alert('Reserva: ' + info.event.title + '\n' +
                        'Data: ' + info.event.start.toLocaleDateString() + '\n' +
                        'Horário: ' + info.event.start.toLocaleTimeString() + ' - ' + info.event.end
                        .toLocaleTimeString());
                },
                dateClick: function(info) {
                    window.location.href = '/reservations/create?date=' + info.dateStr;
                }
            });
            calendar.render();
        });
    </script>
@endpush
