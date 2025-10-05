<?php

namespace App\Factories;

use App\Models\Pizza;
use App\Models\Bebida;
use App\Models\Snack;

class ProductFactory {
    public static function create($type, $data) {
        switch ($type) {
            case 'pizza':
                return new Pizza($data);
            case 'bebida':
                return new Bebida($data);
            case 'snack':
                return new Snack($data);
            default:
                throw new \Exception("Tipo de producto no válido");
        }
    }
}
