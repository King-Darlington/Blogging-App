<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5MlZFAFAw/h+hYjMiC/OW/JmZQ5stwEULTy/TSSz/ScpAePw==" 
    crossorigin="anonymous" 
    referrerpolicy="no-referrer" />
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
  
    @auth
    <button id="create-post"><a href="/create-post">Create New Post</a></button>
    @endauth

    <div style="border: 3px solid black ">
    <div class="filter">
    <a href="/?all_posts=true">All Posts</a> 
        @auth
            | <a href="/?user_id={{ auth()->id() }}">My Posts</a>
        @endauth
    </div>
    @if(request()->has('post_id'))
    <a href="/" style="\ margin-top: 10px;"><i class="fa-slab fa-regular fa-arrow-left" style="color: #1c0988;">Back</i></a>
        @php
            $post = App\Models\Post::find(request()->input('post_id'));
        @endphp
        <div id="post">
            <h3>{{ $post['title'] }}  | <i style="font-size: 14px;">by</i> {{ $post->user->name }}</h3>
            <p class="body">{{ $post['body'] }}</p>
            @if($post->image)
                <img src="{{ asset('images/'.$post->image) }}" alt="Post Image">
            @endif
            @if($post->conclusion)
                <p>Conclusion: {{ $post->conclusion }}</p>
            @endif
            <p style="float: right; margin-top: 35px; color: rgb(9, 20, 90);">
                @if($post->updated_at->diffInDays(now()) <= 2)
                    {{ $post->updated_at->diffForHumans()}}
                @else
                    {{ $post->updated_at->format('M d, Y h:i A') }}
                @endif
            </p>
            @auth
                <div id="update" style=" display: flex; justify-content: center; gap: 50px;">
                    <p><a href="/edit-post/{{$post->id}}">Edit</a></p>
                    <form action="/delete-post/{{$post->id}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button>Delete</button>
                    </form>
                </div>
            @endauth
        </div>
    @else
        @foreach($posts as $post)
        <div id="posts">
            <h3><a href="/?post_id={{$post->id}}">{{$post['title']}}  | <i style="font-size: 14px;">by</i> {{$post->user->name}}</a></h3>
            <div id="post">
                <p class="body">{{ Str::words($post['body'], 20, '...') }}</p>
            </div>
            <p style="float: right; margin-top: 2px; color: rgb(9, 20, 90); font-size: 13px;">
                @if($post->updated_at->diffInDays(now()) <= 2)
                    {{ $post->updated_at->diffForHumans() }}
                @else
                    {{ $post->updated_at->format('M d, Y h:i A') }}
                @endif
            </p>
            @auth
                <div id="update">
                    <p><a href="/edit-post/{{$post->id}}">Edit</a></p>
                    <form action="/delete-post/{{$post->id}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button>Delete</button>
                    </form>
                </div>
            @endauth
        </div>
        @endforeach
    @endif
</div>

    <script>
        function showLoginForm() {
            document.getElementById('register-form').style.display = 'none';
            document.getElementById('login-form').style.display = 'block';
        }

        function showRegisterForm() {
            document.getElementById('register-form').style.display = 'block';
            document.getElementById('login-form').style.display = 'none';
        }
    </script>

<footer>&copy Ngamfon Darlington - 2025</footer>
    
</body>
</html>