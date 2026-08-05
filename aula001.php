<?php 
    class NotaInvalidaExpection extends Exception {
    }

    interface Avaliavel {
        public function calcularMedia(): float;
        public function estaAprovado(): bool;
    }

    class Aluno implements Avaliavel {
        private array $notas = [];

        public function adicionarNota(float $nota): void {
            if ($nota < 0 || $nota > 10) {
                throw new NotaInvalidaExpection("Nota inválida: $nota. A nota deve estar entre 0 e 10.");
            }

            $this->notas[] = $nota;
        }

        public function calcularMedia(): float {
            if (count($this->notas) === 0) {
                throw new Exception("Nenhuma nota foi adicionada. Não é possível calcular a média.");
            }
            return array_sum($this->notas) / count($this->notas);
        }

        public function estaAprovado(): bool {
            return $this->calcularMedia() >= 7.0;
        }
        
    }

    $aluno1 = new Aluno();
    $aluno1->adicionarNota(8.0);
    $aluno1->adicionarNota(6.0);
    echo "Média do aluno: " . $aluno1->calcularMedia() . "\n";
    echo "Aluno aprovado? " . ($aluno1->estaAprovado() ? "Sim" : "Não") . "\n";
    
    try {
        $aluno2 = new Aluno();
        $aluno2->adicionarNota(11.0); // Tentativa de adicionar uma nota inválida
        $aluno2->adicionarNota(5.0); // Tentativa de adicionar uma nota inválida
        echo "Média do aluno 2: " . $aluno2->calcularMedia() . "\n";
    } catch (NotaInvalidaExpection $e) {
        echo "Erro de Nota: " . $e->getMessage() . "\n";
    } catch (Exception $e) {
        echo "Erro Geral: " . $e->getMessage() . "\n";
    }

$alunos = [
    ['nome' => 'Joao', 'media'=> 8.0],
    ['nome' => 'Ana', 'media'=> 6.0],
    ['nome' => 'Pedro', 'media'=> 9.0], 
    ['nome' => 'Carlos', 'media'=> 2.0],
    ['nome' => 'Carla', 'media'=> 7.0],
];

$aprovados = array_filter($alunos, function($aluno) {
    return $aluno['media'] > 7.0;
});

echo "Alunos aprovados:\n";
foreach ($aprovados as $aluno) {
    echo $aluno['nome'] . " com média " . $aluno['media'] . "\n";
}

?>