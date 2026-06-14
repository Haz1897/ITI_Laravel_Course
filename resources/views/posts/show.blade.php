<x-layout>
    <main class="max-w-3xl mx-auto mt-12 px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('posts.index') }}"
                class="inline-flex items-center gap-1 text-sm font-medium text-indigo-600 hover:text-indigo-800 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Back to all posts
            </a>
        </div>

        <article class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="h-2 bg-indigo-600"></div>
            <div class="p-6 sm:p-10">
                <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500 mb-4">
                    <span class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                        Created At: {{ $post->created_at ? $post->created_at->format('Y-m-d H:i A') : 'N/A' }}
                    </span>
                </div>

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <h1 class="text-3xl font-extrabold text-gray-900 sm:text-4xl tracking-tight">
                        {{ $post->title }}
                    </h1>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-700 self-start md:self-auto shrink-0">
                        By {{ $post->user->name ?? 'Unknown User' }}
                    </span>
                </div>

                <div class="prose max-w-none text-gray-700 leading-relaxed space-y-4">
                    <p class="whitespace-pre-line text-lg text-gray-600">
                        {{ $post->content }}
                    </p>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-100 flex items-center justify-end gap-2">
                    @if(!$post->trashed())
                        <a href="{{ route('posts.edit', $post->id) }}"
                            class="inline-flex items-center gap-1.5 rounded-md border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 hover:text-indigo-600">
                            Edit
                        </a>

                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this post?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 rounded-md bg-red-50 px-4 py-2 text-sm font-medium text-red-700 transition hover:bg-red-100">
                                Delete
                            </button>
                        </form>
                    @else
                        <form action="{{ route('posts.restore', $post->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="inline-flex items-center gap-1.5 rounded-md bg-green-50 px-4 py-2 text-sm font-medium text-green-700 transition hover:bg-green-100">
                                Restore Post
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </article>
    </main>
</x-layout>