<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex justify-between items-center">
                <a class="group inline-flex items-center gap-4 rounded-full border border-indigo-600 bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-indigo-700"
                    href="{{ route('posts.create') }}">
                    <span>Add New Post</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path>
                    </svg>
                </a>
            </div>

            <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm mb-6">
                <table class="min-w-full divide-y divide-gray-200 border-collapse">
                    <thead>
                        <tr class="bg-gray-50">
                            <th
                                class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider w-16">
                                Image</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Article Title</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Author</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Created At</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach ($posts as $post)
                            <tr onclick="window.location='{{ route('posts.show', $post->id) }}'"
                                class="group cursor-pointer transition-colors duration-150 ease-in-out hover:bg-indigo-600">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($post->image)
                                        <img src="{{ asset('storage/' . $post->image->path) }}"
                                            class="w-10 h-10 object-cover rounded border border-gray-100" alt="Thumbnail">
                                    @else
                                        <div
                                            class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center text-gray-400 text-xs">
                                            No Img</div>
                                    @endif
                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 group-hover:text-white transition-colors duration-150">
                                    {{ $post->title }}
                                    @if($post->trashed())
                                        <span
                                            class="ml-2 inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/10 group-hover:bg-red-200 group-hover:text-red-900 transition-colors duration-150">Deleted</span>
                                    @endif
                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 group-hover:text-indigo-100 transition-colors duration-150">
                                    {{ $post->user->name ?? 'Unknown User' }}
                                </td>
                                <td
                                    class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 group-hover:text-indigo-100 transition-colors duration-150">
                                    {{ $post->created_at ? $post->created_at->format('Y-m-d') : 'N/A' }}
                                </td>
                                <td onclick="event.stopPropagation()"
                                    class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    @if($post->trashed())
                                        <form action="{{ route('posts.restore', $post->id) }}" method="POST"
                                            class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="text-green-600 hover:text-green-900 group-hover:text-green-300 transition-colors duration-150">Restore</button>
                                        </form>
                                    @else
                                        <a href="{{ route('posts.edit', $post->id) }}"
                                            class="text-indigo-600 hover:text-indigo-900 group-hover:text-indigo-200 transition-colors duration-150 mr-3">Edit</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div
                class="mt-8 flex justify-center [&_nav_a]:text-indigo-600 [&_nav_a:hover]:bg-indigo-50 [&_nav_span.bg-indigo-600]:bg-indigo-600 [&_nav_span.text-white]:text-white">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>