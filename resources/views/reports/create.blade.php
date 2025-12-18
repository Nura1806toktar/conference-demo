@extends('layouts.dashboard')

@section('content')

    <h2>Баяндама қосу</h2>

    <form action="{{ route('reports.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Қатысушы</label>
            <select name="participant_id" class="form-control" required>
                @foreach($participants as $p)
                    <option value="{{ $p->id }}">{{ $p->surname }} {{ $p->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Баяндама атауы</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Секция</label>
            <select name="section_id" class="form-control" required>
                @foreach($sections as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Қатысу түрі</label>
            <select name="report_type_id" class="form-control" required>
                @foreach($types as $t)
                    <option value="{{ $t->id }}">{{ $t->type }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="need_hotel" class="form-check-input" id="hotelCheck">
            <label for="hotelCheck" class="form-check-label">Қонақүй қажет</label>
        </div>

        <button class="btn btn-success">Сақтау</button>
    </form>

@endsection
