@extends('layouts.dashboard')

@section('content')

    <h2>Төлем қосу</h2>

    <form action="{{ route('payments.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Қатысушы</label>
            <select name="participant_id" class="form-control">
                @foreach($participants as $p)
                    <option value="{{ $p->id }}">{{ $p->surname }} {{ $p->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Сома</label>
            <input name="amount" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Төлем күні</label>
            <input type="date" name="payment_date" class="form-control" required>
        </div>

        <button class="btn btn-success">Сақтау</button>

    </form>

@endsection
