<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    protected $fillable = [
        'user_id', 'item_id', 'quantity', 'borrow_date', 'return_date',
        'returned_at', 'status', 'notes', 'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'borrow_date' => 'date',
            'return_date' => 'date',
            'returned_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class)->withTrashed();
    }

    public function isOverdue(): bool
    {
        return $this->status === 'approved' && $this->return_date->isPast();
    }
}