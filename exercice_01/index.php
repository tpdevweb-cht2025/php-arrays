<?php

$book1 = [
    "titre" => "Le petit prince",
    "auteur" => "Antoine de Saint-Exupéry",
    "annee" => 194,
    "genre" => "Conte philosophique"
];

$books = [];
$books[] = $book1;

$book2 = [
    "titre" => "1984",
    "auteur" => "George Orwell",
    "annee" => 1949,
    "genre" => "Science-fiction"
];
$books[] = $book2;

$books[0]["annee"] = 1943;

var_dump($books);
