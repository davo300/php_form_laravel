<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <title>PHP Form in Laravel</title>
</head>
<body>

<h1>PHP Form in Laravel</h1>

@if(session('success'))
    <div class="success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ url('/form') }}">
    @csrf
    <label>Name:</label>
    <input type="text" name="name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <button type="submit">Submit</button>
</form>

@if($users->count() > 0)
    <h2>Users List</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif

</body>
</html>
