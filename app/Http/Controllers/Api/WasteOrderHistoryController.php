<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WasteOrder;
use Illuminate\Http\Request;

class WasteOrderHistoryController extends Controller
{
    /**
     * Get history for a specific nasabah
     */
    public function getNasabahHistory($userId)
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
     * Get all history (for admin)
     */
    public function getAllHistory(Request $request)
    {
        try {
            $query = WasteOrder::with(['nasabah', 'petugas', 'address', 'orderItems.categoryWaste'])
                ->orderBy('created_at', 'desc');

            if ($request->has('status')) {
                $query->where('status', $request->input('status'));
            }

            if ($request->has('start_date') && $request->has('end_date')) {
                $query->whereBetween('created_at', [$request->input('start_date'), $request->input('end_date')]);
            }

            $history = $query->get();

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
                        'nasabah_saldo' => $totalnasabahSaldo,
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
}
