@extends('admin.layouts.app', ['title' => 'Resume Lists'])
@section('panel')
<div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>@lang('Full Name')</th>
                            <th>@lang('Email')</th>
                            <th>@lang('mobile_number')</th>
                            <th>@lang('Nationality')</th>
                            <th>@lang('Actions')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($resumes as $rs)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                              {{ $rs->full_name ?? 'N/A' }}
                            </td>
                            <td>{{ $rs->email ?? 'N/A' }}</td>
                            <td>{{ $rs->mobile_number }}</td>
                            <td>{{ $rs->nationality }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.resumes.show', $rs->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.resumes.destroy', $rs->id) }}" method="POST" class="d-inline btn-danger">
                                        @csrf
                                        @method('POST')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this service?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center">@lang('No resume found.') </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($resumes->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $resumes->links() }}
                </div>
            @endif
        </div>
    </div>
</div>


@endsection

@push('css')
<style>
    .badge {
        font-size: 0.85em;
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
    .table th, .table td {
        vertical-align: middle;
    }
    .btn-group .btn {
        padding: 0.25rem 0.5rem;
    }
</style>
@endpush
