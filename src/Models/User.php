<?php

declare(strict_types=1);

namespace FlipPlay\Models;

class User
{
    private string $username;
    /** @var Media[] */
    private array $collection = [];

    public function __construct(string $username)
    {
        $this->username = $username;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function addToCollection(Media $media): bool
    {
        if (isset($this->collection[$media->getId()])) {
            return false; // sudah ada
        }
        $this->collection[$media->getId()] = $media;
        return true;
    }

    /** @return Media[] */
    public function getCollection(): array
    {
        return array_values($this->collection);
    }
}
