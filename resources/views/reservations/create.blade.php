@extends('layouts.dashboard')

@section('content')

    <h2>Жаңа брондау қосу</h2>

    <form action="{{ route('reservations.store') }}" method="POST">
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
            <label>Қонақ үй</label>
            <select name="hotel_id" class="form-control">
                @foreach($hotels as $h)
                    <option value="{{ $h->id }}">{{ $h->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Келу күні</label>
            <input type="date" name="check_in" class="form-control">
        </div>

        <div class="mb-3">
            <label>Кету күні</label>
            <input type="date" name="check_out" class="form-control">
        </div>

        <button class="btn btn-success">Сақтау</button>

    </form>

@endsection
