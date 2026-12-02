<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\County;
USE App\Models\ProductCategory;
use Illuminate\Http\Request;

class CountyController extends Controller
{
    public function index()
    {
        return response()->json(
            County::with('towns')->orderBy('name')->get()

            //'categories' => ProductCategory::orderBy('name')->get(),
        );
    }
}
