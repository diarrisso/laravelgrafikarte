

@extends('base')

@section('title', 'EditPost')

@section('content')

<h1>Update Post</h1>

<style>

    ht {
        display: none;
    }
</style>

    @include('blog.form')

@endsection
