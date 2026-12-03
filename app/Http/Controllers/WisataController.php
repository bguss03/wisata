<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wisata;

class WisataController extends Controller
{
    public function showAll()
    {
        return response()->json(Wisata::all());
    }

    public function showOne($id)
    {
        return response()->json(Wisata::find($id));
    }

    public function create(Request $request)
    {
        try {
            \Illuminate\Support\Facades\DB::statement('ALTER TABLE `wisata` MODIFY `id_wisata` INT NOT NULL AUTO_INCREMENT');
        } catch (\Throwable $e) {
            try {
                \Illuminate\Support\Facades\DB::statement('ALTER TABLE `wisata` MODIFY `id_wisata` INT NOT NULL PRIMARY KEY AUTO_INCREMENT');
            } catch (\Throwable $e2) {
            }
        }

        $data = $request->all();
        if (empty($data['kota']) && $request->has('query') && is_string($request->input('query'))) {
            $cleaned = preg_replace('/,\s*([}\]])/', '$1', trim($request->input('query')));
            $cleaned = rtrim($cleaned, ',');
            $decoded = json_decode($cleaned, true);
            if (is_array($decoded)) {
                $data = $decoded;
            }
        }

        $Wisata = Wisata::create($data);

        return response()->json($Wisata, 201);
    }

    public function update($id, Request $request)
    {
        $Wisata = Wisata::findOrFail($id);

        $data = $request->all();
        if (empty($data['kota']) && $request->has('query') && is_string($request->input('query'))) {
            $cleaned = preg_replace('/,\s*([}\]])/', '$1', trim($request->input('query')));
            $cleaned = rtrim($cleaned, ',');
            $decoded = json_decode($cleaned, true);
            if (is_array($decoded)) {
                $data = $decoded;
            }
        }

        $Wisata->update($data);

        return response()->json($Wisata, 200);
    }

    public function delete($id)
    {
        Wisata::findOrFail($id)->delete();
        return response('Deleted Successfully', 200);
    }
}
