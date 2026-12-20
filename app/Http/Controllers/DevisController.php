<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DevisController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'service' => 'required|string|max:100',
            'ville' => 'required|string|max:120',
            'projet' => 'required|string|max:2000',
            'client' => 'required|string|max:200',
        ]);

        DB::table('demandes_devis')->insert($data + ['created_at' => now()]);

        return response()->json(['success' => true], 201);
    }
}
