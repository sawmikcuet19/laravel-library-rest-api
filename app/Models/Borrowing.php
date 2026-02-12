<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Borrowing extends Model
{
    /** @use HasFactory<\Database\Factories\BorowingFactory> */
    use HasFactory;

    protected $fillable = [
        'book_id',
        'member_id',
        'borrowed_date',
        'due_date',
        'returned_date',
        'status',
    ];

    protected $casts = [
        'borrowed_date' => 'date',
        'due_date' => 'date',
        'returned_date' => 'date',
    ];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Borrowing belongs to a Member.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Check if the borrowing is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->due_date < Carbon::today() && $this->status !== 'borrowed';
    }

    /**
     * Mark borrowing as returned.
     */
    public function markReturned(): void
    {
        $this->status = 'returned';
        $this->returned_date = now();
        $this->save();

        // Optionally increment book's available copies
        if ($this->book) {
            $this->book->increment('available_copies');
        }
    }
}
