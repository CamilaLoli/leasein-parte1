<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ValidarEquiposRequest;
use App\Models\Equipo;
use Illuminate\Http\JsonResponse;

class EquipoController extends Controller
{
    public function index(): JsonResponse
    {
        $equipos = Equipo::query()
            ->orderBy('codigo')
            ->get(['id', 'codigo', 'tipo', 'cliente', 'estado', 'fecha_entrega']);

        return response()->json($equipos);
    }

    public function validar(ValidarEquiposRequest $request): JsonResponse
    {
        $codigos = collect($request->validated('codigos'))
            ->map(fn (string $codigo) => strtoupper(trim($codigo)))
            ->filter()
            ->unique()
            ->values();

        $existentes = Equipo::query()
            ->whereIn('codigo', $codigos)
            ->pluck('codigo')
            ->flip();

        [$encontrados, $noEncontrados] = $codigos->partition(
            fn (string $codigo) => $existentes->has($codigo)
        );

        return response()->json([
            'encontrados' => $encontrados->values(),
            'no_encontrados' => $noEncontrados->values(),
        ]);
    }
}
