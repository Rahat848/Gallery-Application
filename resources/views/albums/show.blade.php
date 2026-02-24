<!-- File: resources/views/albums/show.blade.php -->
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-primary text-white">
                {{ $album->title }} - {{ $album->country_name }}
            </div>
            <div class="card-body">
                @if($album->photos->count() > 0)
                    <div class="row">
                        @foreach($album->photos as $photo)
                            <div class="col-md-4 mb-3">
                                <a href="{{ route('photos.show', $photo->id) }}">
                                    <img src="{{ asset('storage/'.$photo->image) }}" class="img-fluid rounded" style="height:150px; object-fit:cover;">
                                </a>
                                <p class="mt-1">{{ $photo->caption }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p>No photos uploaded in this album yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
