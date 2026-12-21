<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Citum $cita
 * @var \App\Model\Entity\Paciente $paciente
 * @var \App\Model\Entity\HistoriaClinica|null $historiaClinica
 * @var \App\Model\Entity\Triaje|null $triaje
 * @var iterable $mensajes
 */
$nombrePaciente = trim(
    ($paciente->nombre ?? '') . ' '
    . ($paciente->a_paterno ?? '') . ' '
    . ($paciente->a_materno ?? '')
);

$medicoSalio = false;
foreach ($mensajes as $mensaje) {
    if (($mensaje->tipo ?? '') === 'evento' && ($mensaje->mensaje ?? '') === 'medico_salida') {
        $medicoSalio = true;
        break;
    }
}

$fechaCita = $cita->fecha_cita instanceof \DateTimeInterface
    ? $cita->fecha_cita->format('d/m/Y')
    : (string)($cita->fecha_cita ?? '');

$horaCita = $cita->hora_cita instanceof \DateTimeInterface
    ? $cita->hora_cita->format('H:i')
    : (string)($cita->hora_cita ?? '');
?>

<div id="enf-triaje-wrapper" class="py-4">
    <div class="container-fluid" style="max-width: 1320px;">
        <!-- Header -->
        <div id="enf-header-card" class="mb-4">
            <div class="p-4 d-flex flex-wrap justify-content-between align-items-center gap-3 position-relative" style="z-index:2;">
                <div class="d-flex align-items-center gap-3">
                    <div id="enf-header-icon">🩺</div>
                    <div>
                        <h2 class="mb-1 fw-bold" style="font-size:1.5rem;">Chat de Triaje — <?= h($nombrePaciente) ?></h2>
                        <p class="mb-0 opacity-90" style="font-size:0.9rem;">
                            <span id="enf-status-dot"></span>
                            DNI <strong><?= h($paciente->dni) ?></strong>
                            &middot; Cita <strong><?= h($fechaCita) ?></strong> <?= h($horaCita) ?>
                        </p>
                    </div>
                </div>
                <?= $this->Html->link(
                    '← Volver al panel',
                    ['action' => 'index'],
                    ['class' => 'enf-btn-volver text-decoration-none']
                ) ?>
            </div>
        </div>

        <div class="row g-4">
            <!-- Columna izquierda: Triaje + Historia clínica -->
            <div class="col-lg-5">
                <div class="card enf-card mb-4">
                    <div class="card-header enf-card-header">
                        <div class="enf-badge-icon enf-icon-green">📋</div>
                        <div>
                            <div class="fw-bold">Registrar triaje</div>
                            <small class="text-muted">Signos vitales previos a la consulta</small>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($triaje)): ?>
                            <div class="alert alert-success py-2 rounded-3">
                                Triaje registrado. Puedes actualizarlo antes de que el médico lo revise.
                            </div>
                        <?php endif; ?>

                        <?= $this->Form->create($triaje ?? null, [
                            'id' => 'form-registrar-triaje',
                            'url' => ['action' => 'triajeChat', $cita->id_cita],
                        ]) ?>
                        <?= $this->Form->hidden('registrar_triaje', ['value' => '1']) ?>
                        <?= $this->Form->control('peso', [
                            'label' => 'Peso (kg)',
                            'required' => true,
                            'class' => 'form-control enf-input',
                        ]) ?>
                        <?= $this->Form->control('altura', [
                            'label' => 'Altura (m)',
                            'required' => true,
                            'class' => 'form-control enf-input',
                        ]) ?>
                        <?= $this->Form->control('frecuencia_cardiaca', [
                            'label' => 'Frecuencia cardiaca',
                            'required' => true,
                            'class' => 'form-control enf-input',
                        ]) ?>
                        <?= $this->Form->control('frecuencia_respiratoria', [
                            'label' => 'Frecuencia respiratoria',
                            'required' => true,
                            'class' => 'form-control enf-input',
                        ]) ?>
                        <?= $this->Form->control('temperatura', [
                            'label' => 'Temperatura (°C)',
                            'required' => true,
                            'class' => 'form-control enf-input',
                        ]) ?>
                        <?= $this->Form->control('observaciones', [
                            'type' => 'textarea',
                            'label' => 'Observaciones',
                            'rows' => 3,
                            'class' => 'form-control enf-input',
                        ]) ?>
                        <div class="mt-3">
                            <?= $this->Form->button('Registrar y enviar al médico', [
                                'id' => 'btn-registrar-triaje',
                                'class' => 'enf-btn-primary',
                                'type' => 'submit',
                            ]) ?>
                        </div>
                        <?= $this->Form->end() ?>
                    </div>
                </div>

                <div class="card enf-card mb-4">
                    <div class="card-header enf-card-header">
                        <div class="enf-badge-icon enf-icon-purple">📁</div>
                        <div>
                            <div class="fw-bold">Historia clínica</div>
                            <small class="text-muted">Antecedentes y fichas registradas</small>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($historiaClinica)): ?>
                            <p class="mb-3"><strong>Código:</strong> <?= h($historiaClinica->codigo_historia) ?></p>
                            <?php if (!empty($historiaClinica->fichas_atencion)): ?>
                                <?php foreach ($historiaClinica->fichas_atencion as $ficha): ?>
                                    <div class="border-bottom py-2">
                                        <strong><?= h($ficha->fecha_hora) ?></strong>
                                        <div><?= h($ficha->diagnostico_cie10) ?></div>
                                        <div class="text-muted small"><?= h($ficha->plan_trabajo ?: 'Sin plan registrado') ?></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted mb-0">No hay fichas de atención.</p>
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="text-muted mb-0">El paciente no tiene historia clínica.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Columna derecha: Chat con el paciente -->
            <div class="col-lg-7">
                <div class="card enf-card">
                    <div class="card-header enf-card-header">
                        <div class="enf-badge-icon enf-icon-green">💬</div>
                        <div>
                            <div class="fw-bold">Mensajes del paciente</div>
                            <small class="text-muted">Conversación en tiempo de triaje</small>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div id="historial-triaje-enfermeria" class="enf-historial">
                            <?php if (!empty($mensajes) && is_iterable($mensajes)): ?>
                                <?php foreach ($mensajes as $mensaje): ?>
                                    <?php
                                    $remitente = $mensaje->remitente ?? '';
                                    $tipo = $mensaje->tipo ?? 'mensaje';
                                    if ($tipo === 'evento' && ($mensaje->mensaje ?? '') === 'medico_ingreso'): ?>
                                        <div class="enf-system-event">
                                            <span class="enf-system-badge">✓ El médico ingresó al chat.</span>
                                        </div>
                                    <?php elseif ($tipo === 'evento' && ($mensaje->mensaje ?? '') === 'medico_salida'): ?>
                                        <div class="enf-system-event">
                                            <span class="enf-system-badge">El médico salió del chat y finalizó la consulta.</span>
                                        </div>
                                    <?php else:
                                        $esEnfermeria = $remitente === 'enfermeria';
                                        $nombreRemitente = match ($remitente) {
                                            'paciente'   => 'Paciente',
                                            'enfermeria' => 'Tú',
                                            'medico'     => 'Médico',
                                            default      => 'Sistema',
                                        };
                                        $inicial = match ($remitente) {
                                            'paciente'   => 'P',
                                            'enfermeria' => 'E',
                                            'medico'     => 'M',
                                            default      => 'S',
                                        };
                                    ?>
                                        <div class="enf-msg-row d-flex <?= $esEnfermeria ? 'flex-row-reverse' : 'flex-row' ?> align-items-end gap-2 mb-3">
                                            <div class="enf-avatar <?= $esEnfermeria ? 'enf-avatar-enf' : ($remitente === 'medico' ? 'enf-avatar-med' : 'enf-avatar-pac') ?>">
                                                <?= h($inicial) ?>
                                            </div>
                                            <div class="enf-bubble <?= $esEnfermeria ? 'enf-bubble-enf' : ($remitente === 'medico' ? 'enf-bubble-med' : 'enf-bubble-pac') ?>">
                                                <div class="enf-sender"><?= h($nombreRemitente) ?></div>
                                                <div class="enf-msg-text"><?= h($mensaje->mensaje ?? '') ?></div>
                                                <div class="enf-msg-time <?= $esEnfermeria ? 'text-end' : 'text-start' ?>">
                                                    🕐 <?= h($mensaje->creado_en instanceof \DateTimeInterface
                                                        ? $mensaje->creado_en->format('d/m/Y H:i')
                                                        : ($mensaje->creado_en ?? '')) ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-5 text-muted">
                                    <div style="font-size:2.2rem;">💬</div>
                                    <p class="mb-0 mt-2">El paciente aún no ha enviado mensajes.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php if ($medicoSalio): ?>
                            <div class="enf-form-wrapper p-4">
                                <div class="alert alert-success mb-0">
                                    El médico salió del chat. Revisa las nuevas indicaciones clínicas.
                                </div>
                            </div>
                        <?php else: ?>
                        <div class="enf-form-wrapper p-4">
                            <?= $this->Form->create(null, [
                                'id' => 'form-responder-enfermeria',
                                'url' => ['action' => 'triajeChat', $cita->id_cita],
                            ]) ?>

                            <div id="enf-preview-box" class="enf-preview d-none">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="enf-preview-badge">👁 Vista previa</span>
                                    <small class="text-muted">Así verá tu respuesta el paciente</small>
                                </div>
                                <div id="enf-preview-texto" class="enf-preview-text"></div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label for="enf-mensaje-input" class="form-label fw-semibold mb-0">✏️ Respuesta</label>
                                <span id="enf-contador" class="enf-counter">0 / 2000</span>
                            </div>

                            <?= $this->Form->control('mensaje', [
                                'id' => 'enf-mensaje-input',
                                'type' => 'textarea',
                                'label' => false,
                                'maxlength' => 2000,
                                'rows' => 4,
                                'required' => true,
                                'class' => 'form-control enf-input',
                                'placeholder' => 'Escribe tu respuesta para el paciente...',
                            ]) ?>

                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                                <small class="text-muted">💡 <kbd>Ctrl</kbd> + <kbd>Enter</kbd> para enviar</small>
                                <?= $this->Form->button('Responder', [
                                    'id' => 'btn-responder-enfermeria',
                                    'class' => 'enf-btn-primary',
                                    'type' => 'submit',
                                ]) ?>
                            </div>
                            <?= $this->Form->end() ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const cssText = `
        #enf-triaje-wrapper {
            background: linear-gradient(135deg, #f4f7fb 0%, #e6edf5 100%);
            min-height: calc(100vh - 80px);
            border-radius: 16px;
        }
        #enf-header-card {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: #fff;
            border-radius: 18px;
            box-shadow: 0 10px 28px rgba(17, 153, 142, 0.25);
            overflow: hidden;
            position: relative;
        }
        #enf-header-icon {
            width: 54px; height: 54px; border-radius: 16px;
            background: rgba(255,255,255,0.22); backdrop-filter: blur(8px);
            display: flex; align-items: center; justify-content: center; font-size: 1.7rem;
        }
        #enf-status-dot {
            width: 10px; height: 10px; border-radius: 50%; background: #fff;
            display: inline-block; margin-right: 6px; box-shadow: 0 0 0 3px rgba(255,255,255,0.35);
        }
        .enf-btn-volver {
            background: rgba(255,255,255,0.2); color: #fff;
            border: 1px solid rgba(255,255,255,0.35); border-radius: 12px;
            padding: 0.55rem 1.1rem; font-weight: 600; transition: all 0.2s ease;
        }
        .enf-btn-volver:hover { background: rgba(255,255,255,0.32); color: #fff; transform: translateY(-1px); }
        .enf-card { border: none; border-radius: 20px; box-shadow: 0 8px 28px rgba(20, 40, 70, 0.08); overflow: hidden; }
        .enf-card-header { background: #fff; border-bottom: 1px solid #f0f2f5; padding: 1rem 1.35rem; display: flex; align-items: center; gap: 0.75rem; }
        .enf-badge-icon { width: 38px; height: 38px; border-radius: 11px; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.05rem; }
        .enf-icon-green { background: linear-gradient(135deg, #11998e, #38ef7d); }
        .enf-icon-purple { background: linear-gradient(135deg, #667eea, #764ba2); }
        .enf-input { border: 2px solid #e6ebf2; border-radius: 12px; padding: 0.7rem 0.95rem; background: #fafbfd; transition: all 0.2s ease; }
        .enf-input:focus { border-color: #11998e; background: #fff; box-shadow: 0 0 0 4px rgba(17, 153, 142, 0.14); outline: none; }
        .enf-historial {
            min-height: 360px; max-height: 540px; overflow-y: auto; padding: 1.35rem;
            background: linear-gradient(180deg, #f9fbfd 0%, #f1f5f9 100%); scroll-behavior: smooth;
        }
        .enf-avatar { width: 40px; height: 40px; border-radius: 50%; color: #fff; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .enf-avatar-enf { background: linear-gradient(135deg, #11998e, #38ef7d); }
        .enf-avatar-pac { background: linear-gradient(135deg, #667eea, #764ba2); }
        .enf-avatar-med { background: linear-gradient(135deg, #f093fb, #f5576c); }
        .enf-bubble { max-width: 78%; padding: 0.8rem 1.05rem; border-radius: 18px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .enf-bubble-enf { background: linear-gradient(135deg, #11998e, #2bc48a); color: #fff; border-bottom-right-radius: 4px; }
        .enf-bubble-pac { background: #fff; color: #212529; border: 1px solid #e5e9f0; border-bottom-left-radius: 4px; }
        .enf-bubble-med { background: linear-gradient(135deg, #f093fb, #f5576c); color: #fff; border-bottom-left-radius: 4px; }
        .enf-sender { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; opacity: 0.88; margin-bottom: 0.2rem; }
        .enf-msg-text { white-space: pre-wrap; word-break: break-word; line-height: 1.48; }
        .enf-msg-time { font-size: 0.7rem; opacity: 0.78; margin-top: 0.3rem; }
        .enf-system-event { text-align: center; margin: 1rem 0; }
        .enf-system-badge { display: inline-block; background: #d4edda; color: #155724; padding: 0.45rem 1.1rem; border-radius: 999px; font-weight: 600; font-size: 0.85rem; }
        .enf-form-wrapper { background: #fff; border-top: 1px solid #eef1f5; }
        .enf-counter { font-size: 0.8rem; font-weight: 600; color: #5c667a; background: #f3f5f9; padding: 0.25rem 0.7rem; border-radius: 999px; }
        .enf-counter.warning { color: #b45309; background: #fef3c7; }
        .enf-counter.danger { color: #b91c1c; background: #fee2e2; }
        .enf-preview { border: 1px dashed #11998e; background: rgba(17,153,142,0.06); border-radius: 14px; padding: 0.9rem 1rem; margin-bottom: 1rem; }
        .enf-preview-badge { background: linear-gradient(135deg, #11998e, #38ef7d); color: #fff; padding: 0.25rem 0.7rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; }
        .enf-preview-text { background: #fff; border-left: 3px solid #11998e; border-radius: 10px; padding: 0.65rem 0.85rem; white-space: pre-wrap; word-break: break-word; }
        .enf-btn-primary {
            background: linear-gradient(135deg, #11998e 0%, #28c76f 100%); color: #fff; border: none;
            border-radius: 12px; padding: 0.65rem 1.5rem; font-weight: 600;
            box-shadow: 0 4px 14px rgba(17,153,142,0.3); transition: all 0.2s ease;
        }
        .enf-btn-primary:hover:not(:disabled) { transform: translateY(-1px); color: #fff; }
        .enf-btn-primary:disabled { opacity: 0.65; cursor: not-allowed; }
    `;

    const styleEl = document.createElement('style');
    styleEl.id = 'enf-triaje-dynamic-styles';
    styleEl.textContent = cssText;
    if (!document.getElementById(styleEl.id)) {
        document.head.appendChild(styleEl);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const historial = document.getElementById('historial-triaje-enfermeria');
        if (historial) {
            historial.scrollTop = historial.scrollHeight;
        }

        const textarea = document.getElementById('enf-mensaje-input');
        const contador = document.getElementById('enf-contador');
        const previewBox = document.getElementById('enf-preview-box');
        const previewTexto = document.getElementById('enf-preview-texto');
        const formResp = document.getElementById('form-responder-enfermeria');
        const btnResp = document.getElementById('btn-responder-enfermeria');

        function actualizarVistaPrevia() {
            if (!textarea) return;
            const maxLen = parseInt(textarea.getAttribute('maxlength') || '2000', 10);
            const valor = textarea.value;
            const len = valor.length;

            if (contador) {
                contador.textContent = `${len} / ${maxLen}`;
                contador.classList.remove('warning', 'danger');
                if (len > maxLen * 0.9) contador.classList.add('danger');
                else if (len > maxLen * 0.7) contador.classList.add('warning');
            }

            if (previewBox && previewTexto) {
                if (valor.trim().length > 0) {
                    previewTexto.textContent = valor;
                    previewBox.classList.remove('d-none');
                } else {
                    previewTexto.textContent = '';
                    previewBox.classList.add('d-none');
                }
            }
        }

        if (textarea) {
            textarea.style.minHeight = '120px';
            textarea.style.resize = 'vertical';
            textarea.addEventListener('input', actualizarVistaPrevia);
            textarea.addEventListener('keydown', function (e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 'Enter' && textarea.value.trim() !== '' && formResp) {
                    e.preventDefault();
                    formResp.requestSubmit();
                }
            });
            actualizarVistaPrevia();
        }

        if (formResp && btnResp) {
            formResp.addEventListener('submit', function () {
                btnResp.disabled = true;
                btnResp.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Enviando...';
            });
        }

        const formTriaje = document.getElementById('form-registrar-triaje');
        const btnTriaje = document.getElementById('btn-registrar-triaje');
        if (formTriaje && btnTriaje) {
            formTriaje.addEventListener('submit', function () {
                btnTriaje.disabled = true;
                btnTriaje.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Guardando...';
            });
        }
    });
})();
</script>