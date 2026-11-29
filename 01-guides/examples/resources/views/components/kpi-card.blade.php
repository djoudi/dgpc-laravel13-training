@props(['label','value'])
<section {{ $attributes->class(['rounded-xl border border-slate-300 bg-white p-5 dark:bg-slate-900 dark:border-slate-700']) }}>
<h2 class="text-sm">{{ $label }}</h2><p class="mt-2 text-3xl font-bold tabular-nums">{{ $value }}</p>
</section>
