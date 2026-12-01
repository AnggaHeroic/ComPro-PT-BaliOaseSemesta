{{-- Props: tidak ada. Dialog peringatan perubahan belum tersimpan; dipasang sekali di layout admin. Aktif hanya di halaman dengan form [data-unsaved-guard]. Logika di resources/js/unsaved-guard.js. --}}
<div x-data="unsavedGuard" @keydown.escape.window="open = false">
    <div x-show="open" x-cloak role="alertdialog" aria-modal="true" aria-labelledby="unsaved-title"
         class="fixed inset-0 z-[55] flex items-center justify-center bg-navy-dark/60 p-4">
        <div class="absolute inset-0" @click="open = false" aria-hidden="true"></div>
        <div class="relative w-full max-w-md border-t-4 border-brand bg-white p-6 shadow-xl">
            <h2 id="unsaved-title" class="font-display text-lg font-bold text-navy">Perubahan belum disimpan</h2>
            <p class="mt-2 text-sm text-ink">Anda memiliki perubahan yang belum disimpan. Jika keluar sekarang, perubahan itu akan hilang.</p>
            <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">
                <button type="button" @click="leave()" class="inline-flex min-h-11 items-center justify-center border border-navy/20 px-6 py-3 text-sm font-semibold text-navy transition-colors hover:bg-navy-tint">Keluar tanpa menyimpan</button>
                <button type="button" @click="open = false" class="inline-flex min-h-11 items-center justify-center bg-brand px-6 py-3 text-sm font-semibold text-white transition-colors hover:bg-brand-dark">Tetap di halaman</button>
            </div>
        </div>
    </div>
</div>
