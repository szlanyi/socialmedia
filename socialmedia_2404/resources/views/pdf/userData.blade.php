<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="pdf.css">
    <title>Stackoverflowed</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <h2 class="fw-bold">{{ ucfirst($user->name) }}'s Data</h2>
            </div>
        </div>


        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Birthdate</th>
                        <th>Biography</th>
                        <th>Member Since</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->birthdate }}</td>
                        <td>{{ $user->biography }}</td>
                        <td>{{ $user->created_at->diffForHumans() }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div>
            <h3 class="mb-4">Recent Posts</h3>
            <div class="row" style="gap: 1.5rem;">
                @foreach ($posts as $post)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 hover-shadow">
                            <div class="card-body">
                                <h5 class="card-title">{{ $post->user->name }}</h5>
                                <p class="card-text">{{ $post->text }}</p>
                            </div>
                            <div class="card-footer">
                                {{ $post->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="text-center text-muted border-top pt-4">
            <p class="mb-1">Thank you</p>
            <p class="mb-0">&copy; {{ now()->year }} Stackoverflowed</p>
        </div>
    </div>
</body>

</html>

</html>