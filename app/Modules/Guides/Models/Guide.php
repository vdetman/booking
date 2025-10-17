<?php

namespace App\Modules\Guides\Models;

use App\Modules\Guides\Models\Factories\GuideFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property int $experience_years
 * @property bool $is_active
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Guide extends Model
{
    use HasFactory;

    protected $table = 'guides';

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function newFactory(): GuideFactory
    {
        return GuideFactory::new();
    }
}
