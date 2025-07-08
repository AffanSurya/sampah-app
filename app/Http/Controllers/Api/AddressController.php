<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AddressController extends Controller
{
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
    public function store(Request $request)
    {

        $validated = $request->validate([
            'user_id'     => 'required|exists:users,id',
            'street'      => 'required|string|max:255',
            'rt'          => 'required|string|max:10',
            'rw'          => 'required|string|max:10',
            'district'    => 'required|string|max:100',
            'city'        => 'required|string|max:100',
            'province'    => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'notes'       => 'required|string',
            'latitude'    => 'required|numeric',
            'longitude'   => 'required|numeric',
        ]);

        $address = Address::create($validated);

        return response()->json([
            'message' => 'Alamat berhasil dibuat',
            'data' => $address
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $userId)
    {
        // method to get all addresses for a user
        $addresses = Address::where('user_id', $userId)->get();

        // method to get the latest address for a user
        // $address = Address::where('user_id', $userId)->latest()->first();


        if ($addresses->isEmpty()) {
            return response()->json([
                'message' => 'Alamat tidak ditemukan untuk user ini.'
            ], 404);
        }

        return response()->json([
            'message' => 'Alamat ditemukan.',
            'data' => $addresses
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $address = Address::find($id);

        if (!$address) {
            return response()->json([
                'message' => 'Alamat tidak ditemukan.'
            ], 404);
        }

        $validated = $request->validate([
            'street'      => 'sometimes|required|string|max:255',
            'rt'          => 'sometimes|required|string|max:10',
            'rw'          => 'sometimes|required|string|max:10',
            'district'    => 'sometimes|required|string|max:100',
            'city'        => 'sometimes|required|string|max:100',
            'province'    => 'sometimes|required|string|max:100',
            'postal_code' => 'sometimes|required|string|max:20',
            'notes'       => 'sometimes|required|string',
            'latitude'    => 'sometimes|required|numeric',
            'longitude'   => 'sometimes|required|numeric',
        ]);

        $address->update($validated);

        return response()->json([
            'message' => 'Alamat berhasil diperbarui.',
            'data' => $address
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $address = Address::find($id);

        if (!$address) {
            return response()->json([
                'message' => 'Alamat tidak ditemukan.'
            ], 404);
        }

        $address->delete();

        return response()->json([
            'message' => 'Alamat berhasil dihapus.'
        ], 200);
    }
}
