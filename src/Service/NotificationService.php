<?php
declare(strict_types=1);

namespace App\Service;

use Cake\I18n\DateTime;
use Cake\Log\Log;
use Cake\ORM\Locator\LocatorAwareTrait;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use PHPMailer\PHPMailer\PHPMailer;
use Throwable;
use function in_array;

/**
 * Servicio centralizado de notificaciones:
 * - BD (tabla notificacion)
 * - Email con PHPMailer (SMTP clásico, sin API Key)
 */
class NotificationService
{
    use LocatorAwareTrait;

    /**
     * Envía notificación multicanal a un usuario.
     */
    public function enviar(
        int $idUsuarioDestino,
        string $titulo,
        string $mensaje,
        ?string $urlDestino = null,
        array $canales = ['db', 'email'],
    ): bool {
        return $this->enviarAContacto(
            $idUsuarioDestino,
            null,
            $titulo,
            $mensaje,
            $urlDestino,
            $canales,
        );
    }

    /**
     * Envía a contactos directos (email) y opcionalmente a usuario vinculado.
     */
    public function enviarAContacto(
        ?int $idUsuarioDestino,
        ?string $emailDestino,
        string $titulo,
        string $mensaje,
        ?string $urlDestino = null,
        array $canales = ['db', 'email'],
        ?int $idCita = null,
        ?string $tipoNotificacion = null,
        ?string $claveEvento = null,
    ): bool {
        $usuario = null;

        if ($idUsuarioDestino !== null) {
            try {
                $usuario = $this->fetchTable('Usuarios')->get($idUsuarioDestino);
            } catch (Throwable $e) {
                Log::write('warning', "Usuario destino {$idUsuarioDestino} no encontrado: " . $e->getMessage());
            }
        }

        $emailDestino = trim((string)($emailDestino ?? ''));

        // 1) Guardar en BD
        if ($idUsuarioDestino !== null && in_array('db', $canales, true)) {
            $notificacionesTable = $this->fetchTable('Notificacion');
            $noti = $notificacionesTable->newEmptyEntity();
            $noti->idusuario_destino = $idUsuarioDestino;
            $noti->titulo = $titulo;
            $noti->mensaje = $mensaje;
            $noti->url_destino = $urlDestino;
            $noti->idcita = $idCita;
            $noti->tipo_notificacion = $tipoNotificacion;
            $noti->clave_evento = $claveEvento;
            $noti->leida = false;
            $noti->creada_en = new DateTime();

            if (!$notificacionesTable->save($noti)) {
                Log::write(
                    'error',
                    "No se pudo guardar notificación para usuario {$idUsuarioDestino}: "
                    . json_encode($noti->getErrors(), JSON_UNESCAPED_UNICODE),
                );
            }
        }

        // Si no hay destinos de contacto ni usuario, terminar
        if ($usuario === null && $emailDestino === '') {
            return false;
        }

        foreach ($canales as $canal) {
            $this->enviarPorCanal(
                $canal,
                $usuario,
                $titulo,
                $mensaje,
                $emailDestino,
                $urlDestino,
            );
        }

        return true;
    }

    /**
     * Enruta el envío según el canal.
     */
    private function enviarPorCanal(
        string $canal,
        ?object $usuario,
        string $titulo,
        string $mensaje,
        ?string $emailDestino,
        ?string $urlDestino,
    ): void {
        switch ($canal) {
            case 'email':
                $this->enviarEmail($usuario, $titulo, $mensaje, $emailDestino, $urlDestino);
                break;
            case 'db':
                // El guardado en BD ya se realizó arriba
                break;
            default:
                Log::write('warning', "Canal de notificación no reconocido: {$canal}");
        }
    }

    /**
     * Envía correo usando PHPMailer con SMTP (sin API Key).
     */
    private function enviarEmail(
        ?object $usuario,
        string $titulo,
        string $mensaje,
        ?string $emailDestino = null,
        ?string $urlDestino = null,
    ): void {
        $email = trim((string)($emailDestino ?: ($usuario?->email ?? '')));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Log::write('warning', 'Email inválido para usuario ID ' . ($usuario?->id_usuario ?? '?'));

            return;
        }

        $host = (string)env('SMTP_HOST', '');
        $port = (int)env('SMTP_PORT', 587);
        $user = (string)env('SMTP_USER', '');
        $pass = (string)env('SMTP_PASS', '');
        $fromName = (string)env('SMTP_FROM_NAME', 'Sistema de Citas');

        // Fallback: si SMTP_FROM está vacío o no definido, usar SMTP_USER
        $from = trim((string)env('SMTP_FROM', ''));
        if ($from === '') {
            $from = $user;
        }

        if ($host === '' || $user === '' || $pass === '') {
            Log::write('warning', 'SMTP no configurado (SMTP_HOST / SMTP_USER / SMTP_PASS)');

            return;
        }

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = $host;
            $mail->SMTPAuth = true;
            $mail->Username = $user;
            $mail->Password = $pass;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $port;
            $mail->CharSet = 'UTF-8';

            $mail->setFrom($from, $fromName);
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = $titulo;

            $urlEnlace = trim((string)$urlDestino);
            if ($urlEnlace !== '' && !preg_match('#^https?://#i', $urlEnlace)) {
                $baseUrl = rtrim((string)env('APP_FULL_BASE_URL', ''), '/');
                if ($baseUrl !== '') {
                    $urlEnlace = $baseUrl . '/' . ltrim($urlEnlace, '/');
                }
            }

            $html = '<div style="font-family:Arial,sans-serif;color:#333;">'
                . '<h2>' . htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') . '</h2>'
                . '<p>Hola ' . htmlspecialchars($usuario?->usuario ?? '', ENT_QUOTES, 'UTF-8') . ',</p>'
                . '<p style="white-space:pre-line;">' . htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8') . '</p>'
                . ($urlEnlace !== ''
                    ? '<p><a href="' . htmlspecialchars($urlEnlace, ENT_QUOTES, 'UTF-8')
                        . '" style="display:inline-block;padding:10px 16px;background:#198754;color:#fff;'
                        . 'text-decoration:none;border-radius:4px;">Abrir acceso</a></p>'
                    : '')
                . '<hr><small>Sistema de Citas Médicas</small>'
                . '</div>';

            $mail->Body = $html;
            $mail->AltBody = $titulo . "\n\n" . $mensaje;

            $mail->send();
            Log::write('info', "Email enviado a {$email}: {$titulo}");
        } catch (PHPMailerException $e) {
            Log::write('error', "Error email a {$email}: " . $mail->ErrorInfo);
        } catch (Throwable $e) {
            Log::write('error', "Error inesperado email a {$email}: " . $e->getMessage());
        }
    }
}
