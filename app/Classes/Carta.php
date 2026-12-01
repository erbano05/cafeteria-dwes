<?php

namespace App\Classes;

class Carta {
    public static function carta() {
        return [
            "A" => ["codigo" => "A", "nombre" => "Café solo", "precio" => 1.20],
            "B" => ["codigo" => "B", "nombre" => "Café con leche", "precio" => 1.50],
            "C" => ["codigo" => "C", "nombre" => "Bocadillo", "precio" => 2.80],
            "D" => ["codigo" => "D", "nombre" => "Agua", "precio" => 1.00]
        ];
    }
}
