@extends('layouts.dashboard')

@section('content')

    <h2>Қаланы өзгерту</h2>

    <form action="{{ route('cities.update', $city->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Қала атауы</label>
            <input name="name" class="form-control" value="{{ $city->name }}">
        </div>

        <button class="btn btn-primary">Жаңарту</button>
    </form>

@endsection
