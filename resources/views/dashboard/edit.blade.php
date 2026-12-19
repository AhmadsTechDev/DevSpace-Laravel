<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto w-full max-w-3xl rounded-2xl bg-white p-8 shadow-sm">
            <x-posts.edit :post="$post" :categories="$categories" />
        </div>
    </div>
</x-app-layout>

