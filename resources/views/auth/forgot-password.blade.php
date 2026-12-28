<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forget password</title>

    <link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-6">

                <div class="card shadow border-0">
                    <div class="card-body p-3">
                        <h3 class="text-center mb-4">Forget password</h3>
                        @if (session('status'))
                            <p class="text-center text-bold text-success mt-3">{{ session('status') }}</p>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.email') }}" class="text-center">
                            @csrf

                            <label>Email Address</label>

                            <input type="email" name="email" value="{{ old('email') }}" class="form-control mt-3"
                                autofocus required>

                            <button type="submit" class="btn btn-primary mt-3">
                                Send Reset Link
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>
