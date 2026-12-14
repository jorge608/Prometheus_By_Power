<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Auditorium> $auditorias
 */
?>
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h3 mb-1">Registro de auditoría</h1>
            <p class="text-muted mb-0">Eventos del sistema en modo de solo lectura.</p>
        </div>
        <?= $this->Html->link('Volver al dashboard', ['controller' => 'Administracion', 'action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Fecha y hora</th>
                        <th>Usuario ID</th>
                        <th>Acción</th>
                        <th>Tabla</th>
                        <th>Registro ID</th>
                        <th>IP</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($auditorias as $auditoria): ?>
                        <tr>
                            <td><?= h($auditoria->fecha_hora) ?></td>
                            <td><?= h($auditoria->idusuario ?? '—') ?></td>
                            <td><?= h($auditoria->accion) ?></td>
                            <td><?= h($auditoria->tabla_afectada ?? '—') ?></td>
                            <td><?= h($auditoria->registro_id ?? '—') ?></td>
                            <td><?= h($auditoria->ip_cliente ?? '—') ?></td>
                            <td><?= $this->Html->link('Ver detalle', ['action' => 'view', $auditoria->id_auditoria], ['class' => 'btn btn-sm btn-outline-primary']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (count($auditorias) === 0): ?>
                        <tr><td class="text-muted text-center py-4" colspan="7">No hay eventos de auditoría registrados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        <ul class="pagination pagination-sm">
            <?= $this->Paginator->prev('Anterior') ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next('Siguiente') ?>
        </ul>
    </div>
</div>
