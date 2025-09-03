<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Penempatan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'branches'; // nama tabel di DB

    protected $fillable = [
        'name',
        'address',
        'city',
        'latitude',
        'longitude',
        'manager',
        'nohp',
        'npwp_list_id',
        'radius',
        'radius_tracker',
        'state',
        'status',
        'tanggal',
        'tanggal_akhir',
        'telegram_chat_id',
        'timezone',
        'tracker_interval',
        'type',
    ];

    protected $dates = ['tanggal', 'tanggal_akhir', 'created_at', 'updated_at', 'deleted_at'];
}
