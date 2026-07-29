<?php

namespace App\Http\Controllers;

use App\Services\GachaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GachaController extends Controller
{
    public function draw(Request $request): JsonResponse
    {
        // 送られてきた「今までの回数」を受け取る (無ければ0)
        $pulled = (int) $request->input('pulled', 0);

        $service = new GachaService();
        $results = $service->drawTen($pulled);

        return response()->json(['results' => $results]);
    }
}