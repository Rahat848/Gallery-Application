<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Photo;

class PhotoController extends Controller
{
    // List all photos
    public function index()
    {
        $photos = Photo::with('album', 'comments.user', 'likes')->get();
        return view('photos.index', compact('photos'));
    }

    // Show create form
    public function create()
    {
        return view('photos.create');
    }

    // Store new photo
    public function store(Request $request)
    {
        $request->validate([
            'album_id' => 'required|exists:albums,id',
            'image'    => 'required|image|max:2048',
            'caption'  => 'nullable|string'
        ]);

        $image = $request->file('image')->store('photos', 'public');

        Photo::create([
            'album_id' => $request->album_id,
            'image'    => $image,
            'caption'  => $request->caption
        ]);

        return redirect()->route('photos.index')->with('success', 'Photo uploaded successfully.');
    }

    // Show single photo with comments & likes
    public function show(Photo $photo)
    {
        $photo->load('comments.user', 'likes'); // eager load
        return view('photos.show', compact('photo'));
    }

    // Update photo
    public function update(Request $request, Photo $photo)
    {
        $request->validate([
            'album_id' => 'required|exists:albums,id',
            'image'    => 'nullable|image|max:2048',
            'caption'  => 'nullable|string'
        ]);

        if ($request->hasFile('image')) {
            $photo->image = $request->file('image')->store('photos', 'public');
        }

        $photo->album_id = $request->album_id;
        $photo->caption  = $request->caption;
        $photo->save();

        return redirect()->route('photos.index')->with('success', 'Photo updated successfully.');
    }

    // Delete photo
    public function destroy(Photo $photo)
    {
        $photo->delete();
        return redirect()->route('photos.index')->with('success', 'Photo deleted successfully.');
    }

    // Like a photo
    public function like($photoId)
    {
        $photo = Photo::findOrFail($photoId);

        // Prevent duplicate like by same user
        $photo->likes()->firstOrCreate([
            'user_id' => auth()->id()
        ]);

        return back();
    }

    // Comment on a photo
    public function comment(Request $request, $photoId)
    {
        $request->validate([
            'comment' => 'required|string|max:255'
        ]);

        $photo = Photo::findOrFail($photoId);

        $photo->comments()->create([
            'user_id' => auth()->id(),
            'comment' => $request->comment
        ]);

        return back();
    }
}
