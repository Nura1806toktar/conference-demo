@extends('layouts.dashboard')

@section('content')

    <h2>Төлемді өзгерту</h2>

    <form action="{{ route('payments.update', $payment->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Қатысушы</label>
            <select name="participant_id" class="form-control">
                @foreach($participants as $p)
                    <option value="{{ $p->id }}" @if($p->id == $payment->participant_id) selected @endif>
                        {{ $p->surname }} {{ $p->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Сома</label>
            <input name="amount" value="{{ $payment->amount }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Төлем күні</label>
            <input type="date" name="payment_date" value="{{ $payment->payment_date }}" class="form-control" required>
        </div>

        <button class="btn btn-primary">Жаңарту</button>

    </form>

@endsection
