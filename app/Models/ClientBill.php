<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientBill extends Model
{
    protected $table = 'client_bills';

    protected $fillable = ['client', 'period', 'hours', 'total'];

    protected $casts = ['hours' => 'decimal:2', 'total' => 'decimal:2'];
}
