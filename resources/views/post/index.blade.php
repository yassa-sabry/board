<x-layout :title="$title"> 
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        
        @if (session('massege'))
            <div class="mb-6 rounded-md bg-green-900/50 border border-green-500 text-green-200 px-4 py-3 text-sm font-medium">
                {{ session('massege') }}
            </div>
        @endif
        
        <div class="flex items-center justify-end mb-8">
            <a href="blog/create" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
                Create New Post
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($posts as $post)
                <div class="flex flex-col justify-between p-6 bg-gray-900/60 border border-gray-800 rounded-xl shadow-md hover:border-gray-700 transition-all">
                    
                    <div>
                        <h1 class="text-xl font-bold text-gray-100 mb-2 break-words line-clamp-2">
                            <a href="/blog/{{ $post->id }}">{{ $post->title }}</a>
                        </h1>
                        <p class="text-sm text-gray-400 mb-4 flex items-center gap-1">
                            <span class="text-xs text-gray-500">By:</span> {{ $post->author }}
                        </p>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-800 mt-auto">
                        <a class="text-sm font-medium text-amber-500 hover:text-amber-400 transition-colors" href="/blog/{{ $post->id }}/edit">
                            Edit
                        </a>
                           <form action="/blog/{{ $post->id }}" method="post" onsubmit="return confirm('Are you sure you want to delete this post?')">
                          @method('DELETE')
                          <button class="text-sm font-medium text-red-500 hover:text-red-400 transition-colors">
                            Delete
                        </button>
                        </form>
                        
                    </div>

                </div>
            @endforeach
        </div>

    </div>
    <div class="mt-10 p-4 bg-gray-900/80 border border-gray-800 rounded-xl shadow-lg text-gray-400 [&_nav]:flex [&_nav]:justify-between [&_nav]:items-center [&_svg]:w-5 [&_svg]:h-5 [&_a]:text-indigo-400 hover:[&_a]:text-indigo-300">
    {{ $posts->links() }}
    </div>
</x-layout>