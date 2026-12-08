<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'import_batch_id',
        'region',
        'quantity',
        'revenue',
        'cost',
        'sale_date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function importBatch()
    {
        return $this->belongsTo(ImportBatch::class);
    }

}
