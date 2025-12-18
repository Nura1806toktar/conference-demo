@extends('layouts.dashboard')

@section('content')

    <h2>Баяндаманы өзгерту</h2>

    <form action="{{ route('reports.update', $report->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Қатысушы</label>
            <select name="participant_id" class="form-control" required>
                @foreach($participants as $p)
                    <option value="{{ $p->id }}" @if($p->id == $report->participant_id) selected @endif>
                        {{ $p->surname }} {{ $p->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Баяндама атауы</label>
            <input type="text" name="title" class="form-control"
                   value="{{ $report->title }}" required>
        </div>

        <div class="mb-3">
            <label>Секция</label>
            <select name="section_id" class="form-control" required>
                @foreach($sections as $s)
                    <option value="{{ $s->id }}" @if($s->id == $report->section_id) selected @endif>
                        {{ $s->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Қатысу түрі</label>
            <select name="report_type_id" class="form-control" required>
                @foreach($types as $t)
                    <option value="{{ $t->id }}" @if($t->id == $report->report_type_id) selected @endif>
                        {{ $t->type }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="need_hotel" class="form-check-input"
                   id="hotelCheck" @if($report->need_hotel) checked @endif>
            <label for="hotelCheck" class="form-check-label">Қонақүй қажет</label>
        </div>

        <button class="btn btn-primary">Жаңарту</button>
    </form>

@endsection
