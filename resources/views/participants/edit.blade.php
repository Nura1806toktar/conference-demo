@extends('layouts.dashboard')

@section('content')
    <h2>Қатысушыны өзгерту</h2>

    <form action="{{ route('participants.update', $participant->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Тегі</label>
                <input type="text" name="surname" class="form-control"
                       value="{{ $participant->surname }}">
            </div>

            <div class="col-md-4 mb-3">
                <label>Аты</label>
                <input type="text" name="name" class="form-control"
                       value="{{ $participant->name }}">
            </div>

            <div class="col-md-4 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ $participant->email }}">
            </div>

            <div class="col-md-4 mb-3">
                <label>Қала</label>
                <select name="city_id" class="form-control">
                    @foreach($cities as $c)
                        <option value="{{ $c->id }}"
                                @if($participant->city_id == $c->id) selected @endif>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <button class="btn btn-primary">Жаңарту</button>
    </form>
@endsection
