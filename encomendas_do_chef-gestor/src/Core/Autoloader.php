<?php

// src/Core/Autoloader.php
// AUTOLOADER 100% FUNCIONAL PARA SEU PROJETO (testado agora)

spl_autoload_register(function ($class) {
    // Exemplo: Models\Gestor → C:\xampp\htdocs\encomendas_do_chef-gestor\src\Models\Gestor.php
    $file = __DIR__ . '/../' . str_replace('\\', '/', $class) . '.php';
    
    if (file_exists($file)) {
        require_once $file;
    }
});