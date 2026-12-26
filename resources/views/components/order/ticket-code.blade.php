@props(['code'])

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded border border-border-strong bg-surface-subtle px-2.5 py-1 font-mono text-xs font-bold tracking-wide text-brand-navy num-tabular']) }}>
    {{ $code }}
</span>
