<?php

declare(strict_types=1);

namespace FlipPlay\Services;

use FlipPlay\Models\Media;

class Library
{
    /** @var Media[] */
    private array $mediaList = [];

    public function addMedia(Media $media): void
    {
        $this->mediaList[$media->getId()] = $media;
    }

    /** @return Media[] */
    public function getAll(): array
    {
        return array_values($this->mediaList);
    }

    public function findById(int $id): ?Media
    {
        return $this->mediaList[$id] ?? null;
    }

    /** @return Media[] */
    public function searchByTitle(string $keyword): array
    {
        return array_values(array_filter(
            $this->mediaList,
            fn(Media $m): bool => stripos($m->getTitle(), $keyword) !== false
        ));
    }
}
