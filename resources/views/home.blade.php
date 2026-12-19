<x-layout :title="$title">
    <div class="space-y-12 py-4">
        {{-- Hero --}}
        <section class="rounded-xl border border-gray-200 bg-white px-6 py-12 shadow-xs sm:px-10 sm:py-16">
            <div class="max-w-2xl space-y-5">
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">
                    {{ config('app.name') }}
                </p>

                <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Practical articles, notes, and ideas worth reading.
                </h1>

                <p class="text-base leading-7 text-gray-600">
                    Explore guides, tutorials, and everyday lessons written by our community of authors. Find something useful or publish your own post from the dashboard.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="/posts"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                        Browse articles
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="inline-flex min-h-11 items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                            Go to dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                            class="inline-flex min-h-11 items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                            Create an account
                        </a>
                    @endauth
                </div>
            </div>
        </section>

        {{-- Stats --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <p class="text-3xl font-bold text-gray-900">{{ $postCount }}</p>
                <p class="mt-1 text-sm text-gray-600">Published articles</p>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <p class="text-3xl font-bold text-gray-900">{{ $categories->count() }}</p>
                <p class="mt-1 text-sm text-gray-600">Categories</p>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <p class="text-3xl font-bold text-gray-900">{{ $authorCount }}</p>
                <p class="mt-1 text-sm text-gray-600">Contributors</p>
            </div>
        </section>

        {{-- Latest Articles --}}
        <section class="space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-gray-900">Latest articles</h2>
                    <p class="mt-1 text-sm text-gray-600">Freshly published posts from the blog.</p>
                </div>

                <a href="/posts"
                    class="inline-flex items-center text-sm font-medium text-blue-700 hover:text-blue-900 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700">
                    View all posts &raquo;
                </a>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                @forelse ($latestPosts as $post)
                    <article class="flex min-w-0 flex-col justify-between rounded-lg border border-gray-200 bg-white p-5 shadow-xs">
                        <div>
                            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                                <a href="/posts?category={{ $post->category->slug }}"
                                    class="{{ $post->category->color }} inline-flex items-center rounded px-2.5 py-0.5 text-xs font-medium text-gray-900 hover:underline">
                                    {{ $post->category->name }}
                                </a>
                                <time class="text-xs text-gray-500" datetime="{{ $post->created_at->toDateString() }}">
                                    {{ $post->created_at->format('d M Y') }}
                                </time>
                            </div>

                            <h3 class="mb-2 break-words text-lg font-bold leading-snug text-gray-900">
                                <a href="/posts/{{ $post->slug }}" class="hover:underline">
                                    {{ $post->title }}
                                </a>
                            </h3>

                            <p class="mb-5 text-sm leading-6 text-gray-600">
                                {{ Str::limit(html_entity_decode(strip_tags($post->body)), 120) }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between gap-3 border-t border-gray-100 pt-4">
                            <a href="/posts?author={{ $post->author->username }}"
                                class="inline-flex min-w-0 items-center gap-2.5 text-sm font-medium text-gray-900 hover:underline">
                                <img src="{{ $post->author->avatar ? asset('storage/' . $post->author->avatar) : asset('img/default-avatar.png.jpg') }}"
                                    alt="{{ $post->author->name }}"
                                    class="size-8 shrink-0 rounded-full object-cover">
                                <span class="truncate">{{ $post->author->name }}</span>
                            </a>

                            <a href="/posts/{{ $post->slug }}"
                                class="shrink-0 text-sm font-medium text-blue-700 hover:text-blue-900 hover:underline">
                                Read more
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-lg border border-gray-200 bg-white p-8 text-center text-gray-600">
                        <p class="font-medium text-gray-900">No articles yet</p>
                        <p class="mt-1 text-sm">Published posts will appear here soon.</p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Categories --}}
        @if ($categories->isNotEmpty())
            <section class="space-y-4">
                <div>
                    <h2 class="text-xl font-bold tracking-tight text-gray-900">Explore by category</h2>
                    <p class="mt-1 text-sm text-gray-600">Jump straight into the topics you care about.</p>
                </div>

                <div class="flex flex-wrap gap-2.5">
                    @foreach ($categories as $category)
                        <a href="/posts?category={{ $category->slug }}"
                            class="inline-flex min-h-10 items-center gap-2 rounded-full border border-gray-200 bg-white px-4 py-1.5 text-sm font-medium text-gray-800 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-800">
                            <span>{{ $category->name }}</span>
                            <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs text-gray-600">
                                {{ $category->posts_count }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layout>
