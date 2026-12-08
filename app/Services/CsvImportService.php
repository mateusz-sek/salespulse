<?php

namespace App\Services;

use App\Models\ImportBatch;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class CsvImportService
{
    public function import(UploadedFile $file, int $userId): ImportBatch
    {
        return DB::transaction(function () use ($file, $userId) {
            $batch = ImportBatch::create([
                'user_id' => $userId,
                'filename' => $file->getClientOriginalName(),
                'rows_count' => 0,
            ]);

            $handle = fopen($file->getRealPath(), 'r');
            fgetcsv($handle); 

            $count = 0;

            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                if (count($row) < 8) {
                    continue;
                }

                $product = Product::firstOrCreate(
                    [
                        'user_id' => $userId,
                        'name' => trim($row[0]),
                    ],
                    [
                        'category' => trim($row[1]) ?: 'Ogólna',
                        'sku' => trim($row[2]) ?: null,
                    ]
                );

                Sale::create([
                    'user_id' => $userId,
                    'product_id' => $product->id,
                    'import_batch_id' => $batch->id,
                    'region' => trim($row[3]),
                    'quantity' => (int) $row[4],
                    'revenue' => (float) $row[5],
                    'cost' => (float) $row[6],
                    'sale_date' => date('Y-m-d', strtotime($row[7])),
                ]);

                $count++;
            }

            fclose($handle);

            $batch->update(['rows_count' => $count]);

            return $batch;
        });
    }
}
