<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Store;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function verify(Request $request, Store $store)
    {
        if ($request->user()?->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $validated = $request->validate([
            'status' => 'required|in:verified,rejected,pending',
        ]);
        $store->status = $validated['status'];
        $store->save();
        return response()->json($store->load(['town.county', 'categories']));
    }
    public function approveReview(Request $request, Review $review)
    {
        if ($request->user()?->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $review->status = 'approved';
        $review->save();
        return response()->json($review);
    }
    public function rejectReview(Request $request, Review $review)
    {
        if ($request->user()?->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $review->status = 'rejected';
        $review->save();
        return response()->json($review);
    }
}
