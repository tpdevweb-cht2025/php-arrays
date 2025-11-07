<?php
$produit1 = [
    "type" => "Vêtement léger",
    "prix" => 19.9,
    "coloris" => [
        "bleu ciel",
        "vert olive",
        "noir profond",
        "gris perle",
        "blanc cassé"
    ],
    "tailles" => [
        "S",
        "M",
        "L",
        "XL",
        "XXL",
        "XXXL"
    ],
    "stock" => 3
];
$produit2 = [
    "type" => "Paire de chaussures",
    "prix" => 59.9,
    "coloris" => [
        "noir classique",
        "blanc éclatant",
        "gris anthracite",
        "marron clair",
        "bleu marine",
    ],
    "tailles" => [
        39,
        40,
        41,
        42,
        43,
        44,
        45,
    ],
    "stock" => 4,
];
$produit3 = [
    "type" => "Casquette",
    "prix" => 15,
    "coloris" => [
        "rouge vif",
    ],
    "tailles" => [
        "unique",
        "M",
        "L",
        "XL",
    ],
    "stock" => 2,
];

array_push($produits, $produit1);
array_push($produits, $produit2);
array_push($produits, $produit3);

var_dump($produits);
