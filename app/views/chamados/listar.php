<?php
use App\core\View;
?>
<h2>Lista de Chamados</h2>

<?php if ($mensagem): ?>
    <p><?= View::escapar($mensagem) ?></p>
<?php endif; ?>

<ul>
    <?php foreach ($chamados as $c): ?>
        <li>
            <strong>#<?= (int) $c['id'] ?> - <?= View::escapar($c['titulo']) ?></strong>
            [<?= View::escapar($c['descricao']) ?> | <?= View::escapar($c['prioridade']) ?> | <?= View::escapar($c['status']) ?>]
            - Técnico: <?= View::escapar($c['tecnico_nome'] ?? 'Não atribuído') ?>
            <a href="?url=chamado/editar/<?= (int) $c['id'] ?>">Editar</a>
            <form action="?url=chamado/excluir" method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                <button type="submit">Excluir</button>
            </form>
        </li>
    <?php endforeach; ?>
</ul>
