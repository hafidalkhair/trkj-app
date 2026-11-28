<x-app-layout>
    @if($storyChapters->count() > 0)
        @php
            $storyChaptersJs = $storyChapters->map(fn($c) => [
                'title' => $c->title,
                'text' => $c->text,
                'image' => asset('storage/' . $c->image),
            ])->values();
        @endphp
        <!-- 0. STORY INTRO (Sticky Scroll Reveal) -->
        <section class="relative bg-slate-950"
                 x-data="storyIntro({{ \Illuminate\Support\Js::from($storyChaptersJs) }})"
                 style="height: {{ $storyChapters->count() * 100 }}vh">

            <div class="sticky top-0 h-screen w-full overflow-hidden flex items-center justify-center">
                <!-- Crossfading background images -->
                <template x-for="(chapter, i) in chapters" :key="i">
                    <img :src="chapter.image" :alt="chapter.title"
                         class="absolute inset-0 w-full h-full object-cover transition-opacity duration-[1400ms] ease-in-out"
                         :class="active === i ? 'opacity-100' : 'opacity-0'">
                </template>
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/50 to-slate-950/20"></div>

                <!-- Crossfading text -->
                <div class="relative z-10 w-full">
                    <template x-for="(chapter, i) in chapters" :key="i">
                        <div x-show="active === i"
                             x-transition:enter="transition ease-out duration-700 delay-200"
                             x-transition:enter-start="opacity-0 translate-y-6"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-300"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-4"
                             class="absolute inset-0 flex flex-col items-center justify-center text-center px-6">
                            <span class="text-blue-300/80 font-mono text-xs tracking-[0.3em] uppercase mb-5"
                                  x-text="String(i + 1).padStart(2, '0') + ' / ' + String(chapters.length).padStart(2, '0')"></span>
                            <h2 class="text-3xl md:text-6xl font-bold text-white mb-6 leading-tight max-w-3xl" x-text="chapter.title"></h2>
                            <p class="text-slate-300 text-base md:text-lg leading-relaxed max-w-xl" x-text="chapter.text"></p>
                        </div>
                    </template>
                </div>

                <!-- Progress dots -->
                <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex gap-2 z-20">
                    <template x-for="(chapter, i) in chapters" :key="i">
                        <div class="h-1 rounded-full transition-all duration-500" :class="active === i ? 'w-8 bg-blue-400' : 'w-1.5 bg-white/25'"></div>
                    </template>
                </div>

                <!-- Scroll cue, shown once the last chapter is reached -->
                <div x-show="active === chapters.length - 1"
                     x-transition.opacity.duration.700
                     class="absolute bottom-24 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-white/60 z-20">
                    <span class="text-[10px] uppercase tracking-[0.2em]">Masuk ke Beranda</span>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                </div>
            </div>

            <!-- Invisible scroll-position triggers, one per chapter -->
            <div class="absolute inset-0 pointer-events-none">
                <template x-for="(chapter, i) in chapters" :key="i">
                    <div class="h-screen" x-intersect.threshold.50="active = i"></div>
                </template>
            </div>
        </section>
    @endif

    <!-- 1. HERO SECTION -->
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden">

        <!-- Background Slider -->
        <div class="absolute inset-0 z-0 bg-slate-900" x-data="{ activeSlide: 0, slides: {{ $latestPhotos->pluck('photos')->flatten()->take(5)->pluck('image_path')->map(fn($p) => asset('storage/' . $p)) }} }" x-init="setInterval(() => { activeSlide = activeSlide === slides.length - 1 ? 0 : activeSlide + 1 }, 6000)">
            <template x-for="(slide, index) in slides" :key="index">
                <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out"
                    :class="{ 'opacity-100': activeSlide === index, 'opacity-0': activeSlide !== index }">
                    <!-- Object-center penting agar wajah tidak terpotong di mobile -->
                    <img :src="slide" class="w-full h-full object-cover object-center animate-ken-burns"
                        alt="Hero Background">
                    <div
                        class="absolute inset-0 bg-gradient-to-b from-slate-950/80 via-slate-900/40 to-slate-50 dark:to-slate-950">
                    </div>
                </div>
            </template>
        </div>

        <!-- Hero Content -->
        <div class="relative z-10 text-center px-6 max-w-5xl mx-auto pt-32 md:pt-48 pb-24">
            <span
                class="inline-block py-2 px-4 rounded-full bg-white/10 border border-white/20 text-white text-sm font-semibold mb-6 backdrop-blur-sm animate__animated animate__fadeInDown shadow-lg tracking-widest">
                CLASS OF {{ date('Y') }}
            </span>

            <!-- Responsive Typography untuk Clash Display -->
            <h1
                class="text-4xl sm:text-5xl md:text-7xl lg:text-8xl font-bold text-white mb-6 tracking-tight leading-tight animate__animated animate__fadeInUp animate__delay-1s drop-shadow-2xl">
                Creating Memories <br>
                Building Futures.
            </h1>

            <p
                class="text-base sm:text-lg md:text-xl text-slate-200 max-w-2xl mx-auto mb-10 font-light leading-relaxed animate__animated animate__fadeInUp animate__delay-2s drop-shadow-md px-4">
                Welcome to the official digital portfolio of our class. A collection of moments, achievements, and the
                beautiful journey we share together.
            </p>

            <div
                class="flex flex-col sm:flex-row gap-4 justify-center animate__animated animate__fadeInUp animate__delay-3s px-4">
                <a href="{{ route('gallery') }}"
                    class="w-full sm:w-auto px-8 py-4 bg-blue-600 rounded-full text-white font-semibold shadow-md transition-colors hover:bg-blue-700">
                    Explore Gallery
                </a>
                <a href="{{ route('structure') }}"
                    class="w-full sm:w-auto px-8 py-4 rounded-full border border-white/30 text-white font-semibold hover:bg-white/10 backdrop-blur-md transition-colors flex justify-center items-center">
                    Our Team
                </a>
            </div>
        </div>

        <div class="absolute bottom-12 left-1/2 transform -translate-x-1/2 text-white/70">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3">
                </path>
            </svg>
        </div>
    </section>

    <!-- 2. STATS BAR -->

