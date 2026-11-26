<?php

declare(strict_types=1);

namespace FlipPlay\Models;

class Anime extends Media
{
    private int $episodes;
    private string $studio;

    public function __construct(
        int $id,
        string $title,
        string $genre,
        int $year,
        float $rating,
        int $episodes,
        string $studio
    ) {
        parent::__construct($id, $title, $genre, $year, $rating);
        $this->episodes = $episodes;
        $this->studio = $studio;
    }

    public function getType(): string
    {
        return 'Anime';
    }

    protected function getExtraDetail(): string
    {
        return "Episode: {$this->episodes}\nStudio : {$this->studio}\n";
    }
}
