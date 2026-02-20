@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="page-inner">
        <h4 class="page-title mb-4">Website Settings</h4>

        @if(Session::has('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif

        <form action="{{ route('settings.update') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="card shadow border-0">
                <div class="card-header p-0">
                    <ul class="nav nav-tabs nav-line nav-color-primary" id="settingTab" role="tablist">
                        <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#general">General</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#contact">Contact & Map</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#about">About Section</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#social">Social Links</a></li>
                        <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#seo">SEO Settings</a></li>
                    </ul>
                </div>
                
                <div class="card-body">
                    <div class="tab-content mt-3">
                        
                        <div class="tab-pane fade show active" id="general">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Website Name</label>
                                    <input type="text" name="website_name" class="form-control" value="{{ $setting->website_name ?? '' }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label>Logo</label>
                                    <input type="file" name="logo" class="form-control">
                                    @if($setting && $setting->logo)
                                        <img src="{{ asset('uploads/settings/'.$setting->logo) }}" width="100" class="mt-2 border">
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="contact">
                            <div class="row">
                                <div class="col-md-6 mb-3"><label>Email 1</label><input type="email" name="email_1" class="form-control" value="{{ $setting->email_1 ?? '' }}"></div>
                                <div class="col-md-6 mb-3"><label>Email 2</label><input type="email" name="email_2" class="form-control" value="{{ $setting->email_2 ?? '' }}"></div>
                                <div class="col-md-6 mb-3"><label>Mobile 1</label><input type="text" name="mobile_1" class="form-control" value="{{ $setting->mobile_1 ?? '' }}"></div>
                                <div class="col-md-6 mb-3"><label>Mobile 2</label><input type="text" name="mobile_2" class="form-control" value="{{ $setting->mobile_2 ?? '' }}"></div>
                                <div class="col-md-6 mb-3"><label>Address 1</label><textarea name="address_1" class="form-control">{{ $setting->address_1 ?? '' }}</textarea></div>
                                <div class="col-md-6 mb-3"><label>Address 2</label><textarea name="address_2" class="form-control">{{ $setting->address_2 ?? '' }}</textarea></div>
                                <div class="col-md-12 mb-3"><label>Map Embed URL (Paste only src link)</label><input type="text" name="map_url" class="form-control" value="{{ $setting->map_url ?? '' }}"></div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="about">
                            <div class="row">
                                <div class="col-md-8 mb-3"><label>About Section Title</label><input type="text" name="about_title" class="form-control" value="{{ $setting->about_title ?? '' }}"></div>
                                <div class="col-md-4 mb-3">
                                    <label>About Image</label><input type="file" name="about_image" class="form-control">
                                    @if($setting && $setting->about_image) <img src="{{ asset('uploads/settings/'.$setting->about_image) }}" width="80" class="mt-2"> @endif
                                </div>
                                <div class="col-md-6 mb-3"><label>Who We Are</label><textarea name="who_we_are" class="form-control">{{ $setting->who_we_are ?? '' }}</textarea></div>
                                <div class="col-md-6 mb-3"><label>What We Do</label><textarea name="what_we_do" class="form-control">{{ $setting->what_we_do ?? '' }}</textarea></div>
                                <div class="col-md-12 mb-3"><label>Why Choose Us</label><textarea name="why_choose_us" class="form-control">{{ $setting->why_choose_us ?? '' }}</textarea></div>
                                <div class="col-md-12 mb-3"><label>Short Description</label><textarea name="short_description" class="form-control">{{ $setting->short_description ?? '' }}</textarea></div>
                                <div class="col-md-12 mb-3"><label>Full Description</label><textarea name="description" class="form-control summernote">{{ $setting->description ?? '' }}</textarea></div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="social">
                            <div class="row">
                                <div class="col-md-6 mb-3"><label>Facebook URL</label><input type="text" name="facebook_url" class="form-control" value="{{ $setting->facebook_url ?? '' }}"></div>
                                <div class="col-md-6 mb-3"><label>Instagram URL</label><input type="text" name="instagram_url" class="form-control" value="{{ $setting->instagram_url ?? '' }}"></div>
                                <div class="col-md-6 mb-3"><label>Twitter URL</label><input type="text" name="twitter_url" class="form-control" value="{{ $setting->twitter_url ?? '' }}"></div>
                                <div class="col-md-6 mb-3"><label>LinkedIn URL</label><input type="text" name="linkedin_url" class="form-control" value="{{ $setting->linkedin_url ?? '' }}"></div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="seo">
                            <div class="row">
                                <div class="col-md-12 mb-3"><label>Meta Title</label><input type="text" name="meta_title" class="form-control" value="{{ $setting->meta_title ?? '' }}"></div>
                                <div class="col-md-12 mb-3"><label>Meta Keywords</label><textarea name="meta_keywords" class="form-control">{{ $setting->meta_keywords ?? '' }}</textarea></div>
                                <div class="col-md-12 mb-3"><label>Meta Description</label><textarea name="meta_description" class="form-control">{{ $setting->meta_description ?? '' }}</textarea></div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary btn-lg">Update All Settings</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('customJs')
<script>
    $(document).ready(function() {
        $('.summernote').summernote({ height: 250 });
    });
</script>
@endsection