@foreach ($data['services'] as $k => $item)
    <div id="modal-portofolio-{{ $item['id'] }}" class="fixed top-0 inset-x-0 z-[999] hidden" data-modal>
        <div class="relative w-full h-dvh flex flex-col pointer-events-none">
            <div class="max-h-full flex flex-col pt-[var(--space-header)] mt-auto shrink-0 | lg:py-16 lg:my-auto">
                <div class="grow flex flex-col max-w-screen-2xl mx-auto | lg:px-8 | xl:px-8 | 2xl:px-0">
                    <div class="max-h-full grid gap-4 | lg:grid-cols-12">
                        <div class="max-h-full grid-item col-span-full | lg:col-span-6 lg:col-start-4">
                            <div class="max-h-full flex flex-col relative bg-dark-100 rounded-t-md pointer-events-auto | lg:rounded-md lg:pt-0 | dark:bg-dark-900"
                                data-modal-content>
                                <div class="absolute top-0 right-0 p-1.5 z-10">
                                    <button type="button" class="btn btn-xs btn-icon btn-dark | dark:btn-white"
                                        data-nav-hover data-modal-hide>
                                        <svg class="icon icon-stroke" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M19.0005 4.99988L5.00045 18.9999M5.00045 4.99988L19.0005 18.9999"
                                                stroke="#141B34" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="flex flex-col pt-4 shrink-0 | lg:pt-0">
                                    <div class="py-4 px-3 | lg:p-8 lg:pr-10">
                                        <div class="flex flex-col items-start gap-4">
                                            @if ($item->fieldLang()['category'])
                                                <div class="badge badge-dark | dark:badge-white">
                                                    <span>{{ $item->fieldLang()['category'] }}</span>
                                                </div>
                                            @endif
                                            <h5
                                                class="text-3xl font-title font-bold tracking-tight uppercase leading-none text-balance">
                                                {{ $item->fieldLang()['title'] }}</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="grow max-h-full overflow-auto" data-lenis-prevent>
                                    <div class="py-4 px-3 | lg:p-8">
                                        <div class="grid gap-6 gap-y-8 | lg:grid-cols-12">
                                            <div class="grid-item col-span-full | lg:col-span-6">
                                                <div class="flex flex-col gap-2">
                                                    <h6 class="text-[11px] text-dark-400 truncate">Client.</h6>
                                                    <h5 class="text-sm font-bold tracking-tight text-balance">
                                                        {{ $item->fieldLang()['client'] }}</h5>
                                                </div>
                                            </div>
                                            <div class="grid-item col-span-full | lg:col-span-6">
                                                <div class="flex flex-col gap-2">
                                                    <h6 class="text-[11px] text-dark-400 truncate">Project Schedule.
                                                    </h6>
                                                    <h5 class="text-sm font-bold tracking-tight text-balance">
                                                        {{ $item->fieldLang()['project_schedule'] }}</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="py-4 px-3 | lg:p-8">
                                        <article class="post-entry">
                                            <img src="{{ $item['file_src'] }}" alt="">
                                            {!! $item->fieldLang()['description'] !!}
                                        </article>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
