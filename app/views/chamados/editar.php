<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar chamado #<?= (int) $chamado['id'] ?></title>
</head>
<body>
    <h2>Editar chamado #<?= (int) $chamado['id'] ?></h2>

    <?php if(!empty($erros)): ?>
        <ul>
            <?php foreach($erros as $erro): ?>
                <li><?= htmlspecialchars($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form action="?url=chamado/atualizar" method="POST">
        <input type="hidden" name="id" value="<?= (int) $chamado['id'] ?>">

        <label for="titulo">Título:</label><br>
        <input type="text" name="titulo" id="titulo" value="<?= htmlspecialchars($chamado['titulo']) ?>"><br><br>

        <label for="prioridade">Prioridade:</label><br>
        <select name="prioridade" id="prioridade">
            <?php foreach(['Baixa', 'Media', 'Alta'] as $p): ?>
                <option value="<?= $p ?>" <?= $chamado['prioridade'] === $p ? 'selected' : '' ?>><?= $p ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="status">Status:</label><br>
        <select name="status" id="status">
            <?php foreach(['Aberto', 'Em andamento', 'Concluido'] as $s): ?>
                <option value="<?= $s ?>" <?= $chamado['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label for="descricao">Descrição:</label><br>
        <textarea name="descricao" id="descricao"><?= htmlspecialchars($chamado['descricao']) ?></textarea><br><br>

        <button type="submit">Salvar alterações</button>
        <a href="?url=chamado/index">Cancelar</a>
    </form>
</body>
</html>
