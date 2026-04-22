<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    /**
     * Les tâches du projet.
     */
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Les employés assignés au projet (many-to-many).
     */
    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'employee_project');
    }
}
