<?php

    declare(strict_types=1);

    $metodo = $_SERVER['REQUEST_METHOD'] ?? 'DESCONHECIDO';
    $uri = $_SERVER['REQUEST_URL'] ?? '/';
    $protocolo = $_SERVER['SERVER_PROTOCOL'] ?? 'HTTP/?';
    $pagina = $_GET['pagina'] ?? 'home';
?>

<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <title> Escola Técnica</title>
    </head>
    <body>
        <h1> Escola Técnica</h1>
        <p> Protocolo: <?= htmlspecialchars($protocolo) ?> </p>
        <p> Método: <?= htmlspecialchars($metodo) ?> </p>
        <p> URI: <?= htmlspecialchars($uri) ?> </p>
        <p> Pagina: <?= htmlspecialchars($pagina) ?> </p>

        <?php if($pagina === 'home'): ?>
            <p>Bem vindo a Secretaria da Escola Técnica.</p>
        <?php elseif ($pagina == 'cursos'): ?>
            <p>Cursos Disponiveis: Desenvolvimento de Sistemas, Redes de Computadores e Eletronica </p>
        <?php else: ?>
            <p>Página nao encontrada </p>
        <?php endif; ?>
            

    </body> 

</html>
