<?php
use App\core\View;

$statusAtual = $statusFiltro ?? '';
?>
<h2>Lista de Chamados</h2>

<?php require __DIR__ . '/../partials/alertas.php'; ?>

<div style="margin-bottom: 12px;">
    <strong>Filtrar por status:</strong>
    <a href="?url=chamado/index"><button type="button" <?= $statusAtual === '' ? 'disabled' : '' ?>>Todos</button></a>
    <a href="?url=chamado/index&status=Aberto"><button type="button" <?= $statusAtual === 'Aberto' ? 'disabled' : '' ?>>Abertos</button></a>
    <a href="?url=chamado/index&status=Em+andamento"><button type="button" <?= $statusAtual === 'Em andamento' ? 'disabled' : '' ?>>Em Andamento</button></a>
    <a href="?url=chamado/index&status=Concluido"><button type="button" <?= $statusAtual === 'Concluido' ? 'disabled' : '' ?>>Concluídos</button></a>
</div>

<?php if (empty($chamados)): ?>
    <p>Nenhum chamado encontrado para este filtro.</p>
<?php else: ?>
    <ul>
        <?php foreach ($chamados as $c): ?>
            <li>
                <strong>#<?= (int) $c['id'] ?> - <?= View::escapar($c['titulo']) ?></strong>
                [<?= View::escapar($c['descricao']) ?> | <?= View::escapar($c['prioridade']) ?> | <?= View::escapar($c['status']) ?>]
                - Técnico: <?= View::escapar($c['tecnico_nome'] ?? 'Não atribuído') ?>
                <a href="?url=chamado/editar/<?= (int) $c['id'] ?>">Editar</a>
                <form action="?url=chamado/excluir" method="POST" style="display:inline;">
                    <?= View::csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
                    <button type="submit">Excluir</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
