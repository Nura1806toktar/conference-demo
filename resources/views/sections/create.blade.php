@extends('layouts.dashboard')

@section('content')

    <h2>Секция қосу</h2>

    <form action="{{ route('sections.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Секция атауы</label>
            <input name="name" class="form-control" required>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_plenary" class="form-check-input" id="plenaryCheck">
            <label for="plenaryCheck" class="form-check-label">Пленарлық отырыс</label>
        </div>

        <button class="btn btn-success">Сақтау</button>
    </form>

@endsection
