<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Citum $cita
 * @var \App\Model\Entity\Paciente $paciente
 * @var \App\Model\Entity\FichasAtencion $ficha
 * @var array $medicamentos
 * @var array $tipoExamenes
 */
$nombrePaciente = trim(
    ($paciente->nombre ?? '') . ' '
    . ($paciente->a_paterno ?? '') . ' '
    . ($paciente->a_materno ?? '')
);
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Finalizar consulta</h2>
            <p class="text-muted mb-0"><?= h($nombrePaciente) ?> · DNI <?= h($paciente->dni) ?></p>
        </div>
        <?= $this->Html->link('Volver al perfil', ['action' => 'index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?= $this->Form->create($ficha, ['id' => 'form-finalizar-consulta']) ?>
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold">1. Ficha de atención</div>
        <div class="card-body">
            <?= $this->Form->control('subjetivo', [
                'label' => 'Subjetivo',
                'type' => 'textarea',
                'rows' => 3,
                'required' => true,
                'value' => $ficha->subjetivo ?? '',
            ]) ?>
            <?= $this->Form->control('objetivo', [
                'label' => 'Objetivo',
                'type' => 'textarea',
                'rows' => 3,
                'required' => true,
                'value' => $ficha->objetivo ?? '',
            ]) ?>
            <?= $this->Form->control('diagnostico_cie10', [
                'label' => 'Diagnóstico CIE-10',
                'required' => true,
                'value' => $ficha->diagnostico_cie10 ?? '',
            ]) ?>
            <?= $this->Form->control('plan_trabajo', [
                'label' => 'Plan de trabajo',
                'type' => 'textarea',
                'rows' => 3,
                'value' => $ficha->plan_trabajo ?? '',
            ]) ?>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold">2. Documento clínico</div>
        <div class="card-body">
            <?= $this->Form->control('tipo_documento', [
                'label' => 'Tipo de documento',
                'type' => 'select',
                'options' => [
                    '' => 'Selecciona una opción',
                    'receta' => 'Receta médica',
                    'orden_examen' => 'Orden de examen',
                    'procedimiento' => 'Indicación de procedimiento',
                ],
                'required' => true,
            ]) ?>

            <div id="seccion-receta" class="documento-seccion d-none mt-3">
                <?= $this->Form->control('indicaciones_generales', [
                    'label' => 'Indicaciones generales',
                    'type' => 'textarea',
                    'rows' => 2,
                ]) ?>
                <div id="filas-medicamentos">
                    <div class="medicamento-row border rounded p-3 mb-2">
                        <?= $this->Form->control('medicamentos[0][idmedicamento]', [
                            'label' => 'Medicamento',
                            'type' => 'select',
                            'options' => ['' => 'Selecciona'] + $medicamentos,
                        ]) ?>
                        <?= $this->Form->control('medicamentos[0][dosis]', ['label' => 'Dosis']) ?>
                        <?= $this->Form->control('medicamentos[0][frecuencia]', ['label' => 'Frecuencia']) ?>
                        <?= $this->Form->control('medicamentos[0][duracion_dias]', [
                            'label' => 'Duración (días)',
                            'type' => 'number',
                            'min' => 1,
                        ]) ?>
                    </div>
                </div>
                <button type="button" id="btn-agregar-medicamento" class="btn btn-outline-primary btn-sm">
                    Añadir medicamento
                </button>
            </div>

            <div id="seccion-orden" class="documento-seccion d-none mt-3">
                <?= $this->Form->control('idtipo_examen', [
                    'label' => 'Tipo de examen',
                    'type' => 'select',
                    'options' => ['' => 'Selecciona'] + $tipoExamenes,
                ]) ?>
                <?= $this->Form->control('observaciones_orden', [
                    'label' => 'Observaciones para laboratorio',
                    'type' => 'textarea',
                    'rows' => 3,
                ]) ?>
            </div>

            <div id="seccion-procedimiento" class="documento-seccion d-none mt-3">
                <?= $this->Form->control('nombre_procedimiento', ['label' => 'Procedimiento']) ?>
                <?= $this->Form->control('indicaciones_procedimiento', [
                    'label' => 'Indicaciones',
                    'type' => 'textarea',
                    'rows' => 3,
                ]) ?>
            </div>
        </div>
    </div>

    <?= $this->Form->button('Guardar ficha y enviar documento', [
        'class' => 'btn btn-success btn-lg',
        'type' => 'submit',
    ]) ?>
    <?= $this->Form->end() ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tipo = document.querySelector('[name="tipo_documento"]');
    const secciones = {
        receta: document.getElementById('seccion-receta'),
        orden_examen: document.getElementById('seccion-orden'),
        procedimiento: document.getElementById('seccion-procedimiento'),
    };

    function actualizar() {
        Object.entries(secciones).forEach(([nombre, elemento]) => {
            const activa = tipo && tipo.value === nombre;
            elemento.classList.toggle('d-none', !activa);
            elemento.querySelectorAll('input, select, textarea').forEach((campo) => {
                campo.required = activa;
            });
        });
    }

    if (tipo) {
        tipo.addEventListener('change', actualizar);
        actualizar();
    }

    const contenedor = document.getElementById('filas-medicamentos');
    const boton = document.getElementById('btn-agregar-medicamento');
    if (boton && contenedor) {
        boton.addEventListener('click', function () {
            const filas = contenedor.querySelectorAll('.medicamento-row');
            const nueva = filas[0].cloneNode(true);
            const indice = filas.length;
            nueva.querySelectorAll('[name]').forEach((campo) => {
                campo.name = campo.name.replace(/\[\d+\]/, '[' + indice + ']');
                campo.value = '';
            });
            contenedor.appendChild(nueva);
        });
    }
});
</script>
