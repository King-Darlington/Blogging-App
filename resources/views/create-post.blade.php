<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/editPost.css') }}">
    <title>Create Blog</title>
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
                <button onclick="showLoginForm()">Log In</button>
            @else
                <form action="/logout" method="POST">
                    @csrf
                    <button>Log out</button>
                </form>
            @endguest
        </p>
    </header>
    <div style="border: 3px solid black" class="edit-post-container">
        <h2>Create a new post</h2>

        <form action="/create-post" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" name="title" placeholder="Title">
            <textarea name="body" placeholder="Body"></textarea>
            <textarea name="conclusion" placeholder="Conclusion"></textarea>
            <input type="file" name="image" id="image" onchange="previewImage(event)">
            <img id="image-preview" src="" alt="Image Preview" style="max-width: 200px; display: none;">
            <button>Create Post</button>
        </form>

        <script>
            function previewImage(event) {
                var reader = new FileReader();
                reader.onload = function(){
                    var output = document.getElementById('image-preview');
                    output.src = reader.result;
                    output.style.display = 'block';
                }
                reader.readAsDataURL(event.target.files[0]);
            }
        </script>
    </div>
    <footer>&copy Ngamfon Darlington - 2025</footer>
</body>
</html>