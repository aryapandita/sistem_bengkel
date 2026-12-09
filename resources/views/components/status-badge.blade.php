@props(['status'])

@php
    $classes = match ($status) {
        'Antre' => 'bg-amber-100 text-amber-800 border-amber-300',
        'Dikerjakan' => 'bg-sky-100 text-sky-800 border-sky-300',
        'Selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
        'Diambil' => 'bg-teal-100 text-teal-900 border-teal-300',
        'Dibatalkan' => 'bg-rose-100 text-rose-800 border-rose-300',
        'Lunas' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
        'Belum Lunas' => 'bg-rose-100 text-rose-800 border-rose-300',
        default => 'bg-bengkel-hover text-bengkel-text border-bengkel-primary',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {$classes}"]) }}>
    {{ $status }}
</span>
