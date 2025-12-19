<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bill_detail extends Model
{
    use HasFactory;

    protected $table = 'bill_details';

    protected $fillable = [
        'id_bill',
        'id_phong',
        'id_customer',
        'address',
        'gia_thue',
        'id_done',
    ];
}
