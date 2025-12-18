@extends('layouts.dashboard')

@section('content')

    <h2>Секцияны өзгерту</h2>

    <form action="{{ route('sections.update', $section->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Секция атауы</label>
            <input name="name" class="form-control" required value="{{ $section->name }}">
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_plenary" class="form-check-input"
                   id="plenaryCheck"
                   @if($section->is_plenary) checked @endif>
            <label for="plenaryCheck" class="form-check-label">Пленарлық отырыс</label>
        </div>

        <button class="btn btn-primary">Жаңарту</button>
    </form>

@endsection
