<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    public function breakdowns() { return $this->hasMany(PoBreakdown::class); }
public function invoice() { return $this->hasOne(Invoice::class); }
public function buyer() { return $this->belongsTo(Buyer::class); }
public function vendor() { return $this->belongsTo(Vendor::class); }
}