<!-- 2. STATS BAR -->
    <div class="relative z-20 -mt-24 px-6">
        <div class="max-w-5xl mx-auto bg-white dark:bg-slate-800 rounded-3xl shadow-2xl border border-slate-100 dark:border-slate-700 p-8 md:p-12 flex flex-col md:flex-row justify-around text-center backdrop-blur-xl bg-opacity-95 dark:bg-opacity-95 gap-8 md:gap-0">

            <!-- ESTABLISHED -->
            <div class="p-2">
                <h3 class="text-4xl md:text-5xl font-bold text-blue-600 dark:text-blue-400">{{ 2023 }}</h3>
                <p class="text-xs md:text-sm text-slate-500 uppercase tracking-widest font-bold mt-2">Angkatan</p>
            </div>

            <div class="w-px bg-slate-200 dark:bg-slate-700 hidden md:block h-20 self-center"></div>
            <div class="h-px bg-slate-200 dark:bg-slate-700 w-full block md:hidden"></div>

            <!-- MEMBERS -->
            <div class="p-2">
                <h3 class="text-4xl md:text-5xl font-bold text-blue-600 dark:text-blue-400">{{ $totalMembers }}</h3>
                <p class="text-xs md:text-sm text-slate-500 uppercase tracking-widest font-bold mt-2">Members</p>
            </div>

            <div class="w-px bg-slate-200 dark:bg-slate-700 hidden md:block h-20 self-center"></div>
            <div class="h-px bg-slate-200 dark:bg-slate-700 w-full block md:hidden"></div>

            <!-- ALBUMS -->
            <div class="p-2">
                <h3 class="text-4xl md:text-5xl font-bold text-blue-600 dark:text-blue-400">{{ $totalCategories }}</h3>
                <p class="text-xs md:text-sm text-slate-500 uppercase tracking-widest font-bold mt-2">Albums</p>
            </div>

        </div>
    </div>



    <!-- 4. LATEST ALBUMS -->
    <section id="gallery" class="py-32 px-6 bg-slate-50 dark:bg-slate-950">
        <div class="max-w-screen-xl mx-auto">
            <div class="text-center mb-20">
                <h2 class="text-3xl md:text-5xl font-bold text-slate-900 dark:text-white mb-6">
                    Captured Moments
                </h2>
                <div class="w-24 h-1.5 bg-blue-500 mx-auto rounded-full mb-8"></div>
                <p class="text-lg md:text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed">
                    A glimpse into our latest activities and unforgettable events.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($latestPhotos as $category)
                    <div class="group relative w-full aspect-[4/3] rounded-3xl overflow-hidden cursor-pointer border border-slate-200 dark:border-slate-800">

                        <img src="{{ asset('storage/' . $category->cover_image) }}" alt="{{ $category->name }}"
                            class="absolute inset-0 w-full h-full object-cover object-center">

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent">
                        </div>

                        <div class="absolute bottom-0 left-0 w-full p-6 md:p-8">
                            <div class="flex items-center gap-3 mb-4">
                                @if ($category->created_at->gt(now()->subDays(30)))
                                    <span
                                        class="bg-blue-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">NEW</span>
                                @endif
                                <span
                                    class="text-slate-200 text-xs uppercase tracking-widest font-semibold">{{ $category->created_at->format('M Y') }}</span>
                            </div>
                            <h3 class="text-2xl md:text-3xl font-bold text-white mb-3 leading-tight">
                                {{ $category->name }}</h3>
                            <p class="text-slate-300 text-sm line-clamp-2 mb-6 leading-relaxed">
                                {{ $category->description }}
                            </p>
                            <a href="{{ route('gallery') }}"
                                class="inline-flex items-center text-blue-300 font-bold tracking-wide transition-colors hover:text-blue-200">
                                VIEW ALBUM
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 5. QUOTE SECTION -->
    <section class="py-32 md:py-40 relative bg-slate-950 flex items-center justify-center">
        <div class="max-w-5xl mx-auto px-6 text-center relative z-10">
            <svg class="w-16 h-16 md:w-20 md:h-20 text-blue-400/40 mx-auto mb-8 md:mb-12" fill="currentColor"
                viewBox="0 0 24 24">
                <path
                    d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11C14.017 11.5523 13.5693 12 13.017 12H12.017V5H22.017V15C22.017 18.3137 19.3307 21 16.017 21H14.017ZM5.01697 21L5.01697 18C5.01697 16.8954 5.9124 16 7.01697 16H10.017C10.5693 16 11.017 15.5523 11.017 15V9C11.017 8.44772 10.5693 8 10.017 8H6.01697C5.46468 8 5.01697 8.44772 5.01697 9V11C5.01697 11.5523 4.56925 12 4.01697 12H3.01697V5H13.017V15C13.017 18.3137 10.3307 21 7.01697 21H5.01697Z">
                </path>
            </svg>

            <h2 class="text-2xl sm:text-4xl md:text-5xl lg:text-6xl font-medium italic text-white leading-relaxed mb-8 md:mb-12 px-4">
                "We are not just a class, we are a story waiting to be told. Every laugh, every challenge, every success
                binds us closer."
            </h2>

            <div class="flex items-center justify-center gap-6">
                <div class="w-12 md:w-16 h-px bg-blue-400/50"></div>
                <span class="text-blue-200 font-bold tracking-[0.2em] uppercase text-xs md:text-sm">Class
                    Representative</span>
                <div class="w-12 md:w-16 h-px bg-blue-400/50"></div>
            </div>
        </div>
    </section>

    <!-- 6. LEADERSHIP TEAM -->
    <section class="py-32 px-6">
        <div class="max-w-screen-xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-end mb-20">
                <div>
                    <h2 class="text-3xl md:text-5xl font-bold text-slate-900 dark:text-white mb-4">Meet the Leaders
                    </h2>
                    <p class="text-lg text-slate-500">The people working behind the scenes.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                @foreach ($members as $member)
                    @if (in_array($member->position, ['komisaris', 'sekretaris', 'bendahara']))
                        <div class="bg-white dark:bg-slate-800 rounded-3xl p-8 border border-slate-100 dark:border-slate-700 shadow-md">
                            <div class="flex items-center gap-6">
                                <div
                                    class="relative w-20 h-20 md:w-24 md:h-24 rounded-full overflow-hidden border-4 border-blue-50 dark:border-blue-900 shrink-0">
                                    <img src="{{ $member->profile_image ? asset('storage/' . $member->profile_image) : asset('images/default-avatar.png') }}"
                                        class="w-full h-full object-cover object-center"
                                        alt="Leader">
                                </div>
                                <div>
                                    <h3 class="text-lg md:text-xl font-bold text-slate-900 dark:text-white">
                                        {{ $member->full_name }}</h3>
                                    <span
                                        class="block text-blue-600 dark:text-blue-400 text-xs font-bold mt-1.5 uppercase tracking-[0.15em]">
                                        {{ $member->position }}
                                    </span>
                                </div>
                            </div>
                            <div class="mt-8 pt-8 border-t border-slate-100 dark:border-slate-700">
                                <p class="text-slate-500 text-base italic leading-relaxed">
                                    "{{ Str::limit($member->favorite_quote ?? 'Always do your best.', 80) }}"</p>
                            </div>
                        </div>
                    @endif
                @endforeach
                <a href="{{ route('structure') }}"
                    class="text-blue-600 font-bold text-lg mt-8 md:mt-0 flex items-center transition-colors hover:text-blue-800">
                    See Full Structure
                </a>
            </div>
        </div>
    </section>
    <!-- 7. FEATURED MESSAGES -->
    <section class="py-32 px-6 bg-white dark:bg-slate-950">
        <div class="max-w-screen-xl mx-auto">

            <!-- Title -->
            <div class="text-center mb-20">
                <h2 class="text-3xl md:text-5xl font-bold text-slate-900 dark:text-white mb-6">
                    Voices & Messages
                </h2>
                <div class="w-24 h-1.5 bg-blue-500 mx-auto rounded-full mb-8"></div>
                <p class="text-lg md:text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed">
                    Special messages chosen by our team to highlight thoughts, appreciation, and gratitude.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                @foreach ($testimonials as $msg)
                    <div
                        class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl p-8 shadow-md">

                        <div class="flex items-center gap-4 mb-6">
                            <div
                                class="w-12 h-12 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold shadow">
                                {{ strtoupper(substr($msg->name, 0, 1)) }}
                            </div>

                            <div>
                                <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ $msg->name }}</h3>
                                <span class="text-xs text-slate-500">{{ $msg->email }}</span>
                            </div>
                        </div>

                        <span
                            class="inline-block bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow mb-4">
                            {{ $msg->subject }}
                        </span>

                        <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed mb-6 italic">
                            "{{ $msg->message }}"
                        </p>

                        <div class="text-right text-xs text-slate-400 font-semibold">
                            {{ $msg->created_at->diffForHumans() }}
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    @push('head-styles')
        <style>
            @keyframes ken-burns {
                0% {
                    transform: scale(1);
                }

                100% {
                    transform: scale(1.1);
                }
            }

            .animate-ken-burns {
                animation: ken-burns 12s ease-out infinite alternate;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            function storyIntro(chapters) {
                return {
                    chapters: chapters,
                    active: 0,
                }
            }
        </script>
    @endpush
</x-app-layout>
