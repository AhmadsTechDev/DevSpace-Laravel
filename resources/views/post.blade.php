<x-layout :title="$title" :show-header="false">
    <article class="mx-auto flex max-w-4xl flex-col gap-6 px-4 py-8 sm:py-12">
        <div>
            <a href="/posts"
                class="inline-flex items-center text-sm font-medium text-blue-600 transition hover:text-blue-800 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 dark:text-blue-400 dark:hover:text-blue-300">
                &laquo; Back to all posts
            </a>
        </div>

        <header class="flex flex-col gap-5">
            <div class="flex items-center gap-4">
                <a href="/posts?author={{ $post->author->username }}" aria-label="{{ $post->author->name }}"
                    class="shrink-0 rounded-full focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                    <img src="{{ $post->author->avatar ? asset('storage/' . $post->author->avatar) : asset('img/default-avatar.png.jpg') }}"
                        alt="{{ $post->author->name }}"
                        class="size-16 rounded-full object-cover">
                </a>

                <div class="flex flex-col items-start gap-1">
                    <a href="/posts?author={{ $post->author->username }}"
                        class="text-xl font-bold text-gray-900 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 dark:text-white">
                        {{ $post->author->name }}
                    </a>

                    <time class="text-sm text-gray-500 dark:text-gray-400" datetime="{{ $post->created_at->toDateString() }}">
                        {{ $post->created_at->diffForHumans() }}
                    </time>

                    <a href="/posts?category={{ $post->category->slug }}"
                        class="{{ $post->category->color }} inline-flex items-center rounded px-2.5 py-0.5 text-xs font-medium text-gray-800 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
                        {{ $post->category->name }}
                    </a>
                </div>
            </div>

            <h1 class="break-words text-3xl font-extrabold leading-tight tracking-tight text-gray-900 sm:text-4xl dark:text-white">
                {{ $post->title }}
            </h1>
        </header>

        <div class="whitespace-pre-line text-base leading-7 text-gray-600 dark:text-gray-300">
            {{ $post->body }}
        </div>
    </article>
</x-layout>
