<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Citum $cita
 * @var \App\Model\Entity\Paciente $paciente
 * @var \App\Model\Entity\Triaje|null $triaje
 * @var \App\Model\Entity\HistoriaClinica|null $historiaClinica
 * @var iterable $mensajes
 */
$nombrePaciente = trim(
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

$medico = $cita->medico ?? null;
$nombreMedico = $medico
    ? trim(($medico->nombre ?? '') . ' ' . ($medico->a_paterno ?? '') . ' ' . ($medico->a_materno ?? ''))
    : 'No asignado';

$especialidad = $medico?->especialidade->nombre_especialidad
    ?? $medico?->especialidades->nombre_especialidad
    ?? $medico?->especialidad
    ?? '—';

$historia = $historiaClinica ?? null;
$fichas = $historia?->fichas_atencion
    ?? $historia?->fichas_atencions
    ?? [];

$peso = $triaje->peso ?? $triaje->peso_kg ?? null;
$altura = $triaje->altura ?? $triaje->altura_cm ?? null;
$fc = $triaje->frecuencia_cardiaca ?? null;
$fr = $triaje->frecuencia_respiratoria ?? null;
$temperatura = $triaje->temperatura ?? $triaje->temperatura_c ?? null;
$observaciones = $triaje->observaciones ?? null;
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

/* ====== Tarjetas laterales (Cita, Historial, Triaje) ====== */
.triaje-info-card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(31, 38, 135, 0.08);
    overflow: hidden;
    background: #fff;
}

.triaje-info-card .card-header {
    background: #fff;
    border-bottom: 1px solid #f0f0f0;
    padding: 1rem 1.25rem;
    display: flex;
    align-items: center;
    gap: 0.65rem;
}

