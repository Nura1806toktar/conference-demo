@extends('layouts.dashboard')

@section('content')

    <h2>Брондауды өзгерту</h2>

    <form action="{{ route('reservations.update', $reservation->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Қатысушы</label>
            <select name="participant_id" class="form-control">
                @foreach($participants as $p)
                    <option value="{{ $p->id }}" @if($p->id == $reservation->participant_id) selected @endif>
                        {{ $p->surname }} {{ $p->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Қонақ үй</label>
            <select name="hotel_id" class="form-control">
                @foreach($hotels as $h)
                    <option value="{{ $h->id }}" @if($h->id == $reservation->hotel_id) selected @endif>
                        {{ $h->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Келу күні</label>
            <input type="date" name="check_in" value="{{ $reservation->check_in }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Кету күні</label>
            <input type="date" name="check_out" value="{{ $reservation->check_out }}" class="form-control">
        </div>

        <button class="btn btn-primary">Жаңарту</button>

    </form>

@endsection
