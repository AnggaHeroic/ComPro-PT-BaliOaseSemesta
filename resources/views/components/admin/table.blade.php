{{-- Props: headers (array label kolom; semua judul rata tengah; atau isi lewat slot bernama "head" berisi <th> bila perlu perataan khusus), bare (true = tanpa bingkai sendiri, untuk di dalam kartu). Slot: baris <tr> pada tbody. --}}
@props(['headers' => [], 'bare' => false])
<div @class(['overflow-x-auto', 'border border-navy/10 bg-white' => ! $bare])>
    <table class="min-w-full divide-y divide-navy/10 text-left text-sm">
        <thead class="bg-navy-tint text-[11px] font-bold uppercase tracking-[0.14em] text-muted">
            <tr>
                @isset($head)
                    {{ $head }}
                @else
                    @foreach ($headers as $header)
                        <th scope="col" class="px-4 py-3 text-center">{{ $header }}</th>
                    @endforeach
                @endisset
            </tr>
        </thead>
        <tbody class="divide-y divide-navy/10 text-ink [&>tr]:transition-colors [&>tr:hover]:bg-navy-tint/60">{{ $slot }}</tbody>
    </table>
</div>
