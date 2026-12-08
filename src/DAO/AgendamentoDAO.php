<?php

require_once __DIR__ . '/../Model/Agendamento.php';

class AgendamentoDAO {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function listarTodos(): array {
        $sql = "SELECT a.*, s.nome AS servico_nome, p.nome AS profissional_nome
                FROM agendamentos a
                INNER JOIN servicos s ON s.id = a.servico_id
                INNER JOIN profissionais p ON p.id = a.profissional_id
                ORDER BY a.data ASC, a.hora ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function existeConflitoHorario(int $profissionalId, string $data, string $hora): bool {
        $sql = "SELECT COUNT(*)
                FROM agendamentos
                WHERE profissional_id = :profissional_id
                  AND data = :data
                  AND hora = :hora
                  AND status != 'cancelado'";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':profissional_id' => $profissionalId,
            ':data' => $data,
            ':hora' => $hora,
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function inserir(Agendamento $agendamento): bool {
        $sql = "INSERT INTO agendamentos (
                    servico_id, profissional_id, data, hora,
                    nome_cliente, telefone_cliente, status
                ) VALUES (
                    :servico_id, :profissional_id, :data, :hora,
                    :nome_cliente, :telefone_cliente, :status
                )";

        $stmt = $this->pdo->prepare($sql);
        $sucesso = $stmt->execute([
            ':servico_id' => $agendamento->getServicoId(),
            ':profissional_id' => $agendamento->getProfissionalId(),
            ':data' => $agendamento->getData(),
            ':hora' => $agendamento->getHora(),
            ':nome_cliente' => $agendamento->getNomeCliente(),
            ':telefone_cliente' => $agendamento->getTelefoneCliente(),
            ':status' => $agendamento->getStatus(),
        ]);

        if ($sucesso) {
            $agendamento->setId((int) $this->pdo->lastInsertId());
        }

        return $sucesso;
    }

    public function atualizarStatus(int $id, string $status): bool {
        $sql = "UPDATE agendamentos SET status = :status WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':status' => $status,
            ':id' => $id,
        ]);
    }
}