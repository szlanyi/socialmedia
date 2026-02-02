@extends('layout.layout')
@section('content')

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h4 class="mb-0">Users</h4>
                    </div>
                    <div class="card-body p-4">
                        <table class="table table-striped-columns">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Birthdate</th>
                                    <th scope="col">Biography</th>
                                    <th scope="col">Member since</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <th scope="row">{{$user->id}}</th>
                                        <td><a href="{{ route('users.show', $user) }}"
                                                class="fw-semibold mb-0 text-capitalize text-dark">{{ $user->name }}</a></td>
                                        <td>{{ $user->birthdate }}</td>
                                        <td>{{ $user->biography }}</td>
                                        <td>{{ $user->created_at }}</td>

                                        <td>
                                            <div>

                                                <a href="{{ route('users.edit', $user) }}" class="btn btn-outline btn-sm me-2">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                <form action="{{ route('users.destroy', $user) }}" method="post"
                                                    class="d-inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline btn-sm">
                                                        <i class="bi bi-trash3"></i>
                                                    </button>
                                                </form>
                                            </div>

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection