<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\NotificationService;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\Event\EventInterface;
use Cake\Http\Response;
use RuntimeException;
use Throwable;

/**
 * Recepcionista Controller
 */
class RecepcionistaController extends AppController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        // Verificar que sea Recepcionista o Admin
        $redirect = $this->checkRole(['recepcionista', 'admin']);
        if ($redirect) {
            $this->response = $redirect;
            $event->stopPropagation();
        }
    }

    /**
     * Panel principal del recepcionista.
     */
    public function index(): void
    {
        $this->viewBuilder()->setLayout('admin');

        $identity = $this->Authentication->getIdentity();
        $emailActual = strtolower(trim((string)($identity?->get('email') ?? '')));
        $idUsuario = $this->getIdentityId();

        $pacientes = $this->fetchTable('Paciente')->find()
            ->orderBy(['Paciente.nombre' => 'ASC'])
            ->all();

        // Datos para el dashboard
        $totalPacientes = count($pacientes);

        $citasHoy = $this->fetchTable('Cita')->find()
            ->contain(['Paciente', 'Medico' => ['Especialidades']])
            ->where(['Cita.fecha_cita' => date('Y-m-d')])
            ->orderBy(['Cita.fecha_cita' => 'ASC', 'Cita.hora_cita' => 'ASC'])
            ->all();

        $pendientesCount = 0;
        $citasTable = $this->fetchTable('Cita');
        if ($idUsuario !== null) {
            $pendientesQuery = $citasTable->find()
                ->where(['Cita.estado' => 'Reservada']);

            if ($citasTable->hasField('idrecepcionista')) {
                $pendientesQuery->where([
                    'OR' => [
                        'Cita.idrecepcionista IS' => null,
                        'Cita.idrecepcionista' => $idUsuario,
                    ],
                ]);
            }

            $pendientesCount = $pendientesQuery->count();
        }

        $this->set([
            'perfilUsuario' => $identity,
            'emailActual' => $emailActual,
            'totalPacientes' => $totalPacientes,
            'pacientes' => $pacientes,
            'citasHoy' => $citasHoy,
            'pendientesCount' => $pendientesCount,
        ]);
    }

    /**
     * Lista las citas reservadas asignadas al recepcionista actual
     * o pendientes de asignar (creadas por pacientes).
     */
    public function citasPendientes(): void
    {
        $this->viewBuilder()->setLayout('admin');

        $idUsuario = $this->getIdentityId();

        $citasTable = $this->fetchTable('Cita');
        $query = $citasTable->find()
            ->contain(['Paciente', 'Medico' => ['Especialidades']])
            ->where(['Cita.estado' => 'Reservada']);

        if ($citasTable->hasField('idrecepcionista') && $idUsuario !== null) {
            // Mostrar citas sin recepcionista asignado (NULL) o asignadas a este recepcionista
            $query->where([
                'OR' => [
                    'Cita.idrecepcionista IS' => null,
                    'Cita.idrecepcionista' => $idUsuario,
                ],
            ]);
        }

        $citas = $query
            ->orderBy(['Cita.fecha_cita' => 'ASC', 'Cita.hora_cita' => 'ASC'])
            ->all();

        $this->set(compact('citas'));
    }

    public function generarFactura($idCita = null)
    {
        $this->viewBuilder()->setLayout('admin');
        try {
            $cita = $this->fetchTable('Cita')->get($idCita, ['contain' => ['Paciente']]);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('La cita no existe.'));

            return $this->redirect(['action' => 'index']);
        }

        $facturaTable = $this->fetchTable('Factura');
        $factura = $facturaTable->find()
            ->where(['Factura.idcita' => $cita->id_cita])
            ->first();
        $pago = null;
        if ($factura !== null) {
            $pago = $this->fetchTable('Pagos')->find()
                ->where(['Pagos.idfactura' => $factura->id_factura])
                ->first();
        }

        $servicio = $this->fetchTable('Servicio')->find()
            ->where(['Servicio.tipo' => 'Consulta'])
            ->orderBy(['Servicio.precio_base' => 'ASC'])
            ->first();
        $total = (float)($servicio?->precio_base ?? 0);

        if ($this->request->is('post')) {
            $metodo = (string)$this->request->getData('metodo_pago');
            $metodosPermitidos = ['Efectivo', 'Tarjeta Credito/Debito', 'Transferencia', 'Yape/Plin'];
            if (!in_array($metodo, $metodosPermitidos, true)) {
                $this->Flash->error(__('Selecciona un método de pago válido.'));
            } else {
                try {
                    $this->fetchTable('Factura')->getConnection()->transactional(
                        function () use ($cita, $factura, $metodo, $total): void {
                            $facturaTable = $this->fetchTable('Factura');
                            if ($factura === null) {
                                $factura = $facturaTable->newEmptyEntity();
                                $factura->dni = (string)$cita->dni;
                                $factura->idcita = (int)$cita->id_cita;
                                $factura->numero_factura = 'F001-' . str_pad((string)$cita->id_cita, 8, '0', STR_PAD_LEFT);
                                $factura->tipo_comprobante = 'Boleta';
                                $factura->subtotal = $total;
                                $factura->igv = 0;
                                $factura->total = $total;
                                $factura->estado_sunat = 'Emitida';
                                if (!$facturaTable->save($factura)) {
                                    throw new RuntimeException('No se pudo generar la factura.');
                                }

                                $detalle = $this->fetchTable('DetalleFactura')->newEmptyEntity();
                                $detalle->idfactura = (int)$factura->id_factura;
                                $detalle->concepto = 'Consulta médica';
                                $detalle->cantidad = 1;
                                $detalle->precio_unitario = $total;
                                $detalle->subtotal_linea = $total;
                                if (!$this->fetchTable('DetalleFactura')->save($detalle)) {
                                    throw new RuntimeException('No se pudo guardar el detalle de factura.');
                                }
                            }

                            $pago = $this->fetchTable('Pagos')->find()
                                ->where(['Pagos.idfactura' => $factura->id_factura])
                                ->first();
                            if ($pago === null) {
                                $pago = $this->fetchTable('Pagos')->newEmptyEntity();
                                $pago->dni = (string)$cita->dni;
                                $pago->idcita = (int)$cita->id_cita;
                                $pago->idfactura = (int)$factura->id_factura;
                                $pago->monto_total = $total;
                                $pago->metodo_pago = $metodo;
                                $pago->estado_pago = 'Completado';
                                $pago->codigo_transaccion = 'PAGO-' . $cita->id_cita . '-' . time();
                                if (!$this->fetchTable('Pagos')->save($pago)) {
                                    throw new RuntimeException('No se pudo registrar el pago.');
                                }
                            }

                            $this->registrarAuditoria(
                                'INSERT',
                                'factura',
                                (string)$factura->id_factura,
                                ['idcita' => $cita->id_cita, 'total' => $total, 'metodo_pago' => $metodo],
                            );
                        },
                    );

                    $this->notificarPago($cita, $total);
                    $this->Flash->success(__('Factura y pago registrados.'));

                    return $this->redirect(['action' => 'generarFactura', $cita->id_cita]);
                } catch (Throwable $e) {
                    $this->log('Error al generar factura #' . $cita->id_cita . ': ' . $e->getMessage(), 'error');
                    $this->Flash->error($e->getMessage());
                }
            }
        }

        $this->set(compact('cita', 'factura', 'pago', 'servicio', 'total'));
    }

    /**
     * Acepta una cita reservada asignada al recepcionista (o sin asignar) y notifica al médico.
     *
     * @param string|int|null $id ID de la cita.
     * @return Response
     */
    public function aceptar($id = null): Response
    {
        $this->request->allowMethod(['post']);

        $citasTable = $this->fetchTable('Cita');
        $idUsuario = $this->getIdentityId();
        $rol = $this->getIdentityRole();

        try {
            $cita = $citasTable->get($id);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('La cita solicitada no existe.'));

            return $this->redirect(['action' => 'citasPendientes']);
        }

        // Solo se pueden aceptar citas pendientes de confirmación
        if ($cita->estado !== 'Reservada') {
            $this->Flash->error(__('La cita no está pendiente de confirmación.'));

            return $this->redirect(['action' => 'citasPendientes']);
        }

        if (
            $rol !== 'admin'
            && $citasTable->hasField('idrecepcionista')
            && $cita->idrecepcionista !== null
            && (int)$cita->idrecepcionista !== (int)$idUsuario
        ) {
            $this->Flash->error(__('No tienes permiso para aceptar esta cita.'));

            return $this->redirect(['action' => 'citasPendientes']);
        }

        // Asignar el recepcionista actual si la cita no tenía uno asignado
        if (
            $citasTable->hasField('idrecepcionista')
            && empty($cita->idrecepcionista)
            && $idUsuario !== null
        ) {
            $cita->idrecepcionista = $idUsuario;
        }

        $cita->estado = 'Confirmada';
        if ($citasTable->save($cita)) {
            $this->notificarMedico($cita);
            $this->Flash->success(__('Cita aceptada. El médico ha sido notificado.'));
        } else {
            $this->Flash->error(__('No se pudo aceptar la cita.'));
        }

        return $this->redirect(['action' => 'citasPendientes']);
    }

    /**
     * Vista del perfil del recepcionista.
     */
    public function perfil(): void
    {
        $this->viewBuilder()->setLayout('admin');

        $identity = $this->Authentication->getIdentity();
        $this->set(['perfilUsuario' => $identity]);
    }

    /**
     * Obtiene el ID del usuario autenticado (soporta varios nombres de campo).
     */
    private function getIdentityId(): ?int
    {
        $identity = $this->Authentication->getIdentity();
        $id = $identity?->get('id_usuario') ?? $identity?->get('idusuario') ?? $identity?->get('id');

        return $id !== null ? (int)$id : null;
    }

    /**
     * Obtiene el rol normalizado del usuario autenticado.
     */
    private function getIdentityRole(): string
    {
        $identity = $this->Authentication->getIdentity();

        return strtolower(trim((string)($identity?->get('rol') ?? '')));
    }

    private function registrarAuditoria(
        string $accion,
        string $tabla,
        string $registroId,
        array $datosNuevos,
    ): void {
        $identity = $this->Authentication->getIdentity();
        $idUsuario = $identity?->get('id_usuario');
        $auditoria = $this->fetchTable('Auditoria')->newEmptyEntity();
        $auditoria->idusuario = $idUsuario !== null ? (int)$idUsuario : null;
        $auditoria->accion = $accion;
        $auditoria->tabla_afectada = $tabla;
        $auditoria->registro_id = $registroId;
        $auditoria->datos_nuevos = $datosNuevos;
        $auditoria->ip_cliente = $this->request->clientIp();
        $this->fetchTable('Auditoria')->save($auditoria);
    }

    private function notificarPago(object $cita, float $total): void
    {
        $paciente = $cita->paciente;
        $notificationService = new NotificationService();
        $notificationService->enviarAContacto(
            $paciente?->idusuario !== null ? (int)$paciente->idusuario : null,
            $paciente?->email,
            'Factura y pago registrados',
            'Se generó tu factura y se registró el pago de la atención por S/ '
                . number_format($total, 2, '.', ''),
            '/paciente/documentos/' . $cita->id_cita,
            ['db', 'email'],
            (int)$cita->id_cita,
            'factura_pago',
            'factura_pago:' . $cita->id_cita,
        );
    }

    /**
     * Envía notificación al médico asignado cuando se confirma una cita.
     */
    private function notificarMedico(object $cita): void
    {
        try {
            $medico = $this->fetchTable('Medico')->find()
                ->contain(['Especialidades'])
                ->where(['Medico.id_medico' => $cita->idmedico])
                ->first();

            $idUsuarioMedico = $medico?->idusuario ?? $medico?->id_usuario ?? null;
            $paciente = $this->fetchTable('Paciente')->find()
                ->where(['Paciente.dni' => $cita->dni])
                ->first();
            $nombrePaciente = trim(
                ($paciente?->nombre ?? '') . ' '
                . ($paciente?->a_paterno ?? '') . ' '
                . ($paciente?->a_materno ?? '')
            );
            $nombrePaciente = $nombrePaciente !== '' ? $nombrePaciente : 'DNI ' . $cita->dni;
            $nombreMedico = trim(
                ($medico?->nombre ?? '') . ' '
                . ($medico?->a_paterno ?? '') . ' '
                . ($medico?->a_materno ?? '')
            );
            $especialidad = (string)(
                $medico?->especialidade?->nombre_especialidad
                ?? $medico?->especialidade?->nombre
                ?? $medico?->especialidad?->nombre_especialidad
                ?? $medico?->especialidad?->nombre
                ?? ''
            );
            $detalleMedico = 'Médico: '
                . ($nombreMedico !== '' ? $nombreMedico : 'Médico #' . $cita->idmedico)
                . ($especialidad !== '' ? "\nEspecialidad: {$especialidad}" : '');

            $emailMedico = trim((string)($medico?->email ?? ''));
            $emailMedicoValido = ($emailMedico !== '' && filter_var($emailMedico, FILTER_VALIDATE_EMAIL))
                ? $emailMedico
                : null;

            // Enviar solo si hay usuario o un email válido
            if (!empty($idUsuarioMedico) || $emailMedicoValido !== null) {
                $notificationService = new NotificationService();
                $notificationService->enviarAContacto(
                    !empty($idUsuarioMedico) ? (int)$idUsuarioMedico : null,
                    $emailMedicoValido,
                    'Cita confirmada',
                    "La cita fue confirmada.\nPaciente: {$nombrePaciente}\n"
                        . "DNI: {$cita->dni}\nFecha: {$cita->fecha_cita}\n"
                        . "Hora: {$cita->hora_cita}\n{$detalleMedico}",
                    '/medico',
                    ['db', 'email'],
                );
            }
        } catch (Throwable $e) {
            $this->log('Error notificando al médico sobre cita confirmada: ' . $e->getMessage(), 'error');
        }
    }
}