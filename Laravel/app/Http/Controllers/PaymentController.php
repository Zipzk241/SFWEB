<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    private const VIEW = [
        'title' => 'Оплати',
        'route' => 'payments',
        'columns' => ['id' => 'Id', 'booking' => 'Бронювання', 'amount' => 'Сума', 'method' => 'Спосіб', 'status' => 'Статус', 'paid_at' => 'Дата оплати'],
    ];

    private function rules(): array
    {
        return [
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric|gt:0',
            'method' => ['required', Rule::in(Payment::METHODS)],
            'status' => ['required', Rule::in(Payment::STATUSES)],
            'paid_at' => 'nullable|date',
        ];
    }

    private function fields(): array
    {
        return [
            'booking_id' => ['label' => 'Бронювання', 'type' => 'select', 'options' => Booking::with(['client', 'room.roomType'])->get()->mapWithKeys(fn ($b) => [$b->id => (string) $b])->all()],
            'amount' => ['label' => 'Сума', 'type' => 'number', 'step' => '0.01'],
            'method' => ['label' => 'Спосіб оплати', 'type' => 'select', 'options' => array_combine(Payment::METHODS, Payment::METHODS)],
            'status' => ['label' => 'Статус', 'type' => 'select', 'options' => array_combine(Payment::STATUSES, Payment::STATUSES)],
            'paid_at' => ['label' => 'Дата оплати', 'type' => 'datetime-local'],
        ];
    }

    // Read: список
    public function index(Request $request)
    {
        return $this->listing($request, Payment::class, ['booking.client', 'booking.room.roomType'], self::VIEW);
    }

    // Create: форма
    public function create()
    {
        return view('crud.form', self::VIEW + ['fields' => $this->fields(), 'item' => null]);
    }

    // Create: збереження
    public function store(Request $request)
    {
        Payment::create($request->validate($this->rules()));

        return redirect()->route('payments.index');
    }

    // Read: один запис
    public function show(Payment $payment)
    {
        return view('crud.show', self::VIEW + ['item' => $payment]);
    }

    // Update: форма
    public function edit(Payment $payment)
    {
        return view('crud.form', self::VIEW + ['fields' => $this->fields(), 'item' => $payment]);
    }

    // Update: збереження
    public function update(Request $request, Payment $payment)
    {
        $payment->update($request->validate($this->rules()));

        return redirect()->route('payments.index');
    }

    // Delete
    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index');
    }
}
