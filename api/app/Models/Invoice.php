<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'number',
    ];    

    public function InvoiceDetails() {
        return $this->hasMany(InvoiceDetail::class);
    }
}
