<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class StoreController extends Controller
{
    public function index(): JsonResponse
    {
         $stores = Store::with(['town.county', 'categories'])
         ->where('status', 'verified')
         ->latest()
         ->get();

        return response()->json($stores);     
    
    }
    public function show(Store $store)
    {
        $store->load(['town.county', 'categories', 'reviews']);
        return response()->json($store);
    }
    public function store(Request $request)
    {
        if ($request->user()?->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $validated = $request->validate([
            'town_id'       => 'required|exists:towns,id',
            'name'          => 'required|string|max:150',
            'address'       => 'required|string|max:255',
            'phone'         => 'required|string|max:30',
            'whatsapp'      => 'nullable|string|max:30',
            'opening_hours' => 'nullable|string|max:150',
            'closing_hours' => 'nullable|string|max:150',
            'status'        => 'nullable|in:verified,pending,rejected',
            'category_ids'  => 'nullable|array',
            'image'         => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('stores', 'public');
        }
        $store = Store::create($validated);
        if (!empty($validated['category_ids'])) {
            $store->categories()->sync($validated['category_ids']);
        }
        return response()->json($store->load(['town.county', 'categories']), 201);
    }
    public function update(Request $request, Store $store)
    {
        if ($request->user()?->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $validated = $request->validate([
            'town_id'       => 'required|exists:towns,id',
            'name'          => 'required|string|max:150',
            'address'       => 'required|string|max:255',
            'phone'         => 'required|string|max:30',
            'whatsapp'      => 'nullable|string|max:30',
            'opening_hours' => 'nullable|string|max:150',
            'closing_hours' => 'nullable|string|max:150',
            'status'        => 'nullable|in:verified,pending,rejected',
            'category_ids'  => 'nullable|array',
            'image'         => 'nullable|image|max:2048',
        ]);
        if ($request->hasFile('image')) {
            if ($store->image_path) {
                Storage::disk('public')->delete($store->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('stores', 'public');
        }
        $store->update($validated);
        if ($request->has('category_ids')) {
            $store->categories()->sync($validated['category_ids'] ?? []);
        }
        return response()->json($store->load(['town.county', 'categories']));
    }
    public function destroy(Request $request, Store $store)
    {
        if ($request->user()?->role !== 'admin') {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        if ($store->image_path) {
            Storage::disk('public')->delete($store->image_path);
        }
        $store->delete();
        return response()->json(['message' => 'Store deleted']);
    }
}
