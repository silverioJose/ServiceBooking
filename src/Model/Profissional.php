<?php

class Profissional {
    private ?int $id = null;
    private string $nome = '';
    private string $email = '';
    private string $telefone = '';
    private string $foto = '';
    private bool $ativo = true;

    public static function fromArray(array $dados): self {
        $profissional = new self();
        $profissional->id = isset($dados['id']) ? (int) $dados['id'] : null;
        $profissional->nome = (string) ($dados['nome'] ?? '');
        $profissional->email = (string) ($dados['email'] ?? '');
        $profissional->telefone = (string) ($dados['telefone'] ?? '');
        $profissional->foto = (string) ($dados['foto'] ?? '');
        $profissional->ativo = isset($dados['ativo']) ? (bool) $dados['ativo'] : true;

        return $profissional;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function setId(?int $id): void {
        $this->id = $id;
    }

    public function getNome(): string {
        return $this->nome;
    }

    public function setNome(string $nome): void {
        $this->nome = $nome;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function getTelefone(): string {
        return $this->telefone;
    }

    public function setTelefone(string $telefone): void {
        $this->telefone = $telefone;
    }

    public function getFoto(): string {
        return $this->foto;
    }

    public function setFoto(string $foto): void {
        $this->foto = $foto;
    }

    public function isAtivo(): bool {
        return $this->ativo;
    }

    public function setAtivo(bool $ativo): void {
        $this->ativo = $ativo;
    }
}