<?php

require_once __DIR__ . "/../Models/Lancamento.php";

class DashboardController
{
    public function index()
    {
        $model = new Lancamento();
        $resumo = $model->resumo();

        $totalReceitas = $resumo['total_receitas'];
        $totalDespesas = $resumo['total_despesas'];
        $saldo = $totalReceitas - $totalDespesas;

        require __DIR__ . "/../Views/dashboard.php";
    }
}