@if ($paginator->count() > 1)
    <div class="flex mt-16 lg:justify-center">
        <div class="flex items-center gap-8 grow | lg:gap-16 lg:grow-0">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <a href="#!" class="btn btn-sm btn-icon btn-dark btn-outline | dark:btn-white" data-hover-effect
                    disabled>
                    <svg class="icon icon-stroke icon-left" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 6L9 12L15 18" stroke="#141B34" stroke-width="1.5" stroke-miterlimit="16" />
                    </svg>
                </a>
            @else
                <a href="{{ $paginator->previousPageUrl() . '&' . urldecode(http_build_query(request()->except('page'))) }}"
                    class="btn btn-sm btn-icon btn-dark btn-outline | dark:btn-white" data-hover-effect>
                    <svg class="icon icon-stroke icon-left" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 6L9 12L15 18" stroke="#141B34" stroke-width="1.5" stroke-miterlimit="16" />
                    </svg>
                </a>
            @endif

            <h6 class="text-[13px] font-mono font-bold tracking-wider grow text-center lg:hidden">Page
                {{ $paginator->currentPage() }} of {{ $paginator->total() }}</h6>

            <ul class="hidden items-center gap-2 grow lg:flex lg:grow-0">
                @php
                    $startPage = max(min($paginator->currentPage() - 1, $paginator->lastPage() - 4), 1);
                    $endPage = min(max($paginator->currentPage() + 1, 4), $paginator->lastPage());
                @endphp

                @if ($startPage > 1)
                    <li class="inline-flex">
                        <a href="{{ $paginator->url(1) . '&' . urldecode(http_build_query(request()->except('page'))) }}"
                            class="relative inline-flex text-dark-400 py-2.5 px-2 transition-colors duration-700 ease-custom hover:text-dark-900 before:absolute before:bottom-0 before:inset-x-0 before:h-0.5 before:bg-primary-500 before:scale-x-0 before:origin-center before:transition-transform before:duration-700 before:ease-custom hover:before:scale-x-100 [&.is-active]:text-dark-900 [&.is-active]:before:scale-x-100 | dark:text-dark-500 dark:hover:text-white dark:[&.is-active]:text-white">
                            <span class="text-[13px] leading-4 font-mono font-bold tracking-wider uppercase">1</span>
                        </a>
                    </li>
                    @if ($startPage > 2)
                        <li class="inline-flex">
                            <a href="#"
                                class="relative inline-flex text-dark-400 py-2.5 px-2 transition-colors duration-700 ease-custom hover:text-dark-900 before:absolute before:bottom-0 before:inset-x-0 before:h-0.5 before:bg-primary-500 before:scale-x-0 before:origin-center before:transition-transform before:duration-700 before:ease-custom hover:before:scale-x-100 [&.is-active]:text-dark-900 [&.is-active]:before:scale-x-100 | dark:text-dark-500 dark:hover:text-white dark:[&.is-active]:text-white [&[disabled]]:pointer-events-none"
                                disabled>
                                <span
                                    class="text-[13px] leading-4 font-mono font-bold tracking-wider uppercase">...</span>
                            </a>
                        </li>
                    @endif
                @endif

                @for ($i = $startPage; $i <= $endPage; $i++)
                    <li class="inline-flex">
                        <a href="{{ $paginator->url($i) . '&' . urldecode(http_build_query(request()->except('page'))) }}"
                            class="relative inline-flex text-dark-400 py-2.5 px-2 transition-colors duration-700 ease-custom hover:text-dark-900 before:absolute before:bottom-0 before:inset-x-0 before:h-0.5 before:bg-primary-500 before:scale-x-0 before:origin-center before:transition-transform before:duration-700 before:ease-custom hover:before:scale-x-100 [&.is-active]:text-dark-900 [&.is-active]:before:scale-x-100 | dark:text-dark-500 dark:hover:text-white dark:[&.is-active]:text-white {{ $paginator->currentPage() == $i ? 'is-active' : '' }}">
                            <span class="text-[13px] leading-4 font-mono font-bold tracking-wider uppercase">{{ $i }}</span>
                        </a>
                    </li>
                @endfor

                @if ($endPage < $paginator->lastPage())
                    @if ($endPage < $paginator->lastPage() - 1)
                        <li class="inline-flex">
                            <a href="#"
                                class="relative inline-flex text-dark-400 py-2.5 px-2 transition-colors duration-700 ease-custom hover:text-dark-900 before:absolute before:bottom-0 before:inset-x-0 before:h-0.5 before:bg-primary-500 before:scale-x-0 before:origin-center before:transition-transform before:duration-700 before:ease-custom hover:before:scale-x-100 [&.is-active]:text-dark-900 [&.is-active]:before:scale-x-100 | dark:text-dark-500 dark:hover:text-white dark:[&.is-active]:text-white [&[disabled]]:pointer-events-none"
                                disabled>
                                <span
                                    class="text-[13px] leading-4 font-mono font-bold tracking-wider uppercase">...</span>
                            </a>
                        </li>
                    @endif
                    <li class="inline-flex">
                        <a href="{{ $paginator->url($paginator->lastPage()) . '&' . urldecode(http_build_query(request()->except('page'))) }}"
                            class="relative inline-flex text-dark-400 py-2.5 px-2 transition-colors duration-700 ease-custom hover:text-dark-900 before:absolute before:bottom-0 before:inset-x-0 before:h-0.5 before:bg-primary-500 before:scale-x-0 before:origin-center before:transition-transform before:duration-700 before:ease-custom hover:before:scale-x-100 [&.is-active]:text-dark-900 [&.is-active]:before:scale-x-100 | dark:text-dark-500 dark:hover:text-white dark:[&.is-active]:text-white">
                            <span class="text-[13px] leading-4 font-mono font-bold tracking-wider uppercase">{{ $paginator->lastPage() }}</span>
                        </a>
                    </li>
                @endif
            </ul>

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() . '&' . urldecode(http_build_query(request()->except('page'))) }}"
                    class="btn btn-sm btn-icon btn-dark btn-outline | dark:btn-white" data-hover-effect>
                    <svg class="icon icon-stroke icon-right" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 6L15 12L9 18" stroke="#141B34" stroke-width="1.5" stroke-miterlimit="16" />
                    </svg>
                </a>
            @else
                <a href="#!" class="btn btn-sm btn-icon btn-dark btn-outline | dark:btn-white" data-hover-effect
                    disabled>
                    <svg class="icon icon-stroke icon-right" viewBox="0 0 24 24" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 6L15 12L9 18" stroke="#141B34" stroke-width="1.5" stroke-miterlimit="16" />
                    </svg>
                </a>
            @endif
        </div>
    </div>
@endif
