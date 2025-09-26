<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <title>Blogging</title>
</head>
<body>
    <header>
        <p id="welcome">
            @guest
                Welcome Guest
            @else
                @if(auth()->user()->created_at->diffInDays(now()) <= 2)
                    Welcome {{ auth()->user()->name }}
                @else
                    Welcome back {{ auth()->user()->name }}
                @endif
            @endguest
        </p>
        <h1>SIMPLE BLOGGING</h1>
        <p id="login">
            @guest
                <button><a href="/connect">Connect</a></button>
            @else
                <form action="/logout" method="POST">
                    @csrf
                    <button>Log out</button>
                </form>
            @endguest
        </p>
    </header>

    <div id="login-form" style="border: 3px solid black; padding: 10px; display: none;">
        <h2>Login</h2>
        <form action="/login" method="POST">
            @csrf
            <input type="text" name="loginname" placeholder="Name">
            <input type="text" name="loginpassword" placeholder="Password">
            <button>Log in</button>
        </form>
        <p style="margin-top: 20px; font-size: 14px;">Don't have an account? <a href="#" style="font-size: 16px;" onclick="showRegisterForm()">Create account</a></p>
    </div>

    <div id="register-form" style="border: 3px solid black; padding: 10px; margin-bottom: 10px; display: block;">
        <h2>Register</h2>
        <form action="/register" method="POST">
            @csrf
            @error('name')
                <div style="color: red;">{{ $message }}</div>
            @enderror
            <input type="text" name="name" placeholder="E.g - John Doe" value="{{ old('name') }}" style="padding: 15px; margin-bottom: 10px;">
            @error('email')
                <div style="color: red;">{{ $message }}</div>
            @enderror
            <input type="text" name="email" placeholder="E.g - example@gmail.com" value="{{ old('email') }}" style="padding: 15px; margin-bottom: 10px;">
            @error('password')
                <div style="color: red;">{{ $message }}</div>
            @enderror
            <input type="password" name="password" placeholder="Password" style="padding: 15px; margin-bottom: 10px; border-radius: 10px; border: solid rgba(0, 0, 0, 0.247) 1px;">
            @error('password_confirmation')
                <div style="color: red;">{{ $message }}</div>
            @enderror
            <input type="password" name="password_confirmation" placeholder="Confirm Password" style="padding: 15px; margin-bottom: 10px; border-radius: 10px; border: solid rgba(0, 0, 0, 0.247) 1px;">
            
            <button style="padding: 15px; width: 80%; margin: 0 auto;">Register</button>
        </form>
        <p style="margin-top: 20px; font-size: 14px;">Already have an account? <a href="#" style="font-size: 16px;" onclick="showLoginForm()">Login</a></p>
    </div>

    <script>
        function showLoginForm() {
            document.getElementById('register-form').style.display = 'none';
            document.getElementById('login-form').style.display = 'block';
            document.getElementById('posts-container').style.display = 'none';
        }

        function showRegisterForm() {
            document.getElementById('register-form').style.display = 'block';
            document.getElementById('login-form').style.display = 'none';
            document.getElementById('posts-container').style.display = 'none';
        }
    </script>
    

<footer>&copy Ngamfon Darlington - 2025</footer>
    
</body>
</html>