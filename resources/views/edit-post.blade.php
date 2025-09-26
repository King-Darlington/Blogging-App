<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Posts</title>
    <link rel="stylesheet" href="{{ asset('css/editPost.css') }}">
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
    <div class="edit-post-container">
    <h1>Edit Post</h1>
    <form action="/edit-post/{{$post->id}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="text" name="title" value="{{$post->title}}">
        <textarea name="body" id="">{{$post->body}}</textarea>
        <input type="file" name="image">
        @if($post->image)
            <img src="{{ asset('images/'.$post->image) }}" alt="Post Image">
        @endif
        @if($post->conclusion)
            <textarea name="body" id="">{{$post->conclusion}}</textarea>
        @endif
        <button>Update Post</button>
    </form>
    
</div>
<footer>&copy Ngamfon Darlington - 2025</footer>
</body>
</html>