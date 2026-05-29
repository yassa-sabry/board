<x-layout :title="$title"> 
  <h1>tages </h1>
  @foreach ($tages as $tage )
    {{ $tage->title }}
  <br>
  @endforeach
</x-layout>