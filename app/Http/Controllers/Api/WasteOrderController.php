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
                // Ensure order is properly loaded
                if (!$order || !isset($order->id)) {
                    return null;
                }

                // Get waste categories from order items with relationship
                $wasteCategories = $order->orderItems->isNotEmpty()
                    ? $order->orderItems->pluck('categoryWaste.name')->toArray()
                    : [$order->category ?? 'Unknown'];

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
                    'status' => $order->status ?? 'unknown',
                    'distance' => 0
                ];
            })->filter() // Remove null values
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
                    // Ensure order is properly loaded
                    if (!$order || !isset($order->id)) {
                        return null;
                    }

                    // Get waste categories from order items with relationship
                    $wasteCategories = $order->orderItems->isNotEmpty()
                        ? $order->orderItems->pluck('categoryWaste.name')->toArray()
                        : [$order->category ?? 'Unknown'];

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
                        'status' => $order->status ?? 'unknown',
                        'location' => $order->location ?? '',
                        'created_at' => $order->created_at?->format('Y-m-d H:i:s') ?? '',
                        'distance' => 0
                    ];
                })->filter() // Remove null values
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

            $validated = $validator->validated();

            // Validate that user exists and has correct role
            $user = User::find($validated['nasabah_id']);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Check if nasabah already has a non-completed waste order
            $existingOrder = WasteOrder::where('nasabah_id', $validated['nasabah_id'])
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
            $address = Address::where('id', $validated['address_id'])
                ->where('user_id', $validated['nasabah_id'])
                ->first();

            if (!$address) {
                return response()->json([
                    'success' => false,
                    'message' => 'Address not found or does not belong to the user'
                ], 404);
            }

            // Create waste order
            $wasteOrder = WasteOrder::create([
                'nasabah_id' => $validated['nasabah_id'],
                'address_id' => $validated['address_id'],
                'category' => $validated['category'],
                'location' => $address->full_address ?? $address->street ?? 'Unknown Location',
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

            $validated = $validator->validated();

            // Verify petugas exists and has correct role
            $petugas = User::find($validated['petugas_id']);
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
                'petugas_id' => $validated['petugas_id'],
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
}
