<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    private const VIEW = [
        'title' => 'Клієнти',
        'route' => 'clients',
        'columns' => ['id' => 'Id', 'first_name' => 'Ім\'я', 'last_name' => 'Прізвище', 'email' => 'Email', 'phone' => 'Телефон'],
    ];

    private function rules(?Client $client = null): array
    {
        return [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:180', Rule::unique('clients')->ignore($client)],
            'phone' => 'nullable|string|max:20',
        ];
    }

    private function fields(): array
    {
        return [
            'first_name' => ['label' => 'Ім\'я', 'type' => 'text'],
            'last_name' => ['label' => 'Прізвище', 'type' => 'text'],
            'email' => ['label' => 'Email', 'type' => 'email'],
            'phone' => ['label' => 'Телефон', 'type' => 'tel'],
        ];
    }

    // Read: список
    public function index(Request $request)
    {
        return $this->listing($request, Client::class, [], self::VIEW);
    }

    // Create: форма
    public function create()
    {
        return view('crud.form', self::VIEW + ['fields' => $this->fields(), 'item' => null]);
    }

    // Create: збереження
    public function store(Request $request)
    {
        Client::create($request->validate($this->rules()));

        return redirect()->route('clients.index');
    }

    // Read: один запис
    public function show(Client $client)
    {
        return view('crud.show', self::VIEW + ['item' => $client]);
    }

    // Update: форма
    public function edit(Client $client)
    {
        return view('crud.form', self::VIEW + ['fields' => $this->fields(), 'item' => $client]);
    }

    // Update: збереження
    public function update(Request $request, Client $client)
    {
        $client->update($request->validate($this->rules($client)));

        return redirect()->route('clients.index');
    }

    // Delete
    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index');
    }
}
