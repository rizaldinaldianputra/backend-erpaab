<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskStatusHistory extends Model
{
    use HasFactory;

    protected $fillable = ['task_id', 'status', 'changed_at', 'changed_by'];

    public function task() {
        return $this->belongsTo(Task::class);
    }

    public function changer() {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
