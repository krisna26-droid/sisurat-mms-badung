{{-- Kop lembaga: susunan mengikuti kop surat resmi (lambang, nama lembaga, garis ganda). --}}
@props(['ringkas' => false])

<div {{ $attributes }}>
    <div class="flex items-center gap-4 {{ $ringkas ? 'pb-4' : 'pb-4 sm:gap-6 sm:pb-6' }}">
        <x-logo alt="Lambang Majelis Madya Subak Kabupaten Badung" class="{{ $ringkas ? 'size-14' : 'size-16 sm:size-24' }}" />
        <p class="font-bold text-ink {{ $ringkas ? 'text-[0.9375rem] leading-snug' : 'text-base leading-snug sm:text-2xl sm:leading-tight' }}">
            MAJELIS MADYA SUBAK<br>KABUPATEN BADUNG
        </p>
    </div>
    <div class="garis-kop" aria-hidden="true"></div>
</div>
