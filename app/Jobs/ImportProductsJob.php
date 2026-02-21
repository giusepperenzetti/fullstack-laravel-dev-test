<?php

namespace App\Jobs;

use App\Models\Image;
use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class ImportProductsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * @param array<int, array<string, mixed>> $products
     */
    public function __construct(public array $products) {}

    public function handle(): void
    {
        foreach (array_chunk($this->products, 200) as $chunk) {
            DB::transaction(function () use ($chunk) {
                foreach ($chunk as $p) {
                    $externalId = $p['product_id'] ?? null;

                    $product = $externalId
                        ? Product::updateOrCreate(
                            ['external_id' => (int) $externalId],
                            $this->mapProduct($p)
                        )
                        : Product::updateOrCreate(
                            ['source_url' => $p['source_url'] ?? null, 'title' => $p['title']],
                            $this->mapProduct($p)
                        );

                    // supporto a image_url singola
                    if (!empty($p['image_url'])) {
                        Image::updateOrCreate(
                            ['product_id' => $product->id, 'url' => $p['image_url']],
                            ['alt' => $product->title, 'sort_order' => 0]
                        );
                    }

                    // opzionale: supporto a images[] se lo mandi
                    if (!empty($p['images']) && is_array($p['images'])) {
                        $i = 0;
                        foreach ($p['images'] as $img) {
                            if (is_string($img) && $img !== '') {
                                Image::updateOrCreate(
                                    ['product_id' => $product->id, 'url' => $img],
                                    ['alt' => $product->title, 'sort_order' => $i++]
                                );
                            } elseif (is_array($img) && !empty($img['url'])) {
                                Image::updateOrCreate(
                                    ['product_id' => $product->id, 'url' => $img['url']],
                                    [
                                        'alt' => $img['alt'] ?? $product->title,
                                        'sort_order' => $img['sort_order'] ?? $i++,
                                    ]
                                );
                            }
                        }
                    }
                }
            });
        }
    }

    /**
     * @param array<string, mixed> $p
     * @return array<string, mixed>
     */
    private function mapProduct(array $p): array
    {
        return [
            'title'       => $p['title'],
            'price'       => isset($p['price']) ? (float) $p['price'] : null,
            'currency'    => $p['currency'] ?? 'EUR',
            'description' => $p['description'] ?? null,
            'category'    => $p['category'] ?? null,
            'platform'    => $p['platform'] ?? null,
            'developer'   => $p['developer'] ?? null,
            'type'        => $p['type'] ?? null,
            'source_url'  => $p['source_url'] ?? null,
        ];
    }
}
