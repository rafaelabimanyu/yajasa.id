@props([
    'message' => '',
])

@php
    $whatsappNumber = config('yajasa.brand.whatsapp_number', '6281292059125');
    $phoneDisplay = config('yajasa.brand.phone_display', '0812-9205-9125');
    $defaultMessage = 'Halo YaJasa, saya ingin bertanya tentang layanan jasa yang tersedia di yajasa.id.';
    $finalMessage = $message !== '' ? $message : $defaultMessage;
    $href = 'https://wa.me/'.$whatsappNumber.'?text='.rawurlencode($finalMessage);
@endphp

<a
    href="{{ $href }}"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Hubungi WhatsApp resmi YaJasa di {{ $phoneDisplay }}"
    class="fixed bottom-4 right-4 z-30 inline-flex items-center gap-2 rounded-full bg-[#15803D] px-3.5 py-3 text-sm font-semibold text-white shadow-[var(--shadow-floating)] transition-colors hover:bg-[#166534] sm:bottom-5 sm:right-5 sm:px-4"
>
    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12.04 2a9.92 9.92 0 0 0-8.49 15.08L2 22l5.06-1.5A9.93 9.93 0 1 0 12.04 2Zm0 18.14a8.2 8.2 0 0 1-4.18-1.14l-.3-.18-3 .89.88-2.92-.2-.3A8.22 8.22 0 1 1 12.04 20.14Zm4.51-6.15c-.25-.12-1.46-.72-1.69-.8-.22-.08-.39-.12-.55.12-.17.25-.64.8-.78.97-.15.16-.29.18-.53.06a6.72 6.72 0 0 1-1.98-1.22 7.45 7.45 0 0 1-1.37-1.7c-.15-.25-.02-.38.11-.5.11-.11.24-.29.37-.43.12-.15.16-.25.24-.41.09-.17.04-.31-.02-.43-.06-.13-.55-1.34-.76-1.83-.2-.48-.4-.42-.55-.42h-.47c-.16 0-.43.06-.65.3-.23.25-.86.84-.86 2.05s.88 2.38 1 2.54c.12.17 1.73 2.64 4.19 3.7.59.25 1.04.4 1.4.51.59.19 1.12.16 1.54.1.47-.07 1.46-.6 1.66-1.17.21-.58.21-1.07.15-1.17-.07-.11-.23-.17-.47-.29Z" />
    </svg>
    <span class="hidden sm:inline">WhatsApp</span>
</a>
