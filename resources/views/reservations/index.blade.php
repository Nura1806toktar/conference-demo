@extends('layouts.dashboard')

@section('content')

    <div class="d-flex justify-content-between mb-3">
        <h2>Қонақүй брондаулар</h2>
        <a href="{{ route('reservations.create') }}" class="btn btn-primary">+ Қосу</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>#</th>
            <th>Қатысушы</th>
            <th>Қонақ үй</th>
            <th>Келу күні</th>
            <th>Кету күні</th>
            <th width="150">Әрекет</th>
        </tr>
        </thead>

        <tbody>
        @foreach($reservations as $r)
            <tr>
                <td>{{ $r->id }}</td>
                <td>{{ $r->participant->surname }} {{ $r->participant->name }}</td>
                <td>{{ $r->hotel->name }}</td>
                <td>{{ $r->check_in }}</td>
                <td>{{ $r->check_out }}</td>
                <td>
                    <a href="{{ route('reservations.edit', $r->id) }}" class="btn btn-sm btn-warning">Өзгерту</a>

                    <form action="{{ route('reservations.destroy', $r->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Жоюға сенімдісіз бе?')" class="btn btn-sm btn-danger">
                            Жою
                        </button>
                    </form>

                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $reservations->links() }}

@endsection
