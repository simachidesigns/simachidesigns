@extends('layouts.site')
@section('title', 'Services — Simachi Designs')

@section('content')
    <!-- HERO HEADER -->
    <header class="w-full bg-white pt-32 pb-20 px-6 md:px-12 border-b border-gray-200">
        <div class="max-w-[1400px] mx-auto">
            <p class="text-[#D19034] text-[11px] font-bold tracking-[0.25em] uppercase mb-6 flex items-center gap-3">
                <span class="w-8 h-[1px] bg-[#D19034]"></span>
                Services
            </p>
            <h1 class="font-serif text-5xl md:text-7xl text-[#111] mb-8 max-w-4xl leading-[1.1]">
                From the first idea to the finished floor.
            </h1>
            <p class="text-[#666] text-lg md:text-xl max-w-2xl leading-relaxed font-light">
                Stay with us for design only, for manufacturing against your drawings, or for a full design-and-build delivery.
            </p>
        </div>
    </header>

    <!-- SERVICES & SEGMENTS GRID -->
    <section class="w-full bg-[#FAFAF7] py-24 px-6 md:px-12">
        <div class="max-w-[1400px] mx-auto">
            
            <!-- Offerings -->
            <div class="mb-16">
                <h2 class="font-serif text-3xl text-[#111] mb-8">What we do</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($offerings as $service)
                        <a href="{{ route('services.show', $service) }}" class="group bg-white p-10 border border-gray-100 hover:border-[#D19034] transition-all duration-300 hover:shadow-xl hover:-translate-y-1 block">
                            <p class="text-[#D19034] text-[10px] font-bold tracking-[0.2em] uppercase mb-4">Offering</p>
                            <h3 class="font-serif text-3xl text-[#111] mb-4 group-hover:text-[#D19034] transition-colors">{{ $service->title }}</h3>
                            <p class="text-[#666] text-sm leading-relaxed">{{ $service->excerpt }}</p>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Segments -->
            <div>
                <h2 class="font-serif text-3xl text-[#111] mb-8">Where we work</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($segments as $service)
                        <a href="{{ route('services.show', $service) }}" class="group bg-white p-8 border border-gray-100 hover:border-[#D19034] transition-all duration-300 hover:shadow-xl hover:-translate-y-1 block">
                            <p class="text-[#D19034] text-[10px] font-bold tracking-[0.2em] uppercase mb-4">Segment</p>
                            <h3 class="font-serif text-2xl text-[#111] mb-4 group-hover:text-[#D19034] transition-colors">{{ $service->title }}</h3>
                            <p class="text-[#666] text-sm leading-relaxed">{{ $service->excerpt }}</p>
                        </a>
                    @endforeach
                </div>
            </div>

        </div>
    </section>
@endsection