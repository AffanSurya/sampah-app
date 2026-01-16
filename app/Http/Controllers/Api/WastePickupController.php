<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\WasteOrderResource;
use App\Models\User;
use App\Models\WasteOrder;
use App\Models\CategoryWaste;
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

            $totalNasabahSaldo = 0;

            // Create new order items with waste details and calculate saldo
            foreach ($validated['items'] as $item) {
                // Get category waste to get price per kg
                $categoryWaste = CategoryWaste::findOrFail($item['category_waste_id']);
                
                // Calculate nasabah_saldo = weight * price_per_kg
                $nasabahSaldo = $item['weight'] * $categoryWaste->price_per_kg;
                $totalNasabahSaldo += $nasabahSaldo;

                $wasteOrder->orderItems()->create([
                    'category_waste_id' => $item['category_waste_id'],
                    'weight' => $item['weight'],
                    'nasabah_saldo' => $nasabahSaldo
                ]);
            }

            // Add total nasabah_saldo to user's saldo
            $nasabah = $wasteOrder->nasabah;
            $nasabah->increment('saldo', $totalNasabahSaldo);

            // Update status to completed after filling details
            $wasteOrder->update([
                'status' => 'completed'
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
}
