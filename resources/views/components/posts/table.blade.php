{{-- Receives the $posts paginator from dashboard/index.blade.php (<x-posts.table :posts="$posts" />) --}}
@props(['posts'])

@if (session('success'))
    <div id="toast-success"
        class="fixed right-4 top-4 z-[100] w-[calc(100%-2rem)] max-w-sm rounded-lg bg-green-100 p-4 text-green-800 shadow-lg"
        role="alert">

        <div class="flex items-center justify-between gap-4">
            <p>{{ session('success') }}</p>

            <button
                type="button"
                onclick="document.getElementById('toast-success').remove()"
                class="font-bold">
                &times;
            </button>
        </div>
    </div>

    <script>
        setTimeout(() => {
            const toast = document.getElementById('toast-success');

            if (toast) {
                toast.remove();
            }
        }, 3000);
    </script>
@endif

{{-- Main Alpine.js state for the selected post and modal visibility --}}
{{-- @delete-post.window listens for $dispatch events from row action buttons --}}
<section x-data="{
        selectedPost: null,
        createModalOpen: false,
        deleteModalOpen: false,
        loading: false,
        controller: null,
        async searchPosts() {
            const form = this.$refs.searchForm;
            const params = new URLSearchParams(new FormData(form));
            if (!params.get('search')?.trim()) {
                params.delete('search');
            }

            const query = params.toString();
            const url = `${form.action}${query ? '?' + query : ''}`;

            if (this.controller) {
                this.controller.abort();
            }
            this.controller = new AbortController();
            this.loading = true;

            try {
                const response = await fetch(url, {
                    signal: this.controller.signal,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                const html = await response.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const nextBody = doc.querySelector('#dashboard-posts-tbody');
                const nextPagination = doc.querySelector('#dashboard-posts-pagination');

                if (nextBody) {
                    this.$refs.tbody.innerHTML = nextBody.innerHTML;
                }
                if (nextPagination) {
                    this.$refs.pagination.innerHTML = nextPagination.innerHTML;
                }
                window.history.replaceState({}, '', url);
            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error(error);
                }
            } finally {
                this.loading = false;
            }
        }
    }"
    @delete-post.window="selectedPost = $event.detail; deleteModalOpen = true" class="w-full">
    <div class="mb-5 flex flex-col gap-4">
        <div>
            <h2 class="text-xl font-semibold text-gray-900">Post by: {{ Auth::user()->name }}</h2>
        </div>

        <div class="overflow-visible rounded-lg border border-gray-200 bg-white">
            <div class="flex flex-col gap-3 border-b border-gray-200 p-3 sm:flex-row sm:items-center sm:p-4">
                {{-- Toolbar: search form (GET) + add post button --}}
                <div class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center">
                    <form method="GET" action="{{ route('dashboard') }}" x-ref="searchForm" @submit.prevent="searchPosts()" class="relative w-full sm:w-[465px]">
                        <button type="submit" aria-label="Search posts"
                            class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M9 3.5a5.5 5.5 0 1 0 3.435 9.796l3.635 3.634a.75.75 0 1 0 1.06-1.06l-3.634-3.635A5.5 5.5 0 0 0 9 3.5ZM5 9a4 4 0 1 1 8 0 4 4 0 0 1-8 0Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                        <input type="search" name="search" value="{{ request('search') }}" aria-label="Search posts"
                            @input.debounce.350ms="searchPosts()"
                            placeholder="Search posts..."
                            class="w-full rounded-md border border-gray-300 bg-white py-2 pl-9 pr-3 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">
                    </form>

                    <a href="{{ route('dashboard.posts.create') }}"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path
                                d="M10 4a1 1 0 0 1 1 1v4h4a1 1 0 1 1 0 2h-4v4a1 1 0 1 1-2 0v-4H5a1 1 0 1 1 0-2h4V5a1 1 0 0 1 1-1Z" />
                        </svg>
                        Add post
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto md:overflow-visible">
                <table class="w-full min-w-[640px] text-left text-sm text-gray-600">
                    <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                        <tr>
                            <th scope="col" class="w-14 px-4 py-3 text-center">#</th>
                            <th scope="col" class="px-4 py-3">Title</th>
                            <th scope="col" class="px-4 py-3">Category</th>
                            <th scope="col" class="px-4 py-3">Published at</th>
                            <th scope="col" class="w-16 px-4 py-3 text-center"><span class="sr-only">Actions</span>:
                            </th>
                        </tr>
                    </thead>
                    <tbody id="dashboard-posts-tbody" x-ref="tbody" class="divide-y divide-gray-100" :class="loading ? 'opacity-60 transition-opacity' : 'transition-opacity'">
                        {{-- Loop through posts; falls back to @empty when none exist --}}
                        @forelse ($posts as $post)
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-4 py-4 text-center text-gray-500">
                                    {{ ($posts->firstItem() ?? 1) + $loop->index }}</td>
                                <th scope="row" class="max-w-sm px-4 py-4 font-medium text-gray-900">
                                    <span class="block truncate" title="{{ $post->title }}">{{ $post->title }}</span>
                                </th>
                                <td class="whitespace-nowrap px-4 py-4">{{ $post->category->name }}</td>
                                <td class="whitespace-nowrap px-4 py-4">
                                    <time datetime="{{ $post->created_at->toDateString() }}">
                                        {{ $post->created_at->diffForHumans() }}
                                    </time>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    {{-- Row action dropdown menu (separate Alpine scope: actionsOpen) --}}
                                    <div x-data="{ actionsOpen: false }" @click.outside="actionsOpen = false"
                                        class="relative inline-block">
                                        <button type="button" @click="actionsOpen = !actionsOpen"
                                            :aria-expanded="actionsOpen" aria-label="Post actions"
                                            class="inline-flex h-9 w-9 items-center justify-center rounded-md text-gray-500 hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"
                                                aria-hidden="true">
                                                <circle cx="5" cy="12" r="1.75" />
                                                <circle cx="12" cy="12" r="1.75" />
                                                <circle cx="19" cy="12" r="1.75" />
                                            </svg>
                                        </button>

                                        <div x-cloak x-show="actionsOpen" x-transition
                                            class="absolute right-0 z-30 mt-1 w-40 rounded-md border border-gray-200 bg-white py-1 text-left shadow-lg">
                                            {{-- Links to the post detail page by slug --}}
                                            <a href="{{ route('dashboard.posts.show', $post->slug) }}"
                                                class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                                <svg class="h-4 w-4 text-gray-500" viewBox="0 0 20 20"
                                                    fill="currentColor" aria-hidden="true">
                                                    <path
                                                        d="M10 4.5c-4.5 0-7.7 4.1-8.8 5.5 1.1 1.4 4.3 5.5 8.8 5.5s7.7-4.1 8.8-5.5C17.7 8.6 14.5 4.5 10 4.5Zm0 9a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7Zm0-1.5a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z" />
                                                </svg>
                                                Show post
                                            </a>
                                            {{-- Links to the post edit page by slug --}}
                                            <a href="{{ route('dashboard.posts.edit', $post->slug) }}"
                                                class="flex items-center gap-2 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                                <svg class="h-4 w-4 text-gray-500" viewBox="0 0 20 20"
                                                    fill="currentColor" aria-hidden="true">
                                                    <path
                                                        d="M13.6 3.3a2.25 2.25 0 0 1 3.18 3.18l-8.7 8.7-4.25.97.97-4.25 8.8-8.6ZM12.54 5.42 6.2 11.65l-.52 2.28 2.28-.52 6.23-6.34-1.65-1.65Z" />
                                                </svg>
                                                Edit
                                            </a>
                                            {{-- Dispatches 'delete-post' to the outer <section> with post title and delete URL --}}
                                            <button type="button"
                                                @click="actionsOpen = false; $dispatch('delete-post', { title: @js($post->title), url: @js(route('dashboard.posts.destroy', $post->slug)) })"
                                                class="flex w-full items-center gap-2 px-3 py-2 text-left text-sm text-red-600 hover:bg-red-50">
                                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"
                                                    aria-hidden="true">
                                                    <path fill-rule="evenodd"
                                                        d="M8.5 2.5a1 1 0 0 0-1 1v.75H4.75a.75.75 0 0 0 0 1.5h.59l.62 9.17a2 2 0 0 0 2 1.86h4.08a2 2 0 0 0 2-1.86l.62-9.17h.59a.75.75 0 0 0 0-1.5H12.5V3.5a1 1 0 0 0-1-1h-3Zm1.5 1.5v.25h1V4h-1ZM8.5 7a.75.75 0 0 1 .75.75v5a.75.75 0 0 1-1.5 0v-5A.75.75 0 0 1 8.5 7Zm3.75.75a.75.75 0 0 0-1.5 0v5a.75.75 0 0 0 1.5 0v-5Z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                Delete
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center">
                                    @if (request()->filled('search'))
                                        <p class="font-medium text-gray-900">No matching posts found</p>
                                        <p class="mt-1 text-sm text-gray-500">Try a different keyword.</p>
                                    @else
                                        <p class="font-medium text-gray-900">No posts yet</p>
                                        <p class="mt-1 text-sm text-gray-500">Posts you create will appear here.</p>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination links when results span more than one page --}}
    <div id="dashboard-posts-pagination" x-ref="pagination">
        @if ($posts->hasPages())
            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-gray-500">
                    Showing {{ $posts->firstItem() }}–{{ $posts->lastItem() }} of {{ $posts->total() }} posts
                </p>
                {{ $posts->links() }}
            </div>
        @endif
    </div>

    {{-- Add Post Modal (preview) --}}
    <div x-cloak x-show="createModalOpen" x-transition.opacity @keydown.escape.window="createModalOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-gray-950/50 p-4" role="dialog"
        aria-modal="true" aria-labelledby="create-post-title" @click.self="createModalOpen = false">
        <div x-show="createModalOpen" x-transition class="w-full max-w-lg rounded-xl bg-white p-6 shadow-xl">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 id="create-post-title" class="text-lg font-semibold text-gray-900">Add post</h3>
                    <p class="mt-1 text-sm text-gray-500">Placeholder form for creating a post.</p>
                </div>
                <button type="button" @click="createModalOpen = false" aria-label="Close modal"
                    class="rounded-md p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-700">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path
                            d="M4.293 4.293a1 1 0 0 1 1.414 0L10 8.586l4.293-4.293a1 1 0 1 1 1.414 1.414L11.414 10l4.293 4.293a1 1 0 0 1-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 0 1-1.414-1.414L8.586 10 4.293 5.707a1 1 0 0 1 0-1.414Z" />
                    </svg>
                </button>
            </div>
            <div class="mt-5 space-y-4">
                <label class="block">
                    <span class="text-sm font-medium text-gray-700">Title</span>
                    <input type="text" disabled placeholder="Post title"
                        class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 text-sm shadow-sm disabled:cursor-not-allowed">
                </label>
                <label class="block">
                    <span class="text-sm font-medium text-gray-700">Category</span>
                    <input type="text" disabled placeholder="Post category"
                        class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 text-sm shadow-sm disabled:cursor-not-allowed">
                </label>
                <label class="block">
                    <span class="text-sm font-medium text-gray-700">Content</span>
                    <textarea rows="4" disabled placeholder="Write your post..."
                        class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 text-sm shadow-sm disabled:cursor-not-allowed"></textarea>
                </label>
                <p class="text-xs text-gray-500">This form is a preview and does not save posts yet.</p>
            </div>
            <div class="mt-6 flex justify-end gap-3">
                <button type="button" @click="createModalOpen = false"
                    class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400">
                    Cancel
                </button>
                <button type="button" disabled
                    class="cursor-not-allowed rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white opacity-60">
                    Save post
                </button>
            </div>
        </div>
    </div>

    {{-- Delete Post Confirmation Modal --}}
    <div x-cloak x-show="deleteModalOpen" x-transition.opacity @keydown.escape.window="deleteModalOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-gray-950/50 p-4" role="dialog"
        aria-modal="true" aria-labelledby="delete-post-title" @click.self="deleteModalOpen = false">
        <div x-show="deleteModalOpen" x-transition
            class="w-full max-w-md rounded-xl bg-white p-6 text-center shadow-xl">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-100 text-red-600">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 7h12m-10 0 1 13h6l1-13M9 7V4h6v3m-5 4v5m4-5v5" />
                </svg>
            </div>
            <h3 id="delete-post-title" class="mt-4 text-lg font-semibold text-gray-900">Delete post?</h3>
            <p class="mt-2 text-sm text-gray-500">
                Post <span class="font-medium text-gray-700" x-text="selectedPost?.title"></span> will be permanently deleted.
            </p>
            <div class="mt-6 flex justify-center gap-3">
                <button type="button" @click="deleteModalOpen = false"
                    class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400">
                    Cancel
                </button>
                <form :action="selectedPost?.url ?? '#'" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
