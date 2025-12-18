@extends('layouts.dashboard')

@section('content')

    <div class="d-flex justify-content-between mb-3">
        <h2>Секциялар тізімі</h2>
        <a href="{{ route('sections.create') }}" class="btn btn-primary">+ Қосу</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>#</th>
            <th>Секция атауы</th>
            <th>Пленарлық па?</th>
            <th width="150">Әрекеттер</th>
        </tr>
        </thead>

        <tbody>
        @foreach($sections as $section)
            <tr>
                <td>{{ $section->id }}</td>
                <td>{{ $section->name }}</td>
                <td>
                    @if($section->is_plenary)
                        <span class="badge bg-success">Иә</span>
                    @else
                        <span class="badge bg-secondary">Жоқ</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('sections.edit', $section->id) }}" class="btn btn-sm btn-warning">Өзгерту</a>

                    <form action="{{ route('sections.destroy', $section->id) }}"
                          method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Жоюға сенімдісіз бе?')"
                                class="btn btn-sm btn-danger">Жою</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $sections->links() }}

@endsection
