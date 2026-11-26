<?php

declare(strict_types=1);

namespace FlipPlay\Models;

/**
 * Class induk (abstract) untuk semua media di FlipPlay.
 */
abstract class Media
{
    protected int $id;
    protected string $title;
    protected string $genre;
    protected int $year;
    protected float $rating;

    public function __construct(int $id, string $title, string $genre, int $year, float $rating)
    {
        $this->id = $id;
        $this->title = $title;
        $this->genre = $genre;
        $this->year = $year;
        $this->rating = $rating;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getGenre(): string
    {
        return $this->genre;
    }

    public function getYear(): int
    {
        return $this->year;
    }

    public function getRating(): float
    {
        return $this->rating;
    }

    // Wajib diimplementasikan oleh class turunan
    abstract public function getType(): string;

    abstract protected function getExtraDetail(): string;

    public function getSummary(): string
    {
        return sprintf(
            "[%d] %-28s | %-6s | %-10s | %d | ★ %.1f",
            $this->id,
            $this->title,
            $this->getType(),
            $this->genre,
            $this->year,
            $this->rating
        );
    }

    public function getDetail(): string
    {
        return "Judul  : {$this->title}\n"
            . "Tipe   : {$this->getType()}\n"
            . "Genre  : {$this->genre}\n"
            . "Tahun  : {$this->year}\n"
            . "Rating : {$this->rating}\n"
            . $this->getExtraDetail();
    }
}
