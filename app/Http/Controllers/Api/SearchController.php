<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ListingService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SearchController extends Controller
{
    public function __construct(protected ListingService $listingService)
    {
    }


    public function search(Request $request): JsonResponse
    {
        $filters = [
            'keywords' => $request->input('keywords'),
            'category_id' => $request->input('category_id'),
            'city' => $request->input('city'),
            'suburb' => $request->input('suburb'),
            'min_price' => $request->input('min_price'),
            'max_price' => $request->input('max_price'),
            'sort_by' => $request->input('sort_by', 'newest'),
        ];

        $results = $this->listingService->searchListings($filters);

        return response()->json($results);
    }

    /**
     * Get all categories for filtering.
     */
    public function categories(): JsonResponse
    {
        $categories = Category::all();
        return response()->json($categories);
    }
}
