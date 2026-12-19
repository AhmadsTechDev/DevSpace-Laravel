<x-layout :title="$title">
    <div class="space-y-10 py-4">
        {{-- Intro --}}
        <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs sm:p-10">
            <div class="max-w-2xl space-y-3">
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">
                    Get in touch
                </p>
                <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Have a question or suggestion?
                </h1>
                <p class="text-base leading-7 text-gray-600">
                    Whether you spotted an issue in an article, want to suggest a topic, or simply want to say hello, feel free to reach out through any of the channels below.
                </p>
            </div>
        </section>

        {{-- Contact Details --}}
        <section class="grid gap-6 md:grid-cols-3">
            <div class="rounded-lg border border-gray-200 bg-white p-6"
                x-data="{
                    copied: false,
                    email: 'hello@wpublog.test',
                    copyEmail() {
                        navigator.clipboard.writeText(this.email);
                        this.copied = true;
                        setTimeout(() => this.copied = false, 2000);
                    }
                }">
                <h2 class="text-base font-bold text-gray-900">Email</h2>
                <p class="mt-2 break-all text-sm text-gray-600" x-text="email">hello@wpublog.test</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="mailto:hello@wpublog.test"
                        class="inline-flex items-center rounded-md bg-blue-600 px-3.5 py-2 text-xs font-medium text-white transition hover:bg-blue-700">
                        Send email
                    </a>
                    <button type="button" @click="copyEmail()"
                        class="inline-flex cursor-pointer items-center rounded-md border border-gray-300 bg-white px-3.5 py-2 text-xs font-medium text-gray-700 transition hover:bg-gray-50">
                        <span x-text="copied ? 'Copied!' : 'Copy address'">Copy address</span>
                    </button>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <h2 class="text-base font-bold text-gray-900">Response time</h2>
                <p class="mt-2 text-sm leading-6 text-gray-600">
                    Messages are typically answered within 1–2 business days, Monday through Friday.
                </p>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <h2 class="text-base font-bold text-gray-900">Location</h2>
                <p class="mt-2 text-sm leading-6 text-gray-600">
                    Indonesia (WIB / UTC+7). Available for remote collaboration and writing discussions.
                </p>
            </div>
        </section>

        {{-- Quick Links --}}
        <section class="rounded-xl border border-gray-200 bg-white p-6 sm:p-8">
            <h2 class="text-lg font-bold text-gray-900">Before you write</h2>
            <p class="mt-1 text-sm text-gray-600">
                These pages might already answer what you are looking for.
            </p>

            <div class="mt-5 grid gap-4 sm:grid-cols-3">
                <a href="/posts" class="rounded-lg border border-gray-200 p-4 transition hover:border-blue-300 hover:bg-blue-50">
                    <p class="font-semibold text-gray-900">Browse articles</p>
                    <p class="mt-1 text-sm text-gray-600">Use live search to find guides by title or topic.</p>
                </a>

                <a href="/about" class="rounded-lg border border-gray-200 p-4 transition hover:border-blue-300 hover:bg-blue-50">
                    <p class="font-semibold text-gray-900">About the blog</p>
                    <p class="mt-1 text-sm text-gray-600">Learn how this platform works and what we cover.</p>
                </a>

                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg border border-gray-200 p-4 transition hover:border-blue-300 hover:bg-blue-50">
                        <p class="font-semibold text-gray-900">Author dashboard</p>
                        <p class="mt-1 text-sm text-gray-600">Write, edit, or manage your published posts.</p>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="rounded-lg border border-gray-200 p-4 transition hover:border-blue-300 hover:bg-blue-50">
                        <p class="font-semibold text-gray-900">Become an author</p>
                        <p class="mt-1 text-sm text-gray-600">Create a free account to publish your own articles.</p>
                    </a>
                @endauth
            </div>
        </section>
    </div>
</x-layout>
