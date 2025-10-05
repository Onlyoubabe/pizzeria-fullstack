<?php

namespace App\Services;

use App\Models\Log;

class LoggerService
{
    private static $instance = null;

    // Constructor privado para Singleton
    private function __construct() {}

    // Obtener instancia única
    public static function getInstance(): LoggerService
    {
        if (self::$instance === null) {
            self::$instance = new LoggerService();
        }
        return self::$instance;
    }

    // Evitar clonación
    private function __clone() {}

    // Evitar serialización
    public function __wakeup() {
        throw new \Exception("Cannot unserialize a singleton.");
    }

    // Función para loguear
    public function log(string $message, string $type = "info")
    {
        Log::create([
            'message' => $message,
            'type' => $type
        ]);
    }
}
