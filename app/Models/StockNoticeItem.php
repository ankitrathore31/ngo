<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockNoticeItem extends Model
{
    protected $table = 'stock_notice_items';

    protected $fillable = [
        'stock_notice_id',
        'material_name',
        'quantity',
        'unit',
        'rate',
        'rate_quantity',
        'remark',
    ];

    public function notice()
    {
        return $this->belongsTo(StockNotice::class, 'stock_notice_id');
    }
}
