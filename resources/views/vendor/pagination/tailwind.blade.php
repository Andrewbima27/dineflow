@if ($paginator->hasPages())

    <div class="flex items-center justify-center mt-20">

        <nav class="flex items-center gap-2 px-3 py-3 rounded-3xl
                    bg-white/70 backdrop-blur-2xl
                    border border-white/20
                    shadow-xl shadow-slate-200/50">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())

                <span class="w-12 h-12 flex items-center justify-center rounded-xl text-slate-300">

                    <i data-lucide="chevron-left" class="w-3 h-3"></i>

                </span>

            @else

                <a href="{{ $paginator->previousPageUrl() }}"
                   class="w-12 h-12 flex items-center justify-center rounded-xl text-slate-600 hover:bg-blue-600 hover:text-white transition-all duration-300">

                    <i data-lucide="chevron-left" class="w-3 h-3"></i>

                </a>

            @endif

            {{-- Pages --}}
            @foreach ($elements as $element)

                @if (is_string($element))

                    <span class="px-4 text-slate-400">

                        {{ $element }}

                    </span>

                @endif

                @if (is_array($element))

                    @foreach ($element as $page => $url)

                        @if ($page == $paginator->currentPage())

                            <span class="w-12 h-12 flex items-center justify-center rounded-xl
                                         bg-blue-600 text-white font-bold
                                         shadow-lg shadow-blue-500/30">

                                {{ $page }}

                            </span>

                        @else

                            <a href="{{ $url }}"
                               class="w-12 h-12 flex items-center justify-center rounded-xl
                                      text-slate-600 hover:bg-white hover:shadow-md hover:text-blue-600
                                      transition-all duration-300">

                                {{ $page }}

                            </a>

                        @endif

                    @endforeach

                @endif

            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())

                <a href="{{ $paginator->nextPageUrl() }}"
                   class="w-12 h-12 flex items-center justify-center rounded-xl text-slate-600 hover:bg-blue-600 hover:text-white transition-all duration-300">

                    <i data-lucide="chevron-right" class="w-3 h-3"></i>

                </a>

            @else

                <span class="w-12 h-12 flex items-center justify-center rounded-xl text-slate-300">

                    <i data-lucide="chevron-right" class="w-3 h-3"></i>

                </span>

            @endif

        </nav>

    </div>

@endif
