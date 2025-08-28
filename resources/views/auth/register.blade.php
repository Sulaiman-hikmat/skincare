<<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <title>Register</title>
</head>

<body>
    <div class="all">
        <div class="box form-box">

            <header>Sign Up</header>
            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="field input">
                    <label for="Name">Name</label>
                    <input type="text" name="name" id="name" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="Email">Email</label>
                    <input type="email" name="email" id="email" autocomplete="off" required>
                </div>

                <div class="field input">
                    <label for="Password">Password</label>
                    <input type="password" name="password" id="password" autocomplete="off" required>
                </div>
                <div class="field input">
                    <label for="Confirm Password">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="off" required>
                </div>
                <div class="field">
                    <input type="submit" value="Register" class="button " name="submit" required>
                </div>
                <div class="links">
                    Already have an account? <a href="{{ route('login') }}">Sign in</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
