<?php

namespace App\Http\Controllers;

use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::with('users');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->input('search').'%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        $media = $query->latest()->paginate(10);

        return MediaResource::collection($media);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255|unique:media,title',
            'type' => 'required|in:anime,drama,manga,light_novel',
            'genre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'release_year' => 'nullable|digits:4',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')
                ->store('media', 'public');
        }

        unset($data['thumbnail']);

        $media = Media::create($data);

        return response()->json([
            'message' => 'Media berhasil ditambahkan',
            'data' => new MediaResource($media),
        ], 201);
    }

    public function show(Media $media)
    {
        return new MediaResource($media->load('users'));
    }

    public function update(Request $request, Media $media)
    {
        $data = $request->validate([
            'title' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('media', 'title')->ignore($media->id),
            ],
            'type' => 'sometimes|required|in:anime,drama,manga,light_novel',
            'genre' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'release_year' => 'nullable|digits:4',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($media->thumbnail_path) {
                Storage::disk('public')->delete($media->thumbnail_path);
            }

            $data['thumbnail_path'] = $request->file('thumbnail')
                ->store('media', 'public');
        }

        unset($data['thumbnail']);

        $media->update($data);

        return new MediaResource($media->load('users'));
    }

    public function destroy(Media $media)
    {
        if ($media->thumbnail_path) {
            Storage::disk('public')->delete($media->thumbnail_path);
        }

        $media->delete();

        return response()->json([
            'message' => 'Media berhasil dihapus',
        ]);
    }
}
