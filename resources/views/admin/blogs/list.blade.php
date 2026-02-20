@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="page-title mb-0">Blog Management</h4>

        {{-- Fixed: Prefix removed to match your route:list --}}
        <a href="{{ route('blogs.create') }}" class="btn btn-primary">
            <i class="fa fa-plus"></i> Add New Blog
        </a>
    </div>

    <div class="card shadow-sm">

        <div class="card-header bg-white">
            <form method="GET" action="">
                <div class="input-group" style="max-width: 350px;">
                    <input
                        type="text"
                        name="keyword"
                        value="{{ request('keyword') }}"
                        class="form-control"
                        placeholder="Search blogs..."
                    >
                    <button class="btn btn-secondary" type="submit">
                        <i class="fa fa-search"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="card-body">

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">ID</th>
                            <th width="80">Image</th>
                            <th>Title</th>
                            <th width="100">Status</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($blogs as $blog)
                            <tr>
                                <td>{{ $blog->id }}</td>
                                <td>
                                    @if($blog->image)
                                        <img src="{{ asset('uploads/blogs/'.$blog->image) }}" class="img-thumbnail" width="60">
                                    @else
                                        <img src="{{ asset('admin-assets/img/no-image.png') }}" class="img-thumbnail" width="60">
                                    @endif
                                </td>
                                <td>{{ $blog->title }}</td>
                                <td>
                                    @if($blog->status == 1 || $blog->status == 'active')
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Blocked</span>
                                    @endif
                                </td>
                                <td>
                                    {{-- Fixed: Prefix removed --}}
                                    <a href="{{ route('blogs.edit', $blog->id) }}" class="btn btn-sm btn-info text-white" title="Edit">
                                        <i class="fa fa-edit"></i>
                                    </a>

                                    <button onclick="deleteBlog({{ $blog->id }})" class="btn btn-sm btn-danger" title="Delete">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No blogs found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $blogs->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>

@endsection

@section('customJs')
<script>
    function deleteBlog(id) {
        if(!confirm('Are you sure you want to delete this blog?')) {
            return;
        }

        // Using AJAX to delete
        $.ajax({
            url: '{{ url("admin/blogs") }}/' + id,
            type: 'DELETE',
            data: {},
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if(response.status) {
                    window.location.reload();
                } else {
                    alert('Something went wrong!');
                }
            },
            error: function() {
                alert('Server error or unauthorized action.');
            }
        });
    }
</script>
@endsection