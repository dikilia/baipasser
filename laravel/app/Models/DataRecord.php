<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataRecord extends Model
{
    use HasFactory;

    protected $table = 'data_records';
    
    protected $fillable = [
        'source',
        'value',
        'processed_value',
        'metadata',
        'processing_time'
    ];

    protected $casts = [
        'metadata' => 'array',
        'processing_time' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the processed value
     */
    public function getProcessedValueAttribute($value)
    {
        return $value;
    }

    /**
     * Scope: Filter by source
     */
    public function scopeBySource($query, $source)
    {
        return $query->where('source', $source);
    }

    /**
     * Scope: Recent records
     */
    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }
}
?>
