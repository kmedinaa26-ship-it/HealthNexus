<!DOCTYPE html>
<html>
<head>
    <title>Recuperación de Contraseña</title>
</head>
<body>
    <h2>HealthNexus - Recuperación de Contraseña</h2>
    <p>Hola,</p>
    <p>Recibimos una solicitud para restablecer tu contraseña.</p>
    <p>Haz clic en el siguiente enlace para crear una nueva contraseña:</p>
    <p>
        <a href="{{ url('/reset-password/' . $token . '?email=' . urlencode($email)) }}">
            Restablecer mi contraseña
        </a>
    </p>
    <p>Este enlace expirará en 1 hora.</p>
    <p>Si no solicitaste este cambio, ignora este correo.</p>
    <br>
    <p>Saludos,<br>Equipo HealthNexus</p>
</body>
</html>