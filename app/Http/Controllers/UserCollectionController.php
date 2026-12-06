<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\Request;

class UserCollectionController extends Controller
{
    public function index(User $user)
    {
        return new UserResource($user->load('mediaCollection'));
    }

    public function store(Request $request, User $user)
    {
        $validated = $request->validate([
            'media_id' => 'required|exists:media,id',
        ]);

        $mediaId = $validated['media_id'];

        if ($user->mediaCollection()->whereKey($mediaId)->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di koleksi pengguna.',
            ], 409);
        }

        $user->mediaCollection()->attach($mediaId);

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi.',
            'data' => new UserResource($user->load('mediaCollection')),
        ], 201);
    }

    public function destroy(User $user, Media $media)
    {
        if (! $user->mediaCollection()->whereKey($media->id)->exists()) {
            return response()->json([
                'message' => 'Media tidak ditemukan dalam koleksi.',
            ], 404);
        }

        $user->mediaCollection()->detach($media->id);

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi.',
        ]);
    }
}
