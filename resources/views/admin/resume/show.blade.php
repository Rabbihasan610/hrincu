@extends('admin.layouts.app', ['title' => 'Resume Details'])

@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th style="width:20%">Full Name</th>
                        <td>{{ $data->full_name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $data->email }}</td>
                    </tr>
                    <tr>
                        <th>Mobile Number</th>
                        <td>{{ $data->mobile_number }}</td>
                    </tr>
                    <tr>
                        <th>City / Country</th>
                        <td>{{ $data->city_country }}</td>
                    </tr>
                    <tr>
                        <th>Nationality</th>
                        <td>{{ $data->nationality }}</td>
                    </tr>
                    <tr>
                        <th>Years of Experience</th>
                        <td>{{ $data->years_experience }}</td>
                    </tr>
                    <tr>
                        <th>Academic Qualification</th>
                        <td>{{ $data->academic_qualification }}</td>
                    </tr>
                    <tr>
                        <th>Major</th>
                        <td>{{ $data->major }}</td>
                    </tr>
                    <tr>
                        <th>Preferred Job Fields</th>
                        <td>{{ $data->preferred_job_fields }}</td>
                    </tr>
                    <tr>
                        <th>Job Types</th>
                        <td>{{ $data->job_types }}</td>
                    </tr>
                    <tr>
                        <th>Resume</th>
                        <td>
                            @if($data->resume)
                                <a href="{{ asset('resumes/' . $data->resume) }}" download class="btn btn-primary btn-sm">
                                    Download Resume
                                </a>
                            @else
                                N/A
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Video</th>
                        <td>
                            @if($data->video_link)
                                @php
                                    $videoId = '';
                                    if (preg_match('/youtu\.be\/([^\?]+)/', $data->video_link, $matches)) {
                                        $videoId = $matches[1];
                                    } elseif (preg_match('/youtube\.com\/watch\?v=([^\&]+)/', $data->video_link, $matches)) {
                                        $videoId = $matches[1];
                                    }
                                @endphp
                                @if($videoId)
                                    <iframe width="400" height="225" src="https://www.youtube.com/embed/{{ $videoId }}" frameborder="0" allowfullscreen></iframe>
                                @else
                                    <a href="{{ $data->video_link }}" target="_blank">{{ $data->video_link }}</a>
                                @endif
                            @else
                                N/A
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Created At</th>
                        <td>{{ $data->created_at->format('d M, Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Updated At</th>
                        <td>{{ $data->updated_at->format('d M, Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
