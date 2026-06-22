<x-layout :title="$title"> 
   @if (session('massege'))
            <div class="mb-6 rounded-md bg-green-900/50 border border-green-500 text-green-200 px-4 py-3 text-sm font-medium">
                {{ session('massege') }}
            </div>
    @endif
    <div class="max-w-4xl mx-auto my-12 px-4 sm:px-6 lg:px-8">
    
        <div class="bg-[#111827]/40 backdrop-blur-sm rounded-xl p-6 sm:p-8 border border-white/10 mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">{{ $post->author }}</h1>
            <p class="text-xl text-gray-300 leading-relaxed">{{ $post->content }}</p>
        </div>

        <div class="space-y-4 mb-8">
            <h2 class="text-xl font-bold text-white">Comments</h2>
            <div class="space-y-3">
                @foreach ($post->comments as $comment)
                    <div class="bg-[#161f38]/60 rounded-xl p-4 border border-white/5 shadow-xs">
                        <h3 class="text-sm sm:text-base text-gray-300">{{ $comment->content }}</h3>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="border-t border-white/10 pt-8">
            <div class="flex items-start gap-4">
                
                <form method="POST" class="flex-1" action="/comment">
                    @csrf
                    
                    <div class="overflow-hidden rounded-xl border border-white/10 bg-[#161f38] shadow-md transition-all focus-within:border-indigo-500 focus-within:ring-1 focus-within:ring-indigo-500">
          
                        <div class="border-b border-white/10 px-4 py-3 bg-[#131a30]/50 flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 text-gray-400">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            <input type="text" 
                                   name="author" 
                                   value="{{ old('author') }}"
                                   id="user_id" 
                                   class="block w-full border-0 bg-transparent p-0 text-white placeholder-gray-500 focus:ring-0 sm:text-sm" 
                                   placeholder="Your Name...">
                        </div>
                          @error('author')
                             <span class="text-red-500">{{ $message }}</span>
                         @enderror
                        
                        <input type="hidden" value="{{ $post->id }} " name="post_id">
                        <div>
                          <textarea rows="4" 
                                    name="content" 
                                    id="content" 
                                    value="{{ old('content') }}"
                                    class="block w-full resize-none border-0 bg-transparent px-4 py-3 text-white placeholder-gray-400 focus:ring-0 sm:text-sm/6" 
                                    placeholder="Add your comment..."></textarea>
                        </div>

                        <div class="flex items-center justify-between px-4 py-3 bg-[#131a30] border-t border-white/5">
              
                            <div class="flex items-center gap-4 text-gray-400">
                                <button type="button" class="hover:text-white transition-colors cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 0L12 12m4.728 4.728L5.636 5.636" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.125 10.5L12 11.625M11.625 12L10.5 13.125M15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                                    </svg>
                                </button>
                  
                                <button type="button" class="hover:text-white transition-colors cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 0 1-6.364 0M12 21a9 9 0 1 1 0-18 9 9 0 0 1 0 18ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75s.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z" />
                                    </svg>
                                </button>
                            </div>

                            <div class="shrink-0">
                                <button type="submit" class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-colors cursor-pointer">
                                    Post
                                </button>
                            </div>
                        </div> 
                      </div> 
                      @error('content')
                       <span class="text-red-500">{{ $message }}</span>
                      @enderror
                    </form>

            </div>
        </div>

    </div>
</x-layout>