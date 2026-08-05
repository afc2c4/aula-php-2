<?php
    declare(strict_types=1);
    
    namespace Escola\Entity;

    final class Aluno {
        public function __construct(
            public readonly string $nome,
            public readonly string $email,
            public readonly string $cpf,
            public readonly int $idade,
            public readonly string $curso,
            public readonly string $turno,
            public readonly bool $ativo,
        ){}
            public static function fromArray(array $dados): self {
                return new self (
                    nome: trim((string) $dados['nome'] ??  ''),
                    email: strtolower(trim((string) ($dados['email'] ?? ''))),
                    cpf: (string) preg_replace('/\D/', '', (string) ($dados['cpf'] ?? '')),
                    idade: (int) ($dados['idade'] ?? 0),
                    curso: trim((string) ($dados['curso'] ?? '')),
                    turno: trim((string) ($dados['turno'] ?? '')),
                    ativo: (bool) ($dados['turno'] ?? false), 
                );
            }
    }
?>