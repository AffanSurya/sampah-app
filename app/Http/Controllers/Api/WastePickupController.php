<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\WasteOrderResource;
use App\Models\User;
use App\Models\WasteOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WastePickupController extends Controller
{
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

            // Check if order is in in_progress status and assigned to this petugas
            if ($wasteOrder->status !== 'in_progress') {
                return response()->json([
                    'success' => false,
                    'message' => 'Order must be in progress to fill waste details'
                ], 400);
            }

            if ($wasteOrder->petugas_id !== $validated['petugas_id']) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not assigned to this order'
                ], 403);
            }

            // Delete existing order items if any
            $wasteOrder->orderItems()->delete();

            // Create new order items with waste details
            foreach ($validated['items'] as $item) {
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
     * Complete pickup with weight and saldo data
     */
    public function completePickup(Request $request, string $id)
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

            $wasteOrder = WasteOrder::findOrFail($id);

            // Check if order is in in_transit status and has waste details
            if ($wasteOrder->status !== 'in_transit') {
                return response()->json([
                    'success' => false,
                    'message' => 'Order must be in transit to complete'
                ], 400);
            }

            if ($wasteOrder->petugas_id !== $validated['petugas_id']) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not assigned to this order'
                ], 403);
            }

            // Check if waste details have been filled
            if ($wasteOrder->orderItems()->count() === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please fill waste details before completing the pickup'
                ], 400);
            }

            // Calculate and update saldo for each order item
            $totalNasabahSaldo = 0;

            foreach ($wasteOrder->orderItems as $item) {
                $categoryWaste = $item->categoryWaste;

                // Calculate nasabah saldo based on category type and price
                $basePoints = $item->weight * $categoryWaste->price_per_kg;
                $nasabahMultiplier = match ($categoryWaste->type) {
                    'Organik' => 1.2,
                    'Anorganik' => 1.5,
                    'Elektronik' => 2.5,
                    'B3 (Berbahaya)' => 2.0,
                    'Campuran' => 1.0,
                    default => 1.2
                };
                $nasabahSaldo = (int) floor($basePoints * $nasabahMultiplier);

                $item->update([
                    'nasabah_saldo' => $nasabahSaldo
                ]);

                $totalNasabahSaldo += $nasabahSaldo;
            }

            // Update user saldo (only nasabah gets saldo)
            $wasteOrder->nasabah->increment('saldo', $totalNasabahSaldo);

            // Update order status to completed
            $wasteOrder->update([
                'status' => 'completed'
            ]);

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
}
