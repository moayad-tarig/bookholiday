<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                   {{-- table start  --}}


<div class="relative overflow-x-auto">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-white">
            Blog Posts
        </thead>
        <tbody>
           @foreach ($posts as $post )
                <tr class="bg-white text-dark border-b dark:bg-gray-800 dark:border-gray-700 dark:text-white border-gray-200">
                <th scope="row" class="px-6 py-4 font-medium text-white whitespace-nowrap dark:text-white">
                    {{ $post->user->name }}
                </th>
                <td class="px-6 py-4">
                    <a href="{{ route('dashboard.post.show', $post->id) }}">
                        {{ $post->title }}
                    </a>
                </td>
                <td class="px-6 py-4">
                    {{ $post->content }}
                </td>
                <td class="px-6 py-4">
                    {{ $post->status }}
                </td>
            </tr>
           @endforeach
      
        </tbody>
    </table>
</div>

                   {{-- table end --}}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
