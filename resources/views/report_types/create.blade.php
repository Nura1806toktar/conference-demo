@extends('layouts.dashboard')

@section('content')

    <h2>Жаңа қатысу түрін қосу</h2>

    <form action="{{ route('report-types.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Қатысу түрі</label>
            <input name="type" class="form-control" required>
        </div>

        <button class="btn btn-success">Сақтау</button>
    </form>

@endsection
