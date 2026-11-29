<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    private const VIEW = [
        'title' => 'Номери',
        'route' => 'rooms',
        'columns' => ['id' => 'Id', 'number' => 'Номер', 'floor' => 'Поверх', 'roomType' => 'Тип', 'status' => 'Статус'],
    ];

    private function rules(?Room $room = null): array
    {
        return [
            'number' => ['required', 'string', 'max:10', Rule::unique('rooms')->ignore($room)],
            'floor' => 'required|integer',
            'status' => ['required', Rule::in(Room::STATUSES)],
            'room_type_id' => 'required|exists:room_types,id',
        ];
    }

    // поле room_type_id — зв'язок, тому select зі списком типів
    private function fields(): array
    {
        return [
            'number' => ['label' => 'Номер кімнати', 'type' => 'text'],
            'floor' => ['label' => 'Поверх', 'type' => 'number'],
            'status' => ['label' => 'Статус', 'type' => 'select', 'options' => array_combine(Room::STATUSES, Room::STATUSES)],
            'room_type_id' => ['label' => 'Тип номера', 'type' => 'select', 'options' => RoomType::pluck('name', 'id')->all()],
        ];
    }

    // Read: список
    public function index(Request $request)
    {
        return $this->listing($request, Room::class, ['roomType'], self::VIEW);
    }

    // Create: форма
    public function create()
    {
        return view('crud.form', self::VIEW + ['fields' => $this->fields(), 'item' => null]);
    }

    // Create: збереження
    public function store(Request $request)
    {
        Room::create($request->validate($this->rules()));

        return redirect()->route('rooms.index');
    }

    // Read: один запис
    public function show(Room $room)
    {
        return view('crud.show', self::VIEW + ['item' => $room]);
    }

    // Update: форма
    public function edit(Room $room)
    {
        return view('crud.form', self::VIEW + ['fields' => $this->fields(), 'item' => $room]);
    }

    // Update: збереження
    public function update(Request $request, Room $room)
    {
        $room->update($request->validate($this->rules($room)));

        return redirect()->route('rooms.index');
    }

    // Delete
    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()->route('rooms.index');
    }
}
