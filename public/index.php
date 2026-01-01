<?php

require_once __DIR__ . "/../app/Controllers/LancamentoController.php";
require_once __DIR__ . "/../app/Controllers/DashboardController.php";

$acao = $_GET['acao'] ?? 'dashboard';

if($acao === 'dashboard'){

    $controller = new DashboardController();
    $controller->index();

}elseif($acao === 'lancamentos'){

    $controller = new LancamentoController();
    $controller->listar();

}elseif($acao === 'criar'){

    $controller = new LancamentoController();
    $controller->criar();
    
}
