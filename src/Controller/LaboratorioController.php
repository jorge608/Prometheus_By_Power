<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\NotificationService;
use Cake\Datasource\Exception\RecordNotFoundException;
use Cake\Event\EventInterface;
use RuntimeException;
use Throwable;

class LaboratorioController extends AppController
{
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $redirect = $this->checkRole(['laboratorio', 'admin']);
        if ($redirect) {
            $this->response = $redirect;
            $event->stopPropagation();
        }
    }

    public function index(): void
    {
        $this->viewBuilder()->setLayout('admin');
        $ordenes = $this->fetchTable('OrdenExamen')->find()
            ->where(['OrdenExamen.estado IN' => ['Pendiente', 'En Proceso']])
            ->orderBy(['OrdenExamen.fecha_solicitud' => 'ASC'])
            ->all();

        $ordenesConDatos = [];
        foreach ($ordenes as $orden) {
            $ficha = $this->fetchTable('FichasAtencion')->find()
                ->where(['FichasAtencion.id_ficha' => $orden->idficha])
                ->first();
            $cita = $ficha !== null
                ? $this->fetchTable('Cita')->find()
                    ->contain(['Paciente'])
                    ->where(['Cita.id_cita' => $ficha->idcita])
                    ->first()
                : null;
            $tipoExamen = $orden->idtipo_examen !== null
                ? $this->fetchTable('TipoExamen')->find()
                    ->where(['TipoExamen.id_tipo_examen' => $orden->idtipo_examen])
                    ->first()
                : null;
            $ordenesConDatos[] = [
                'orden' => $orden,
                'cita' => $cita,
                'tipoExamen' => $tipoExamen,
            ];
        }

        $this->set('ordenesConDatos', $ordenesConDatos);
    }

    public function registrarResultado($idOrden = null)
    {
        $this->viewBuilder()->setLayout('admin');
        try {
            $orden = $this->fetchTable('OrdenExamen')->get($idOrden);
        } catch (RecordNotFoundException) {
            $this->Flash->error(__('La orden no existe.'));
            return $this->redirect(['action' => 'index']);
        }

        $ficha = $this->fetchTable('FichasAtencion')->find()
            ->where(['FichasAtencion.id_ficha' => $orden->idficha])
            ->first();
        $cita = $ficha !== null
            ? $this->fetchTable('Cita')->find()
                ->contain(['Paciente'])
                ->where(['Cita.id_cita' => $ficha->idcita])
                ->first()
            : null;
        $tipoExamen = $orden->idtipo_examen !== null
            ? $this->fetchTable('TipoExamen')->find()
                ->where(['TipoExamen.id_tipo_examen' => $orden->idtipo_examen])
                ->first()
            : null;

        if ($this->request->is('post')) {
            $valores = trim((string)$this->request->getData('valores_resultado'));
            $archivo = trim((string)$this->request->getData('archivo_pdf_path'));
            if ($valores === '' || $orden->idtipo_examen === null) {
                $this->Flash->error(__('Completa los valores del resultado y el tipo de examen.'));
            } else {
                try {
                    $this->fetchTable('ResultadoLaboratorio')->getConnection()->transactional(
                        function () use ($orden, $valores, $archivo): int {
                            $resultado = $this->fetchTable('ResultadoLaboratorio')->newEmptyEntity();
                            $resultado->idorden = (int)$orden->id_orden;
                            $resultado->idtipo_examen = (int)$orden->idtipo_examen;
                            $resultado->valores_resultado = $valores;
                            $resultado->archivo_pdf_path = $archivo !== '' ? $archivo : null;
                            if (!$this->fetchTable('ResultadoLaboratorio')->save($resultado)) {
                                throw new RuntimeException('No se pudo guardar el resultado.');
                            }

                            $orden->estado = 'Completado';
                            if (!$this->fetchTable('OrdenExamen')->save($orden)) {
                                throw new RuntimeException('No se pudo completar la orden.');
                            }

                            $this->registrarAuditoria(
                                'INSERT',
                                'resultado_laboratorio',
                                (string)$resultado->id_resultado,
                                ['idorden' => $orden->id_orden, 'valores_resultado' => $valores],
                            );
                            return (int)$resultado->id_resultado;
                        },
                    );

                    $this->notificarResultado($orden, $cita);
                    $this->Flash->success(__('Resultado registrado y enviado al médico.'));
                    return $this->redirect(['action' => 'index']);
                } catch (Throwable $e) {
                    $this->log('Error al registrar resultado #' . $orden->id_orden . ': ' . $e->getMessage(), 'error');
                    $this->Flash->error($e->getMessage());
                }
            }
        }

        $this->set(compact('orden', 'cita', 'tipoExamen'));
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

    private function notificarResultado(object $orden, ?object $cita): void
    {
        if ($cita === null) {
            return;
        }

        $paciente = $cita->paciente;
        $medico = $this->fetchTable('Medico')->find()
            ->where(['Medico.id_medico' => $orden->idmedico])
            ->first();
        $notificationService = new NotificationService();
        $mensaje = "El laboratorio registró el resultado de la orden #{$orden->id_orden}.";

        $notificationService->enviarAContacto(
            $medico?->idusuario !== null ? (int)$medico->idusuario : null,
            $medico?->email,
            'Resultados de laboratorio disponibles',
            $mensaje,
            '/medico/revisar-resultados/' . $cita->id_cita,
            ['db', 'email'],
            (int)$cita->id_cita,
            'resultado_laboratorio',
            'resultado_laboratorio:' . $orden->id_orden,
        );
        $notificationService->enviarAContacto(
            $paciente?->idusuario !== null ? (int)$paciente->idusuario : null,
            $paciente?->email,
            'Tu resultado de laboratorio está disponible',
            $mensaje,
            '/paciente/documentos/' . $cita->id_cita,
            ['db', 'email'],
            (int)$cita->id_cita,
            'resultado_laboratorio',
            'resultado_laboratorio:' . $orden->id_orden,
        );
    }
}
