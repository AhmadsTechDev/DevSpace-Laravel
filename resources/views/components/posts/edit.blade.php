@props(['post', 'categories'])

@push('style')
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />
@endpush

<section class="mx-auto flex max-w-3xl flex-col gap-6">

    {{-- Navigation --}}
    <div>
        <a href="{{ route('dashboard') }}"
            class="inline-flex items-center text-sm font-medium text-blue-600 transition hover:text-blue-800 hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
            &laquo; Back to all posts
        </a>
    </div>

    {{-- Heading --}}
    <div class="border-b border-gray-200 pb-4">
        <h2 class="text-xl font-bold text-gray-900">Edit post</h2>
        <p class="mt-1 text-sm text-gray-500">
            Update the details of your article.
        </p>
    </div>

    {{-- Edit Post Form --}}
    <form method="POST"
        action="{{ route('dashboard.posts.update', $post->slug) }}"
        class="flex flex-col gap-5"
        novalidate
        id="post-form">

        @csrf
        @method('PATCH')

        {{-- Title --}}
        <div class="flex flex-col gap-1.5">
            <label for="title" class="text-sm font-medium text-gray-700">
                Title
            </label>

            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $post->title) }}"
                placeholder="Type post title..."
                autofocus
                class="block w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-gray-900 shadow-xs placeholder:text-gray-400 focus:outline-none focus:ring-2
                @error('title')
                    border-red-500 focus:border-red-500 focus:ring-red-200
                @else
                    border-gray-300 focus:border-blue-500 focus:ring-blue-200
                @enderror">

            @error('title')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Category --}}
        <div class="flex flex-col gap-1.5">
            <label for="category_id" class="text-sm font-medium text-gray-700">
                Category
            </label>

            <select
                id="category_id"
                name="category_id"
                class="block w-full rounded-lg border bg-white px-3.5 py-2.5 text-sm text-gray-900 shadow-xs focus:outline-none focus:ring-2
                @error('category_id')
                    border-red-500 focus:border-red-500 focus:ring-red-200
                @else
                    border-gray-300 focus:border-blue-500 focus:ring-blue-200
                @enderror">

                <option value="" disabled @selected(!old('category_id', $post->category_id))>
                    Select a category
                </option>

                @foreach ($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @selected((string) old('category_id', $post->category_id) === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Body --}}
        <div class="flex flex-col gap-1.5">
            <label for="body" class="text-sm font-medium text-gray-700">
                Body
            </label>

            <textarea
                id="body"
                name="body"
                rows="6"
                placeholder="Write post content here..."
                class="hidden">{{ old('body', $post->body) }}</textarea>

            <div class="overflow-hidden rounded-lg border bg-white shadow-xs
                @error('body')
                    border-red-500
                @else
                    border-gray-300
                @enderror">
                <div id="editor" class="min-h-48 text-sm text-gray-900"></div>
            </div>

            @error('body')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3 border-t border-gray-200 pt-5">

            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-300">
                Cancel
            </a>

            <button type="submit"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-700 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-300">
                Update post
            </button>
        </div>
    </form>
</section>

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

    <script>
        const quill = new Quill('#editor', {
            theme: 'snow',
            placeholder: 'Write your post content here...',
        });

        const initialBody = @js(old('body', $post->body));
        if (initialBody) {
            quill.root.innerHTML = initialBody;
        }

        const postForm = document.querySelector('#post-form');
        const postBody = document.querySelector('#body');

        postForm.addEventListener('submit', () => {
            postBody.value = quill.getText().trim() === '' ? '' : quill.root.innerHTML;
        });
    </script>
@endpush

