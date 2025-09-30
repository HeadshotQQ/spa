<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPmailer\Exception;

require_once __DIR__ . '/../../vendor/autoload.php';

function enviarRecordatorioCita($destinatario, $asunto, $mensaje) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        // Configuración de tu correo Gmail y contraseña de aplicación
        $mail->Username = 'mateoanaya042@gmail.com'; // Tu correo Gmail
        $mail->Password = 'fcjl whpg ypew qskc'; // Contraseña de aplicación (cámbiala por la tuya real)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Remitente fijo (el mismo que Username)
        $mail->setFrom('mateoanaya042@gmail.com', 'Spa Beauty');
        $mail->addAddress($destinatario);

        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body = $mensaje;

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Puedes descomentar la siguiente línea para ver el error en pantalla si algo falla:
        echo 'Error al enviar correo: ' . $mail->ErrorInfo;
        return false;
    }
}

function programarRecordatorioSimple($email, $fecha, $horario, $nombre, $apellido) {
    // Calcular la fecha del recordatorio (1 día antes)
    $fechaCita = new DateTime($fecha);
    $fechaRecordatorio = clone $fechaCita;
    $fechaRecordatorio->sub(new DateInterval('P1D')); // Restar 1 día
    
    // Crear el recordatorio
    $recordatorio = [
        'email' => $email,
        'fecha_cita' => $fecha,
        'horario' => $horario,
        'nombre' => $nombre,
        'apellido' => $apellido,
        'fecha_envio' => $fechaRecordatorio->format('Y-m-d'),
        'enviado' => false,
        'fecha_programacion' => date('Y-m-d H:i:s')
    ];
    
    // Guardar en archivo JSON
    $archivoRecordatorios = __DIR__ . '/recordatorios_pendientes.json';
    
    // Leer recordatorios existentes
    $recordatorios = [];
    if (file_exists($archivoRecordatorios)) {
        $contenido = file_get_contents($archivoRecordatorios);
        $recordatorios = json_decode($contenido, true) ?: [];
    }
    
    // Agregar nuevo recordatorio
    $recordatorios[] = $recordatorio;
    
    // Guardar actualizado
    file_put_contents($archivoRecordatorios, json_encode($recordatorios, JSON_PRETTY_PRINT));
    
    return true;
}

function verificarRecordatoriosPendientes() {
    $archivoRecordatorios = __DIR__ . '/recordatorios_pendientes.json';
    
    if (!file_exists($archivoRecordatorios)) {
        return;
    }
    
    // Leer recordatorios
    $contenido = file_get_contents($archivoRecordatorios);
    $recordatorios = json_decode($contenido, true) ?: [];
    
    if (empty($recordatorios)) {
        return;
    }
    
    $fechaHoy = date('Y-m-d');
    $recordatoriosActualizados = [];
    
    foreach ($recordatorios as $recordatorio) {
        // Si ya fue enviado, mantenerlo pero no procesar
        if ($recordatorio['enviado']) {
            $recordatoriosActualizados[] = $recordatorio;
            continue;
        }
        
        // Si es el día de envío o ya pasó
        if ($recordatorio['fecha_envio'] <= $fechaHoy) {
            // Crear mensaje personalizado
            $mensaje = "
            <h2>🌸 Recordatorio de Cita - Spa Beauty</h2>
            <p>Hola <strong>{$recordatorio['nombre']} {$recordatorio['apellido']}</strong>,</p>
            <p>Te recordamos que tienes una cita programada para:</p>
            <div style='background-color: #f0f8ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>
                <p><strong>📅 Fecha:</strong> {$recordatorio['fecha_cita']}</p>
                <p><strong>⏰ Horario:</strong> {$recordatorio['horario']}</p>
            </div>
            <p>Te esperamos para brindarte la mejor experiencia de relajación.</p>
            <p>Si necesitas reagendar, contáctanos con anticipación.</p>
            <br>
            <p>Saludos cordiales,<br><strong>Equipo Spa Beauty</strong> 💆‍♀️</p>
            ";
            
            // Enviar recordatorio
            $enviado = enviarRecordatorioCita(
                $recordatorio['email'], 
                '🌸 Recordatorio: Tu cita es mañana - Spa Beauty', 
                $mensaje
            );
            
            // Marcar como enviado
            $recordatorio['enviado'] = true;
            $recordatorio['fecha_real_envio'] = date('Y-m-d H:i:s');
        }
        
        $recordatoriosActualizados[] = $recordatorio;
    }
    
    // Guardar recordatorios actualizados
    file_put_contents($archivoRecordatorios, json_encode($recordatoriosActualizados, JSON_PRETTY_PRINT));
}