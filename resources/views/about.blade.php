<x-layout :title="$title">
    <div class="space-y-10 py-4">
        {{-- Intro --}}
        <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-xs sm:p-10">
            <div class="max-w-3xl space-y-4">
                <p class="text-sm font-semibold uppercase tracking-wide text-blue-700">
                    About {{ config('app.name') }}
                </p>
                <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    A simple place to write, learn, and share knowledge.
                </h1>
                <p class="text-base leading-7 text-gray-600">
                    {{ config('app.name') }} is a lightweight blogging platform built with Laravel, Tailwind CSS, and Alpine.js. It is designed to keep reading distraction-free and writing straightforward, with a clean dashboard for managing posts, categories, and author profiles.
                </p>
            </div>
        </section>

        {{-- Pillars --}}
        <section class="grid gap-6 md:grid-cols-3">
            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <h2 class="text-lg font-bold text-gray-900">Clear writing</h2>
                <p class="mt-2 text-sm leading-6 text-gray-600">
                    Articles focus on practical explanations without unnecessary filler, so you can understand the idea and apply it right away.
                </p>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <h2 class="text-lg font-bold text-gray-900">Organized by topic</h2>
                <p class="mt-2 text-sm leading-6 text-gray-600">
                    Every post belongs to a clear category and supports live search, making it fast to find the exact guide you need.
                </p>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <h2 class="text-lg font-bold text-gray-900">Built for authors</h2>
                <p class="mt-2 text-sm leading-6 text-gray-600">
                    Registered contributors can write rich-text articles using Quill.js, customize their profile avatar, and manage posts from one dashboard.
                </p>
            </div>
        </section>

        {{-- Stats --}}
        <section class="rounded-xl border border-gray-200 bg-gray-50 p-6 sm:p-8">
            <div class="grid grid-cols-1 gap-6 text-center sm:grid-cols-3">
                <div>
                    <p class="text-3xl font-bold text-gray-900">{{ $postCount }}</p>
                    <p class="mt-1 text-sm text-gray-600">Published posts</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-gray-900">{{ $categoryCount }}</p>
                    <p class="mt-1 text-sm text-gray-600">Topics covered</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-gray-900">{{ $authorCount }}</p>
                    <p class="mt-1 text-sm text-gray-600">Active authors</p>
                </div>
            </div>
        </section>

        {{-- CTA --}}
        <section class="flex flex-col items-start justify-between gap-4 rounded-xl border border-gray-200 bg-white p-6 sm:flex-row sm:items-center sm:p-8">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Ready to dive in?</h2>
                <p class="mt-1 text-sm text-gray-600">
                    Browse the latest posts or reach out if you have feedback or questions.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="/posts"
                    class="inline-flex min-h-11 items-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                    Read articles
                </a>
                <a href="/contact"
                    class="inline-flex min-h-11 items-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                    Contact us
                </a>
            </div>
        </section>
    </div>
</x-layout>
