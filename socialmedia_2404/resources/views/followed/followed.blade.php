@extends('layout.layout')
@section('content')
    <div class="container mt-5">
        <div class="row">
                        

            @if ($followed->isEmpty())
                <div class="col-12 text-center">
                    <div class="alert alert-warning d-flex align-items-center justify-content-center">
                        <i class="bi bi-person-x-fill me-2" style="font-size: 1.5rem;"></i>
                        <span>You don't follow anybody yet.</span>
                    </div>
                </div>
            @else
                @foreach ($followed as $user)
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm d-flex flex-column align-items-center">
                            @if ($user->profilePic)
                                <img src="{{ asset('storage/images/profiles/' . $user->profilePic) }}" class="card-img-top"
                                    alt="{{ $user->name }}" style="height: 200px; width: 200px; object-fit: cover; border-radius: 50%;">
                            @else
                                <img src="{{ asset('storage/images/profiles/default.jpg') }}" class="card-img-top"
                                    alt="{{ $user->name }}" style="height: 200px; width: 200px; object-fit: fill; border-radius: 50%;">
                            @endif

                            <div class="card-body text-center">
                                <h5 class="card-title">
                                    <a href="{{ route('users.show', $user) }}"
                                        class="card-title fw-semibold mb-0">{{ $user->name }}</a>
                                </h5>

                            <p class="card-text" style="min-height: 30px;">{{ $user->biography }}</p>
                                <p class="card-text">{{ $user->biography }}</p>

                                <form action="{{ route('follow', $user) }}" method="POST">
                                    @csrf
                                    @if (Auth::user()->following()->where('followed_id', $user->id)->exists())
                                        <button type="submit" class="btn btn-outline-danger w-100">
                                            <i class="bi bi-person-dash"></i> Unfollow
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-outline-success w-100">
                                            <i class="bi bi-person-add"></i> Follow
                                        </button>
                                    @endif
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection