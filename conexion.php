<?php
// Incluimos el código de conexión a la base de datos
// Lo ideal es tener este bloque en un archivo aparte para reutilizarlo
$host ='DESKTOP-59R7A1D\Usuario';
$bd = 'citas_medicas';
try {
  $conexion = new PDO("sqlsrv:Server=$host;Database=$bd;",null,null);
  $conexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
  echo "Conexion exitosa";
}
catch(PDOException $ex){
    echo "error de conexion: " . $ex->getMessage();
}

// 1. Recibir los datos del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_paciente = $_POST['nombre_paciente'];
    $email_paciente = $_POST['email_paciente'];
    $celular_paciente = $_POST['celular_paciente'];
    $especialidad_solicitada = $_POST['especialidad'];
    $fecha_cita = $_POST['fecha'];
    $hora_cita = $_POST['hora'];

    try {
        // 2. Lógica para manejar el paciente
        // Verificamos si el paciente ya existe por su email
        $stmt = $conn->prepare("SELECT paciente_id FROM Pacientes WHERE email = :email");
        $stmt->bindParam(':email', $email_paciente);
        $stmt->execute();
        $paciente = $stmt->fetch(PDO::FETCH_ASSOC);

        $paciente_id = null;

        if ($paciente) {
            // El paciente ya existe, usamos su ID
            $paciente_id = $paciente['paciente_id'];
        } else {
            // El paciente no existe, lo insertamos
            $stmt = $conn->prepare("INSERT INTO Pacientes (nombre_completo, email, celular) VALUES (:nombre, :email, :celular)");
            $stmt->bindParam(':nombre', $nombre_paciente);
            $stmt->bindParam(':email', $email_paciente);
            $stmt->bindParam(':celular', $celular_paciente);
            $stmt->execute();
            
            // Obtenemos el ID del nuevo paciente
            $paciente_id = $conn->lastInsertId();
        }
        
        // 3. Lógica para buscar un doctor disponible
        // Por ahora, buscaremos un doctor que tenga la especialidad solicitada
        $stmt = $conn->prepare("SELECT TOP 1 doctor_id FROM Doctores WHERE especialidad = :especialidad");
        $stmt->bindParam(':especialidad', $especialidad_solicitada);
        $stmt->execute();
        $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($doctor) {
            $doctor_id = $doctor['doctor_id'];

            // 4. Insertar la cita
            $stmt = $conn->prepare("INSERT INTO Citas (paciente_id, doctor_id, fecha, hora, especialidad_solicitada) VALUES (:paciente_id, :doctor_id, :fecha, :hora, :especialidad)");
            $stmt->bindParam(':paciente_id', $paciente_id);
            $stmt->bindParam(':doctor_id', $doctor_id);
            $stmt->bindParam(':fecha', $fecha_cita);
            $stmt->bindParam(':hora', $hora_cita);
            $stmt->bindParam(':especialidad', $especialidad_solicitada);
            $stmt->execute();

            echo "<h1>Cita reservada con éxito.</h1>";
            echo "<p>Gracias por usar nuestro sistema.</p>";
            echo "<p><a href='index.php'>Volver al inicio</a></p>";

        } else {
            echo "<h1>Error: No se encontró un doctor para la especialidad solicitada.</h1>";
            echo "<p>Por favor, intente con otra especialidad.</p>";
            echo "<p><a href='index.php'>Volver al formulario</a></p>";
        }

    } catch (PDOException $e) {
        die("Error al procesar la cita: " . $e->getMessage());
    }

} else {
    // Si se intenta acceder a este archivo directamente
    echo "<h1>Acceso no autorizado.</h1>";
    echo "<p>Por favor, use el <a href='index.php'>formulario de citas</a> para reservar una cita.</p>";
}
?>