<?php

namespace App\Http\Resources;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Media */
class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $details = match ($this->type) {
            'anime' => array_filter([
                'episodes' => $this->episodes,
                'studio' => $this->studio,
            ], fn ($value) => $value !== null),
            'manga' => array_filter([
                'chapters' => $this->chapters,
                'author' => $this->author,
            ], fn ($value) => $value !== null),
            'drama' => array_filter([
                'episodes' => $this->episodes,
                'country' => $this->country,
            ], fn ($value) => $value !== null),
            default => [],
        };

        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'genre' => $this->genre,
            'year' => $this->year,
            'rating' => $this->rating,
            'details' => $details,
            'users' => UserSummaryResource::collection($this->whenLoaded('users')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
