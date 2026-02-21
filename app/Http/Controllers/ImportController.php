<?php

namespace App\Http\Controllers;

use App\Jobs\ImportProductsJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ImportController extends Controller
{
    public function store(Request $request)
    {
        // accetta: [ {...}, {...} ] oppure { "products": [ ... ] }
        $payload = $request->all();
        $products = $payload['products'] ?? $payload;

        $v = Validator::make(
            ['products' => $products],
            [
                'products' => ['required', 'array', 'min:1'],
                'products.*.title' => ['required', 'string', 'max:255'],
                'products.*.price' => ['nullable', 'numeric'],
                'products.*.currency' => ['nullable', 'string', 'size:3'],
                'products.*.image_url' => ['nullable', 'string', 'max:2048'],
                'products.*.description' => ['nullable', 'string'],
                'products.*.category' => ['nullable', 'string', 'max:255'],
                'products.*.platform' => ['nullable', 'string', 'max:255'],
                'products.*.developer' => ['nullable', 'string', 'max:255'],
                'products.*.type' => ['nullable', 'string', 'max:255'],
                'products.*.source_url' => ['nullable', 'string', 'max:2048'],
                'products.*.product_id' => ['nullable', 'integer'],
                'products.*.images' => ['nullable', 'array'],
            ]
        );

        if ($v->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $v->errors(),
            ], 422);
        }

        ImportProductsJob::dispatch($products);

        return response()->json([
            'message' => 'Import queued',
            'queued_count' => count($products),
        ], 202);
    }
}
