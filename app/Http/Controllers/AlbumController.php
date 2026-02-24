<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Album;
use App\Models\Photo;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::with('photos')->get();
        return view('home', compact('albums'));
    }

    public function create()
    {
        return view('albums.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'country_name'=>'required|string|max:255',
            'photo'=>'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $album = Album::create($request->only('title','country_name'));

        if($request->hasFile('photo')){
            $path = $request->file('photo')->store('photos','public');
            Photo::create([
                'album_id'=>$album->id,
                'image'=>$path,
                'caption'=>$request->title
            ]);
        }

        return redirect()->route('albums.index')->with('success','Album created successfully.');
    }

    public function show(Album $album)  // ✅ Add this method
    {
        $album->load('photos'); // eager load photos
        return view('albums.show', compact('album'));
    }

    public function edit(Album $album)
    {
        return view('albums.edit', compact('album'));
    }

    public function update(Request $request, Album $album)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'country_name'=>'required|string|max:255',
            'photo'=>'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $album->update($request->only('title','country_name'));

        if($request->hasFile('photo')){
            if($album->photos()->exists()){
                $oldPhoto = $album->photos()->first();
                if(Storage::disk('public')->exists($oldPhoto->image)){
                    Storage::disk('public')->delete($oldPhoto->image);
                }
                $oldPhoto->delete();
            }
            $path = $request->file('photo')->store('photos','public');
            Photo::create([
                'album_id'=>$album->id,
                'image'=>$path,
                'caption'=>$request->title
            ]);
        }

        return redirect()->route('albums.index')->with('success','Album updated successfully.');
    }

    public function destroy(Album $album)
    {
        foreach($album->photos as $photo){
            if(Storage::disk('public')->exists($photo->image)){
                Storage::disk('public')->delete($photo->image);
            }
        }
        $album->delete();
        return redirect()->route('albums.index')->with('success','Album deleted successfully.');
    }
}
