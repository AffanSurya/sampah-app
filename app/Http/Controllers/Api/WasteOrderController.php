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
        $pendingOrders = WasteOrder::where('status', 'pending')->with(['warga', 'petugas', 'address'])->get();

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
                'warga_id' => 'required|exists:users,id',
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
            $user = User::find($request->warga_id);
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Validate that address belongs to the user
            $address = Address::where('id', $request->address_id)
                ->where('user_id', $request->warga_id)
                ->first();

            if (!$address) {
                return response()->json([
                    'success' => false,
                    'message' => 'Address not found or does not belong to the user'
                ], 404);
            }

            // Create waste order
            $wasteOrder = WasteOrder::create([
                'warga_id' => $request->warga_id,
                'address_id' => $request->address_id,
                'category' => $request->category,
                'location' => $address->full_address ?? $address->address,
                'status' => 'pending',
                'petugas_id' => null
            ]);

            // Load relationships for response
            $wasteOrder->load(['warga', 'address']);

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
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
