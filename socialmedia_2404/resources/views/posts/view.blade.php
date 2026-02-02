@extends('layout.layout')

@section('content')
    @auth
        <div class="container mt-4">
            <div class="card shadow border-0 mx-auto" style="max-width: 600px;">
                <div class="card-body">
                    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="text" class="form-control" placeholder="What's on your mind?"
                                value="{{ old('text') }}">
                            @error('text')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-plus"></i>
                            </button>
                            <label for="image-input" class="btn btn-outline-secondary mb-0">
                                <i class="bi bi-image"></i>
                            </label>
                            <input type="file" name="image" id="image-input" class="d-none">
                            @error('image')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </form>
                </div>
                @if (session('nouser'))
                    <div class="alert alert-warning alert-dismissible fade show shadow-sm rounded-3 mx-2" role="alert"
                        style="border: 1px solid #ffc107;">
                        <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 1.5rem; color: #ffc107;"></i>
                        <strong>Oops!</strong> {{ session('nouser') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
        </div>
    @endauth



    <div class="container mt-5">
        @foreach ($posts as $post)
            <div class="card shadow border-0 mx-auto mb-4" style="max-width: 600px;">
                <div class="card-body p-3 position-relative">
                    @if (Auth::check())
                        @if (Auth::id() == $post->user_id || Auth::user()->role == 'admin')
                            <div class="dropdown position-absolute top-0 end-0 p-2">
                                <a href="#" class="d-flex align-items-center text-dark text-decoration-none" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="bi bi-three-dots"></i>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end text-small shadow">

                                    <li><a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-outline dropdown-item ms-2">
                                            <i class="bi bi-pencil-square"> Edit</i></a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <form action="{{ route('posts.destroy', $post) }}" method="post" class="dropdown-item">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline">
                                                <i class="bi bi-trash3"> Delete</i>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>



                        @endif
                    @endif
                    <div class="d-flex align-items-center mb-3">
                        @if ($post->user->profilePic)
                            <img src="{{ asset('storage/images/profiles/' . $post->user->profilePic) }}"
                                alt="{{ $post->user->name }}" class="rounded-circle"
                                style="width: 40px; height: 40px; object-fit: cover;">
                        @else
                            <img src="{{ asset('storage/images/profiles/default.jpg') }}" alt="{{ $post->user->name }}"
                                class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                        @endif


                        <div class="ms-3 d-flex align-items-center">
                            <a href="{{ route('users.show', $post->user) }}"
                                class="card-title fw-semibold mb-0 text-capitalize">{{ $post->user->name }}</a>
                            <span class="text-muted ms-2"> Posted {{ $post->created_at->diffForHumans() }}</span>
                        </div>

                    </div>
                    @if ($post->image)
                        <div class="mb-3 w-100 d-flex justify-content-center">
                            <img src="{{ asset('storage/images/posts/' . $post->image) }}"
                                class="rounded-3 shadow-sm object-fit-contain" style="height: 400px; width: 400px;">
                        </div>
                    @endif


                    @if ($isEdit == true && $post->id == $id)
                        <form action="{{ route('posts.update', $post) }}" method="post">
                            @csrf
                            @method('PUT')
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="newtext" value="{{ $post->text }}"
                                    aria-describedby="button-addon2">
                                <button class="btn btn-outline-secondary" type="submit" id="button-addon2"><i
                                        class="bi bi-pencil"></i></button>
                            </div>
                        </form>
                    @else
                        <div class="d-flex align-items-start">
                            <p class="card-text mb-4 text-muted" style="flex-shrink: 1; width:80%;">
                                {{ $post->text }}
                            </p>
                            <button class="btn btn-outline btn-sm d-flex align-items-center" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseWidthExample{{ $post->id }}" aria-expanded="false"
                                aria-controls="collapseWidthExample{{ $post->id }}">
                                <i class="bi bi-chat-dots me-2"></i> {{ $post->comments->count() }} Comments
                            </button>
                        </div>

                        <div class="collapse collapse-vertical" id="collapseWidthExample{{ $post->id }}">
                            @foreach ($post->comments as $comment)
                                <div class="card shadow-sm mb-3 rounded-3">
                                    <div class="d-flex align-items-start p-3">
                                        <div class="me-3">
                                            @if ($comment->user->profilePic)
                                                <img src="{{ asset('storage/images/profiles/' . $comment->user->profilePic) }}"
                                                    alt="{{ $comment->user->name }}" class="rounded-circle"
                                                    style="width: 40px; height: 40px; object-fit: cover;">
                                            @else
                                                <img src="{{ asset('storage/images/profiles/default.jpg') }}"
                                                    alt="{{ $comment->user->name }}" class="rounded-circle"
                                                    style="width: 40px; height: 40px; object-fit: cover;">
                                            @endif
                                        </div>

                                        <div class="w-100">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <a href="{{ route('users.show', $comment->user) }}"
                                                    class="fw-semibold text-dark text-decoration-none text-capitalize">{{ $comment->user->name }}</a>
                                                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center my-1">
                                                <p class="text-muted ">{{ $comment->content }}</p>

                                                @if (Auth::id() == $comment->user_id || Auth::user()->role == 'admin')
                                                    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST"
                                                        class="p-0 m-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline rounded-circle"
                                                            data-bs-toggle="tooltip" title="Delete Comment">
                                                            <i class="bi bi-trash3"></i>
                                                        </button>
                                                    </form>
                                                @endif

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <hr>
                    <div class="d-flex align-items-center justify-content-between">
                        <form action="{{ route('like', $post) }}" method="post" class="d-flex align-items-center me-3">
                            @csrf
                            @if ($post->like->contains('user_id', Auth::id()))
                                <button type="submit" class="btn btn-sm btn-outline">
                                    <i class="bi bi-hand-thumbs-up-fill fs-3" style="color:red;"></i>
                                </button>
                            @else
                                <button type="submit" class="btn btn-sm btn-outline">
                                    <i class="bi bi-hand-thumbs-up fs-3"></i>
                                </button>
                            @endif
                            <p class="ms-2 mb-0" style="font-size: 1rem;">{{ count($post->like) }}</p>
                        </form>

                        <button class="btn btn-outline btn d-flex align-items-center" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseComment{{ $post->id }}" aria-expanded="false"
                            aria-controls="collapseComment{{ $post->id }}">
                            <i class="bi bi-chat"> Comment</i>
                            </p>

                    </div>
                    <hr>



                    <div class="collapse collapse-vertical" id="collapseComment{{ $post->id }}">
                        <form action="{{ route('comments.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="post_id" value="{{ $post->id }}">
                            <textarea name="content" placeholder="Write a comment..." class="form-control mt-2"
                                rows="3"></textarea>
                            <button type="submit" class="btn btn-primary mt-2 w-100">Post Comment</button>
                        </form>
                    </div>

                </div>
            </div>

        @endforeach
    </div>
@endsection