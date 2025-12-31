@php
    use App\Models\MailImage;
    use Carbon\Carbon;
@endphp

@extends('layouts.app')

@section('title', $mailImage->title)

@push('styles')
    <style>
        .placeholder {
            position: absolute;
            background-color: rgba(0,0,0,0.7);
            color: #FFF;
            padding: 2px 5px;
            border-radius: 3px;
            cursor: no-drop;
            font-size: 12px;
            font-weight: bold;
            z-index: 10;
        }
    </style>
@endpush

@section('content')
    <div id="content" class="container">
        <div class="row">
            <div class="col-8 mx-auto">
                <div class="p-0" style="position: relative; display: inline-block;">
                    @foreach($mailImage->contents as $content)
                        <div class="placeholder" style="top: {{ $content['y'] - 22 }}px; left: {{ $content['x'] }}px;">{{ $content['placeholder'] }}</div>
                    @endforeach
                    <img src="{{ Storage::url('public/' . MailImage::UPLOADED_IMAGE_PATH . '/' . $mailImage->image_path) }}" class="img-fluid rounded" style="max-height: 500px; object-fit: contain;" alt="{{ $mailImage->title }}">
                </div>

                <h3>{{ $mailImage->title }}</h3>
                <p class="text-muted">{{ $mailImage->published_at ? Carbon::parse($mailImage->published_at)->format('F j, Y') : '-' }}</p>

                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center" scope="col" style="width: 50%;;">Placeholder</th>
                            <th class="text-center" scope="col" style="width: 20%;">Posisi Horizontal</th>
                            <th class="text-center" scope="col" style="width: 20%;">Posisi Vertikal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mailImage->contents as $content)
                            <tr>
                                <td>{{ $content['placeholder'] }}</td>
                                <td>{{ $content['x'] }}</td>
                                <td>{{ $content['y'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
