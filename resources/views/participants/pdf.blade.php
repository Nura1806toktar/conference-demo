<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background: #eaeaea; }
    </style>
</head>
<body>

<h2>Қатысушылар тізімі</h2>

<table>
    <thead>
    <tr>
        <th>#</th>
        <th>Аты-жөні</th>
        <th>Қала</th>
        <th>Email</th>
    </tr>
    </thead>
    <tbody>
    @foreach($participants as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->surname }} {{ $p->name }}</td>
            <td>{{ $p->city->name }}</td>
            <td>{{ $p->email }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

</body>
</html>
