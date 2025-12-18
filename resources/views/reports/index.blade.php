@extends('layouts.dashboard')

@section('content')

    <div class="d-flex justify-content-between mb-3">
        <h2>Баяндамалар</h2>
        <a href="{{ route('reports.create') }}" class="btn btn-primary">+ Қосу</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>#</th>
            <th>Тақырып</th>
            <th>Қатысушы</th>
            <th>Секция</th>
            <th>Қатысу түрі</th>
            <th>Қонақүй</th>
            <th width="150">Әрекет</th>
        </tr>
        </thead>

        <tbody>
        @foreach($reports as $r)
            <tr>
                <td>{{ $r->id }}</td>
                <td>{{ $r->title }}</td>
                <td>{{ $r->participant->surname }} {{ $r->participant->name }}</td>
                <td>{{ $r->section->name }}</td>
                <td>{{ $r->type->type }}</td>
                <td>
                    @if($r->need_hotel)
                        <span class="badge bg-success">Қажет</span>
                    @else
                        <span class="badge bg-secondary">Қажет емес</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('reports.edit', $r->id) }}" class="btn btn-sm btn-warning">Өзгерту</a>

                    <form action="{{ route('reports.destroy', $r->id) }}" method="POST" style="display:inline-block;">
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

    {{ $reports->links() }}

@endsection