.triaje-info-card .header-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: linear-gradient(135deg, #11998e, #38ef7d);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}

.triaje-info-card .header-icon-cita {
    background: linear-gradient(135deg, #667eea, #764ba2);
}

.triaje-info-card .header-icon-historia {
    background: linear-gradient(135deg, #0ea5e9, #2563eb);
}

.vital-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.5rem;
    padding: 0.65rem 0.85rem;
    border-radius: 12px;
    background: #f8f9fc;
    margin-bottom: 0.6rem;
    border: 1px solid #edf0f7;
}

.vital-label {
    font-size: 0.85rem;
    color: #5c667a;
    font-weight: 600;
}

.vital-value {
    font-size: 0.92rem;
    font-weight: 700;
    color: #212529;
    text-align: right;
}

.obs-box {
    background: #f8f9fc;
    border: 1px solid #edf0f7;
    border-left: 3px solid #667eea;
    border-radius: 12px;
    padding: 0.8rem 0.95rem;
    white-space: pre-wrap;
    word-break: break-word;
    font-size: 0.9rem;
    color: #333;
}

.ficha-item {
    border-bottom: 1px solid #edf0f7;
    padding-bottom: 0.65rem;
    margin-bottom: 0.65rem;
}

.ficha-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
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
    background: linear-gradient(135deg, #f093fb, #f5576c);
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
    max-width: 72%;
    padding: 0.85rem 1.1rem;
    border-radius: 18px;
    position: relative;
    word-wrap: break-word;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
}

.bubble-paciente {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    border-bottom-left-radius: 4px;
}

.bubble-enfermeria {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: #fff;
    border-bottom-left-radius: 4px;
}

.bubble-medico {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: #fff;
    border-bottom-right-radius: 4px;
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
    background: linear-gradient(135deg, #f093fb25, #f5576c25);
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
    border-color: #f5576c;
    box-shadow: 0 0 0 4px rgba(245, 87, 108, 0.12);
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
    background: linear-gradient(135deg, rgba(240, 147, 251, 0.1) 0%, rgba(245, 87, 108, 0.1) 100%);
    border: 1px dashed #f5576c;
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
    background: linear-gradient(135deg, #f093fb, #f5576c);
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
    border-left: 3px solid #f5576c;
}

/* ====== Botón enviar ====== */
.btn-enviar-chat {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: #fff;
    border: none;
    padding: 0.7rem 1.75rem;
    border-radius: 12px;
    font-weight: 600;
    transition: all 0.25s ease;
    box-shadow: 0 4px 14px rgba(245, 87, 108, 0.35);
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
    box-shadow: 0 6px 20px rgba(245, 87, 108, 0.45);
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
    <div class="container-fluid py-4" style="padding-top: 105px; max-width: 1280px;">

        <!-- ====== HEADER ====== -->
        <div class="chat-header-card mb-4">
            <div class="header-content p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center">
                    <div class="icon-chat">🩺</div>
                    <div>
                        <h2 class="mb-1 fw-bold" style="font-size: 1.5rem;">Chat de Triaje — <?= h($nombrePaciente) ?></h2>
                        <p class="mb-0 opacity-90" style="font-size: 0.9rem;">
                            <span class="status-dot"></span>
                            DNI <strong><?= h($paciente->dni) ?></strong>
                            &middot; Cita <strong><?= h($fechaCita) ?></strong> <?= h($horaCita) ?>
                        </p>
                    </div>
                </div>
                <?= $this->Html->link(
                    '← Volver a mi perfil',
                    ['action' => 'index'],
                    ['class' => 'btn btn-volver']
                ) ?>
            </div>
        </div>

        <div class="row g-4">
            <!-- ====== COLUMNA IZQUIERDA: CITA, HISTORIAL Y TRIAJE ====== -->
            <div class="col-lg-4">
                <!-- Detalle de la cita asignada -->
                <div class="triaje-info-card mb-4">
                    <div class="card-header">
                        <div class="header-icon header-icon-cita">🗓️</div>
                        <div>
                            <div class="fw-bold">Cita y asignación</div>
                            <small class="text-muted">Agendada con recepción</small>
                        </div>
                    </div>
                    <div class="card-body p-3">
                        <div class="vital-item">
                            <span class="vital-label">Paciente</span>
                            <span class="vital-value"><?= h($nombrePaciente !== '' ? $nombrePaciente : '—') ?></span>
                        </div>
                        <div class="vital-item">
                            <span class="vital-label">DNI</span>
                            <span class="vital-value"><?= h($paciente->dni ?? $cita->dni ?? '—') ?></span>
                        </div>
                        <div class="vital-item">
                            <span class="vital-label">Médico</span>
                            <span class="vital-value"><?= h($nombreMedico !== '' ? $nombreMedico : '—') ?></span>
                        </div>
                        <div class="vital-item mb-0">
                            <span class="vital-label">Especialidad</span>
                            <span class="vital-value"><?= h((string)$especialidad) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Historial clínico del paciente -->
                <div class="triaje-info-card mb-4">
                    <div class="card-header">
                        <div class="header-icon header-icon-historia">📁</div>
                        <div>
                            <div class="fw-bold">Historial clínico</div>
                            <small class="text-muted">
                                <?= h($historia?->codigo_historia ?? 'Sin historia registrada') ?>
                            </small>
                        </div>
                    </div>
                    <div class="card-body p-3" style="max-height: 300px; overflow-y: auto;">
                        <?php if (!empty($historia) && !empty($fichas)): ?>
                            <?php foreach ($fichas as $ficha): ?>
                                <div class="ficha-item">
                                    <div class="small fw-bold text-primary">
                                        <?= h($ficha->fecha_hora instanceof \DateTimeInterface
                                            ? $ficha->fecha_hora->format('d/m/Y H:i')
                                            : ($ficha->fecha_hora ?? '')) ?>
                                    </div>
                                    <div class="fw-semibold"><?= h($ficha->diagnostico_cie10 ?? 'Sin diagnóstico') ?></div>
                                    <div class="text-muted small" style="white-space:pre-wrap;">
                                        <?= h($ficha->plan_trabajo ?: 'Sin plan registrado') ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted small mb-0">No hay fichas de atención previas para este paciente.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Datos de triaje -->
                <div class="triaje-info-card">
                    <div class="card-header">
                        <div class="header-icon">📋</div>
                        <div>
                            <div class="fw-bold">Datos de triaje</div>
                            <small class="text-muted">Signos vitales registrados</small>
                        </div>
                    </div>
                    <div class="card-body p-3">
                        <div class="vital-item">
                            <span class="vital-label">Peso</span>
                            <span class="vital-value"><?= $peso !== null && $peso !== '' ? h($peso) . ' kg' : '—' ?></span>
                        </div>
                        <div class="vital-item">
                            <span class="vital-label">Altura</span>
                            <span class="vital-value"><?= $altura !== null && $altura !== '' ? h($altura) . ' m' : '—' ?></span>
                        </div>
                        <div class="vital-item">
                            <span class="vital-label">Frecuencia cardíaca</span>
                            <span class="vital-value"><?= $fc !== null && $fc !== '' ? h($fc) . ' lpm' : '—' ?></span>
                        </div>
                        <div class="vital-item">
                            <span class="vital-label">Frecuencia respiratoria</span>
                            <span class="vital-value"><?= $fr !== null && $fr !== '' ? h($fr) . ' rpm' : '—' ?></span>
                        </div>
                        <div class="vital-item">
                            <span class="vital-label">Temperatura</span>
                            <span class="vital-value"><?= $temperatura !== null && $temperatura !== '' ? h($temperatura) . ' °C' : '—' ?></span>
                        </div>

                        <div class="mt-3">
                            <div class="vital-label mb-2">Observaciones</div>
                            <div class="obs-box"><?= h($observaciones ?: 'Sin observaciones') ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ====== CONTENEDOR DEL CHAT ====== -->
            <div class="col-lg-8">
                <div class="chat-container-card">
                    <div class="card-header">
                        <div class="header-icon">💬</div>
                        <div>
                            <div class="fw-bold">Chat con el paciente</div>
                            <small class="text-muted">Canal clínico de seguimiento</small>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Historial -->
                        <div id="historial-triaje-medico" class="historial-chat">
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
                                            <span class="system-event-badge">El médico finalizó el chat</span>
                                        </div>
                                    <?php else:
                                        $esMedico = $remitente === 'medico';
                                        $esEnfermeria = $remitente === 'enfermeria';
                                        $esPaciente = $remitente === 'paciente';

                                        $nombreRemitente = match ($remitente) {
                                            'paciente'   => 'Paciente',
                                            'enfermeria' => 'Enfermería',
                                            'medico'     => 'Médico (Tú)',
                                            default      => 'Sistema',
                                        };

                                        $inicial = match ($remitente) {
                                            'paciente'   => 'P',
                                            'enfermeria' => 'E',
                                            'medico'     => 'M',
                                            default      => 'S',
                                        };

                                        $claseBurbuja = match (true) {
                                            $esMedico     => 'bubble-medico',
                                            $esEnfermeria => 'bubble-enfermeria',
                                            $esPaciente   => 'bubble-paciente',
                                            default       => 'bubble-sistema',
                                        };

                                        $claseAvatar = match (true) {
                                            $esMedico     => 'avatar-medico',
                                            $esEnfermeria => 'avatar-enfermeria',
                                            $esPaciente   => 'avatar-paciente',
                                            default       => 'avatar-paciente',
                                        };

                                        $alineacion = $esMedico ? 'flex-row-reverse' : 'flex-row';
                                        $textoAlineacion = $esMedico ? 'text-end' : 'text-start';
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
                                                        ? $mensaje->creado_en->format('d/m/Y H:i')
                                                        : ($mensaje->creado_en ?? '')) ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="empty-state">
                                    <div class="empty-state-icon">🩺</div>
                                    <h5 class="fw-bold mb-2">Sin mensajes todavía</h5>
                                    <p class="mb-0">Revisa los signos vitales del panel izquierdo y envía tu primera indicación al paciente.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Formulario -->
                        <div class="chat-form-wrapper">
                            <?= $this->Form->create(null, [
                                'id' => 'form-triaje-medico',
                                'url' => ['action' => 'triajeChat', $cita->id_cita],
                            ]) ?>

                                <div id="preview-envio-box" class="preview-box d-none">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="preview-label">Vista previa</span>
                                        <small class="text-muted">Así verá tu respuesta el paciente</small>
                                    </div>
                                    <div id="preview-envio-texto" class="preview-text"></div>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label for="mensaje-triaje-medico" class="form-label mb-0">
                                            ✏️ Mensaje
                                        </label>
                                        <span id="contador-mensaje" class="char-counter">0 / 2000</span>
                                    </div>
                                    <?= $this->Form->control('mensaje', [
                                        'id' => 'mensaje-triaje-medico',
                                        'type' => 'textarea',
                                        'label' => false,
                                        'maxlength' => 2000,
                                        'rows' => 4,
                                        'required' => true,
                                        'class' => 'form-control',
                                        'style' => 'min-height: 115px; resize: vertical;',
                                        'placeholder' => 'Escribe indicaciones médicas, aclaraciones o seguimiento para el paciente...',
                                    ]) ?>
                                </div>

                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <span class="chat-tip">
                                        <kbd>Ctrl</kbd> + <kbd>Enter</kbd> para enviar
                                    </span>
                                    <?= $this->Form->button('Enviar', [
                                        'id' => 'btn-enviar-medico',
                                        'class' => 'btn-enviar-chat',
                                        'type' => 'submit',
                                    ]) ?>
                                </div>
                            <?= $this->Form->end() ?>

                            <?= $this->Form->create(null, [
                                'url' => ['action' => 'triajeChat', $cita->id_cita],
                                'class' => 'mt-3',
                            ]) ?>
                                <?= $this->Form->hidden('finalizar_chat', ['value' => '1']) ?>
                                <?= $this->Form->button('Finalizar consulta y salir del chat', [
                                    'class' => 'btn btn-danger w-100',
                                    'type' => 'submit',
                                    'confirm' => '¿Finalizar la conversación y continuar con la ficha de atención?',
                                ]) ?>
                            <?= $this->Form->end() ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const historial = document.getElementById('historial-triaje-medico');
    const textarea = document.getElementById('mensaje-triaje-medico');
    const contador = document.getElementById('contador-mensaje');
    const previewBox = document.getElementById('preview-envio-box');
    const previewTexto = document.getElementById('preview-envio-texto');
    const form = document.getElementById('form-triaje-medico');
    const btnEnviar = document.getElementById('btn-enviar-medico');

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