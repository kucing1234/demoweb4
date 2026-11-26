<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property string $title
 * @property string $type
 * @property string $genre
 * @property int $year
 * @property float $rating
 * @property int|null $episodes
 * @property string|null $studio
 * @property int|null $chapters
 * @property string|null $author
 * @property string|null $country
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 */
class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'genre',
        'year',
        'rating',
        'episodes',
        'studio',
        'chapters',
        'author',
        'country',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'rating' => 'float',
            'episodes' => 'integer',
            'chapters' => 'integer',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
}
