@extends('layout.layout')
@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-4">
                            @if ($user->profilePic)
                                <img src="{{ asset('storage/images/profiles/' .$user->profilePic) }}"
                                    alt="{{ $user->name }}" class="rounded-circle"
                                    style="width: 80px; height: 80px; object-fit: cover;">
                            @else
                                <img src="{{ asset('storage/images/profiles/default.jpg') }}"
                                    alt="{{ $user->name }}" class="rounded-circle"
                                    style="width: 80px; height: 80px; object-fit: cover;">
                            @endif

                            <div class="ms-3">
                                <h4 class="card-title fw-bold mb-1">{{ $user->name }}</h4>
                                <p class="text-muted mb-0">{{ $user->role }}</p>
                            </div>
                            @if (Auth::id() == $user->id)
                                <div class="dropdown position-absolute top-0 end-0 p-3 flex-column">
                                <a href="#" class="d-flex align-items-center text-dark text-decoration-none" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="bi bi-three-dots"></i>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end text-small shadow">
                                    <li><a href="{{ route('users.edit', $user) }}" class="btn btn-outline">
                                    <i class="bi bi-pencil-square">Edit your account</i> </a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                    <form action="{{ route('users.destroy', $user) }}" method="post" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline">
                                            <i class="bi bi-trash3">Delete your account</i>
                                        </button>
                                    </form>
                                    </li>
                                </ul>
                            </div>


                            @else
                                <div class="position-absolute top-0 end-0 p-2 d-flex flex-column">
                                    <form action="{{ route('follow', $user) }}" method="POST">
                                        @csrf
                                        @if (Auth::user()->following()->where('followed_id', $user->id)->exists())
                                            <button type="submit" class="btn btn-outline-danger btn-lg w-100"><i
                                                    class="bi bi-person-dash"> Unfollow</i></button>
                                        @else
                                            <button type="submit" class="btn btn-outline-success btn-lg w-100"><i
                                                    class="bi bi-person-add"> Follow</i></button>
                                        @endif
                                    </form>
                                </div>
                            @endif

                        </div>

                        <div class="mb-4">
                            <h5 class="fw-semibold">Biography</h5>
                            @if ($user->biography)
                                <p>{{ $user->biography }}</p>
                            @else
                                <p>Nothing to see</p>
                            @endif
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-semibold">Birthdate</h5>
                            <p>{{ \Carbon\Carbon::parse($user->birthdate)->format('F j, Y') }}</p>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-semibold">Email Verified At</h5>
                            <p>{{ $user->email_verified_at->diffForHumans() }}</p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="fw-semibold">Created At</h5>
                                <p>{{$user->created_at->format('F j, Y, g:i A') }}</p>
                            </div>
                            <div>
                                <h5 class="fw-semibold">Updated At</h5>
                                <p>{{ $user->updated_at->format('F j, Y, g:i A') }}</p>
                            </div>
                        </div>
                        <hr>
                        @if (Auth::id()==$user->id)
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('pdf') }}" class="btn btn-outline"><i
                                    class="bi bi-file-earmark-arrow-down-fill"> Download
                                    Userdata as PDF</i></a>
                            <a href="{{ route('logout') }}" class="btn btn-outline"><i class="bi bi-box-arrow-left"> Sign out</i></a>
                        </div>
                        @endif
                        
                        @error('admin')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection