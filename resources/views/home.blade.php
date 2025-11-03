@extends('layouts.layout2')

@section('title', 'Blog Home')

@push('styles')
<style>
    body {
        font-family: "Poppins", Arial, sans-serif;
        background-color: #f9fafb;
        color: #333;
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 900px;
        margin: 2rem auto;
        padding: 0 1rem;
    }

    h1 {
        text-align: center;
        color: #2563eb;
        margin-bottom: 2rem;
    }

    .post {
        background: white;
        border-radius: 10px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .post:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .post h2 {
        margin-top: 0;
        color: #2563eb;
    }

    .post p {
        color: #555;
        margin-bottom: 1rem;
    }

    .post a {
        display: inline-block;
        color: #2563eb;
        text-decoration: none;
        font-weight: bold;
    }

    .post a:hover {
        text-decoration: underline;
    }
</style>
@endpush

@section('content')
<div class="container">
    <h1>My Blog</h1>
    
    @foreach($posts as $post)
        <div class="post">
            <h2>{{ $post['title'] }}</h2>
            <p>{{ $post['content'] }}</p>
            <a href="{{ url('/post/' . $post['id']) }}">Read More →</a>
        </div>
    @endforeach
</div>
@endsection
