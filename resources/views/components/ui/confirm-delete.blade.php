{{-- Props: action (URL DELETE, wajib), title (judul dialog), message (isi dialog). Slot = teks tombol (default "Hapus"). Atribut (class, dll.) diteruskan ke tombol pemicu. --}}
@props(['action', 'title' => 'Konfirmasi hapus', 'message' => 'Data yang dihapus tidak bisa dikembalikan. Lanjutkan?'])
<span x-data>
    <button type="button" @click="$dispatch('open-modal', @js('confirm-delete-'.md5($action)))"
            {{ $attributes->class('inline-flex min-h-9 items-center justify-center gap-2 border border-brand/30 bg-white px-3 text-xs font-semibold uppercase tracking-wider text-brand transition-colors hover:bg-brand hover:text-white') }}>{{ $slot->isEmpty() ? 'Hapus' : $slot }}</button>

    <x-ui.modal :name="'confirm-delete-'.md5($action)" :title="$title">
        <p>{{ $message }}</p>
        <form method="POST" action="{{ $action }}" class="mt-6 flex justify-end gap-3">
            @csrf
            @method('DELETE')
            <x-ui.button variant="secondary" @click="$dispatch('close-modal', @js('confirm-delete-'.md5($action)))">Batal</x-ui.button>
            <x-ui.button type="submit" variant="danger">Ya, hapus</x-ui.button>
        </form>
    </x-ui.modal>
</span>
