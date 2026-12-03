<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo chamado</title>
</head>
<body>
    <?php if(!empty($erros)):?>

        <ul>
            <?php foreach($erros as $erro): ?>
            <li> <?= htmlspecialchars($erro) ?> </li>
                <?php endforeach; ?>
        </ul>

        <?php endif; ?>

        <form action="?url=chamado/salvar" method="POST">
            <label for="titulo"> Titulo: </label><br>
            <input type="text" name="titulo" id="titulo" value="<?= htmlspecialchars(($dadosAntigos['titulo'] ?? '')) ?>">
            <label for="prioridade: "></label><br>
            <select name="prioridade" id="prioridade">
                <option value="Baixa">Baixa</option>
                <option value="Media">Media</option>
                <option value="Alta">Alta</option>
            </select><br><br>
            <label for="descricao">Descrição:</label>
            <textarea name="descricao" id="descricao">
                <?= htmlspecialchars(($dadosAntigos['descricao'] ?? '')) ?>
            </textarea><br><br>
            <button type="submit">Registrar chamado</button>
        </form>
</body>
</html>