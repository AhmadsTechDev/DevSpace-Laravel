<x-layout :title="$title" wide>
    <section class="mx-auto max-w-screen-2xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12"
        x-data="{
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
                    const nextResults = doc.querySelector('#posts-results');
                    if (nextResults) {
                        this.$refs.results.innerHTML = nextResults.innerHTML;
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
        }">

        <form method="GET" action="/posts" x-ref="searchForm" @submit.prevent="searchPosts()" class="mx-auto mb-10 max-w-xl">

            @if (request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}" />
            @endif

            @if (request('author'))
                <input type="hidden" name="author" value="{{ request('author') }}" />
            @endif

            <label for="search" class="sr-only">Search</label>

            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-4">
                    <svg class="h-5 w-5 text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                            d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                </div>

                <input type="search" id="search" @input.debounce.350ms="searchPosts()"
                    class="block w-full rounded-lg border border-gray-300 bg-white py-3.5 ps-12 pe-4 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-hidden focus:ring-2 focus:ring-blue-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                    placeholder="Search posts..." value="{{ request('search') }}" autocomplete="off" autofocus name="search" />
            </div>
        </form>


        <div id="posts-results" x-ref="results" :class="loading ? 'opacity-60 transition-opacity' : 'transition-opacity'">
        @if ($posts->hasPages())
            <div class="mb-6">
                {{ $posts->links() }}
            </div>
        @endif

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 lg:gap-8">

            @forelse ($posts as $post)
                <article
                    class="flex min-w-0 flex-col justify-between rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-6 dark:border-gray-700 dark:bg-gray-800">
                    <div>
                        <div class="mb-5 flex flex-wrap items-center justify-between gap-3 text-gray-700 dark:text-gray-300">
                            <a href="/posts?category={{ $post->category->slug }}"
                                class="{{ $post->category->color }} inline-flex min-h-11 items-center rounded px-3 py-2 text-sm font-medium text-gray-900 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">
                                {{ $post->category->name }}
                            </a>
                            <time class="text-sm" datetime="{{ $post->created_at->toDateString() }}">
                                {{ $post->created_at->format('d M Y') }}
                            </time>
                        </div>

                        <h2 class="mb-3 break-words text-xl font-bold tracking-tight text-gray-900 sm:text-2xl dark:text-white">
                            <a href="/posts/{{ $post->slug }}"
                                class="rounded-sm hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">
                                {{ $post->title }}
                            </a>
                        </h2>

                        <p class="mb-5 leading-7 text-gray-700 dark:text-gray-300">
                            {{ Str::limit(html_entity_decode(strip_tags($post->body)), 160) }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <a href="/posts?author={{ $post->author->username }}"
                            class="inline-flex min-h-11 items-center gap-3 rounded-sm font-medium text-gray-900 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 dark:text-white">
                            <img src="{{ $post->author->avatar ? asset('storage/' . $post->author->avatar) : asset('img/default-avatar.png.jpg') }}"
                                alt="{{ $post->author->name }}"
                                class="size-10 shrink-0 rounded-full object-cover">
                            <span>{{ $post->author->name }}</span>
                        </a>

                        <a href="/posts/{{ $post->slug }}"
                            class="inline-flex min-h-11 items-center gap-2 rounded-sm font-medium text-blue-700 hover:text-blue-900 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 dark:text-blue-300 dark:hover:text-blue-200">
                            Read more
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full mx-auto w-full max-w-xl rounded-lg border border-gray-200 bg-white p-6 text-center text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
                    <p>No posts found.</p>
                    <a href="/posts"
                        class="mt-3 inline-flex min-h-11 items-center rounded-sm font-medium text-blue-700 hover:text-blue-900 hover:underline active:text-blue-950 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 dark:text-blue-300 dark:hover:text-blue-200">
                        Back to all posts
                    </a>
                </div>
            @endforelse
        </div>
        </div>
    </section>
</x-layout>