<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function customerStats($userId)
    {
        try {
            // Find user by ID
            $user = User::query()->where('id', $userId)->first();

            if (!$user || !($user instanceof User)) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Get user saldo
            $userSaldo = $user->saldo ?? 0;

            // Get order statistics for the specific user
            $orderStats = [
                'pending' => $user->ordersCreated()->where('status', 'pending')->count(),
                'in_progress' => $user->ordersCreated()->where('status', 'in_progress')->count(),
                'completed' => $user->ordersCreated()->where('status', 'completed')->count(),
            ];

            // Calculate total orders
            $totalOrders = array_sum($orderStats);

            return response()->json([
                'success' => true,
                'data' => [
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'saldo' => $userSaldo,
                    'stats' => $orderStats,

                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve customer statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function officerStats($userId)
    {
        try {
            // Find user by ID
            $user = User::find($userId);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Check if user is petugas/officer
            if ($user->role !== 'petugas') {
                return response()->json([
                    'success' => false,
                    'message' => 'User is not an officer/petugas'
                ], 403);
            }

            // Get orders handled by this officer
            $handledOrderStats = [
                'pending' => $user->ordersHandled()->where('status', 'pending')->count(),
                'in_progress' => $user->ordersHandled()->where('status', 'in_progress')->count(),
                'completed' => $user->ordersHandled()->where('status', 'completed')->count(),
            ];

            // Calculate total orders handled
            $totalOrdersHandled = array_sum($handledOrderStats);

            // Get completion rate
            $completionRate = $totalOrdersHandled > 0
                ? round(($handledOrderStats['completed'] / $totalOrdersHandled) * 100, 2)
                : 0;

            // Get recent activity (orders assigned in last 30 days)
            $recentOrders = $user->ordersHandled()
                ->where('created_at', '>=', now()->subDays(30))
                ->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'saldo' => $user->saldo,
                    'stats' => $handledOrderStats,
                ]
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve officer statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
