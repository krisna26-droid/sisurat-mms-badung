@props(['id', 'title', 'action'])

{{-- Modal pembatalan surat (khusus Administrator), dipakai surat keluar dan surat masuk. --}}
<x-modal :id="$id" :title="$title" :open="$errors->has('alasan_batal')">
    <p class="text-sm">{{ $slot }}</p>
    <form id="form-{{ $id }}" method="POST" action="{{ $action }}" data-submit-once>
        @csrf
        <label for="alasan_batal" class="field-label">Alasan pembatalan <span class="required-mark">*</span></label>
        <textarea id="alasan_batal" name="alasan_batal" rows="3" required minlength="10" maxlength="500" class="field-input"
                  aria-describedby="alasan_batal-hint" @error('alasan_batal') aria-invalid="true" @enderror>{{ old('alasan_batal') }}</textarea>
        <p id="alasan_batal-hint" class="field-hint">Minimal 10 karakter, misalnya: salah memilih jenis surat.</p>
        <x-field-error name="alasan_batal" />
    </form>
    <x-slot:actions>
        <button type="button" class="btn btn-secondary" data-modal-close>Kembali</button>
        <button type="submit" form="form-{{ $id }}" class="btn btn-danger" data-loading-text="Memproses…">Batalkan surat</button>
    </x-slot:actions>
</x-modal>
