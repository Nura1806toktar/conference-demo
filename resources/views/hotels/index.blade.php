@extends('layouts.dashboard')

@section('content')

    <div class="d-flex justify-content-between mb-3">
        <h2>Қонақ үйлер</h2>
        <a href="{{ route('hotels.create') }}" class="btn btn-primary">+ Қосу</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>#</th>
            <th>Атауы</th>
            <th>Қала</th>
            <th>Мекен-жайы</th>
            <th width="150">Әрекет</th>
        </tr>
        </thead>

        <tbody>
        @foreach($hotels as $hotel)
            <tr>
                <td>{{ $hotel->id }}</td>
                <td>{{ $hotel->name }}</td>
                <td>{{ $hotel->city }}</td>
                <td>{{ $hotel->address }}</td>
                <td>
                    <a href="{{ route('hotels.edit', $hotel->id) }}" class="btn btn-sm btn-warning">Өзгерту</a>

                    <form action="{{ route('hotels.destroy', $hotel->id) }}"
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

    {{ $hotels->links() }}

@endsection
