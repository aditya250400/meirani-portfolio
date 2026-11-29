@php
$mime = $media->mime_type ?? '';
$url = $media->getUrl();

$isImage = str_starts_with($mime, 'image/');
$isVideo = str_starts_with($mime, 'video/');
$isAudio = str_starts_with($mime, 'audio/');
@endphp

<div class="space-y-5">

    <div class="flex min-h-[300px] items-center justify-center overflow-hidden rounded-xl bg-gray-100 p-3 dark:bg-gray-950">

        @if ($isImage)

        <img
            src="{{ $url }}"
            alt="{{ $media->file_name }}"
            class="max-h-[65vh] max-w-full rounded-lg object-contain">

        @elseif ($isVideo)

        <video
            controls
            autoplay
            playsinline
            preload="metadata"
            class="max-h-[65vh] w-full rounded-lg">
            <source src="{{ $url }}" type="{{ $mime }}">
            Browser Anda tidak mendukung video.
        </video>

        @elseif ($isAudio)

        <div class="w-full max-w-xl p-8 space-y-5 text-center">

            <div class="flex items-center justify-center w-24 h-24 mx-auto rounded-full bg-primary-100 dark:bg-primary-500/20">
                <x-filament::icon
                    icon="heroicon-o-musical-note"
                    class="w-12 h-12 text-primary-600" />
            </div>

            <p class="text-lg font-semibold text-gray-800 dark:text-white">
                {{ $media->file_name }}
            </p>

            <audio
                controls
                preload="metadata"
                class="w-full">
                <source src="{{ $url }}" type="{{ $mime }}">
                Browser Anda tidak mendukung audio.
            </audio>
        </div>

        @else

        <div class="space-y-4 text-center">
            <x-filament::icon
                icon="heroicon-o-document"
                class="w-20 h-20 mx-auto text-gray-400" />

            <p class="font-medium text-gray-700 dark:text-gray-200">
                Preview tidak tersedia untuk jenis file ini.
            </p>

            <a
                href="{{ $url }}"
                target="_blank"
                rel="noopener noreferrer"
                class="text-primary-600 hover:underline">
                Download / Buka File
            </a>
        </div>

        @endif

    </div>

    <div class="grid grid-cols-2 gap-4 p-4 text-sm border border-gray-200 rounded-xl dark:border-gray-700">

        <div>
            <p class="text-gray-500">Nama File</p>
            <p class="font-medium text-gray-900 break-all dark:text-white">
                {{ $media->file_name }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Jenis File</p>
            <p class="font-medium text-gray-900 dark:text-white">
                {{ $mime }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Ukuran</p>
            <p class="font-medium text-gray-900 dark:text-white">
                {{ \Illuminate\Support\Number::fileSize($media->size) }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Koleksi</p>
            <p class="font-medium text-gray-900 dark:text-white">
                {{ $media->collection_name }}
            </p>
        </div>

        <div>
            <p class="text-gray-500">Tanggal Upload</p>
            <p class="font-medium text-gray-900 dark:text-white">
                {{ $media->created_at?->format('d M Y, H:i') }}
            </p>
        </div>

    </div>

</div>