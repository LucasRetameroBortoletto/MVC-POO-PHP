<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lista de chamados</title>
</head>
<body>  
    <?php 
        if($mensagem):
    ?>

    <p><?= htmlspecialchars($mensagem) ?></p>
    <?php endif; ?>

    <a href="?url=chamado/criar"> Novo chamado </a>
    <ul>
        <?php
            foreach ($chamados as $c):
        ?>

        <li>
            <strong>#<?= $c['id'] ?> - <?= htmlspecialchars($c['titulo']) ?></strong>
            [<?= htmlspecialchars($c['descricao']) ?> | <?= htmlspecialchars($c['prioridade']) ?> | <?= htmlspecialchars($c['status']) ?>]
            - Técnico: <?= htmlspecialchars($c['tecnico_nome'] ?? 'Não atribuído') ?>
            <a href="?url=chamado/editar/<?= $c['id'] ?>">Editar</a>
            <form action="?url=chamado/excluir" method="POST">
                <input type="hidden" name="id" value="<?= $c['id'] ?>">
                <button type="submit"> Excluir</button>
            </form> 
        </li>

        <?php endforeach;?>

    </ul>
</body>
</html>