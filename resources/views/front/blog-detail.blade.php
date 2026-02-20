@extends('front.layouts.app') {{-- Aapka main layout --}}

@section('content')
<section class="blog-details spad bg-white">
    <div class="container">
        <div class="row d-flex justify-content-center">
            <div class="col-lg-8">
                <div class="blog__details__content">
                    
                    <div class="blog__details__text mb-4">
                        <span class="text-uppercase text-primary font-weight-bold" style="letter-spacing: 2px;">
                            {{ $blog->category ?? 'Fashion' }}
                        </span>
                        <h2 class="mt-2" style="font-weight: 700; color: #111;">{{ $blog->title }}</h2>
                        <ul class="list-inline text-muted mt-3">
                            <li class="list-inline-item mr-4">
                                <i class="fa fa-calendar-o text-primary"></i> {{ $blog->created_at->format('d F Y') }}
                            </li>
                            <li class="list-inline-item">
                                <i class="fa fa-user-o text-primary"></i> By Admin
                            </li>
                        </ul>
                    </div>

                    <div class="blog__details__pic my-5">
                        @if($blog->image != "" && file_exists(public_path('uploads/blogs/'.$blog->image)))
                            <img src="{{ asset('uploads/blogs/'.$blog->image) }}" alt="" class="w-full rounded shadow-sm">
                        @else
                            <img src="{{ asset('front-assets/img/blog/blog-details.jpg') }}" alt="" class="w-full rounded shadow-sm">
                        @endif
                    </div>

                    <div class="blog__details__text text-justify" style="line-height: 1.8; font-size: 17px; color: #444;">
                        {{-- {!! !!} use kar rahe hain taaki HTML tags (bold, italic, lists) render ho sakein --}}
                        {!! $blog->content !!}
                    </div>

                    <div class="blog__details__option mt-5 pt-4 border-top">
                        <div class="row">
                            <div class="col-lg-6 col-md-6">
                                <div class="blog__details__author">
                                    <h6 class="font-weight-bold">Tag: <span class="text-muted font-weight-normal">#Ecommerce #2026 #Trends</span></h6>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="blog__details__share text-md-right">
                                    <span>Share:</span>
                                    <a href="#"><i class="fa fa-facebook"></i></a>
                                    <a href="#"><i class="fa fa-twitter"></i></a>
                                    <a href="#"><i class="fa fa-google"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 text-center">
                        <a href="{{ url()->previous() }}" class="btn btn-outline-dark px-4 py-2" style="border-radius: 0;">
                            <i class="fa fa-arrow-left"></i> Back to Blogs
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
@endsection