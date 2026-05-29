
<x-layout :title="$title"> 
  @foreach ($comments as $comment )
    <h1>{{ $comment->post->content }}</h1>
  <h2>{{ $comment->author }}</h2>
   <h3>{{$comment->content}}</h3>
   <br><br>
  
  @endforeach
</x-layout>