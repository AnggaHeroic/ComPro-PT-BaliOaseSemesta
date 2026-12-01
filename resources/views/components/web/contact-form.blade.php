{{-- Props: to (alamat email tujuan, wajib), subject (perihal awal, default kosong). Formulir tanpa backend: membuka aplikasi email dengan pesan terisi (Alpine contactForm). --}}
@props(['to', 'subject' => ''])
<form x-data="contactForm(@js(['to' => $to, 'subject' => $subject]))" @submit.prevent="send()"
      {{ $attributes->class('border border-t-4 border-navy/10 border-t-brand bg-white p-6 shadow-sm shadow-navy/5 sm:p-8') }}>
    <div class="space-y-4">
        <x-ui.input name="nama" label="Nama" autocomplete="name" placeholder="Nama lengkap Anda" required x-model="form.name" />
        <div class="grid gap-4 sm:grid-cols-2">
            <x-ui.input name="email" type="email" label="Email" autocomplete="email" placeholder="nama@perusahaan.com" x-bind:required="! form.phone" x-model="form.email" />
            <x-ui.input name="telepon" type="tel" label="No. Telepon" autocomplete="tel" inputmode="tel" maxlength="20" placeholder="08xx xxxx xxxx" x-bind:required="! form.email" x-model="form.phone" />
        </div>
        <p class="text-xs leading-5 text-muted">Isi salah satu: email atau nomor telepon agar kami bisa menghubungi Anda kembali.</p>
        <x-ui.input name="perihal" label="Perihal" maxlength="100" placeholder="Mis. pertanyaan tentang penerbitan buku" required x-model="form.subject" />
        <x-ui.textarea name="pesan" label="Pesan" rows="5" placeholder="Tuliskan kebutuhan atau pertanyaan Anda" required x-model="form.message" />
    </div>

    <div class="mt-6">
        <x-ui.button type="submit" class="w-full sm:w-auto">
            <x-ui.icon name="mail" class="size-4" />
            Kirim lewat Email
        </x-ui.button>
    </div>
    <p class="mt-4 text-xs leading-5 text-muted">Tombol ini membuka aplikasi email Anda dengan pesan yang sudah terisi. Pesan baru terkirim setelah Anda menekan kirim di sana.</p>
</form>
