<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="approveController()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                   {{-- table start  --}}


<main class="pt-8 pb-16 lg:pt-16 lg:pb-24 bg-white dark:bg-gray-900 antialiased">
  <div class="flex justify-between px-4 mx-auto max-w-screen-xl ">
      <article class="mx-auto w-full max-w-2xl format format-sm sm:format-base lg:format-lg format-blue dark:format-invert">
          <header class="mb-4 lg:mb-6 not-format">
              <address class="flex items-center mb-6 not-italic">
                  <div class="inline-flex items-center mr-3 text-sm text-gray-900 dark:text-white">
                      <img class="mr-4 w-16 h-16 rounded-full" src="https://flowbite.com/docs/images/people/profile-picture-2.jpg" alt="Jese Leos">
                      <div>
                          <a href="#" rel="author" class="text-xl font-bold text-gray-900 dark:text-black ">{{$post->user->name}}</a>

                          <p class="text-base text-gray-500 dark:text-gray-400"><time pubdate datetime="2022-02-08" title="February 8th, 2022">{{$post->status}}</time></p>
                      </div>
                  </div>
              </address>
              <h1 class="mb-4 text-3xl font-extrabold leading-tight text-gray-900 lg:mb-6 lg:text-4xl dark:text-white">Best practices for successful prototypes</h1>
          </header>
          <p class="lead">{{$post->content}}</p>
          <figure><img src="{{ asset('storage/' . $post->image) }}" alt="">
          </figure>
      </article>


  

@if($post->status == 'pending')
    <div class="flex gap-4 mt-6">
        <button
            @click="approve({{ $post->id }})"
            :disabled="loading"
               class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed"
        >
            <span x-show="!loading">Approve</span>
            <span x-show="loading">Processing...</span>
        </button>
        
        <button
            @click="reject({{ $post->id }})"
            :disabled="loading"
            class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed"
        >
            <span x-show="!loading">Reject</span>
            <span x-show="loading">Processing...</span>
        </button>
    </div>
    
    <!-- Display message -->
    <div x-show="message" x-text="message" class="mt-4 p-3 rounded bg-blue-100 text-blue-800"></div>
@endif

@if($post->status == 'published')
    <div class="mt-6">
        <span class="px-4 py-2 bg-green-100 text-green-800 rounded inline-block">Published</span>
    </div>
@endif

@if($post->status == 'rejected')
    <div class="mt-6">
        <span class="px-4 py-2 bg-red-100 text-red-800 rounded inline-block">Rejected</span>
    </div>
@endif



  </div>
</main>

                   {{-- table end --}}
                </div>
            </div>
        </div>
    </div>
    <meta name="csrf-token" content="{{ csrf_token() }}">




<script>
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function approveController() {
    return {
        loading: false,
        message: '',
        
        async approve(postId) {
            this.loading = true;
            this.message = '';
            
            try {
                const response = await fetch(`/dashboard/post/${postId}/approve`, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                
                if (response.ok) {
                    this.message = 'Post approved successfully!';
                    window.location.reload(); // Reload to show updated status
                } else {
                    this.message = data.message || 'Error approving Post';
                }
            } catch (error) {
                this.message = 'Network error occurred';
            } finally {
                this.loading = false;
            }
        },
        
        async reject(postId) {
            this.loading = true;
            this.message = '';
            
            try {

                
                const response = await fetch(`/dashboard/post/${postId}/reject`, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                
                if (response.ok) {
                    this.message = 'Post rejected successfully!';
                    window.location.reload(); // Reload to show updated status
                } else {
                    this.message = data.message || 'Error rejecting Post';
                }
            } catch (error) {
                this.message = 'Network error occurred';
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>

</x-app-layout>
