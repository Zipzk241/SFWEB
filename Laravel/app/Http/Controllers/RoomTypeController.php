<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    private const VIEW = [
        'title' => 'Типи номерів',
        'route' => 'room-types',
        'columns' => ['id' => 'Id', 'name' => 'Назва', 'price_per_night' => 'Ціна за ніч', 'capacity' => 'Місткість', 'description' => 'Опис'],
    ];

    private const RULES = [
        'name' => 'required|string|max:100',
        'description' => 'nullable|string',
        'price_per_night' => 'required|numeric|min:0',
        'capacity' => 'required|integer|min:1',
    ];

    private function fields(): array
    {
        return [
            'name' => ['label' => 'Назва', 'type' => 'text'],
            'description' => ['label' => 'Опис', 'type' => 'textarea'],
            'price_per_night' => ['label' => 'Ціна за ніч', 'type' => 'number', 'step' => '0.01'],
            'capacity' => ['label' => 'Місткість (осіб)', 'type' => 'number'],
        ];
    }

    // Read: список
    public function index(Request $request)
    {
        return $this->listing($request, RoomType::class, [], self::VIEW);
    }

    // Create: форма
    public function create()
    {
        return view('crud.form', self::VIEW + ['fields' => $this->fields(), 'item' => null]);
    }

    // Create: збереження
    public function store(Request $request)
    {
        RoomType::create($request->validate(self::RULES));

        return redirect()->route('room-types.index');
    }

    // Read: один запис
    public function show(RoomType $roomType)
    {
        return view('crud.show', self::VIEW + ['item' => $roomType]);
    }

    // Update: форма
    public function edit(RoomType $roomType)
    {
        return view('crud.form', self::VIEW + ['fields' => $this->fields(), 'item' => $roomType]);
    }

    // Update: збереження
    public function update(Request $request, RoomType $roomType)
    {
        $roomType->update($request->validate(self::RULES));

        return redirect()->route('room-types.index');
    }

    // Delete
    public function destroy(RoomType $roomType)
    {
        $roomType->delete();

        return redirect()->route('room-types.index');
    }
}
