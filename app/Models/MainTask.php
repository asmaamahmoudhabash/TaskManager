<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SubTask;
use App\Models\User;

class MainTask extends Model
{

    protected $fillable = [
        'title',
        'description',
        'user_id',
    ];

    // علاقة SubTasks
    public function subTasks(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SubTask::class);
    }

    // علاقة User
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
