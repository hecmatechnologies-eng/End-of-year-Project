@props([
    'url' => url()->current(),
    'title' => 'Livestock listing on Tulime',
    'text' => 'Check out this animal listing on Tulime Livestock Marketplace',
])

@php
    $encodedUrl = rawurlencode($url);
    $encodedText = rawurlencode($text);
    $whatsappUrl = "https://wa.me/?text={$encodedText}%20{$encodedUrl}";
    $twitterUrl = "https://twitter.com/intent/tweet?text={$encodedText}&url={$encodedUrl}";
    $facebookUrl = "https://www.facebook.com/sharer/sharer.php?u={$encodedUrl}";
@endphp

<section
    x-data="{
        copied: false,
        tiktokCopied: false,
        copyLink() {
            navigator.clipboard.writeText('{{ $url }}');
            this.copied = true;
            setTimeout(() => this.copied = false, 2500);
        },
        shareTiktok() {
            const caption = '{{ addslashes($text) }} {{ $url }}';
            navigator.clipboard.writeText(caption);
            this.tiktokCopied = true;
            setTimeout(() => this.tiktokCopied = false, 3500);
            window.open('https://www.tiktok.com', '_blank');
        }
    }"
    class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200"
>
    <div class="flex items-center justify-between">
        <h3 class="text-base font-semibold text-gray-900">Share this animal</h3>
        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">
            Marketplace
        </span>
    </div>

    <p class="mt-1 text-xs text-gray-500">
        Share with potential buyers across social networks and farmer groups.
    </p>

    <!-- Social Action Grid -->
    <div class="mt-4 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
        <!-- TikTok -->
        <button
            type="button"
            @click="shareTiktok()"
            class="group flex flex-col items-center justify-center rounded-lg border border-gray-200 bg-black p-2.5 text-white transition hover:bg-neutral-800 focus:outline-none focus:ring-2 focus:ring-black focus:ring-offset-2"
            title="Copy caption & open TikTok"
        >
            <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.29 0 .58.04.85.12V9.4a6.33 6.33 0 0 0-.85-.06A6.34 6.34 0 0 0 3.14 15.7a6.34 6.34 0 0 0 10.82 4.49 6.3 6.3 0 0 0 1.86-4.5V8.8a8.28 8.28 0 0 0 5.23 1.88V7.24a4.84 4.84 0 0 1-1.46-.55Z"/>
            </svg>
            <span class="mt-1.5 text-xs font-semibold">TikTok</span>
        </button>

        <!-- WhatsApp -->
        <a
            href="{{ $whatsappUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            class="flex flex-col items-center justify-center rounded-lg bg-[#25D366] p-2.5 text-white transition hover:bg-[#20ba59] focus:outline-none focus:ring-2 focus:ring-[#25D366] focus:ring-offset-2"
            title="Share on WhatsApp"
        >
            <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2Zm.01 1.67c4.54 0 8.24 3.7 8.24 8.24 0 2.2-.86 4.27-2.42 5.82a8.19 8.19 0 0 1-5.82 2.42c-1.45 0-2.88-.38-4.14-1.11l-.3-.17-3.12.82.83-3.04-.2-.31a8.23 8.23 0 0 1-1.26-4.43c0-4.54 3.7-8.24 8.24-8.24Zm4.51 11.66c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.13-.56.13-.17.25-.65.81-.8 1-.15.19-.3.21-.55.08-.25-.13-1.07-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.15-.25-.02-.39.11-.51.11-.11.25-.29.38-.44.13-.15.17-.25.25-.42.08-.17.04-.32-.02-.44-.06-.13-.56-1.35-.77-1.85-.2-.49-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1.49-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.15-1.18-.06-.11-.23-.17-.48-.29Z"/>
            </svg>
            <span class="mt-1.5 text-xs font-semibold">WhatsApp</span>
        </a>

        <!-- X (formerly Twitter) -->
        <a
            href="{{ $twitterUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            class="flex flex-col items-center justify-center rounded-lg bg-gray-900 p-2.5 text-white transition hover:bg-black focus:outline-none focus:ring-2 focus:ring-gray-900 focus:ring-offset-2"
            title="Share on X"
        >
            <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
            </svg>
            <span class="mt-1.5 text-xs font-semibold">X (Twitter)</span>
        </a>

        <!-- Facebook -->
        <a
            href="{{ $facebookUrl }}"
            target="_blank"
            rel="noopener noreferrer"
            class="flex flex-col items-center justify-center rounded-lg bg-[#1877F2] p-2.5 text-white transition hover:bg-[#166fe5] focus:outline-none focus:ring-2 focus:ring-[#1877F2] focus:ring-offset-2"
            title="Share on Facebook"
        >
            <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073Z"/>
            </svg>
            <span class="mt-1.5 text-xs font-semibold">Facebook</span>
        </a>
    </div>

    <!-- Copy Link Input Field -->
    <div class="mt-4">
        <label for="share-url-input" class="sr-only">Listing link</label>
        <div class="relative flex items-center">
            <input
                id="share-url-input"
                type="text"
                readonly
                value="{{ $url }}"
                class="w-full rounded-lg border-gray-200 bg-gray-50 py-2 pl-3 pr-24 text-xs text-gray-600 focus:border-emerald-500 focus:bg-white focus:ring-emerald-500"
            />
            <button
                type="button"
                @click="copyLink()"
                class="absolute right-1 inline-flex items-center gap-1 rounded-md bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1"
            >
                <template x-if="!copied">
                    <span class="flex items-center gap-1">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375-9-9" />
                        </svg>
                        Copy
                    </span>
                </template>
                <template x-if="copied">
                    <span class="flex items-center gap-1 text-white">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Copied!
                    </span>
                </template>
            </button>
        </div>
    </div>

    <!-- Dynamic feedback banner -->
    <div x-show="tiktokCopied" x-cloak x-transition class="mt-2.5 rounded-md bg-neutral-900 p-2 text-center text-xs font-medium text-white shadow-sm">
        Link & listing details copied! Paste directly into your TikTok video caption.
    </div>

    <div x-show="copied" x-cloak x-transition class="mt-2.5 rounded-md bg-emerald-50 p-2 text-center text-xs font-medium text-emerald-800">
        Listing link copied to clipboard!
    </div>
</section>
