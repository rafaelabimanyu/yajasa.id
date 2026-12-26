@props(['code'])

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1 font-mono text-xs font-bold tracking-wide text-brand-navy num-tabular']) }}>
    {{ $code }}
</span>
