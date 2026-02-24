@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">All Albums</h3>

    <div class="row mb-3">
        @auth
            @if(auth()->user()->role === 'admin')
                <div class="col-12 mb-2">
                    <a href="{{ route('albums.create') }}" class="btn btn-success">Create New Album (Admin)</a>
                </div>
            @endif
        @endauth
    </div>

    <div class="row">
        @foreach($albums as $album)
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5>{{ $album->title }}</h5>
                    <p>Country: {{ $album->country_name }}</p>

                    <a href="{{ route('albums.show', $album->id) }}" class="btn btn-primary btn-sm">View Photos</a>

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('albums.edit', $album->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('albums.destroy', $album->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
