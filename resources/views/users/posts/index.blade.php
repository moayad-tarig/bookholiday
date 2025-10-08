@extends('layouts.user')

@section('content')
@if (session()->has('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif
<main class="flex items-center justify-center min-h-screen flex-col">

    <div>
        <form action="{{ route('post.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" placeholder="title" name="title" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
            @error('title')
                <label for="title" class="block mb-2 text-sm font-medium text-red-900 dark:text-red-300">{{ $message }}</label>
            @enderror
            <textarea name="content" id="" cols="30" rows="10" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Your content..."></textarea>
            @error('content')
                <label for="title" class="block mb-2 text-sm font-medium text-red-900 dark:text-red-300">{{ $message }}</label>
            @enderror
            <input class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" id="file_input" type="file" name="image">
            @error('image')
                <label for="title" class="block mb-2 text-sm font-medium text-red-900 dark:text-red-300">{{ $message }}</label>
            @enderror
            <button type="submit" class="text-dark focus:outline-none  bg-blue-700 hover:bg-purple-800 focus:ring-4 focus:ring-purple-300 font-medium rounded-lg text-sm px-5 py-2.5 mb-2 dark:bg-blue-600 dark:hover:bg-purple-700 dark:focus:ring-purple-900">Submit</button>

        </form>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-300 shadow-lg rounded-lg">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b border-gray-300 bg-gray-100 text-left font-semibold text-gray-700">title</th>
                    <th class="py-2 px-4 border-b border-gray-300 bg-gray-100 text-left font-semibold text-gray-700">content</th>
                    <th class="py-2 px-4 border-b border-gray-300 bg-gray-100 text-left font-semibold text-gray-700">image</th>
                    <th class="py-2 px-4 border-b border-gray-300 bg-gray-100 text-left font-semibold text-gray-700">Action</th>
                </tr>
            </thead>
            <tbody>
               @forelse ( $posts as $post )
                    <tr>
                    <td class="py-2 px-4 border-b border-gray-300">{{ $post->title }}</td>
                    <td class="py-2 px-4 border-b border-gray-300">{{ $post->content }}</td>
                    <td class="py-2 px-4 border-b border-gray-300">
                        <img src="{{ asset('storage/' . $post->image) }}" alt="Avatar"
                        width="300"
                                         class="w-32 h-32 rounded-full object-cover">
                    </td>
                
                    @if ($post->status == 'pending' || $post->status == 'rejected')
                                       <td class="py-2 px-4 border-b border-gray-300">

                   <a href="{{ route('post.destroy', $post->id) }}" class="py-2 px-4 border-b border-gray-300 text-black">Delete</a>

                    </td>
                    @endif
                </tr>
               @empty
               <tr class="bg-gray-50">
               <td class="py-2 px-4 border-b border-gray-300">Nothing To see :)</td>
               </tr>
               @endforelse
              
            </tbody>
        </table>
    </div>
</main>

@endsection
