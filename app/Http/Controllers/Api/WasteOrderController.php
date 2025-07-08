<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\WasteOrderResource;
use App\Models\Address;
use App\Models\User;
use App\Models\WasteOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WasteOrderController extends Controller
{
    /**
     * Display a data with status 'pending'.
     */
    public function showPendingStatus()
    {
        $pendingOrders = WasteOrder::where('status', 'pending')->with(['nasabah', 'petugas', 'address'])->get();

        return WasteOrderResource::collection($pendingOrders);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function createWasteOrder(Request $request)
    {
        try {
            // Validation rules
            $validator = Validator::make($request->all(), [
                'category' => 'required|string|max:255',
                'nasabah_id' => 'required|exists:users,id',
                'address_id' => 'required|exists:addresses,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Validate that user exists and has correct role
            $user = User::find($request->nasabah_id);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Validate that address belongs to the user
            $address = Address::where('id', $request->address_id)
                ->where('user_id', $request->nasabah_id)
                ->first();

            if (!$address) {
                return response()->json([
                    'success' => false,
                    'message' => 'Address not found or does not belong to the user'
                ], 404);
            }

            // Create waste order
            $wasteOrder = WasteOrder::create([
                'nasabah_id' => $request->nasabah_id,
                'address_id' => $request->address_id,
                'category' => $request->category,
                'location' => $address->full_address ?? $address->address,
                'status' => 'pending',
                'petugas_id' => null
            ]);

            // Load relationships for response
            $wasteOrder->load(['nasabah', 'address']);

            return response()->json([
                'success' => true,
                'message' => 'Waste pickup request created successfully',
                'data' => new WasteOrderResource($wasteOrder)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create waste pickup request',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get history for a specific nasabah
     */
    public function getnasabahHistory($userId)
    {
        try {
            // Verify user is nasabah
            $user = User::find($userId);
            if (!$user || $user->role !== 'nasabah') {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found or not authorized for nasabah history'
                ], 404);
            }

            $history = WasteOrder::where('nasabah_id', $userId)
                ->with(['nasabah', 'petugas', 'address', 'orderItems'])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $history->map(function ($order) {
                    $weights = $order->orderItems->pluck('weight')->toArray();
                    $categories = $order->orderItems->pluck('category')->toArray();
                    $totalnasabahPoints = $order->orderItems->sum('nasabah_points');

                    return [
                        'id' => (string) $order->id,
                        'date' => $order->created_at->format('Y-m-d'),
                        'status' => $order->status,
                        'weight' => $weights,
                        'total_weight' => array_sum($weights),
                        'points' => $totalnasabahPoints,
                        'location' => $order->location,
                        'wasteCategory' => $categories
                    ];
                })
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve history',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get history for a specific petugas
     */
    public function getPetugasHistory($userId)
    {
        try {
            // Verify user is petugas
            $user = User::find($userId);
            if (!$user || $user->role !== 'petugas') {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found or not authorized for petugas history'
                ], 404);
            }

            $history = WasteOrder::where('petugas_id', $userId)
                ->with(['nasabah', 'petugas', 'address', 'orderItems'])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $history->map(function ($order) {
                    $weights = $order->orderItems->pluck('weight')->toArray();
                    $categories = $order->orderItems->pluck('category')->toArray();
                    $totalPetugasPoints = $order->orderItems->sum('petugas_points');

                    return [
                        'id' => (string) $order->id,
                        'date' => $order->created_at->format('Y-m-d'),
                        'status' => $order->status,
                        'weight' => $weights,
                        'total_weight' => array_sum($weights),
                        'points' => $totalPetugasPoints,
                        'location' => $order->location,
                        'wasteCategory' => $categories,
                        'nasabah_name' => $order->nasabah?->name
                    ];
                })
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve petugas history',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all history (for admin/petugas)
     */
    public function getAllHistory(Request $request)
    {
        try {
            $query = WasteOrder::with(['nasabah', 'petugas', 'address', 'orderItems'])
                ->orderBy('created_at', 'desc');

            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            if ($request->has('start_date') && $request->has('end_date')) {
                $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
            }

            $history = $query->get();

            return response()->json([
                'success' => true,
                'data' => $history->map(function ($order) {
                    $weights = $order->orderItems->pluck('weight')->toArray();
                    $categories = $order->orderItems->pluck('category')->toArray();
                    $totalnasabahPoints = $order->orderItems->sum('nasabah_points');
                    $totalPetugasPoints = $order->orderItems->sum('petugas_points');

                    return [
                        'id' => (string) $order->id,
                        'date' => $order->created_at->format('Y-m-d'),
                        'status' => $order->status,
                        'weight' => $weights,
                        'total_weight' => array_sum($weights),
                        'nasabah_points' => $totalnasabahPoints,
                        'petugas_points' => $totalPetugasPoints,
                        'location' => $order->location,
                        'wasteCategory' => $categories,
                        'nasabah_name' => $order->nasabah?->name,
                        'petugas_name' => $order->petugas?->name,
                    ];
                })
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve history',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Complete pickup with weight and points data
     */
    public function completePickup(Request $request, string $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'petugas_id' => 'required|exists:users,id',
                'items' => 'required|array',
                'items.*.category' => 'required|string',
                'items.*.weight' => 'required|numeric|min:0',
                'items.*.nasabah_points' => 'nullable|integer|min:0',
                'items.*.petugas_points' => 'nullable|integer|min:0'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $wasteOrder = WasteOrder::findOrFail($id);

            // Update order status and assign petugas
            $wasteOrder->update([
                'petugas_id' => $request->petugas_id,
                'status' => 'completed'
            ]);

            // Delete existing order items if any
            $wasteOrder->orderItems()->delete();

            // Create new order items
            foreach ($request->items as $item) {
                $wasteOrder->orderItems()->create([
                    'category' => $item['category'],
                    'weight' => $item['weight'],
                    'nasabah_points' => $item['nasabah_points'] ?? ($item['weight'] * 10), // Default: 10 points per kg
                    'petugas_points' => $item['petugas_points'] ?? ($item['weight'] * 1) // Default: 1 point per kg
                ]);
            }

            $wasteOrder->load(['nasabah', 'petugas', 'address', 'orderItems']);

            return response()->json([
                'success' => true,
                'message' => 'Pickup completed successfully',
                'data' => new WasteOrderResource($wasteOrder)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to complete pickup',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $wasteOrder = WasteOrder::with(['nasabah', 'petugas', 'address', 'orderItems'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => new WasteOrderResource($wasteOrder)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Waste order not found',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
