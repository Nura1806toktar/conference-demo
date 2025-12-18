@extends('layouts.dashboard')

@section('content')

    <h2>Қонақ үйді өзгерту</h2>

    <form action="{{ route('hotels.update', $hotel->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Атауы</label>
            <input name="name" class="form-control" value="{{ $hotel->name }}" required>
        </div>

        <div class="mb-3">
            <label>Қала</label>
            <input name="city" class="form-control" value="{{ $hotel->city }}" required>
        </div>

        <div class="mb-3">
            <label>Мекен-жай</label>
            <input name="address" class="form-control" value="{{ $hotel->address }}">
        </div>

        <button class="btn btn-primary">Жаңарту</button>
    </form>

@endsection
