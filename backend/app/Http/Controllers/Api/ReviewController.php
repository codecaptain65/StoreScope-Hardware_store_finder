<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Store $store)
    {
        return response()->json($store->reviews()->where('status', 'approved')
        ->latest()
        ->get()
      );
    }


    public function store(Request $request, Store $store)
    {

   $data = $request->validate([
        'rating'      => 'required|integer|min:1|max:5',
        'reviewer_name' => 'required|string|max:100',
        'comment'     => 'nullable|string|max:1000',
    ]);

    $data['store_id'] = $store->id;
    $data['user_id']  = auth('sanctum')->id();
    $data['status']   = 'pending';// admin must approve first
    $data['reviewed_at'] = now();



    $review = Review::create($data);
    return response()->json($review, 201);
    

    // Recalculate rating from approved reviews.
    $approved = $store->reviews()->where('status', 'approved')->get();
    $store->update([
        'rating'       => $approved->avg('rating') ?? 0,
        'review_count' => $approved->count(),
    ]);
        
    $validated = $request->validate([
            'reviewer_name' => 'required|string|max:100',
            'rating'      => 'required|integer|min:1|max:5',
            'comment'     => 'nullable|string|max:1000',
        ]);
        $review = $store->reviews()->create([
            'user_id'     => $request->user()?->id,
            'reviewer_name' => $validated['reviewer_name'],
            'rating'      => $validated['rating'],
            'comment'     => $validated['comment'] ?? '',
            'status'      => 'approved',
        ]);
        // Store rating & count
        $store->review_count = $store->reviews()->count();
        $store->rating = round($store->reviews()->avg('rating'), 1);
        $store->save();
        
    }
}
