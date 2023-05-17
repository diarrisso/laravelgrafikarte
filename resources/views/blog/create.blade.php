

    @extends('base')

    @section('title', 'CreatePost')

    @section('content')

    <h1>Blog Formulaire</h1>

    <style>

        ht {
            display: none;
        }
    </style>

        @include('blog.form')

    @endsection
