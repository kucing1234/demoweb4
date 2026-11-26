<?php

declare(strict_types=1);

namespace FlipPlay\Models;

class Manga extends Media
{
    private int $chapters;
    private string $author;

    public function __construct(
        int $id,
        string $title,
        string $genre,
        int $year,
        float $rating,
        int $chapters,
        string $author
    ) {
        parent::__construct($id, $title, $genre, $year, $rating);
        $this->chapters = $chapters;
        $this->author = $author;
    }

    public function getType(): string
    {
        return 'Manga';
    }

    protected function getExtraDetail(): string
    {
        return "Chapter: {$this->chapters}\nPenulis: {$this->author}\n";
    }
}
