@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="page-inner">
        <div class="page-header d-flex justify-content-between align-items-center mb-4">
            <h4 class="page-title">Edit Blog</h4>
            <a href="{{ route('blogs.index') }}" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
        
        <form action="{{ route('blogs.update', $blog->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('put') {{-- Update ke liye put method best hai --}}
            
            <div class="row">
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label class="fw-bold">Blog Title</label>
                                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $blog->title) }}">
                                @error('title') <p class="text-danger">{{ $message }}</p> @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="fw-bold">Slug (URL)</label>
                                <input type="text" name="slug" id="slug" class="form-control bg-light" value="{{ old('slug', $blog->slug) }}">
                                @error('slug') <p class="text-danger">{{ $message }}</p> @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label class="fw-bold">Short Description</label>
                                <textarea name="short_description" class="form-control" rows="3">{{ old('short_description', $blog->short_description) }}</textarea>
                            </div>

                            <div class="form-group mb-0">
                                <label class="fw-bold">Full Content</label>
                                <textarea name="description" class="form-control summernote">{{ old('description', $blog->description) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label class="fw-bold">Update Featured Image</label>
                                <input type="file" name="image" id="image" class="form-control">
                                
                                {{-- Purani Image dikhane ke liye --}}
                                <div class="mt-3 text-center">
                                    <p class="small text-muted">Current Image:</p>
                                    @if($blog->image != "")
                                        <img src="{{ asset('uploads/blogs/'.$blog->image) }}" class="img-thumbnail" style="max-height: 150px">
                                    @else
                                        <p class="text-danger">No image uploaded</p>
                                    @endif
                                    <div id="image-preview" class="mt-2"></div>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label class="fw-bold">Status</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="1" {{ $blog->status == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $blog->status == '0' ? 'selected' : '' }}>Block</option>
                                </select>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg shadow">
                                    <i class="fas fa-sync"></i> Update Blog
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card shadow-sm border-top border-primary">
                        <div class="card-header bg-light py-2"><strong>SEO Settings</strong></div>
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label class="small fw-bold">Meta Title</label>
                                <input type="text" name="meta_title" value="{{ old('meta_title', $blog->meta_title) }}" class="form-control form-control-sm">
                            </div>
                            <div class="form-group mb-3">
                                <label class="small fw-bold">Meta Description</label>
                                <textarea name="meta_description" class="form-control form-control-sm" rows="3">{{ old('meta_description', $blog->meta_description) }}</textarea>
                            </div>
                            <div class="form-group mb-0">
                                <label class="small fw-bold">Meta Keywords</label>
                                <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $blog->meta_keywords) }}" class="form-control form-control-sm">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('customJs')
<script>
    $(document).ready(function() {
        $('.summernote').summernote({ height: 300 });

        // Auto Slug (Agar title change ho toh slug update ho)
        $("#title").on('keyup change', function() {
            let title = $(this).val();
            let slug = title.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
            $("#slug").val(slug);
        });

        // New Image Preview
        $("#image").on('change', function() {
            let reader = new FileReader();
            reader.onload = (e) => { 
                $('#image-preview').html(`<p class="small text-success">New Preview:</p><img src="${e.target.result}" class="img-thumbnail" style="max-height: 150px">`); 
            }
            reader.readAsDataURL(this.files[0]); 
        });
    });
</script>
@endsection