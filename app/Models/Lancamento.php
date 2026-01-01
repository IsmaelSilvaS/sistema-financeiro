<?php

require_once __DIR__ . "/../../config/Database.php";

class Lancamento
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::conectar();
    }

    public function criar($dados)
    {
        $sql = "INSERT INTO lancamentos
        (descricao, valor, tipo, categoria, data)
        VALUES(:descricao, :valor, :tipo, :categoria, :data)";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':descricao' => $dados['descricao'],
            ':valor' => $dados['valor'],
            ':tipo' => $dados['tipo'],
            ':categoria' => $dados['categoria'],
            ':data' => $dados['data'],
        ]);
    }

    public function listar($filtros = [])
    {
        $sql = "SELECT * FROM lancamentos WHERE 1=1";
        $params = [];

        if(!empty($filtros['tipo'])){
            $sql .= " AND tipo = :tipo";
            $params[':tipo'] = $filtros['tipo'];
        }

        if(!empty($filtros['categoria'])){
            $sql .= " AND categoria ILIKE :categoria";
            $params[':categoria'] = '%' . $filtros['categoria'] . '%';
        }

        if(!empty($filtros['data_inicio'])){
            $sql .= " AND data >= :data_inicio";
            $params[':data_inicio'] = $filtros['data_inicio'];
        }

        if(!empty($filtros['data_fim'])){
            $sql .= " AND data <= :data_fim";
            $params[':data_fim'] = $filtros['data_fim'];
        }

        $sql .= " ORDER BY data DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saldo()
    {
        $sql = "
            SELECT
            SUM(CASE WHEN tipo='receita' THEN valor ELSE 0 END) -
            SUM(CASE WHEN tipo='despesa' THEN valor ELSE 0 END) AS saldo
            FROM lancamentos
            ";

        return $this->conn->query($sql)->fetchColumn();
    }

    public function saldoTotal()
    {
        $sql = "
        SELECT
            COALESCE(
                SUM(CASE WHEN tipo = 'receita' THEN valor ELSE -valor END),
                0) AS saldo
            FROM lancamentos
        ";

        return $this->conn->query($sql)->fetchColumn();
    }

    public function saldoPorPeriodo($inicio, $fim)
    {
        $sql = "
        SELECT
            COALESCE(
                SUM(CASE WHEN tipo = 'receita' THEN valor ELSE -valor END),
                0) AS saldo
            FROM lancamentos
            WHERE data BETWEEN :inicio AND :fim
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ":inicio" => $inicio,
            ":fim" => $fim
        ]);

        return $stmt->fetchColumn();
    }

    public function resumo()
    {
        $sql = "
            SELECT
                COALESCE(SUM(CASE WHEN tipo = 'receita' THEN valor END), 0) AS total_receitas,
                COALESCE(SUM(CASE WHEN tipo = 'despesa' THEN valor END), 0) AS total_despesas
            FROM lancamentos";

            return $this->conn->query($sql)->fetch(PDO::FETCH_ASSOC);
    }

}