@extends('layouts.dashboard')

@section('content')

    <div class="d-flex justify-content-between mb-3">
        <h2>Қалалар тізімі</h2>
        <a href="{{ route('cities.create') }}" class="btn btn-primary">+ Қосу</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>#</th>
            <th>Қала атауы</th>
            <th width="140">Әрекет</th>
        </tr>
        </thead>

        <tbody>
        @foreach($cities as $city)
            <tr>
                <td>{{ $city->id }}</td>
                <td>{{ $city->name }}</td>
                <td>
                    <a href="{{ route('cities.edit', $city->id) }}" class="btn btn-sm btn-warning">Өзгерту</a>

                    <form action="{{ route('cities.destroy', $city->id) }}" method="POST" style="display:inline-block;">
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

    {{ $cities->links() }}

@endsection
