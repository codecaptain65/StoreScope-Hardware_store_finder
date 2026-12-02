<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewControllerAdmin extends Controller
{
    // For all reviews
    public function index()
    {
        return Review::with('store:id,name')
                     ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
                     ->latest()
                     ->get();
    }

    // Verify or reject a review
    public function updateStatus(Request $request, Review $review)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected,pending',
        ]);

        $review->update(['status' => $request->status]);

        $review->store->refreshRating();

        return response()->json(['message' => "Review {$request->status}", 'review' => $review]);
    }
}