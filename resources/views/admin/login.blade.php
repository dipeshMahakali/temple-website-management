<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 4 CDN -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom right, #fff, #f89f74);
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        .login-box {
            max-width: 400px;
            margin: 60px auto;
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #f15a22;
        }

        .btn-login {
            background-color: #f15a22;
            color: white;
        }

        .btn-login:hover {
            background-color: #d74c1f;
        }

        .text-small {
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="login-box text-center">
            <h5 class="mt-4 mb-4 font-weight-normal">Login to your account</h5>

            <form method="POST" action="{{route('authenticate')}}">
                @csrf
                <div class="form-group text-left">
                    <label for="email" class="text-small">Email or username</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="">
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group text-left">
                    <label for="password" class="text-small">Password</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="">
                </div>

                <button type="submit" class="btn btn-login btn-block mt-4">SIGN IN</button>
            </form>
        </div>
    </div>
    <!-- Optional Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>