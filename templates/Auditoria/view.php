<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Auditorium $auditoria
 */
$formatJson = static function (mixed $value): string {
    if ($value === null) {
        return '—';
    }

    $json = json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return $json === false ? 'No se pudo representar el contenido.' : $json;
};
?>
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">Detalle de auditoría #<?= h($auditoria->id_auditoria) ?></h1>
        <?= $this->Html->link('Volver al registro', ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <div class="card">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Fecha y hora</dt><dd class="col-sm-9"><?= h($auditoria->fecha_hora) ?></dd>
                <dt class="col-sm-3">Usuario ID</dt><dd class="col-sm-9"><?= h($auditoria->idusuario ?? '—') ?></dd>
                <dt class="col-sm-3">Acción</dt><dd class="col-sm-9"><?= h($auditoria->accion) ?></dd>
                <dt class="col-sm-3">Tabla afectada</dt><dd class="col-sm-9"><?= h($auditoria->tabla_afectada ?? '—') ?></dd>
                <dt class="col-sm-3">Registro ID</dt><dd class="col-sm-9"><?= h($auditoria->registro_id ?? '—') ?></dd>
                <dt class="col-sm-3">IP cliente</dt><dd class="col-sm-9"><?= h($auditoria->ip_cliente ?? '—') ?></dd>
                <dt class="col-sm-3">Datos anteriores</dt>
                <dd class="col-sm-9"><pre class="audit-json"><?= h($formatJson($auditoria->datos_anteriores)) ?></pre></dd>
                <dt class="col-sm-3">Datos nuevos</dt>
                <dd class="col-sm-9"><pre class="audit-json"><?= h($formatJson($auditoria->datos_nuevos)) ?></pre></dd>
            </dl>
        </div>
    </div>
</div>
