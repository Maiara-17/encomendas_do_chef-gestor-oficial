<?php
require_once __DIR__ . '/../src/helpers.php';
session_destroy();
header('Location: /encomendas_do_chef-gestor/login');
exit;
