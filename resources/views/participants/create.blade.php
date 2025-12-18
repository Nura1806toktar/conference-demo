@extends('layouts.dashboard')

@section('content')
    <h2>Қатысушы қосу</h2>

    <form action="{{ route('participants.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Тегі</label>
                <input type="text" name="surname" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label>Аты</label>
                <input type="text" name="name" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
                <label>Қала</label>
                <select name="city_id" class="form-control">
                    @foreach($cities as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <button class="btn btn-success">Сақтау</button>
    </form>
@endsection
