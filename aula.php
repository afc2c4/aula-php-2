<?php

declare(strict_types=1);

echo "Bem Vindos à Escola PHP!\n";

$nome_aluno = "Maria Silva";
$idade = 17;
$altura = 1.65;
$ativo = true;
$notas = [8.5, 9.0, 7.5];
$data_nascimento = new DateTime('2000-03-23');

$media = array_sum($notas) / count($notas);

var_dump($nome_aluno, $idade, $altura, $ativo, $notas, $data_nascimento);
echo "\n";
echo "Media: $media";
echo "\n";

$nota1 = 6.0;
$nota2 = 6.5;
$nota3 = 9.5;

$media1 = ($nota1 + $nota2 + $nota3)/3;
$presenca = false; 
$aprovado = ($media1 >= 7.0 && $presenca === true) && ($media1 <= 10.0); 
echo "--\n";

echo "Média: " . number_format($media1, 2) . "\n";
echo "Aprovado: " . ($aprovado ? 'Sim' : 'Não') . "\n";

echo "Estrutur de Controle E laços --\n";

$alunos = [
    ['nome' => 'Joao', 'media'=> 8.0],
    ['nome' => 'Ana', 'media'=> 6.0],
    ['nome' => 'Pedro', 'media'=> 9.0], 
    ['nome' => 'Carlos', 'media'=> 2.0],
    ['nome' => 'Carla', 'media'=> 7.0],
];

$aprovados_cont = 0;

foreach($alunos as $aluno){
    if($aluno['media'] >= 7.0) {
        echo $aluno['nome'] . " está aprovado. \n";
        $aprovados_cont++;
    } else {
        echo $aluno['nome'] . " está REPROVADO. \n";
    }
}

echo "Num. Aprovados: " . $aprovados_cont . "\n";

echo "----\n";
echo "--Classes E objetos--\n";

class Aluno {
    public string $nomeCompleto;
    private int $idade;
    protected array $notas;

    public function  __construct(string $nomeCompleto, int $idade){
        $this->nomeCompleto = $nomeCompleto;
        $this->idade = $idade;
        $this->notas = [];        
    }

    public function adicionarNota(float $nota): void {
        $this->notas[] = $nota;
    }

    public function getIdade(): int {
        return $this->idade;
    }

    public function calcularMedia(): float{
        return count($this->notas) > 0 ? array_sum($this->notas) / count($this->notas) : 0;
    }

}

$aluno1 = new Aluno("Carlos", 16);


echo "Aluno: " . $aluno1->nomeCompleto . "\n";
echo "Média: " . $aluno1->calcularMedia() . "\n";

$aluno1 -> adicionarNota(8.5);
$aluno1 -> adicionarNota(7.5);

echo "Aluno: " . $aluno1->nomeCompleto . "\n";
echo "Idade: " . $aluno1->getIdade() . "\n";

echo "Média: " . $aluno1->calcularMedia() . "\n";

echo "-- Heranca - Classe Abstrata - Polimorfismo --\n";

abstract class Pessoa {
    protected string $nome;

    public function __construct(string $nome){
        $this->nome = $nome;
    }

    public function getNome(): string {
        return $this->nome;
    }

    abstract public function obterDescricao(): string;
}

class Professor extends Pessoa {
    private string $disciplina;

    public function __construct(string $nome, string $disciplina){
        parent::__construct($nome);
        $this->disciplina = $disciplina;
    }

    public function obterDescricao(): string {
        return "Professor(a) ". $this->getNome() . " Leciona" . $this->disciplina;
    }
}

class AlunoVirtual extends Pessoa {
    private array $notasVirtuais  = [];

    public function obterDescricao(): string {
        return "Aluno(a) ". $this->getNome() . " Tem as notas: " . implode(", ", $this->notasVirtuais);
    }

    public function adicionarNota(float $nota): void {
        $this->notasVirtuais[] = $nota;
    }
}

$pessoas = [
    new Pessoa("Carlos"),
    new Professor("João", "Matemática"),
    new AlunoVirtual("Maria"),
];

foreach($pessoas as $pessoa){
    echo $pessoa->obterDescricao() . "\n";
}


?>