@extends('layouts.dashboard')

@section('content')

    <h2>Жаңа қала қосу</h2>

    <form action="{{ route('cities.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Қала атауы</label>
            <input name="name" class="form-control">
        </div>

        <button class="btn btn-success">Сақтау</button>
    </form>

@endsection
