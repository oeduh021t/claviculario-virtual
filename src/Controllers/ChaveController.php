<?php
// src/Controllers/ChaveController.php

class ChaveController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Lista todas as chaves com setor e funcionário atual (se houver)
     */
    public function listarTudo() {
        $sql = "SELECT c.*, s.nome as setor_nome, f.nome as func_nome 
                FROM chaves c 
                JOIN setores s ON c.setor_id = s.id 
                LEFT JOIN registros r ON c.id = r.chave_id AND r.data_devolucao IS NULL
                LEFT JOIN funcionarios f ON r.funcionario_id = f.id
                ORDER BY s.nome ASC, c.nome_porta ASC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retorna os números para os cards do Dashboard
     */
    public function obterEstatisticas() {
        return [
            'total' => $this->pdo->query("SELECT COUNT(*) FROM chaves")->fetchColumn(),
            'em_uso' => $this->pdo->query("SELECT COUNT(*) FROM chaves WHERE status='retirada'")->fetchColumn()
        ];
    }

    /**
     * Processa a retirada de uma chave
     */
    public function processarRetirada($data) {
        try {
            $this->pdo->beginTransaction();

            // 1. Atualiza o status da chave
            $stmt = $this->pdo->prepare("UPDATE chaves SET status = 'retirada' WHERE id = ?");
            $stmt->execute([$data['chave_id']]);

            // 2. Cria o registro de movimentação
            $stmt = $this->pdo->prepare("INSERT INTO registros (chave_id, funcionario_id, data_retirada) VALUES (?, ?, NOW())");
            $stmt->execute([$data['chave_id'], $data['funcionario_id']]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    /**
     * Processa a devolução de uma chave
     */
    public function processarDevolucao($chave_id) {
        try {
            $this->pdo->beginTransaction();

            // 1. Volta a chave para disponível
            $stmt = $this->pdo->prepare("UPDATE chaves SET status = 'disponivel' WHERE id = ?");
            $stmt->execute([$chave_id]);

            // 2. Finaliza o registro aberto (onde data_devolucao é NULL)
            $stmt = $this->pdo->prepare("UPDATE registros SET data_devolucao = NOW() WHERE chave_id = ? AND data_devolucao IS NULL");
            $stmt->execute([$chave_id]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    /**
     * Gera o histórico completo para a página de Relatórios
     */
    public function obterHistoricoCompleto() {
        $sql = "SELECT r.*, f.nome as func_nome, c.nome_porta, c.codigo, s.nome as setor_nome
                FROM registros r
                JOIN funcionarios f ON r.funcionario_id = f.id
                JOIN chaves c ON r.chave_id = c.id
                JOIN setores s ON c.setor_id = s.id
                ORDER BY r.data_retirada DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
