{{-- Props: tabs (array dari FilterHelper::statusTabs: label, count, url, active, wajib). Tab status dengan hitungan, menempel di atas daftar. --}}
@props(['tabs'])
<nav class="flex flex-wrap gap-1 border-b border-navy/10 bg-white px-3" aria-label="Filter status">
    @foreach ($tabs as $tab)
        <a href="{{ $tab['url'] }}" @if ($tab['active']) aria-current="page" @endif
           class="-mb-px inline-flex items-center gap-2 border-b-2 border-transparent px-3 py-3 text-sm font-semibold text-muted transition-colors hover:text-navy aria-[current=page]:border-brand aria-[current=page]:font-bold aria-[current=page]:text-navy">
            {{ $tab['label'] }}
            <span class="px-1.5 py-0.5 text-[11px] font-bold {{ $tab['active'] ? 'bg-navy text-white' : 'bg-navy-tint text-muted' }}">{{ $tab['count'] }}</span>
        </a>
    @endforeach
</nav>
