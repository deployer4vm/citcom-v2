@foreach ($data['services'] as $k => $item)
    <div class="grid-item col-span-full | lg:col-span-6">
        <article class="flex flex-col group">
            <figure class="relative aspect-[4/3] rounded overflow-clip shrink-0">
                <a href="javascript:;" data-modal-target="modal-portofolio-{{ $item['id'] }}">
                    <img src="{{ $item->file_src }}" alt=""
                        class="size-full object-cover scale-105 transition-transform duration-700 ease-custom group-hover:scale-100">
                    <div class="absolute inset-0 flex flex-col items-start justify-between p-4">
                        <div class="inline-flex ml-auto">
                            <div class="btn btn-icon btn-primary | max-lg:[clip-path:inset(0%_round_theme('borderRadius.DEFAULT'))]"
                                data-btn-square>
                                <svg class="icon icon-stroke icon-up-right | max-lg:!translate-x-0 max-lg:!translate-y-0"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.0053 6L18 6.00024L18 12.962M6 18L17.7111 6.28912" stroke="#141B34"
                                        stroke-width="1.5" />
                                </svg>
                            </div>
                        </div>
                        @if ($item->fieldLang()['category'])
                            <div class="badge badge-dark">
                                <span>{{ $item->fieldLang()['category'] }}</span>
                            </div>
                        @endif
                    </div>
                </a>
            </figure>
            <div class="relative p-4">
                <a href="javascript:;" class="flex flex-col gap-2"
                    data-modal-target="modal-portofolio-{{ $item['id'] }}">
                    <ul class="flex items-center justify-between">
                        <li class="inline-flex items-center">
                            <h6 class="text-[11px] text-dark-500">
                                {{ $item->fieldLang()['project_schedule'] }}</h6>
                        </li>
                    </ul>
                    <h5 class="text-sm font-bold tracking-tight text-balance line-clamp-2">
                        {{ $item->fieldLang()['title'] }}</h5>
                </a>
            </div>
        </article>
    </div>
@endforeach
