<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Citum $cita
 * @var \App\Model\Entity\Paciente $paciente
 * @var iterable $mensajes
 */
$pacienteNombre = trim(
    ($paciente->nombre ?? '') . ' '
    . ($paciente->a_paterno ?? '') . ' '
    . ($paciente->a_materno ?? '')
);

$fechaCita = $cita->fecha_cita instanceof \DateTimeInterface
    ? $cita->fecha_cita->format('d/m/Y')
    : (string)($cita->fecha_cita ?? '');

$horaCita = $cita->hora_cita instanceof \DateTimeInterface
    ? $cita->hora_cita->format('H:i')
    : (string)($cita->hora_cita ?? '');

$medicoSalio = false;
foreach ($mensajes as $mensaje) {
    if (($mensaje->tipo ?? '') === 'evento' && ($mensaje->mensaje ?? '') === 'medico_salida') {
        $medicoSalio = true;
        break;
    }
}
?>

<style>
/* ====== Fondo general del chat ====== */
.chat-triaje-wrapper {
    background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf3 100%);
    min-height: calc(100vh - 95px);
}

/* ====== Header del chat ====== */
.chat-header-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    border: none;
    border-radius: 18px;
    box-shadow: 0 10px 30px rgba(102, 126, 234, 0.25);
    overflow: hidden;
    position: relative;
}

.chat-header-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.08);
    border-radius: 50%;
    pointer-events: none;
}

.chat-header-card::after {
    content: '';
    position: absolute;
    bottom: -60%;
    left: -10%;
    width: 250px;
    height: 250px;
    background: rgba(255, 255, 255, 0.05);
    border-radius: 50%;
    pointer-events: none;
}

.chat-header-card .header-content {
    position: relative;
    z-index: 2;
}

.chat-header-card .icon-chat {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    margin-right: 1rem;
    border: 1px solid rgba(255, 255, 255, 0.25);
}

.chat-header-card .status-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #4ade80;
    display: inline-block;
    margin-right: 6px;
    box-shadow: 0 0 0 3px rgba(74, 222, 128, 0.25);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.6; }
}

.chat-header-card .btn-volver {
    background: rgba(255, 255, 255, 0.18);
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
    transition: all 0.25s ease;
    border-radius: 12px;
    padding: 0.5rem 1.1rem;
    font-weight: 500;
}

.chat-header-card .btn-volver:hover {
    background: rgba(255, 255, 255, 0.3);
    color: #fff;
    transform: translateY(-2px);
}

/* ====== Contenedor del chat ====== */
.chat-container-card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.1);
    overflow: hidden;
    background: #fff;
}

.chat-container-card .card-header {
    background: #fff;
    border-bottom: 1px solid #f0f0f0;
    padding: 1rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.chat-container-card .card-header .header-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
}

.chat-container-card .card-body {
    padding: 0;
}

/* ====== Historial de mensajes ====== */
.historial-chat {
    background:
        radial-gradient(circle at 20% 30%, rgba(102, 126, 234, 0.04) 0%, transparent 50%),
        radial-gradient(circle at 80% 70%, rgba(118, 75, 162, 0.04) 0%, transparent 50%),
        linear-gradient(180deg, #fafbff 0%, #f5f7fa 100%);
    min-height: 360px;
    max-height: 520px;
    overflow-y: auto;
    padding: 1.5rem;
    scroll-behavior: smooth;
}

/* Scrollbar personalizado */
.historial-chat::-webkit-scrollbar {
    width: 8px;
}

.historial-chat::-webkit-scrollbar-track {
    background: transparent;
}

.historial-chat::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #667eea, #764ba2);
    border-radius: 10px;
}

.historial-chat::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #5568d3, #653a8f);
}

/* ====== Burbujas de mensajes ====== */
.msg-row {
    margin-bottom: 1rem;
    animation: slideIn 0.35s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.msg-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 600;
    font-size: 1rem;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
}

.avatar-paciente {
    background: linear-gradient(135deg, #667eea, #764ba2);
}

.avatar-enfermeria {
    background: linear-gradient(135deg, #11998e, #38ef7d);
}

.avatar-medico {
    background: linear-gradient(135deg, #f093fb, #f5576c);
}

.msg-bubble {
    max-width: 70%;
    padding: 0.85rem 1.1rem;
    border-radius: 18px;
    position: relative;
    word-wrap: break-word;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
}

.bubble-paciente {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    border-bottom-right-radius: 4px;
}

.bubble-enfermeria {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: #fff;
    border-bottom-left-radius: 4px;
}

.bubble-medico {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: #fff;
    border-bottom-left-radius: 4px;
}

.bubble-sistema {
    background: #fff;
    color: #495057;
    border: 1px solid #e9ecef;
    border-bottom-left-radius: 4px;
}

.msg-sender {
    font-size: 0.75rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
    letter-spacing: 0.3px;
    text-transform: uppercase;
    opacity: 0.9;
}

.msg-text {
    font-size: 0.95rem;
    line-height: 1.5;
    white-space: pre-wrap;
    word-break: break-word;
}

.msg-time {
    font-size: 0.7rem;
    opacity: 0.75;
    margin-top: 0.35rem;
    display: flex;
    align-items: center;
    gap: 4px;
}

.msg-time::before {
    content: '🕐';
    font-size: 0.7rem;
}

/* ====== Eventos del sistema ====== */
.system-event {
    text-align: center;
    margin: 1.25rem 0;
}

.system-event-badge {
    display: inline-block;
    background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%);
    color: #155724;
    padding: 0.5rem 1.25rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(150, 230, 161, 0.3);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.system-event-badge::before {
    content: '✓';
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #fff;
    color: #28a745;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.8rem;
}

/* ====== Estado vacío ====== */
.empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: #6c757d;
}

.empty-state-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea20, #764ba220);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 2.5rem;
}

/* ====== Formulario ====== */
.chat-form-wrapper {
    background: #fff;
    border-top: 1px solid #f0f0f0;
    padding: 1.25rem 1.5rem;
}

.chat-form-wrapper .form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
}

.chat-form-wrapper textarea {
    border: 2px solid #e9ecef;
    border-radius: 14px;
    padding: 0.85rem 1rem;
    transition: all 0.25s ease;
    background: #fafbff;
    font-size: 0.95rem;
}

.chat-form-wrapper textarea:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.12);
    background: #fff;
    outline: none;
}

.char-counter {
    font-size: 0.8rem;
    color: #6c757d;
    font-weight: 500;
    padding: 0.25rem 0.75rem;
    background: #f8f9fa;
    border-radius: 20px;
}

.char-counter.warning {
    color: #fd7e14;
    background: #fff3e0;
}

.char-counter.danger {
    color: #dc3545;
    background: #ffe5e5;
}

/* ====== Vista previa ====== */
.preview-box {
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.08) 100%);
    border: 1px dashed #667eea;
    border-radius: 14px;
    padding: 1rem 1.25rem;
    margin-bottom: 1rem;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}

.preview-box .preview-label {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
    padding: 0.3rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

.preview-box .preview-label::before {
    content: '👁';
}

.preview-text {
    color: #212529;
    font-size: 0.95rem;
    line-height: 1.5;
    white-space: pre-wrap;
    word-break: break-word;
    margin-top: 0.5rem;
    padding: 0.75rem;
    background: #fff;
    border-radius: 10px;
    border-left: 3px solid #667eea;
}

/* ====== Botón enviar ====== */
.btn-enviar-chat {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    border: none;
    padding: 0.7rem 1.75rem;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.25s ease;
    box-shadow: 0 4px 14px rgba(102, 126, 234, 0.35);
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-enviar-chat::after {
    content: '➤';
    transition: transform 0.25s ease;
}

.btn-enviar-chat:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.45);
    color: #fff;
}

.btn-enviar-chat:hover:not(:disabled)::after {
    transform: translateX(3px);
}

.btn-enviar-chat:disabled {
    opacity: 0.65;
    cursor: not-allowed;
}

/* ====== Tips ====== */
.chat-tip {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.8rem;
    color: #6c757d;
    background: #f8f9fa;
    padding: 0.4rem 0.85rem;
    border-radius: 20px;
}

.chat-tip::before {
    content: '💡';
}

/* ====== Responsive ====== */
@media (max-width: 576px) {
    .msg-bubble {
        max-width: 85%;
    }
    .msg-avatar {
        width: 36px;
        height: 36px;
        font-size: 0.85rem;
    }
    .chat-header-card .icon-chat {
        width: 46px;
        height: 46px;
        font-size: 1.4rem;
    }
}
</style>

