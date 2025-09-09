<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Auth::user()->reservations()->with('room')->latest()->get();
        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $rooms = Room::where('is_active', true)->get();
        return view('reservations.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'date' => 'required|date|after:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'purpose' => 'nullable|string|max:500',
        ]);

        // Verificar se o horário está disponível
        $conflictingReservation = Reservation::where('room_id', $request->room_id)
            ->where('date', $request->date)
            ->where('status', 'confirmed')
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                    ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                    ->orWhere(function ($query) use ($request) {
                        $query->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                    });
            })
            ->exists();

        if ($conflictingReservation) {
            return redirect()->back()->withInput()->with('error', 'Este horário já está reservado para esta sala.');
        }

        $reservation = new Reservation($request->all());
        $reservation->user_id = Auth::id();
        $reservation->status = 'confirmed'; // Ou 'pending' se precisar de aprovação
        $reservation->save();

        // Enviar confirmação por email
        // Mail::to($request->user())->send(new ReservationConfirmed($reservation));

        return redirect()->route('reservations.index')->with('success', 'Reserva realizada com sucesso!');
    }

    public function show(Reservation $reservation)
    {
        $this->authorize('view', $reservation);
        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        $this->authorize('update', $reservation);
        $rooms = Room::where('is_active', true)->get();
        return view('reservations.edit', compact('reservation', 'rooms'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $this->authorize('update', $reservation);

        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'date' => 'required|date|after:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'purpose' => 'nullable|string|max:500',
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        // Verificar se o horário está disponível (excluindo a própria reserva)
        $conflictingReservation = Reservation::where('room_id', $request->room_id)
            ->where('date', $request->date)
            ->where('status', 'confirmed')
            ->where('id', '!=', $reservation->id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                    ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                    ->orWhere(function ($query) use ($request) {
                        $query->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                    });
            })
            ->exists();

        if ($conflictingReservation) {
            return redirect()->back()->withInput()->with('error', 'Este horário já está reservado para esta sala.');
        }

        $reservation->update($request->all());

        return redirect()->route('reservations.index')->with('success', 'Reserva atualizada com sucesso!');
    }

    public function destroy(Reservation $reservation)
    {
        $this->authorize('delete', $reservation);
        $reservation->delete();
        return redirect()->route('reservations.index')->with('success', 'Reserva cancelada com sucesso!');
    }

    public function calendar()
    {
        $rooms = Room::where('is_active', true)->get();
        return view('reservations.calendar', compact('rooms'));
    }

    public function getAvailability(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'date' => 'required|date',
        ]);

        $room = Room::findOrFail($request->room_id);
        $availableSlots = $room->availableTimeSlots($request->date);

        return response()->json([
            'available_slots' => $availableSlots,
            'price_per_hour' => $room->price_per_hour,
        ]);
    }

    public function getCalendarEvents(Request $request)
    {
        $reservations = Reservation::with(['room', 'user'])
            ->where('status', 'confirmed')
            ->get()
            ->map(function ($reservation) {
                return [
                    'title' => $reservation->room->name . ' - ' . $reservation->user->name,
                    'start' => $reservation->date->format('Y-m-d') . 'T' . $reservation->start_time,
                    'end' => $reservation->date->format('Y-m-d') . 'T' . $reservation->end_time,
                    'color' => '#0d6efd',
                ];
            });

        return response()->json($reservations);
    }
}
