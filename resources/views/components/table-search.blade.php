@props(['action', 'search' => '', 'placeholder' => 'Cari data...'])

<form method="GET" action="{{ $action }}" class="flex flex-wrap items-center gap-2">
    <div class="relative flex-1 min-w-[200px] max-w-sm">
        <input
            type="text"
            name="q"
            value="{{ $search }}"
            placeholder="{{ $placeholder }}"
            class="w-full rounded-lg border-bengkel-hover bg-bengkel-bg text-bengkel-text placeholder-bengkel-text/60 text-sm focus:border-bengkel-primary focus:ring-bengkel-primary"
        >
    </div>
    <button type="submit" class="px-4 py-2 rounded-lg bg-bengkel-primary hover:bg-bengkel-hover text-bengkel-text font-semibold text-sm transition">
        Cari
    </button>
    @if ($search !== '')
        <a href="{{ $action }}" class="px-3 py-2 rounded-lg bg-bengkel-bg border border-bengkel-hover text-bengkel-text text-sm hover:bg-bengkel-hover transition">
            Reset
        </a>
    @endif
</form>
