<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'judul', 'batas_pengerjaan', 'branch_id', 'area_id',
        'detail_lokasi', 'deskripsi', 'prioritas', 'status',
        'foto', 'created_by'
    ];

    public function penempatan() {
        return $this->belongsTo(Branch::class);
    }

    public function area() {
        return $this->belongsTo(Area::class);
    }

 public function patroli() {
    return $this->belongsToMany(User::class, 'task_patroli', 'task_id', 'user_id');
}

public function creator() {
    return $this->belongsTo(User::class, 'created_by');
}

public function statusHistories() {
    return $this->hasMany(TaskStatusHistory::class);
}


}
