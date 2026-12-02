<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StoreControllerAdmin extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Store::with(['town.county', 'categories'])->latest()->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'           => 'required|string|max:255',
            'town_id'        => 'required|exists:towns,id',
            'address'        => 'required|string',
            'phone'          => 'required|string',
            'whatsapp'       => 'nullable|string',
            'opening_hours'  => 'nullable|string',
            'image'          => 'nullable|image|max:4096',
            'category_ids'   => 'nullable|array',
            'category_ids.*' => 'integer',
        ]);

        
        $data['slug'] = Str::slug($data['name']) . '-' . uniqid();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('stores', 'public');
        }

        $store = Store::create($data);
        $store->categories()->sync($data['category_ids'] ?? []);

        return response()->json($store->load(['town.county', 'categories']), 201);
    }

    public function update(Request $request, Store $store): JsonResponse
    {
        $data = $request->validate([
            'name'           => 'sometimes|string|max:255',
            'town_id'        => 'sometimes|exists:towns,id',
            'address'        => 'sometimes|string',
            'phone'          => 'sometimes|string',
            'whatsapp'       => 'nullable|string',
            'opening_hours'  => 'nullable|string',
            'image'          => 'nullable|image|max:4096',
            'category_ids'   => 'nullable|array',
            'category_ids.*' => 'integer',
        ]);

        if (isset($data['name'])) {
             $data['slug'] = Str::slug($data['name']);          
        }


        if ($request->hasFile('image')) {
            if ($store->image) Storage::disk('public')->delete($store->image);
            $data['image'] = $request->file('image')->store('stores', 'public');
        }

        $store->update($data);
        $store->categories()->sync($data['category_ids'] ?? []);

        return response()->json($store->load(['town.county', 'categories']));
    }

    public function updateStatus(Request $request, Store $store): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:verified,pending,rejected',
        ]);

        $store->update(['status' => $request->status]);
        return response()->json($store->load(['town.county', 'categories']));
    }

    public function destroy(Store $store): JsonResponse
    {
        if ($store->image) Storage::disk('public')->delete($store->image);
        $store->categories()->detach();
        $store->delete();

        return response()->json(['message' => 'Store deleted']);
    }
}