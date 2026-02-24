@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Create Album</div>
            <div class="card-body">
                <form action="{{ route('albums.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label>Country</label>
                        <input type="text" name="country_name" class="form-control" value="{{ old('country_name') }}">
                        @error('country_name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}">
                        @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="mb-3">
                        <label>Upload Photo</label>
                        <input type="file" name="photo" class="form-control">
                        @error('photo') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Create Album</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
