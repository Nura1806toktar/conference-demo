@extends('layouts.dashboard')

@section('content')

    <div class="d-flex justify-content-between mb-3">
        <h2>Қатысушылар тізімі</h2>
        <a href="{{ route('participants.pdf') }}" class="btn btn-danger">PDF жүктеу</a>

        <a href="{{ route('participants.create') }}" class="btn btn-primary">+ Қосу</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>#</th>
            <th>Аты-жөні</th>
            <th>Қала</th>
            <th>Email</th>
            <th width="140">Әрекет</th>
        </tr>
        </thead>

        <tbody>
        @foreach($participants as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->surname }} {{ $p->name }}</td>
                <td>{{ $p->city->name }}</td>
                <td>{{ $p->email }}</td>
                <td>
                    <a href="{{ route('participants.edit', $p->id) }}" class="btn btn-sm btn-warning">Өзгерту</a>

                    <form action="{{ route('participants.destroy', $p->id) }}"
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

    {{ $participants->links() }}

@endsection
