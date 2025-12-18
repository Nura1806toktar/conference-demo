@extends('layouts.dashboard')

@section('content')

    <h2>Жаңа қонақ үй қосу</h2>

    <form action="{{ route('hotels.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Атауы</label>
            <input name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Қала</label>
            <input name="city" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Мекен-жай</label>
            <input name="address" class="form-control">
        </div>

        <button class="btn btn-success">Сақтау</button>
    </form>

@endsection
