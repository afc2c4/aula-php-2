<?php
    declare(strict_types=1);
    require __DIR__ . '/autoload.php';

    use Escola\Entity\Aluno;

    $dados=[
        'nome' => 'Alexandre FC', 
        'email' => 'afcsc@gmail.com', 
        'cpf' => '123.123.123-88', 
        'idade' => '20', 
        'curso' => 'Desenvolvimento', 
        'turno' => 'manha', 
        'ativo' => true, 
    ];

    $aluno = Aluno::fromArray($dados);
    var_dump($aluno);


?>