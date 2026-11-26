<?php

declare(strict_types=1);

use FlipPlay\Models\Anime;
use FlipPlay\Models\Drama;
use FlipPlay\Models\Manga;
use FlipPlay\Models\User;
use FlipPlay\Services\Library;

// Autoloader sederhana: FlipPlay\Models\Anime -> src/Models/Anime.php
spl_autoload_register(function (string $class): void {
    $prefix = 'FlipPlay\\';
    if (strpos($class, $prefix) !== 0) {
        return;
    }
    $path = __DIR__ . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (file_exists($path)) {
        require $path;
    }
});

function line(string $title): void
{
    echo "\n=== {$title} ===\n";
}

echo "########## FLIPPLAY - BACKEND SIMULATION ##########\n";

// 1. Menambahkan media ke library
line('1. Menambahkan Media ke Library');
$library = new Library();
$library->addMedia(new Anime(1, 'Frieren: Beyond Journey\'s End', 'Fantasy', 2023, 9.3, 28, 'Madhouse'));
$library->addMedia(new Anime(2, 'Steins;Gate', 'Sci-Fi', 2011, 9.1, 24, 'White Fox'));
$library->addMedia(new Manga(3, 'Vagabond', 'Action', 1998, 9.2, 327, 'Takehiko Inoue'));
$library->addMedia(new Manga(4, 'Monster', 'Thriller', 1994, 9.1, 162, 'Naoki Urasawa'));
$library->addMedia(new Drama(5, 'Goblin', 'Romance', 2016, 8.6, 16, 'Korea Selatan'));
echo count($library->getAll()) . " media berhasil ditambahkan.\n";

// 2. Menampilkan daftar media
line('2. Daftar Media Tersedia');
foreach ($library->getAll() as $media) {
    echo $media->getSummary() . "\n";
}

// 3. Mencari media berdasarkan judul
line('3. Pencarian Judul: "gate"');
$results = $library->searchByTitle('gate');
if (empty($results)) {
    echo "Media tidak ditemukan.\n";
}
foreach ($results as $media) {
    echo $media->getSummary() . "\n";
}

// 4. Menampilkan detail media
line('4. Detail Media ID 3');
$detail = $library->findById(3);
echo $detail !== null ? $detail->getDetail() : "Media tidak ditemukan.\n";

// 5. Koleksi milik pengguna
line('5. Koleksi Pengguna');
$user = new User('Dru');
foreach ([1, 3, 5, 3] as $id) { // ID 3 sengaja dua kali untuk uji duplikat
    $media = $library->findById($id);
    if ($media === null) {
        continue;
    }
    $ok = $user->addToCollection($media);
    echo ($ok ? "+ Ditambahkan : " : "! Sudah ada   : ") . $media->getTitle() . "\n";
}
echo "\nKoleksi milik {$user->getUsername()}:\n";
foreach ($user->getCollection() as $media) {
    echo "- " . $media->getSummary() . "\n";
}
