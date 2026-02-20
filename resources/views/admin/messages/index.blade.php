@extends('admin.layouts.app')

@section('content')
<div class="content">
    <div class="page-inner">
        <div class="page-header no-print">
            <h4 class="page-title">Inbox</h4>
            <ul class="breadcrumbs">
                <li class="nav-home">
                    <a href="{{ route('admin.dashboard') }}"><i class="flaticon-home text-primary"></i></a>
                </li>
                <li class="separator"><i class="flaticon-right-arrow"></i></li>
                <li class="nav-item"><a>Customer Messages</a></li>
            </ul>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center" style="background: #fff; border-bottom: 1px solid #eee;">
                        <div class="card-title font-weight-bold text-dark">
                            <i class="fas fa-envelope-open mr-2 text-primary"></i> All Inquiries
                        </div>
                        <button onclick="window.print()" class="btn btn-black btn-border btn-round btn-sm no-print">
                            <i class="fa fa-print mr-1"></i> Print Report
                        </button>
                    </div>

                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                                <strong>Success!</strong> {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-hover mt-2">
                                <thead style="background: #1a2035; color: #fff;">
                                    <tr>
                                        <th style="width: 5%">#</th>
                                        <th style="width: 20%">Customer Name</th>
                                        <th style="width: 20%">Email</th>
                                        <th>Message Snippet</th>
                                        <th style="width: 15%">Received At</th>
                                        <th class="no-print text-center" style="width: 10%">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($messages as $msg)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="font-weight-bold text-uppercase">{{ $msg->name }}</td>
                                            <td><a href="mailto:{{ $msg->email }}" class="text-info">{{ $msg->email }}</a></td>
                                            <td title="{{ $msg->message }}">
                                                <span class="text-muted italic">"{{ Str::limit($msg->message, 70) }}"</span>
                                            </td>
                                            <td>{{ $msg->created_at->format('d M Y') }}</td>
                                            <td class="no-print text-center">
                                                <form action="{{ route('admin.messages.delete', $msg->id) }}" method="POST" 
                                                      onsubmit="return confirm('Do you really want to delete this message?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-link btn-danger p-1" data-toggle="tooltip" title="Delete Message">
                                                        <i class="fas fa-trash-alt shadow-sm"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                <i class="fas fa-folder-open fa-3x mb-2"></i><br>
                                                No messages found in database.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Professional Table Header matching your Sidebar */
    .table thead th {
        font-size: 13px !important;
        text-transform: uppercase !important;
        letter-spacing: 1px !important;
        padding: 15px !important;
        border: none !important;
    }

    .table tbody td {
        padding: 15px !important;
        vertical-align: middle !important;
    }

    /* Print Logic */
    @media print {
        .no-print, .sidebar, .main-header, .btn, .alert, .breadcrumbs { 
            display: none !important; 
        }
        .main-panel { 
            width: 100% !important; 
            margin: 0 !important; 
            padding: 0 !important; 
        }
        .card { 
            border: 1px solid #000 !important; 
        }
        table { 
            border-collapse: collapse !important; 
        }
        th, td { 
            border: 1px solid #ccc !important; 
            color: #000 !important;
        }
    }
</style>
@endsection