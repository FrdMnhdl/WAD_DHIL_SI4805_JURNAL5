<?php

namespace App\Http\Controllers;

use App\Models\Vinyl;
use App\Http\Resources\VinylResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VinylController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data vinyl
     */
    public function index()
    {
        // ambil semua data vinyl
        // $vinyls = ....
        $vinyls = vinyl::all();
        return VinylResource::collection($vinyls);
        // return koleksi vinyl
        // return ....
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data vinyl baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, artist dan year
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'year' => 'required|year|min:2025',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
                 // 'success' => false,
                // 'errors' => ....
            ], 422);
        }

        // Buat data vinyl
        // $vinyl = ....
        $vinyl = vinyl::create($validator->validated());
        // return vinyl yang dibuat sebagai resource
        // return ....
        return (new VinylResource($vinyl))
            ->additional(['message' => 'vinyl created successfully'])
            ->response()
            ->setStatuscode(201);
    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data vinyl berdasarkan ID
     */
    public function show(string $id)
    {
        // Cari data vinyl berdasarkan ID
        // $vinyl = ....
        $vinyl = vinyl::find($id);
        if (!$vinyl) {
            return response()->json(['message' => 'vinyl not found'
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }

        // return vinyl sebagai resource
        // return ....
        return new VinylResource($vinyl);
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data vinyl yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, artist dan year
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'artist' => 'sometimes|required|string|max:255',
            'year' => 'sometimes|year|min:2025',
        ]);

        // Cari data vinyl berdasarkan ID
        // $vinyl = ....
        $vinyl = vinyl::find($id);

        if (!$vinyl) {
            return response()->json(['message' => 'vinyl not found'
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator-errors()
                // 'success' => false,
                // 'errors' => ....
            ], 422);
        }

        // Update data vinyl
        // $vinyl->....
        $vinyl->update($validator->validated());
        // return vinyl yang diupdate sebagai resource
        // return ....
        return (new VinylResource($vinyl))
            ->additional(['message' => 'vinyl updated successfully'])
            ->response()
            ->setStatusCode(200);
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data vinyl
     */
    public function destroy(string $id)
    {
        // Cari data vinyl berdasarkan ID
        // $vinyl = ....
        $vinyl = vinyl::find($id);
        if (!$vinyl) {
            return response()->json(['message' => 'vinyl not found'
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }

        // Hapus data vinyl
        // $vinyl->....
        $vinyl->delete();
        return response()->json(['message' => 'vinyl deleted successfully'],200);
        // return message sukses
        // return ....
    }
}
