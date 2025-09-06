@extends('web.layouts.frontend', ['title' => gs('site_name')])

@section('meta_tags')
    @if(app()->getLocale() == 'en')
    <meta name="locale" content="{{ app()->getLocale() }}" />
    <link rel="canonical" href="{{ url()->current() }}" />
    <meta property="og:locale" content="en"/>
    <meta property="og:type" content="article" />
    <meta property="og:title" content="{{ gs('site_name') }}" />
    <meta property="og:description" content="{{ gs()->seo_description }}" />
    <meta property="og:keyword" content="{{ gs()->seo_keywords }}" />
    <meta property="og:url" content="{{ url()->current() }}"/>
	<meta property=" og:site_name" content="{{ gs('site_name') }}" />
    <meta property="article:author" content="Muhammad Al Sari" />
    <meta property="article:published_time" content="2024-05-15T15:31:38+00:00" />
    <meta property="article:modified_time" content="2024-05-15T15:32:33+00:00" />
    <meta property="og:image" content="{{ siteLogo() }}" />
    <meta property="og:image:width" content="1280" />
    <meta property="og:image:height" content="853" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:creator" content="@#" />
    <meta name="twitter:label1" content="Written by" />
    <meta name="twitter:data1" content="خليل النمازي" />
    @else
    <meta name="locale" content="{{ app()->getLocale() }}" />
    <link rel="canonical" href="{{ url()->current() }}" />
    <meta property="og:locale" content="ar" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="تنمية الأملاك" />
    <meta property="og:description" content="{{ gs()->seo_description }}" />
    <meta property="og:keyword" content="{{ gs()->seo_keywords }}"/>
    <meta property="og:url" content="{{ url()->current() }}"/>
	<meta property=" og:site_name" content="" />
    <meta property="article:author" content="{{ gs()->seo_description }}"/>
    <meta property="article:published_time" content="2024-05-15T15:31:38+00:00" />
    <meta property="article:modified_time" content="2024-05-15T15:32:33+00:00" />
    <meta property="og:image" content="{{ siteLogo() }}" />
    <meta property="og:image:width" content="1280" />
    <meta property="og:image:height" content="853" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:creator" content="@#" />
    <meta name="twitter:label1" content="Written by" />
    <meta name="twitter:data1" content="خليل النمازي" />
    @endif
@endsection
@push('script-lib')
@endpush
@section('content')

    @include('sections.hero_section')

    @include('sections.ourservice_request', ['is_home_page' => true])


    <section class="py-5 text-white" style="background: linear-gradient(135deg, #3b0764, #5a189a);">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-9">
                    <!-- Heading -->
                    <h1 class="fw-bold mb-4 fst-italic text-warning">
                        @lang('Contact Us Now')
                    </h1>

                    <!-- Sub Text -->
                    <p class="fs-5 fw-semibold mb-2">@lang('Looking for qualified candidates?')</p>
                    <p class="fs-5 fw-semibold mb-2">@lang('Need to train your team?')</p>
                    <p class="fs-5 fw-semibold mb-2">@lang('Seeking smart HR solutions?')</p>

                    <p class="fs-4 fw-light fst-italic text-warning mb-5">
                        @lang('Start now — we’ll guide you step by step')
                    </p>

                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('submit.resume') }}"
                        class="btn btn-warning btn-lg px-5 py-3 shadow-lg rounded-pill fw-bold">
                            @lang('Submit Request')
                        </a>
                        <a href="{{ route('contact') }}"
                        class="btn btn-outline-light btn-lg px-5 py-3 shadow-lg rounded-pill fw-bold">
                            @lang('Contact Us')
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>



    @if ($community_partnerships->count() > 0)
        <div class="max-w-7xl mx-auto px-4 py-10 md:py-20">
            @foreach ($community_partnerships as $community_partnership)

            <div class="flex flex-col md:flex-row items-center gap-8 md:gap-12 mb-16 md:mb-20 bg-white p-6 md:p-10">
                <div class="w-full md:w-1/2 {{ $loop->odd ? 'order-1' : 'order-2' }}">
                    <h1 class="text-3xl md:text-4xl font-bold mb-4 text-gray-900">{{ $community_partnership?->lang('title') }}</h1>
                    <p class="text-base md:text-lg text-gray-600 mb-6">
                        {{ $community_partnership?->lang('description') }}
                    </p>
                    <a href="{{ route('community.partnership.details', $community_partnership->id) }}" class="inline-block px-6 py-2 border-1 border-purple-500 text-purple-500 rounded-md font-semibold hover:bg-purple-500 hover:text-white transition duration-300">@lang('View Details')</a>
                </div>

                <div class="w-full md:w-1/2 h-64 md:h-96 overflow-hidden rounded-md {{ $loop->odd ? 'order-2' : 'order-1' }}">
                    <img src="{{ getImage(getFilePath('deafult_service') . '/' . $community_partnership->image) }}" alt="Training Program Image" class="w-full h-full object-cover">
                </div>
            </div>

            @endforeach
            <div class="text-center">
                <a href="{{ route('community.partnership') }}" class="inline-block px-6 py-2 border-1 border-purple-500 text-purple-500 rounded-md font-semibold hover:bg-purple-500 hover:text-white transition duration-300">@lang('View All')</a>
            </div>
        </div>
    @endif

    @if (@$sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('sections.' . $sec)
        @endforeach
    @endif
@endsection

