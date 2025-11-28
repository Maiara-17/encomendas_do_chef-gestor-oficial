<?php
$currentController = $_GET['controller'] ?? 'Dashboard';
?>

<style>
    .sidebar {
        width: 250px;
        background: linear-gradient(135deg, #C0392B, #E74C3C); 
        color: #fff;
        height: calc(100vh - 60px); 
        position: fixed;
        top: 60px; 
        left: 0;
        padding: 25px 0;
        box-sizing: border-box;
        overflow-y: auto; 
        z-index: 900; 
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.2); 
        border-right: 1px solid rgba(255, 255, 255, 0.1); 
    }

    .sidebar a {
        display: block; 
        padding: 12px 20px;
        color: #fff;
        text-decoration: none;
        font-size: 1.5em;
        font-family: Arial, Helvetica, sans-serif;
        transition: all 0.3s ease; 
        position: relative; 
    }

    .sidebar a::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 20px;
        width: 0;
        height: 2px;
        background-color: #FFD700; 
        transition: width 0.3s ease;
    }

    .sidebar a:hover {
        background-color: rgba(255, 255, 255, 0.1); 
    }

    .sidebar a:hover::after {
        width: calc(100% - 40px); 
    }

    .sidebar a.active {
        background-color: #f4c430; 
        color: #000; 
        font-weight: bold;
    }

    .sidebar a.active:hover {
        background-color: #e0b12a; 
    }
</style>

<div id="overlay" class="overlay" onclick="toggleSidebar()"></div>

<div id="sidebar" class="sidebar">
    
    <a href="index.php?controller=Pedido" class="<?= ($currentController === 'Pedido') ? 'active' : '' ?>">
        Monitorar Pedidos
    </a>
    
    <a href="index.php?controller=Relatorio" class="<?= ($currentController === 'Relatorio') ? 'active' : '' ?>">
        Gerar Relatório
    </a>
    
    <a href="index.php?controller=Promocao" class="<?= ($currentController === 'Promocao') ? 'active' : '' ?>">
        Gestão de Promoção
    </a>
    
    <a href="index.php?controller=Produto" class="<?= ($currentController === 'Produto') ? 'active' : '' ?>">
        Gerenciar Cardápio
    </a>
    
    <a href="index.php?controller=Ajuda" class="<?= ($currentController === 'Ajuda') ? 'active' : '' ?>">
        Ajuda
    </a>
</div>