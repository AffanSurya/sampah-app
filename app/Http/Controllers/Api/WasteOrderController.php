<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\WasteOrderResource;
use App\Models\Address;
use App\Models\User;
use App\Models\WasteOrder;
use App\Models\CategoryWaste;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WasteOrderController extends Controller
{
    /**
     * Display a data with status 'pending'.
     */
    public function showPendingStatus()
    {
        $pendingOrders = WasteOrder::where('status', 'pending')
            ->with(['nasabah', 'petugas', 'address', 'orderItems.categoryWaste'])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $pendingOrders->map(function ($order) {
                // Get waste categories from order items with relationship
                $wasteCategories = $order->orderItems->isNotEmpty()
                    ? $order->orderItems->pluck('categoryWaste.name')->toArray()
                    : [$order->category];

                return [
                    'id' => $order->id,
                    'nasabah' => [
                        'nasabah_id' => $order->nasabah_id,
                        'nasabah_name' => $order->nasabah?->name ?? 'Unknown'
                    ],
                    'address' => [
                        'latitude' => $order->address?->latitude ?? 0,
                        'longitude' => $order->address?->longitude ?? 0,
                        'street' => $order->address?->street ?? '',
                        'city' => $order->address?->city ?? ''
                    ],
                    'wasteCategory' => $wasteCategories,
                    'status' => $order->status,
                    'distance' => 0 // You can calculate actual distance based on petugas location if needed
                ];
            })
        ]);
    }

    /**
     * Display orders with status 'in_progress' for specific petugas.
     */
    public function showInProgressByPetugas($petugasId)
    {
        try {
            // Verify petugas exists and has correct role
            $petugas = User::find($petugasId);
            if (!$petugas || $petugas->role !== 'petugas') {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid petugas or user is not a petugas'
                ], 400);
            }

            $inProgressOrders = WasteOrder::where('status', 'in_progress')
                ->where('petugas_id', $petugasId)
                ->with(['nasabah', 'petugas', 'address', 'orderItems.categoryWaste'])
                ->get();

            return response()->json([
                'success' => true,
                'data' => $inProgressOrders->map(function ($order) {
                    // Get waste categories from order items with relationship
                    $wasteCategories = $order->orderItems->isNotEmpty()
                        ? $order->orderItems->pluck('categoryWaste.name')->toArray()
                        : [$order->category];

                    return [
                        'id' => $order->id,
                        'nasabah' => [
                            'nasabah_id' => $order->nasabah_id,
                            'nasabah_name' => $order->nasabah?->name ?? 'Unknown'
                        ],
                        'petugas' => [
                            'petugas_id' => $order->petugas_id,
                            'petugas_name' => $order->petugas?->name ?? 'Unknown'
                        ],
                        'address' => [
                            'latitude' => $order->address?->latitude ?? 0,
                            'longitude' => $order->address?->longitude ?? 0,
                            'street' => $order->address?->street ?? '',
                            'city' => $order->address?->city ?? ''
                        ],
                        'wasteCategory' => $wasteCategories,
                        'status' => $order->status,
                        'location' => $order->location,
                        'created_at' => $order->created_at->format('Y-m-d H:i:s'),
                        'distance' => 0 // You can calculate actual distance based on petugas location if needed
                    ];
                })
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve in-progress orders',
                'error' => $e->getMessage()
            ], 500);
        }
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

            // Check if nasabah already has a non-completed waste order
            $existingOrder = WasteOrder::where('nasabah_id', $request->nasabah_id)
                ->whereIn('status', ['pending', 'in_progress'])
                ->first();

            if ($existingOrder) {
                return response()->json([
                    'success' => false,
                    'message' => 'You already have an active waste order. Please wait until your current order is completed before creating a new one.',
                    'existing_order' => [
                        'id' => $existingOrder->id,
                        'status' => $existingOrder->status,
                        'created_at' => $existingOrder->created_at->format('Y-m-d H:i:s')
                    ]
                ], 400);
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
                ->with(['nasabah', 'petugas', 'address', 'orderItems.categoryWaste'])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $history->map(function ($order) {
                    $weights = $order->orderItems->pluck('weight')->toArray();
                    $categories = $order->orderItems->pluck('categoryWaste.name')->toArray();
                    $totalnasabahSaldo = $order->orderItems->sum('nasabah_saldo');

                    return [
                        'id' => (string) $order->id,
                        'date' => $order->created_at->format('Y-m-d'),
                        'status' => $order->status,
                        'weight' => $weights,
                        'total_weight' => array_sum($weights),
                        'saldo' => $totalnasabahSaldo,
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
                ->with(['nasabah', 'petugas', 'address', 'orderItems.categoryWaste'])
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $history->map(function ($order) {
                    $weights = $order->orderItems->pluck('weight')->toArray();
                    $categories = $order->orderItems->pluck('categoryWaste.name')->toArray();

                    return [
                        'id' => (string) $order->id,
                        'date' => $order->created_at->format('Y-m-d'),
                        'status' => $order->status,
                        'weight' => $weights,
                        'total_weight' => array_sum($weights),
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
     * Accept waste order and assign petugas (change status to in_progress)
     */
    public function acceptOrder(Request $request, string $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'petugas_id' => 'required|exists:users,id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Verify petugas exists and has correct role
            $petugas = User::find($request->petugas_id);
            if (!$petugas || $petugas->role !== 'petugas') {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid petugas or user is not a petugas'
                ], 400);
            }

            $wasteOrder = WasteOrder::findOrFail($id);

            // Check if order is in pending status
            if ($wasteOrder->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Order can only be accepted if status is pending'
                ], 400);
            }

            // Update order status and assign petugas
            $wasteOrder->update([
                'petugas_id' => $request->petugas_id,
                'status' => 'in_progress'
            ]);

            $wasteOrder->load(['nasabah', 'petugas', 'address', 'orderItems']);

            return response()->json([
                'success' => true,
                'message' => 'Order accepted successfully',
                'data' => new WasteOrderResource($wasteOrder)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to accept order',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel waste order (revert status back to pending and remove petugas assignment)
     */
    public function cancelOrder(string $id)
    {
        try {
            $wasteOrder = WasteOrder::findOrFail($id);

            // Check if order is in in_progress status
            if ($wasteOrder->status !== 'in_progress') {
                return response()->json([
                    'success' => false,
                    'message' => 'Order can only be cancelled if status is in progress'
                ], 400);
            }

            // Update order status back to pending and remove petugas assignment
            $wasteOrder->update([
                'petugas_id' => null,
                'status' => 'pending'
            ]);

            $wasteOrder->load(['nasabah', 'petugas', 'address', 'orderItems']);

            return response()->json([
                'success' => true,
                'message' => 'Order cancelled and reverted to pending status',
                'data' => new WasteOrderResource($wasteOrder)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel order',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Fill waste details by petugas (categories and weights)
     */
    public function fillWasteDetails(Request $request, string $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'petugas_id' => 'required|exists:users,id',
                'items' => 'required|array|min:1',
                'items.*.category_waste_id' => 'required|exists:category_waste,id',
                'items.*.weight' => 'required|numeric|min:0.1'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Verify petugas exists and has correct role
            $petugas = User::find($request->petugas_id);
            if (!$petugas || $petugas->role !== 'petugas') {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid petugas or user is not a petugas'
                ], 400);
            }

            $wasteOrder = WasteOrder::findOrFail($id);

            // Check if order is in in_progress status and assigned to this petugas
            if ($wasteOrder->status !== 'in_progress') {
                return response()->json([
                    'success' => false,
                    'message' => 'Order must be in progress to fill waste details'
                ], 400);
            }

            if ($wasteOrder->petugas_id !== $request->petugas_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not assigned to this order'
                ], 403);
            }

            // Delete existing order items if any
            $wasteOrder->orderItems()->delete();

            // Create new order items with waste details
            foreach ($request->items as $item) {
                $wasteOrder->orderItems()->create([
                    'category_waste_id' => $item['category_waste_id'],
                    'weight' => $item['weight'],
                    'nasabah_saldo' => 0
                ]);
            }

            // Update status to in_transit after filling details
            $wasteOrder->update([
                'status' => 'in_transit'
            ]);

            $wasteOrder->load(['nasabah', 'petugas', 'address', 'orderItems']);

            return response()->json([
                'success' => true,
                'message' => 'Waste details filled successfully',
                'data' => new WasteOrderResource($wasteOrder)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fill waste details',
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
