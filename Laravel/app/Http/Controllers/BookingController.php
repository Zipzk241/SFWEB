<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Client;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    private const VIEW = [
        'title' => 'Бронювання',
        'route' => 'bookings',
        'columns' => ['id' => 'Id', 'client' => 'Клієнт', 'room' => 'Номер', 'check_in' => 'Заїзд', 'check_out' => 'Виїзд', 'guests' => 'Гостей', 'status' => 'Статус'],
    ];

    private function rules(): array
    {
        return [
            'client_id' => 'required|exists:clients,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'guests' => 'required|integer|min:1',
            'status' => ['required', Rule::in(Booking::STATUSES)],
        ];
    }

    // два зв'язки: клієнт і номер
    private function fields(): array
    {
        return [
            'client_id' => ['label' => 'Клієнт', 'type' => 'select', 'options' => Client::all()->mapWithKeys(fn ($c) => [$c->id => (string) $c])->all()],
            'room_id' => ['label' => 'Номер', 'type' => 'select', 'options' => Room::with('roomType')->get()->mapWithKeys(fn ($r) => [$r->id => (string) $r])->all()],
            'check_in' => ['label' => 'Заїзд', 'type' => 'date'],
            'check_out' => ['label' => 'Виїзд', 'type' => 'date'],
            'guests' => ['label' => 'Гостей', 'type' => 'number'],
            'status' => ['label' => 'Статус', 'type' => 'select', 'options' => array_combine(Booking::STATUSES, Booking::STATUSES)],
        ];
    }

    // Read: список
    public function index(Request $request)
    {
        return $this->listing($request, Booking::class, ['client', 'room.roomType'], self::VIEW);
    }

    // Create: форма
    public function create()
    {
        return view('crud.form', self::VIEW + ['fields' => $this->fields(), 'item' => null]);
    }

    // Create: збереження
    public function store(Request $request)
    {
        Booking::create($request->validate($this->rules()));

        return redirect()->route('bookings.index');
    }

    // Read: один запис
    public function show(Booking $booking)
    {
        return view('crud.show', self::VIEW + ['item' => $booking]);
    }

    // Update: форма
    public function edit(Booking $booking)
    {
        return view('crud.form', self::VIEW + ['fields' => $this->fields(), 'item' => $booking]);
    }

    // Update: збереження
    public function update(Request $request, Booking $booking)
    {
        $booking->update($request->validate($this->rules()));

        return redirect()->route('bookings.index');
    }

    // Delete
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('bookings.index');
    }
}
