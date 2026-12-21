<?php
declare(strict_types=1);

namespace App\Command;

use App\Service\NotificationService;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\I18n\DateTime;
use Throwable;

class NotificarCitasCommand extends Command
{
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser->setDescription(
            'Notifica al paciente, médico y enfermería cuando llega la hora de una cita.',
        );

        return $parser;
    }

    public function execute(Arguments $args, ConsoleIo $io): int
    {
        $ahora = DateTime::now();
        $citasTable = $this->fetchTable('Cita');

        // 1) Traer citas con paciente y médico
        $citas = $citasTable->find()
            ->contain(['Paciente', 'Medico'])
            ->where([
                'Cita.fecha_cita <=' => $ahora->format('Y-m-d'),
                'Cita.estado IN' => ['Reservada', 'Confirmada'],
            ])
            ->all();

        $noti = new NotificationService();
        $enviadas = 0;

        foreach ($citas as $cita) {
            if (!$this->citaDisponible($cita, $ahora)) {
                continue;
            }

            $paciente = $cita->paciente;
            if (!$paciente) {
                continue;
            }

            $tipoNotificacion = 'cita_por_comenzar';
            $claveEvento = 'cita_por_comenzar:' . $cita->id_cita;
            $idUsuario = $paciente->idusuario ?? $paciente->id_usuario ?? null;
            $email = trim((string)($paciente->email ?? ''));

            // 2) Notificar al paciente
            if (!empty($idUsuario) || $email !== '') {
                try {
                    if (
                        !$this->yaNotificado(
                            !empty($idUsuario) ? (int)$idUsuario : null,
                            (int)$cita->id_cita,
                            $tipoNotificacion,
                            $claveEvento,
                        )
                    ) {
                        $noti->enviarAContacto(
                            !empty($idUsuario) ? (int)$idUsuario : null,
                            $email !== '' ? $email : null,
                            'Es hora de tu cita',
                            'Tu cita comenzó a las ' . $cita->hora_cita
                                . '. Ingresa a tu perfil para acceder al chat de triaje.',
                            null,
                            ['db', 'email'],
                            (int)$cita->id_cita,
                            $tipoNotificacion,
                            $claveEvento,
                        );
                        $enviadas++;
                    }
                } catch (Throwable $e) {
                    $io->warning(
                        'Error notificando al paciente de cita #' . $cita->id_cita
                        . ': ' . $e->getMessage(),
                    );
                }
            }

            // 3) Notificar al médico
            $medico = $cita->medico;
            if ($medico) {
                $idUsuarioMedico = $medico->idusuario ?? $medico->id_usuario ?? null;
                $emailMedico = trim((string)($medico->email ?? ''));

                if (!empty($idUsuarioMedico) || $emailMedico !== '') {
                    try {
                        if (
                            !$this->yaNotificado(
                                !empty($idUsuarioMedico) ? (int)$idUsuarioMedico : null,
                                (int)$cita->id_cita,
                                $tipoNotificacion,
                                $claveEvento,
                            )
                        ) {
                            $noti->enviarAContacto(
                                !empty($idUsuarioMedico) ? (int)$idUsuarioMedico : null,
                                $emailMedico !== '' ? $emailMedico : null,
                                'Es hora de tu cita',
                                'La cita con el paciente ' . $paciente->nombre
                                    . ' comenzó a las ' . $cita->hora_cita
                                    . '. Ingresa a tu perfil para acceder al chat de triaje.',
                                null,
                                ['db', 'email'],
                                (int)$cita->id_cita,
                                $tipoNotificacion,
                                $claveEvento,
                            );
                            $enviadas++;
                        }
                    } catch (Throwable $e) {
                        $io->warning(
                            'Error notificando al médico de cita #' . $cita->id_cita
                            . ': ' . $e->getMessage(),
                        );
                    }
                }
            }

            // 4) Datos para enfermería
            $nombrePaciente = trim(
                ($paciente->nombre ?? '') . ' '
                . ($paciente->a_paterno ?? '') . ' '
                . ($paciente->a_materno ?? ''),
            );
            $historia = $this->fetchTable('HistoriaClinica')->find()
                ->contain(['FichasAtencion'])
                ->where(['HistoriaClinica.dni' => $paciente->dni])
                ->first();
            $cantidadFichas = $historia?->fichas_atencion !== null
                ? count($historia->fichas_atencion)
                : 0;

            $enfermeras = $this->fetchTable('Usuarios')->find()
                ->contain(['Roles'])
                ->where([
                    'LOWER(Roles.nombre_rol)' => 'enfermeria',
                    'Usuarios.activo' => true,
                ])
                ->all();

            // 5) Notificar a cada enfermera
            foreach ($enfermeras as $enfermera) {
                $idEnfermera = (int)$enfermera->id_usuario;
                $emailEnfermera = trim((string)($enfermera->email ?? ''));

                try {
                    if (
                        $this->yaNotificado(
                            $idEnfermera,
                            (int)$cita->id_cita,
                            $tipoNotificacion,
                            $claveEvento,
                        )
                    ) {
                        continue;
                    }

                    $noti->enviarAContacto(
                        $idEnfermera,
                        $emailEnfermera !== '' ? $emailEnfermera : null,
                        'Paciente en espera de triaje',
                        "Paciente: {$nombrePaciente}\nDNI: {$paciente->dni}"
                            . "\nHistoria clínica: " . ($historia?->codigo_historia ?? 'Sin historia')
                            . "\nFichas de atención: {$cantidadFichas}"
                            . "\nRevisa el panel de enfermería para abrir el chat.",
                        null,
                        ['db', 'email'],
                        (int)$cita->id_cita,
                        $tipoNotificacion,
                        $claveEvento,
                    );
                    $enviadas++;
                } catch (Throwable $e) {
                    $io->warning(
                        'Error notificando a enfermería de cita #' . $cita->id_cita
                        . ': ' . $e->getMessage(),
                    );
                }
            }
        }

        $io->success("Notificaciones enviadas: {$enviadas}");

        return 0;
    }

    /**
     * Verifica si la cita ya llegó a su hora (fecha + hora).
     * Robusto ante tipos Date, Time, DateTime o string.
     */
    private function citaDisponible(object $cita, DateTime $ahora): bool
    {
        // Normalizar fecha a 'Y-m-d'
        $fechaCita = $cita->fecha_cita instanceof \DateTimeInterface
            ? $cita->fecha_cita->format('Y-m-d')
            : substr((string)$cita->fecha_cita, 0, 10);

        // Normalizar hora a 'H:i:s' (solo si existe)
        if ($cita->hora_cita instanceof \DateTimeInterface) {
            $horaCita = $cita->hora_cita->format('H:i:s');
        } else {
            $horaCita = substr((string)$cita->hora_cita, 0, 8);
            if ($horaCita === '') {
                $horaCita = '00:00:00';
            }
        }

        $hoy = $ahora->format('Y-m-d');
        $horaActual = $ahora->format('H:i:s');

        return $fechaCita < $hoy
            || ($fechaCita === $hoy && $horaCita <= $horaActual);
    }

    /**
     * Verifica si ya se notificó a un usuario por el evento de esta cita.
     */
    private function yaNotificado(
        ?int $idUsuario,
        int $idCita,
        string $tipoNotificacion,
        string $claveEvento,
    ): bool
    {
        if ($idUsuario === null) {
            return false;
        }

        return $this->fetchTable('Notificacion')->find()
            ->where([
                'Notificacion.idusuario_destino' => $idUsuario,
                'Notificacion.idcita' => $idCita,
                'Notificacion.tipo_notificacion' => $tipoNotificacion,
                'Notificacion.clave_evento' => $claveEvento,
            ])
            ->count() > 0;
    }
}