<?php

namespace App\Http\Controllers;

use App\Models\Dvd;
use App\Http\Resources\DvdResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DvdController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data dvd
     */
    public function index()
    {
        // ambil semua data dvd
        // $dvds = ....
    $dvds = Dvd::all();
    return ItemResource::collection($dvds);
        // return koleksi dvd
        // return ....
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data dvd baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'director' => 'nullable|string',
            'year' => 'required|integer|min:0',
            
            
            
        ]);

        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                // 'errors' => ....
                'message' => 'Please check your request',
                'errorrs' => $validator->errors()
            ], 422);
        }
 $dvds = Dvd::create($validator->validated());

 return (new ItemResource($item))
 ->additional(['message' => 'Item created succesfully'])
 ->response()
 ->setStatusCode(201);

        // Buat data dvd
        // $dvd = ....

        // return dvd yang dibuat sebagai resource
        // return ....

    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data dvd berdasarkan ID
     */
    public function show(string $id)
    {
        // Cari data dvd berdasarkan ID
        $dvd = Dvds::find($id);
    

        if (!$dvd) {
            return response()->json(['message' => 'Item not found'],404);
                // 'success' => false,
                // 'message' => ....

        }

        // return dvd sebagai resource
        return new DvdsResource($dvds);

    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data dvd yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'director' => 'sometimes|nullable|string',
            'year' => 'sometimes|required|integer|min:1990',

            
        ]);
        $dvds = Dvds::find($id);

        if (!$dvds) {
            return response()->json(['message' => 'Item not found'],404);
        }
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please check your request',
                'errors' => '$validator->errors()'
            ], 422);
        }
        $dvds->update($validator->validated());
                

        // Cari data dvd berdasarkan ID
        $dvds = Dvd::find($id);

        if (!$dvd) {
            return response()->json(['message' => 'Item not found'],404);
                // 'success' => false,
                // 'message' => ...
        }


        if ($validator->fails()) {
            return response()->json(['message' => 'Please check your request'],422);
        
                // 'success' => false,
                // 'errors' => ....
    
        }

        // Update data dvd
        // $dvd->....

        // return dvd yang diupdate sebagai resource
        // return ....
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data dvd
     */
    public function destroy(string $id)
    {
        $Dvd = Item::find($id);
        // Cari data dvd berdasarkan ID
        // $dvd = ....

        if (!$dvd) {
            return response()->json(['message' => 'Item not found'],404);
                // 'success' => false,
                // 'message' => ....
        }

        $item->delete();
        return response()->json(['message' => 'Item not found'],200);

        // Hapus data dvd
        // $dvd->....

        // return message sukses
        // return ....
    }
}
