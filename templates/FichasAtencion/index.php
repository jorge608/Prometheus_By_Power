<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\FichasAtencion> $fichasAtencion
 */
$this->assign('title', 'Fichas de Atención');
$identity = $this->request->getAttribute('identity');
$rol = strtolower(trim((string)($identity?->get('rol') ?? '')));
$esAdmin = $rol === 'admin';
?>

<div class="container-fluid py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="mb-1">Fichas de Atención</h2>
            <p class="text-muted mb-0">Registro de consultas médicas y diagnósticos.</p>
        </div>
        <div>
            <?= $this->Html->link(
                '➕ Nueva Ficha',
                ['action' => 'add'],
                ['class' => 'btn btn-fire']
            ) ?>
        </div>
    </div>

    <?= $this->Flash->render() ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID Ficha</th>
                            <th>Historia Clínica</th>
                            <th>Médico</th>
                            <th>Cita</th>
                            <th>Triaje</th>
                            <th>Fecha / Hora</th>
                            <th>Diagnóstico CIE-10</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fichasAtencion as $ficha): ?>
                            <tr>
                                <td><?= $this->Number->format($ficha->id_ficha) ?></td>
                                <td><?= $ficha->idhistoria ? $this->Number->format($ficha->idhistoria) : '—' ?></td>
                                <td><?= $ficha->idmedico ? $this->Number->format($ficha->idmedico) : '—' ?></td>
                                <td><?= $ficha->idcita ? $this->Number->format($ficha->idcita) : '—' ?></td>
                                <td><?= $ficha->idtriaje ? $this->Number->format($ficha->idtriaje) : '—' ?></td>
                                <td><?= h($ficha->fecha_hora) ?></td>
                                <td><?= h($ficha->diagnostico_cie10) ?></td>
                                <td class="text-end">
                                    <?= $this->Html->link('Ver', ['action' => 'view', $ficha->id_ficha], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                                    <?= $this->Html->link('Editar', ['action' => 'edit', $ficha->id_ficha], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                    <?php if ($esAdmin): ?>
                                        <?= $this->Form->postLink('Eliminar', ['action' => 'delete', $ficha->id_ficha], [
                                            'class' => 'btn btn-sm btn-outline-danger',
                                            'confirm' => '¿Seguro que deseas eliminar esta ficha?',
                                        ]) ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="d-flex justify-content-center mt-3">
                <ul class="pagination pagination-sm mb-0">
                    <?= $this->Paginator->prev('< Anterior') ?>
                    <?= $this->Paginator->numbers() ?>
                    <?= $this->Paginator->next('Siguiente >') ?>
                </ul>
            </div>
        </div>
    </div>
</div>