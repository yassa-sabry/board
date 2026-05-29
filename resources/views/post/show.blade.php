<x-layout :title="$title"> 
  <h1>{{ $post->author }}</h1>
  <h1>{{ $post->content }}</h1>
  @foreach ($post->comments as $comment )
    <h3>{{  $comment->content}}</h3>
  @endforeach

</x-layout>