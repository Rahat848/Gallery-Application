<!-- File: resources/views/albums/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Albums</h3>
    <a href="{{ route('albums.create') }}" class="btn btn-primary">Add Album</a>
</div>

<div class="row">
    @foreach($albums as $album)
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">{{ $album->title }}</h5>
                <p class="card-text"><strong>Country:</strong> {{ $album->country_name }}</p>
                <p class="card-text">{{ $album->description }}</p>
                <div class="d-flex justify-content-between">
                    <a href="{{ route('albums.edit',$album->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('albums.destroy',$album->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
