<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users</title>
    {{-- @vite(['/resources/css/app.css','resources/js/app.js']) --}}
    <link rel="stylesheet" href="{{ asset('./bootstrap/dist/css/bootstrap.min.css') }}">
</head>
<body>

@foreach ($users as $user )
    {{  $user->id .' '. $user->name  }}  <br>
@endforeach

{{-- {{ $users->links('pagination::bootstrap-5') }} --}}
    
</body>
</html>