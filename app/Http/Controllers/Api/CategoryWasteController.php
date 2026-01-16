<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CategoryWaste;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CategoryWasteController extends Controller
{
    /**
     * Display a listing of waste categories.
     */
    public function index(): JsonResponse
    {
        try {
            $categories = CategoryWaste::all();

            return response()->json([
                'success' => true,
                'data' => $categories
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve waste categories',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
