<x-layouts::app.sidebar title="{{ __('Category') }}">
    <flux:main class="p-6 lg:p-8">
        <div class="space-y-6">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">{{ __('Category') }}</h1>
                <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">{{ __('Daftar kategori perpustakaan.') }}</p>
            </div>

            <div class="grid gap-4">
                @forelse($categories as $category)
                    <article class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-sm shadow-zinc-200/60 dark:border-zinc-700 dark:bg-zinc-950 dark:shadow-black/10">
                        <h2 class="text-xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $category->name }}</h2>
                        <p class="mt-2 text-sm leading-6 text-zinc-600 dark:text-zinc-400">{{ $category->description ?: __('Tidak ada deskripsi.') }}</p>
                    </article>
                @empty
                    <div class="rounded-3xl border border-zinc-200 bg-white p-6 text-sm text-zinc-600 shadow-sm shadow-zinc-200/60 dark:border-zinc-700 dark:bg-zinc-950 dark:text-zinc-400">
                        {{ __('Belum ada kategori yang tersedia.') }}
                    </div>
                @endforelse
            </div>
        </div>
    </flux:main>
</x-layouts::app.sidebar>
