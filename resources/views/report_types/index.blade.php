@extends('layouts.dashboard')

@section('content')

    <div class="d-flex justify-content-between mb-3">
        <h2>Қатысу түрлері</h2>
        <a href="{{ route('report-types.create') }}" class="btn btn-primary">+ Қосу</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>#</th>
            <th>Қатысу түрі</th>
            <th width="150">Әрекеттер</th>
        </tr>
        </thead>

        <tbody>
        @foreach($types as $t)
            <tr>
                <td>{{ $t->id }}</td>
                <td>{{ $t->type }}</td>
                <td>
                    <a href="{{ route('report-types.edit', $t->id) }}" class="btn btn-sm btn-warning">Өзгерту</a>

                    <form action="{{ route('report-types.destroy', $t->id) }}" method="POST" style="display:inline-block;">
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

    {{ $types->links() }}

@endsection
