<section class="w-full bg-[#FAFAF7] py-20 md:py-24 px-6 md:px-12 lg:px-20">

    <div class="w-full max-w-[1400px] mx-auto">

        <!-- SECTION HEADING -->
        <x-section-heading
            kicker="FREQUENTLY ASKED QUESTIONS"
            title="Clear answers, before the first drawing."
            description="A few things worth knowing before we begin. Explore answers to common questions about our design, planning and build process."
        />

        <!-- FAQ ACCORDION -->
        <div class="w-full max-w-5xl mx-auto mt-12 md:mt-16">

            <div class="space-y-4">

                @foreach($faqs as $index => $faq)

                    <details class="group bg-white border border-[#E8E5DF] transition-all duration-300 hover:border-[#D19034]/60">

                        <!-- QUESTION -->
                        <summary class="list-none cursor-pointer flex items-center justify-between gap-6 p-5 md:p-7">

                            <div class="flex items-start gap-4 md:gap-6">

                                <span class="text-[#D19034] text-sm md:text-base font-semibold tracking-wider pt-1">
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>

                                <h3 class="text-[#202124] text-base md:text-xl font-semibold leading-snug">
                                    {{ $faq['question'] }}
                                </h3>

                            </div>

                            <!-- TOGGLE ICON -->
                            <span class="flex-shrink-0 w-9 h-9 border border-[#E8DCCB] rounded-full flex items-center justify-center text-[#D19034] transition-all duration-300 group-open:bg-[#D19034] group-open:text-white group-open:rotate-180">

                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path d="M6 9l6 6 6-6"/>
                                </svg>

                            </span>

                        </summary>

                        <!-- ANSWER -->
                        <div class="px-5 md:px-7 pb-6 md:pb-7">

                            <div class="ml-9 md:ml-12 border-l border-[#D19034]/40 pl-5 md:pl-6">

                                <p class="text-[#66615B] text-sm md:text-base leading-[1.9] font-light">
                                    {{ $faq['answer'] }}
                                </p>

                            </div>

                        </div>

                    </details>

                @endforeach

            </div>

        </div>

        <!-- BOTTOM NOTE -->
        <div class="mt-14 text-center">

            <p class="text-[#66615B] text-sm md:text-base">
                Still have questions?

                <a href="{{ route('contact') }}"
                    class="text-[#B78336] font-semibold hover:text-[#202124] transition-colors underline underline-offset-4">
                    Let's talk about your project.
                </a>
            </p>

        </div>

    </div>

</section>