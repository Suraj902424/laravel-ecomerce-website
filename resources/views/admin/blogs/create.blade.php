@extends('admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="page-inner">
        <div class="page-header d-flex justify-content-between align-items-center mb-4">
            <h4 class="page-title">Create New Blog</h4>
            <a href="{{ route('blogs.index') }}" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
        
        {{-- Flash Success Message --}}
        @if(Session::has('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif

        {{-- Standard Form Submit --}}
        <form action="{{ route('blogs.store') }}" method="post" enctype="multipart/form-data">
            @csrf {{-- CSRF Token is Must --}}
            <div class="row">
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label for="title" class="fw-bold">Blog Title</label>
                                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="Enter blog title">
                                @error('title') <p class="text-danger mb-0">{{ $message }}</p> @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="slug" class="fw-bold">Slug (URL)</label>
                                <input type="text" name="slug" id="slug" class="form-control bg-light @error('slug') is-invalid @enderror" value="{{ old('slug') }}" placeholder="auto-generated-slug">
                                @error('slug') <p class="text-danger mb-0">{{ $message }}</p> @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="short_description" class="fw-bold">Short Description</label>
                                <textarea name="short_description" id="short_description" class="form-control" rows="3">{{ old('short_description') }}</textarea>
                            </div>

                            <div class="form-group mb-0">
                                <label for="description" class="fw-bold">Full Content</label>
                                <textarea name="description" id="description" class="form-control summernote">{{ old('description') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label for="image" class="fw-bold">Featured Image</label>
                                <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror">
                                @error('image') <p class="text-danger mb-0">{{ $message }}</p> @enderror
                                <div id="image-preview" class="mt-3 text-center"></div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="status" class="fw-bold">Status</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Block</option>
                                </select>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg shadow">
                                    <i class="fas fa-save"></i> Save Blog
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card shadow-sm border-top border-primary">
                        <div class="card-header bg-light py-2"><strong>SEO Settings</strong></div>
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label class="small fw-bold">Meta Title</label>
                                <input type="text" name="meta_title" value="{{ old('meta_title') }}" class="form-control form-control-sm">
                            </div>
                            <div class="form-group mb-0">
                                <label class="small fw-bold">Meta Keywords</label>
                                <input type="text" name="meta_keywords" value="{{ old('meta_keywords') }}" class="form-control form-control-sm">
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
        // Summernote
        $('.summernote').summernote({ height: 300 });

        // Simple Slug Generator (Still using JS for UX)
        $("#title").on('keyup change', function() {
            let title = $(this).val();
            let slug = title.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
            $("#slug").val(slug);
        });

        // Image Preview
        $("#image").on('change', function() {
            let reader = new FileReader();
            reader.onload = (e) => { 
                $('#image-preview').html(`<img src="${e.target.result}" class="img-thumbnail" style="max-height: 150px">`); 
            }
            reader.readAsDataURL(this.files[0]); 
        });
    });
</script>
@endsection