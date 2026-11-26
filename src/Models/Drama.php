<?php

declare(strict_types=1);

namespace FlipPlay\Models;

class Drama extends Media
{
    private int $episodes;
    private string $country;

    public function __construct(
        int $id,
        string $title,
        string $genre,
        int $year,
        float $rating,
        int $episodes,
        string $country
    ) {
        parent::__construct($id, $title, $genre, $year, $rating);
        $this->episodes = $episodes;
        $this->country = $country;
    }

    public function getType(): string
    {
        return 'Drama';
    }

    protected function getExtraDetail(): string
    {
        return "Episode: {$this->episodes}\nNegara : {$this->country}\n";
    }
}
