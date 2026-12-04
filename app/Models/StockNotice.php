<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockNotice extends Model
{
    protected $table = 'stock_notices';

    protected $fillable = [
        'session',
        'notice_date',
        'notice_for',
        'description',
        'status',
        'show_quantity',
        'show_rate',
    ];

    protected $casts = [
        'notice_date' => 'date',
        'status' => 'boolean',
        'show_quantity' => 'boolean',
        'show_rate' => 'boolean',
    ];

    public function items()
    {
        return $this->hasMany(StockNoticeItem::class, 'stock_notice_id');
    }
}