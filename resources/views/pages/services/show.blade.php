@extends('layouts.site')
@section('title', $service->title.' — Simachi Designs')

@section('content')
    <!-- HEADER -->
    <header class="w-full bg-[#FAFAF7] pt-32 pb-20 px-6 md:px-12 border-b border-gray-200">
        <div class="max-w-[1000px] mx-auto text-center">
            <p class="text-[#D19034] text-[11px] font-bold tracking-[0.25em] uppercase mb-6 inline-block border border-[#D19034]/30 px-4 py-2 rounded-full">
                {{ $service->type === 'segment' ? 'Segment' : 'Service' }}
            </p>
            <h1 class="font-serif text-5xl md:text-7xl text-[#111] mb-6 leading-[1.1]">
                {{ $service->title }}
            </h1>
            <p class="text-[#666] text-lg md:text-xl max-w-2xl mx-auto leading-relaxed font-light">
                {{ $service->excerpt }}
            </p>
        </div>
    </header>

    <!-- ARTICLE BODY -->
    <section class="w-full bg-white py-20 px-6 md:px-12">
        <div class="max-w-[800px] mx-auto">
            @foreach (explode("\n\n", $service->body) as $paragraph)
                <p class="text-[#333] text-lg leading-[1.9] mb-8 font-light">{{ $paragraph }}</p>
            @endforeach
            
            <div class="mt-16 pt-10 border-t border-gray-200 text-center">
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center bg-[#111] text-white px-10 py-5 text-[12px] font-bold tracking-[0.15em] uppercase hover:bg-[#D19034] transition-colors duration-300">
                    Discuss this service
                </a>
            </div>
        </div>
    </section>

    <!-- RELATED PROJECTS -->
    @if ($projects->isNotEmpty())
        <section class="w-full bg-[#FAFAF7] py-20 px-6 md:px-12 border-t border-gray-200">
            <div class="max-w-[1400px] mx-auto">
                <p class="text-[#D19034] text-[11px] font-bold tracking-[0.25em] uppercase mb-8 flex items-center gap-3">
                    <span class="w-8 h-[1px] bg-[#D19034]"></span>
                    Selected Work
                </p>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($projects as $project)
                        <a href="{{ route('projects.show', $project) }}" class="group block bg-white border border-gray-100 hover:shadow-xl transition-all duration-500 hover:-translate-y-2">
                            <div class="relative h-[250px] overflow-hidden bg-gray-100">
                                <img src="{{ $project->image }}" alt="{{ $project->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            </div>
                            <div class="p-8">
                                <small class="text-[#D19034] text-[10px] font-bold tracking-[0.2em] uppercase mb-2 block">{{ $project->categoryLabel() }}</small>
                                <h3 class="font-serif text-2xl text-[#111] group-hover:text-[#D19034] transition-colors">{{ $project->title }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- RELATED SERVICES -->
    @if ($related->isNotEmpty())
        <section class="w-full bg-white py-16 px-6 md:px-12 border-t border-gray-200">
            <div class="max-w-[1400px] mx-auto text-center">
                <p class="text-[#666] text-sm uppercase tracking-widest mb-6">Related Services</p>
                <div class="flex flex-wrap justify-center gap-4">
                    @foreach ($related as $item)
                        <a href="{{ route('services.show', $item) }}" class="inline-block border border-[#111] text-[#111] px-6 py-3 text-[11px] font-bold tracking-[0.15em] uppercase hover:bg-[#111] hover:text-white transition-colors duration-300">
                            {{ $item->title }}
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection