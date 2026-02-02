<!DOCTYPE html>
<html lang="en">

<head>
    @vite(['resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Email</title>
</head>

<body style="background-color: #f8f9fa;">

    <div class="container my-5 p-4 bg-white shadow-sm rounded">
        <h1 class="text-center text-primary mb-4">Hello, {{ $name }}!</h1>
        <p class="text-center mb-4">Thank you for registering. To verify your email, please click the link below:</p>

        <div class="d-flex justify-content-center">
            <a href="http://127.0.0.1:8000/verification/{{ $token }}" class="btn btn-primary btn-lg">Verify
                Registration</a>
        </div>

        <p class="text-center text-muted mt-4">
            If you did not sign up for this service, please ignore this email.
        </p>
    </div>

    <footer class="footer mt-5 bg-light text-center py-3">
        <p class="mb-0">&copy; 2025 Stackoverflowed. All rights reserved.</p>
    </footer>

</body>

</html>