<div id="default-carousel" class="relative w-full min-h-screen group" data-carousel="slide">
    <div class="relative min-h-screen overflow-hidden ">
        
        <!-- Images with dark overlay -->
        @foreach($images ?? [] as $index => $image)
        <div class="hidden duration-700 ease-in-out" data-carousel-item>
            <img src="{{ $image }}" class="absolute block w-full h-full object-cover" alt="Slide {{ $index + 1 }}">
            <!-- Dark overlay lebih gelap -->
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm z-10"></div>
        </div>
        @endforeach

        <!-- Text Content - Pastikan z-index lebih tinggi -->
        <div class="absolute inset-0 flex items-center justify-center z-50 w-full">
            <div class="text-center px-8 max-w-3xl mx-4">
                <h5 class="mb-3 text-xl md:text-5xl tracking-tight font-semibold text-white" >
                    {{ $headText ?? 'Pake headText di sini' }}
                </h5>
                <p class="mb-6 text-base text-white md:text-4xl">
                    {{ $subText ?? 'Pake subText di sini' }} 
                    @if(isset($brText) && $brText)
                    <br>{{ $brText }}
                    @endif
                </p>
            </div>
        </div>
    </div>
    
    <!-- Slider indicators -->
    <div class="absolute z-50 flex -translate-x-1/2 bottom-8 left-1/2 space-x-3 rtl:space-x-reverse">
        @foreach($images ?? [] as $index => $image)
        <button type="button" class="w-3 h-3 rounded-full bg-white/70 hover:bg-white transition-all" 
                aria-current="{{ $index === 0 ? 'true' : 'false' }}" 
                aria-label="Slide {{ $index + 1 }}" 
                data-carousel-slide-to="{{ $index }}">
        </button>
        @endforeach
    </div>
    
    <!-- Slider controls -->
    <button type="button" class="absolute top-0 start-0 z-50 flex items-center justify-center h-full px-4 cursor-pointer opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none" data-carousel-prev>
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 hover:bg-white/50 focus:ring-4 focus:ring-white focus:outline-none transition-all">
            <svg class="w-5 h-5 text-white rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 19-7-7 7-7"/>
            </svg>
            <span class="sr-only">Previous</span>
        </span>
    </button>
    <button type="button" class="absolute top-0 end-0 z-50 flex items-center justify-center h-full px-4 cursor-pointer opacity-0 group-hover:opacity-100 transition-opacity duration-300 focus:outline-none" data-carousel-next>
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/30 hover:bg-white/50 focus:ring-4 focus:ring-white focus:outline-none transition-all">
            <svg class="w-5 h-5 text-white rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/>
            </svg>
            <span class="sr-only">Next</span>
        </span>
    </button>
</div>