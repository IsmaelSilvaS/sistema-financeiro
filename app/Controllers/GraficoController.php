<?php

require_once __DIR__ . "/../Models/Lancamento.php";

class GraficoController
{
    public function index()
    {
        $model = new Lancamento();
        $dados = $model->totalPorTipo();

        header('Content-Type: application/json');
        echo json_encode($dados);
    }
}
