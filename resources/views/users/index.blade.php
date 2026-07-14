@extends('layouts.main')


@section('title','Users')

@section('main-heading', 'Users')

@section('content')

@if(empty($users))
 <h1 class="alert alert-danger">No Users Found!</h1>
@else

@if(Session::has('success'))
<p class="alert alert-success mt-2">{{ Session::get('success') }}</p>
@endif
{{ $count }}
<a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">Create New User</a>
<form action="" method="GET">
    <input type="text" name="search" class="form-control" placeholder="Search By Name Or Email" value="{{ request('search') }}">
    <input type="submit" class="btn btn-info">
</form>

<table class="table table-bordered text-center">
    <thead>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Created At</th>
        <th>Updated At</th>
        <th>Proccess</th>
    </thead>

    <tbody>
        @foreach($users as $user)

        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->created_at }}</td>
            <td>{{ $user->updated_at}}</td>

            <td>
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary btn-sm">Edit</a>

                <form action="{{ route('users.destroy', $user->id) }}" method="post" class="d-inline-block">
                    @method('delete')
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>

        </tr>
        @endforeach
    </tbody>
</table>

{{ $users->links() }}
@endif


@endsection