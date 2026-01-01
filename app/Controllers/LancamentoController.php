<?php

require_once __DIR__ . "/../Models/Lancamento.php";

class LancamentoController
{
    public function criar()
    {
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            if(
                empty($_POST['descricao']) ||
                empty($_POST['valor']) ||
                empty($_POST['tipo']) ||
                empty($_POST['data'])
            ){
                die("Preencha todos os campos obrigatórios.");
            }

            $model = new Lancamento();
            $model->criar($_POST);
            header("Location: public/index.php");
            exit();
        }

        require __DIR__ . "/../Views/lancamentos/criar.php";
    }

    public function listar()
    {
        $model = new Lancamento();
        $lancamentos = $model->listar($_GET);

        $saldoTotal = $model->saldoTotal();

        $saldoPeriodo = null;

        if(!empty($_GET['data-inicio']) && !empty($_GET['data-fim'])){
            $saldoPeriodo = $model->saldoPorPeriodo(
                $_GET['data-inicio'],
                $_GET['data-fim']
            );
        }

        require __DIR__ . "/../Views/lancamentos/listar.php";
    }
}