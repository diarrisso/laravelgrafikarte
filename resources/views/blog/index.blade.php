

@extends('base')

@section('title', 'Laravel Training')




@section('content')


       <div class="container">
           <div class="row">
               @foreach( $posts as $post)
               <div class="col-lg-4 mt-3">
                   <div class="card h-100">
                       <div class="card-body">
                           <a href="{{ route('blog.show', ['slug' => $post->slug, 'post' => $post->id]) }}" class="card-link">
                              <h5 class="card-title">  <h2>{{ $post->title }}</h5>
                           </a>
                           <p class="card-text">{{ $post->content }}</p>
                           <p class="card-text">
                               <strong>
                                   @if($post->category)Catégorie:
                               </strong>
                               {{ $post->category->name }}
                               @endif
                           </p>

                           @if($post->image)

                               <img  style="width: 100%; height: 56px; object-fit: cover;" src="{{$post->imageUrl()}}" alt="{{$post->title}}" />
                           @endif
                           <p class="card-text">
                               @if(!$post->tags->isEmpty())
                               <strong>Tags:
                                   @foreach($post->tags as $tag)
                               </strong>
                                   <span class="badge bg-primary">{{ $tag->name }}</span>
                                   @endforeach
                               @endif
                           </p>
                           <a href="{{ route('blog.show', ['slug' => $post->slug, 'post' => $post->id]) }}" class="btn btn-primary">
                               Read
                           </a>
                       </div>
                   </div>
               </div>
               @endforeach
           </div>
       </div>
@endsection
