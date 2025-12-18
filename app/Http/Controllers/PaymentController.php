<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Participant;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('participant')->paginate(10);
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $participants = Participant::all();
        return view('payments.create', compact('participants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'participant_id' => 'required|exists:participants,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
        ]);

        Payment::create($request->all());

        return redirect()->route('payments.index')
            ->with('success', 'Төлем сәтті қосылды!');
    }

    public function edit(Payment $payment)
    {
        $participants = Participant::all();
        return view('payments.edit', compact('payment', 'participants'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'participant_id' => 'required|exists:participants,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
        ]);

        $payment->update($request->all());

        return redirect()->route('payments.index')
            ->with('success', 'Төлем жаңартылды!');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Төлем жойылды!');
    }
}
