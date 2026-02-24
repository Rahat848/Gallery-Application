<!-- File: resources/views/albums/edit.blade.php -->
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">Edit Album</div>
            <div class="card-body">
                <form action="{{ route('albums.update', $album->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Country Name -->
                    <div class="mb-3">
                        <label>Country</label>
                        <input type="text" name="country_name" class="form-control" value="{{ old('country_name', $album->country_name) }}">
                        @error('country_name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Title -->
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $album->title) }}">
                        @error('title')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Replace Photo -->
                    <div class="mb-3">
                        <label>Replace Photo (optional)</label>
                        <input type="file" name="photo" class="form-control">
                        @error('photo')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        @if($album->photos->count() > 0)
                            <p class="mt-2">Current Photo:</p>
                            <img src="{{ asset('storage/'.$album->photos->first()->image) }}" width="150" class="img-thumbnail">
                        @endif
                    </div>

                    <button type="submit" class="btn btn-warning w-100">Update Album</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
