@extends('layouts.dashboard')

@section('content')

    <div class="d-flex justify-content-between mb-3">
        <h2>Төлемдер</h2>
        <a href="{{ route('payments.create') }}" class="btn btn-primary">+ Қосу</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>#</th>
            <th>Қатысушы</th>
            <th>Сома</th>
            <th>Төлем күні</th>
            <th width="140">Әрекет</th>
        </tr>
        </thead>

        <tbody>
        @foreach($payments as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->participant->surname }} {{ $p->participant->name }}</td>
                <td>{{ $p->amount }}</td>
                <td>{{ $p->payment_date }}</td>
                <td>
                    <a href="{{ route('payments.edit', $p->id) }}" class="btn btn-sm btn-warning">Өзгерту</a>

                    <form action="{{ route('payments.destroy', $p->id) }}" method="POST" style="display:inline-block;">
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

    {{ $payments->links() }}

@endsection
