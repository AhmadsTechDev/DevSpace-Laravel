{{-- Menerima model $post dari dashboard/show.blade.php (<x-posts.show :post="$post" />) --}}
@props(['post'])

<article class="mx-auto flex max-w-4xl flex-col gap-6">
    <div>
        <a href="{{ route('dashboard') }}"
            class="inline-flex items-center text-sm font-medium text-blue-600 transition hover:text-blue-800 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
            &laquo; Back to all posts
        </a>
    </div>

    {{-- Header: info penulis, waktu terbit, kategori, dan tombol aksi --}}
    <header class="flex flex-col gap-5">
        <div class="flex items-center gap-4">
            {{-- Avatar penulis --}}
            <img src="{{ $post->author->avatar ? asset('storage/' . $post->author->avatar) : asset('img/default-avatar.png') }}"
                alt="{{ $post->author->name }}"
                class="size-16 shrink-0 rounded-full object-cover">

            <div class="flex flex-col items-start gap-1">
                <span class="text-xl font-bold text-gray-900">
                    {{ $post->author->name }}
                </span>

                <time class="text-sm text-gray-500" datetime="{{ $post->created_at->toDateString() }}">
                    {{ $post->created_at->diffForHumans() }}
                </time>

                <span class="{{ $post->category->color }} inline-flex items-center rounded px-2.5 py-0.5 text-xs font-medium text-gray-800">
                    {{ $post->category->name }}
                </span>
            </div>
        </div>

        {{-- Tombol Edit & Delete: hanya untuk pemilik post --}}
        @if ((int) auth()->id() === (int) $post->author_id)
            <div x-data="{ deleteModalOpen: false }" class="flex items-center gap-3">
                {{-- Tombol Edit --}}
                <a href="{{ route('dashboard.posts.edit', $post->slug) }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path d="M13.586 3.586a2 2 0 1 1 2.828 2.828l-.793.793-2.828-2.828.793-.793ZM11.379 5.793 3 14.172V17h2.828l8.38-8.379-2.83-2.828Z" />
                    </svg>
                    Edit
                </a>

                {{-- Tombol Delete (membuka modal konfirmasi) --}}
                <button type="button" @click="deleteModalOpen = true"
                    class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700 focus:outline-none focus:ring-4 focus:ring-red-300">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd" />
                    </svg>
                    Delete
                </button>

                {{-- Modal Konfirmasi Delete Post --}}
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
                            Post <span class="font-medium text-gray-700">{{ $post->title }}</span> akan dihapus secara permanen.
                        </p>
                        <div class="mt-6 flex justify-center gap-3">
                            <button type="button" @click="deleteModalOpen = false"
                                class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-400">
                                Cancel
                            </button>
                            <form action="{{ route('dashboard.posts.destroy', $post->slug) }}" method="POST">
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
            </div>
        @endif

        <h1 class="break-words text-3xl font-extrabold leading-tight tracking-tight text-gray-900 sm:text-4xl">
            {{ $post->title }}
        </h1>
    </header>

    {{-- Isi artikel; whitespace-pre-line menjaga baris baru tetap tampil --}}
    <div class="whitespace-pre-line text-base leading-7 text-gray-600">
        {{ $post->body }}
    </div>
</article>