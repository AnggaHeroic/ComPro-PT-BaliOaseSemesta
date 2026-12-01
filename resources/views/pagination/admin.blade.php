{{-- Tampilan paginasi panel admin (dipasang sebagai tampilan bawaan di AppServiceProvider). Variabel dari Laravel: $paginator, $elements. --}}
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginasi" class="flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-muted">
            Menampilkan <span class="font-semibold text-navy">{{ $paginator->firstItem() }}</span>
            sampai <span class="font-semibold text-navy">{{ $paginator->lastItem() }}</span>
            dari <span class="font-semibold text-navy">{{ $paginator->total() }}</span>
        </p>

        <ul class="inline-flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <li><span aria-disabled="true" class="inline-flex size-9 cursor-not-allowed items-center justify-center border border-navy/10 text-navy/30"><x-ui.icon name="arrow-left" class="size-4" /></span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="inline-flex size-9 items-center justify-center border border-navy/15 bg-white text-navy transition-colors hover:border-navy hover:bg-navy hover:text-white"><x-ui.icon name="arrow-left" class="size-4" /></a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="inline-flex size-9 items-center justify-center text-sm text-muted">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span aria-current="page" class="inline-flex size-9 items-center justify-center border border-navy border-b-brand bg-navy text-sm font-bold text-white">{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="inline-flex size-9 items-center justify-center border border-navy/15 bg-white text-sm font-semibold text-navy transition-colors hover:border-navy hover:bg-navy hover:text-white">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="inline-flex size-9 items-center justify-center border border-navy/15 bg-white text-navy transition-colors hover:border-navy hover:bg-navy hover:text-white"><x-ui.icon name="arrow-right" class="size-4" /></a></li>
            @else
                <li><span aria-disabled="true" class="inline-flex size-9 cursor-not-allowed items-center justify-center border border-navy/10 text-navy/30"><x-ui.icon name="arrow-right" class="size-4" /></span></li>
            @endif
        </ul>
    </nav>
@endif
