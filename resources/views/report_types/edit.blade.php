@extends('layouts.dashboard')

@section('content')

    <h2>Қатысу түрін өзгерту</h2>

    <form action="{{ route('report-types.update', $type->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Қатысу түрі</label>
            <input name="type" class="form-control" value="{{ $type->type }}" required>
        </div>

        <button class="btn btn-primary">Жаңарту</button>
    </form>

@endsection
