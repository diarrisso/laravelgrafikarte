

@extends('base')

@section('title', '$post->title')

@section('content')

<h1> Blog title</h1>


       <article>

           <h2S>{{ $post->title }}</h2S>

           <p>{{ $post->content }}</p>

           <p>{{ $post->slug }}</p>



       </article>



@endsection
