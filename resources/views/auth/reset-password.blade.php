<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset password</title>

    <link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-6">

                <div class="card shadow border-0">
                    <div class="card-body p-4">

                        <h3 class="text-center mb-4">Reset password</h3>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf

                            <input type="hidden" name="token" value="{{ request()->route('token') }}">

                            <input type="email" name="email" value="{{ old('email', request()->query('email')) }}"
                                class="form-control mt-3" autofocus required>

                            <input type="password" name="password" class="form-control mt-3" placeholder="New Password" required>

                            <input type="password" name="password_confirmation" class="form-control mt-3" placeholder="Confirm Password" required>

                            <button type="submit" class="btn btn-primary mt-3">
                                Reset Password
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>
