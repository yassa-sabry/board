<x-layout :title="$title"> 
  <h1>posts </h1>
  @foreach ($posts as $post )
    <a href="posts/{{ $post->id}}">{{ $post->title }}</a>
  <br>
  @endforeach
</x-layout>