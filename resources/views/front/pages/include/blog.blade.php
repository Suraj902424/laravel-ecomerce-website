<section class="latest spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <span>Latest News</span>
                    <h2>From Our Blog</h2>
                </div>
            </div>
        </div>
        <div class="row">
            @if($blogs->isNotEmpty())
                @foreach($blogs as $blog)
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="blog__item">
                        {{-- Blog Image Logic --}}
                        @php
                            $blogImg = asset('front-assets/img/blog/blog-1.jpg'); // Default Image
                            if($blog->image != "" && file_exists(public_path('uploads/blogs/'.$blog->image))) {
                                $blogImg = asset('uploads/blogs/'.$blog->image);
                            }
                        @endphp
                        
                        <div class="blog__item__pic set-bg" data-setbg="{{ $blogImg }}"></div>
                        
                        <div class="blog__item__text">
                            <span>
                                <img src="{{ asset('front-assets/img/icon/calendar.png') }}" alt=""> 
                                {{ $blog->created_at->format('d F Y') }}
                            </span>
                            <h5>{{ $blog->title }}</h5>
                            {{-- Short description agar dikhani ho toh --}}
                            {{-- <p>{{ Str::limit($blog->short_description, 100) }}</p> --}}
                            <a href="{{ url('blog/'.$blog->slug) }}">Read More</a>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="col-12 text-center">
                    <p>No blogs found!</p>
                </div>
            @endif
        </div>
    </div>
</section>