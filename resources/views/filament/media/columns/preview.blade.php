@php
$mime = $getRecord()->mime_type ?? '';
$url = $getRecord()->getUrl();

$isImage = str_starts_with($mime, 'image/');
$isVideo = str_starts_with($mime, 'video/');
$isAudio = str_starts_with($mime, 'audio/');
@endphp

<div class="w-full max-w-[220px]">
    @if ($isImage)
    <div class="overflow-hidden border border-gray-200 rounded-xl dark:border-gray-700">
        <img
            src="{{ $getRecord()->getUrl() }}"
            alt="{{ $getRecord()->file_name }}"
            loading="lazy"
            class="object-cover w-full h-32 transition duration-300 hover:scale-105">
    </div>

    @elseif ($isVideo)
    <div class="overflow-hidden rounded-xl bg-gray-950">
        <video
            controls
            preload="metadata"
            playsinline
            class="object-contain w-full h-32">
            <source src="{{ $url }}" type="{{ $mime }}">
            Browser Anda tidak mendukung video.
        </video>
    </div>

    @elseif ($isAudio)
    <div class="flex flex-col justify-center gap-3 p-3 border border-gray-200 min-h-32 rounded-xl bg-gray-50 dark:border-gray-700 dark:bg-gray-800">
        <div class="flex items-center gap-2">
            <div class="flex items-center justify-center w-10 h-10 rounded-full bg-primary-100 text-primary-600 dark:bg-primary-500/20">
                <x-filament::icon
                    icon="heroicon-o-musical-note"
                    class="w-5 h-5" />
            </div>

            <span class="text-xs font-semibold text-gray-700 dark:text-gray-200">
                Audio
            </span>
        </div>

        <audio
            controls
            preload="none"
            class="w-full">
            <source src="{{ $url }}" type="{{ $mime }}">
            Browser Anda tidak mendukung audio.
        </audio>
    </div>

    @else
    <div class="flex flex-col items-center justify-center h-32 gap-2 border border-gray-200 rounded-xl bg-gray-50 dark:border-gray-700 dark:bg-gray-800">
        <x-filament::icon
            icon="heroicon-o-document"
            class="w-10 h-10 text-gray-400" />

        <span class="max-w-full px-2 text-xs text-gray-500 truncate">
            {{ strtoupper(pathinfo($getRecord()->file_name, PATHINFO_EXTENSION)) ?: 'FILE' }}
        </span>
    </div>
    @endif
</div>