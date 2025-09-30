<?php
require_once __DIR__ . '/../app/core/correoHelper.php';


$enviado = enviarRecordatorioCita(
    'mateoanaya042@gmail.com',
    'su cita esta proxima con las leas de soledad 2000',
    '<h1>si le llego este correo es por que usted es caga</h1>'
);

if ($enviado) {
    echo 'Correo de prueba enviado correctamente';
} else {
    echo 'Error al enviar el correo de prueba.';
}
