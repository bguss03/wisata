<?php

namespace App\Http\Controllers;

use App\Models\Wisata;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\DB;

class WisataController extends Controller implements HasMiddleware
{
    /**
     * @return array<int, string>
     */
    public static function middleware(): array
    {
        return ['auth:api'];
    }

    public function showAll(): JsonResponse
    {
        return response()->json(Wisata::all());
    }

    public function showOne(int $id): JsonResponse
    {
        return response()->json(Wisata::find($id));
    }

    public function create(Request $request): JsonResponse
    {
        try {
            DB::statement('ALTER TABLE `wisata` MODIFY `id_wisata` INT NOT NULL AUTO_INCREMENT');
        } catch (\Throwable $e) {
            try {
                DB::statement('ALTER TABLE `wisata` MODIFY `id_wisata` INT NOT NULL PRIMARY KEY AUTO_INCREMENT');
            } catch (\Throwable $e2) {
            }
        }

        $data = $request->all();
        if (empty($data['kota']) && $request->has('query') && is_string($request->input('query'))) {
            $cleaned = preg_replace('/,\s*([}\]])/', '$1', trim($request->input('query'))) ?? '';
            $cleaned = rtrim($cleaned, ',');
            $decoded = json_decode($cleaned, true);
            if (is_array($decoded)) {
                $data = $decoded;
            }
        }

        $Wisata = Wisata::create($data);

        return response()->json($Wisata, 201);
    }

    public function update(int $id, Request $request): JsonResponse
    {
        $Wisata = Wisata::findOrFail($id);

        $data = $request->all();
        if (empty($data['kota']) && $request->has('query') && is_string($request->input('query'))) {
            $cleaned = preg_replace('/,\s*([}\]])/', '$1', trim($request->input('query'))) ?? '';
            $cleaned = rtrim($cleaned, ',');
            $decoded = json_decode($cleaned, true);
            if (is_array($decoded)) {
                $data = $decoded;
            }
        }

        $Wisata->update($data);

        return response()->json($Wisata, 200);
    }

    public function delete(int $id): Response
    {
        Wisata::findOrFail($id)->delete();

        return response('Deleted Successfully', 200);
    }
}
