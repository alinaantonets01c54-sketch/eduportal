<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['code', 'direction_id', 'created_by', 'title', 'description',
        'starts_at', 'ends_at', 'capacity', 'image_path', 'status'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime',
            'capacity' => 'integer'];
    }

    public function direction() { return $this->belongsTo(Direction::class); }
    public function author() { return $this->belongsTo(User::class, 'created_by'); }
    public function enrollments() { return $this->hasMany(Enrollment::class); }

    public function activeEnrollments()
    {
        return $this->enrollments()->where('status', 'active');
    }

    public function getAvailablePlacesAttribute(): int
    {
        $count = $this->active_enrollments_count ?? $this->activeEnrollments()->count();
        return max(0, $this->capacity - $count);
    }
}
