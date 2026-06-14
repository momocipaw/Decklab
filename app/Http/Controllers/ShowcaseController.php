<?php

namespace App\Http\Controllers;

use App\Models\Showcase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShowcaseController extends Controller
{
    /**
     * Display the showcase gallery with approved entries.
     */
    public function index()
    {
        $showcases = Showcase::approved()
            ->with(['customer', 'user'])
            ->latest()
            ->get();

        // Get liked showcase IDs from session
        $likedIds = session('showcase_likes', []);

        return view('showcase', compact('showcases', 'likedIds'));
    }

    /**
     * Store a new showcase submission (pending approval).
     */
    public function store(Request $request)
    {
        $rules = [
            'title'       => 'required|string|max:100',
            'image'       => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'nullable|string|max:500',
        ];

        // If guest, require a name
        if (!Auth::guard('customer')->check()) {
            $rules['submitted_by'] = 'required|string|max:100';
        }

        $request->validate($rules);

        $path = $request->file('image')->store('showcases', 'public');

        $customer = Auth::guard('customer')->user();

        Showcase::create([
            'customer_id'  => $customer?->id,
            'submitted_by' => $customer ? $customer->name : $request->submitted_by,
            'title'        => $request->title,
            'image'        => $path,
            'description'  => $request->description,
            'likes'        => 0,
            'is_featured'  => false,
            'is_approved'  => false,
        ]);

        return back()->with('success', 'Desain berhasil diupload! Menunggu persetujuan admin.');
    }

    /**
     * Toggle like on a showcase (session-based, works for guest & customer).
     */
    public function toggleLike(Request $request, $id)
    {
        $showcase = Showcase::approved()->findOrFail($id);

        $likedIds = session('showcase_likes', []);

        if (in_array($id, $likedIds)) {
            // Unlike
            $likedIds = array_values(array_diff($likedIds, [$id]));
            $showcase->decrement('likes');
            $liked = false;
        } else {
            // Like
            $likedIds[] = (int) $id;
            $showcase->increment('likes');
            $liked = true;
        }

        session(['showcase_likes' => $likedIds]);

        return response()->json([
            'liked' => $liked,
            'likes' => $showcase->fresh()->likes,
        ]);
    }
}

