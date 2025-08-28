<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('style.css') }}">

    <title>Login</title>
</head>

<body>
    <div class="all">
        <div class="box form-box">
            <header>Login</header>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="field input">
                    <label for="Email">Email</label>
                    <input type="text" name="email" id="email" required>
                </div>
                <div class="field input">
                    <label for="Password">Password</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <div class="field">
                    <input type="submit" value="Login" class="button" name="submit" required>
                </div>
                <div class="links">
                    Don't have account? <a href="{{ route('register') }}">Sign Up Now</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
