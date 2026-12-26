@extends('layouts.app')

@section('title', 'Bantuan & Tanya Jawab (FAQ) | YaJasa')
@section('meta_description', 'Jawaban atas pertanyaan umum pelanggan dan mitra mengenai pemesanan, estimasi biaya, pelacakan tiket, dan verifikasi di YaJasa.')

@push('head')
    @php
        $faqEntities = array_map(fn (array $item) => [
            '@type' => 'Question',
            'name' => $item['question'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $item['answer'],
            ],
        ], $faqs);
    @endphp
    <x-seo.json-ld :data="[
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqEntities,
    ]" />
@endpush

@section('content')
    <section class="border-b border-slate-200 bg-slate-50">
        <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
            <x-layout.breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Bantuan (FAQ)'],
            ]" />
            <h1 class="mt-4 text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">Pusat Bantuan &amp; FAQ</h1>
            <p class="mt-2 text-sm text-ink-secondary sm:text-base">
                Informasi ringkas seputar pemesanan, pelacakan tiket, perlindungan kontak, dan kemitraan YaJasa.
            </p>
        </div>
    </section>

    <section class="bg-white">
        <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="divide-y divide-border overflow-hidden rounded-2xl border border-border shadow-[var(--shadow-card)]">
                @foreach ($faqs as $index => $faq)
                    <details class="group bg-white" @if ($index === 0) open @endif>
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold text-brand-navy hover:bg-surface-subtle sm:text-base">
                            <span>
                                <span class="mr-2 rounded border border-border bg-surface-subtle px-2 py-0.5 text-[11px] font-medium text-ink-muted">{{ $faq['group'] }}</span>
                                {{ $faq['question'] }}
                            </span>
                            <span class="shrink-0 text-brand-blue transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                        </summary>
                        <div class="border-t border-border bg-surface-subtle/50 px-5 py-4 text-sm leading-relaxed text-ink-secondary">
                            {{ $faq['answer'] }}
                        </div>
                    </details>
                @endforeach
            </div>

            <div class="mt-10 flex flex-col items-start justify-between gap-4 rounded-lg border border-border bg-surface-subtle p-6 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-base font-semibold text-brand-navy">Pertanyaan Anda belum terjawab?</h2>
                    <p class="mt-1 text-sm text-ink-secondary">Tim kami siap membantu lewat WhatsApp resmi atau formulir kontak.</p>
                </div>
                <div class="flex shrink-0 flex-wrap gap-3">
                    <x-ui.button
                        href="{{ 'https://wa.me/'.config('yajasa.brand.whatsapp_number').'?text='.rawurlencode('Halo YaJasa, saya membutuhkan bantuan mengenai layanan di yajasa.id.') }}"
                        variant="accent"
                        size="sm"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Chat WhatsApp
                    </x-ui.button>
                    <x-ui.button href="{{ route('pages.contact') }}" variant="outline" size="sm" class="rounded-xl">Kirim Pesan</x-ui.button>
                    <x-ui.button href="{{ route('partner.register') }}" variant="navy" size="sm" class="rounded-xl">Gabung Mitra</x-ui.button>
                </div>
            </div>
        </div>
    </section>
@endsection