<div class="chat-triaje-wrapper">
    <div class="container-fluid py-4" style="padding-top: 95px; max-width: 1100px;">

        <!-- ====== HEADER ====== -->
        <div class="chat-header-card mb-4">
            <div class="header-content p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center">
                    <div class="icon-chat">💬</div>
                    <div>
                        <h2 class="mb-1 fw-bold" style="font-size: 1.5rem;">Chat de Triaje</h2>
                        <p class="mb-0 opacity-90" style="font-size: 0.9rem;">
                            <span class="status-dot"></span>
                            En línea · Cita el <strong><?= h($fechaCita) ?></strong> a las <strong><?= h($horaCita) ?></strong>
                            <?php if ($pacienteNombre !== ''): ?>
                                &middot; Paciente: <strong><?= h($pacienteNombre) ?></strong>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
                <?= $this->Html->link(
                    '← Volver a mi perfil',
                    ['controller' => 'Paciente', 'action' => 'index'],
                    ['class' => 'btn btn-volver']
                ) ?>
                <?= $this->Html->link(
                    'Ver ficha, receta y resultados',
                    ['controller' => 'Paciente', 'action' => 'documentos', $cita->id_cita],
                    ['class' => 'btn btn-outline-primary']
                ) ?>
            </div>
        </div>

        <!-- ====== CONTENEDOR DEL CHAT ====== -->
        <div class="chat-container-card">
            <div class="card-header">
                <div class="header-icon">🩺</div>
                <div>
                    <div class="fw-bold">Mensajes con Enfermería</div>
                    <small class="text-muted">Canal seguro de comunicación</small>
                </div>
            </div>

            <div class="card-body">
                <!-- Historial -->
                <div id="historial-triaje" class="historial-chat">
                    <?php if (!empty($mensajes) && is_iterable($mensajes)): ?>
                        <?php foreach ($mensajes as $mensaje): ?>
                            <?php
                            $tipo = $mensaje->tipo ?? 'mensaje';
                            $remitente = $mensaje->remitente ?? '';

                            if ($tipo === 'evento' && ($mensaje->mensaje ?? '') === 'medico_ingreso'):
                            ?>
                                <div class="system-event">
                                    <span class="system-event-badge">
                                        El médico ha recibido el triaje e ingresó al chat
                                    </span>
                                </div>
                            <?php elseif ($tipo === 'evento' && ($mensaje->mensaje ?? '') === 'medico_salida'): ?>
                                <div class="system-event">
                                    <span class="system-event-badge">El médico salió del chat y finalizó la consulta</span>
                                </div>
                            <?php else:
                                $esPaciente = $remitente === 'paciente';
                                $esEnfermeria = $remitente === 'enfermeria';
                                $esMedico = $remitente === 'medico';

                                $nombreRemitente = match ($remitente) {
                                    'paciente'   => 'Tú',
                                    'enfermeria' => 'Enfermería',
                                    'medico'     => 'Médico',
                                    default      => 'Sistema',
                                };

                                $inicial = match ($remitente) {
                                    'paciente'   => 'P',
                                    'enfermeria' => 'E',
                                    'medico'     => 'M',
                                    default      => 'S',
                                };

                                $claseBurbuja = match (true) {
                                    $esPaciente   => 'bubble-paciente',
                                    $esEnfermeria => 'bubble-enfermeria',
                                    $esMedico     => 'bubble-medico',
                                    default       => 'bubble-sistema',
                                };

                                $claseAvatar = match (true) {
                                    $esPaciente   => 'avatar-paciente',
                                    $esEnfermeria => 'avatar-enfermeria',
                                    $esMedico     => 'avatar-medico',
                                    default       => 'avatar-paciente',
                                };

                                $alineacion = $esPaciente ? 'flex-row-reverse' : 'flex-row';
                                $textoAlineacion = $esPaciente ? 'text-end' : 'text-start';
                            ?>
                                <div class="msg-row d-flex <?= $alineacion ?> align-items-end gap-2">
                                    <div class="msg-avatar <?= $claseAvatar ?>">
                                        <?= h($inicial) ?>
                                    </div>
                                    <div class="msg-bubble <?= $claseBurbuja ?>">
                                        <div class="msg-sender"><?= h($nombreRemitente) ?></div>
                                        <div class="msg-text"><?= h($mensaje->mensaje ?? '') ?></div>
                                        <div class="msg-time <?= $textoAlineacion ?>">
                                            <?= h($mensaje->creado_en instanceof \DateTimeInterface
                                                ? $mensaje->creado_en->format('H:i')
                                                : ($mensaje->creado_en ?? '')) ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">💬</div>
                            <h5 class="fw-bold mb-2">¡Inicia la conversación!</h5>
                            <p class="mb-0">Escribe tu consulta para comenzar el chat con enfermería.<br>
                            Comparte tus datos de triaje: peso, altura, frecuencia cardíaca, temperatura...</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Formulario -->
                <?php if ($medicoSalio): ?>
                    <div class="chat-form-wrapper">
                        <div class="alert alert-success mb-0">
                            El médico salió del chat. Tu ficha y documentos clínicos se están preparando.
                        </div>
                    </div>
                <?php else: ?>
                <div class="chat-form-wrapper">
                    <?= $this->Form->create(null, [
                        'id' => 'form-triaje-chat',
                        'url' => ['controller' => 'Paciente', 'action' => 'triajeChat', $cita->id_cita],
                    ]) ?>

                        <div id="preview-envio-box" class="preview-box d-none">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="preview-label">Vista previa</span>
                                <small class="text-muted">Así verá tu mensaje</small>
                            </div>
                            <div id="preview-envio-texto" class="preview-text"></div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label for="mensaje-triaje" class="form-label mb-0">
                                    ✏️ Tu mensaje
                                </label>
                                <span id="contador-mensaje" class="char-counter">0 / 2000</span>
                            </div>
                            <?= $this->Form->control('mensaje', [
                                'id' => 'mensaje-triaje',
                                'type' => 'textarea',
                                'label' => false,
                                'maxlength' => 2000,
                                'rows' => 4,
                                'required' => true,
                                'class' => 'form-control',
                                'style' => 'min-height: 110px; resize: vertical;',
                                'placeholder' => 'Escribe tu peso, altura, frecuencia cardíaca, temperatura o consulta...',
                            ]) ?>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <span class="chat-tip">
                                <kbd>Ctrl</kbd> + <kbd>Enter</kbd> para enviar
                            </span>
                            <?= $this->Form->button('Enviar mensaje', [
                                'id' => 'btn-enviar-mensaje',
                                'class' => 'btn-enviar-chat',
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const historial = document.getElementById('historial-triaje');
    const textarea = document.getElementById('mensaje-triaje');
    const contador = document.getElementById('contador-mensaje');
    const previewBox = document.getElementById('preview-envio-box');
    const previewTexto = document.getElementById('preview-envio-texto');
    const form = document.getElementById('form-triaje-chat');
    const btnEnviar = document.getElementById('btn-enviar-mensaje');

    if (historial) {
        historial.scrollTop = historial.scrollHeight;
    }

    function actualizarVistaPrevia() {
        if (!textarea) return;
        const maxLen = parseInt(textarea.getAttribute('maxlength') || '2000', 10);
        const valor = textarea.value;
        const limpio = valor.trim();
        const longitud = valor.length;

        if (contador) {
            contador.textContent = `${longitud} / ${maxLen}`;
            contador.classList.remove('warning', 'danger');
            if (longitud > maxLen * 0.9) {
                contador.classList.add('danger');
            } else if (longitud > maxLen * 0.7) {
                contador.classList.add('warning');
            }
        }

        if (previewBox && previewTexto) {
            if (limpio.length > 0) {
                previewTexto.textContent = valor;
                previewBox.classList.remove('d-none');
            } else {
                previewTexto.textContent = '';
                previewBox.classList.add('d-none');
            }
        }
    }

    if (textarea) {
        textarea.addEventListener('input', actualizarVistaPrevia);
        textarea.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
                e.preventDefault();
                if (textarea.value.trim() !== '' && form) {
                    form.requestSubmit();
                }
            }
        });
        actualizarVistaPrevia();
    }

    if (form && btnEnviar) {
        form.addEventListener('submit', function () {
            btnEnviar.disabled = true;
            btnEnviar.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Enviando...';
        });
    }
});
</script>