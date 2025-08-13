
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plataforma de Gestión Médica y Foro</title>
    <style>
        /* Estilos generales */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f7f9;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h1, h2, h3 {
            color: #2c3e50;
        }
        h1 {
            text-align: center;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-header {
            background-color: #ecf0f1;
            padding: 10px;
            border-left: 5px solid #3498db;
            margin-bottom: 15px;
        }

        /* Estilos para el Sistema de Citas */
        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .card {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }
        .card h3 {
            margin-top: 0;
            color: #3498db;
        }
        .patient-info, .doctor-info, .appointment-info {
            line-height: 1.6;
        }
        .appointment-info {
            border-bottom: 1px dashed #ccc;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .appointment-info:last-child {
            border-bottom: none;
        }
        .medical-history-details {
            background-color: #f0f8ff;
            border-left: 3px solid #3498db;
            padding: 15px;
            border-radius: 5px;
        }

        /* Estilos para el Foro */
        .topic-list {
            list-style: none;
            padding: 0;
        }
        .topic-item {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .topic-item:hover {
            background-color: #f0f0f0;
        }
        .topic-item h4 {
            margin: 0 0 5px 0;
            color: #2c3e50;
        }
        .topic-item p {
            margin: 0;
            color: #7f8c8d;
        }
        .message {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
        }
        .message-header {
            display: flex;
            justify-content: space-between;
            font-size: 0.9em;
            color: #7f8c8d;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        .message-content {
            font-size: 1em;
        }
        .replies {
            margin-left: 30px;
            border-left: 2px solid #bdc3c7;
            padding-left: 15px;
        }
        .reaction-buttons button {
            background: none;
            border: none;
            cursor: pointer;
            color: #3498db;
            font-size: 1.2em;
            margin-left: 10px;
        }
    </style>
</head>
<body>

    <?php
    // --- CÓDIGO PHP DE CONEXIÓN Y DATOS PARA SQL SERVER ---
    
    // CONFIGURACIÓN DE LA BASE DE DATOS PARA SQL SERVER
    try {
        $serverName = "DESKTOP-59R7A1D\SQLEXPRESS01";
        $databaseName = "citas_medicas";
        
        // Opciones de conexión
        $connectionOptions = array(
            "Database" => $databaseName,
            "CharacterSet" => "UTF-8",
            "TrustServerCertificate" => true,
            "Integrated Security" => "SSPI"
        );
        
        $dsn = "sqlsrv:Server={$serverName};Database={$databaseName}";
        
        // Conexión a la base de datos usando PDO
        $conn = new PDO($dsn, null, null, $connectionOptions);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        echo "Conexión exitosa a la base de datos.";
        
    } catch (PDOException $e) {
        die("Error de conexión a la base de datos: " . $e->getMessage());
    }
    


    // --- CONSULTAS DE EJEMPLO QUE REEMPLAZARÍAN LOS DATOS FIJOS ---
    // Consulta para obtener un paciente
    // $stmt = $conn->prepare("SELECT * FROM pacientes WHERE id_paciente = ?");
    // $stmt->execute([1]);
    // $paciente = $stmt->fetch(PDO::FETCH_ASSOC);

    // Consulta para obtener un doctor
    // $stmt = $conn->prepare("SELECT * FROM doctores WHERE id_doctor = ?");
    // $stmt->execute([1]);
    // $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

    // Consulta para obtener todas las citas
    // $citas = $conn->query("SELECT * FROM citas")->fetchAll(PDO::FETCH_ASSOC);

    // Consulta para obtener los historiales de un paciente
    // $historiales = $conn->query("SELECT * FROM historiales_medicos WHERE id_paciente = 1")->fetchAll(PDO::FETCH_ASSOC);

    // Consulta para obtener temas del foro
    // $temas = $conn->query("SELECT tf.titulo, p.nombre_completo as autor, tf.fecha_creacion FROM temas_foro tf JOIN pacientes p ON tf.id_autor = p.id_paciente")->fetchAll(PDO::FETCH_ASSOC);

    // --- DATOS FIJOS PARA DEMOSTRACIÓN (REEMPLAZAN LAS CONSULTAS ANTERIORES) ---
    // Elimina estas líneas y descomenta las consultas de arriba cuando conectes la BD
    $paciente = ['nombre_completo' => 'Juan Pérez', 'email' => 'juan.perez@email.com', 'celular' => '+54 9 11 1234-5678'];
    $doctor = ['nombre' => 'Dra. Ana Gómez', 'especialidad' => 'Cardiología'];
    $citas = [['fecha' => '15/10/2025', 'hora' => '10:30 AM', 'especialidad_solicitada' => 'Cardiología', 'doctor' => 'Dra. Ana Gómez', 'paciente' => 'Juan Pérez']];
    $historiales = [['diagnostico' => 'Hipertensión leve.', 'tratamiento' => 'Control de presión arterial y medicación X. Se recomienda dieta baja en sodio.']];
    $temas = [['titulo' => '¿Cuál es la mejor dieta para la hipertensión?', 'autor' => 'Dr. Ana Gómez', 'fecha_creacion' => '15/10/2025']];

    // Datos del foro anidados para la demo (una consulta real sería más compleja)
    $mensajes = [
        [
            'autor' => 'Dra. Ana Gómez',
            'fecha_publicacion' => '15/10/2025',
            'contenido' => 'Es fundamental seguir una dieta equilibrada y baja en sodio. Consumir frutas, verduras y granos enteros es clave.',
            'reacciones' => ['likes' => 5, 'hearts' => 2],
            'respuestas' => [
                [
                    'autor' => 'Juan Pérez',
                    'fecha_publicacion' => '15/10/2025',
                    'contenido' => 'Gracias por la información, Dra. ¿Hay algún libro de recetas que recomiende?',
                    'reacciones' => ['likes' => 1, 'hearts' => 0],
                    'respuestas' => [
                        [
                            'autor' => 'Dra. Ana Gómez',
                            'fecha_publicacion' => '15/10/2025',
                            'contenido' => 'Claro, te puedo recomendar "Cocina Saludable".',
                            'reacciones' => ['likes' => 3, 'hearts' => 0],
                        ]
                    ]
                ]
            ]
        ]
    ];
    ?>

    <div class="container">
        <h1>Plataforma de Gestión de Citas Médicas</h1>
        
        <div class="section">
            <h2 class="section-header">Gestión de Citas</h2>
            <div class="grid-container">

                <div class="card">
                    <h3>Información del Paciente</h3>
                    <div class="patient-info">
                        <p><strong>Nombre Completo:</strong> <?= htmlspecialchars($paciente['nombre_completo']) ?></p>
                        <p><strong>E-mail:</strong> <?= htmlspecialchars($paciente['email']) ?></p>
                        <p><strong>Celular:</strong> <?= htmlspecialchars($paciente['celular']) ?></p>
                    </div>
                </div>

                <div class="card">
                    <h3>Información del Doctor</h3>
                    <div class="doctor-info">
                        <p><strong>Nombre:</strong> <?= htmlspecialchars($doctor['nombre']) ?></p>
                        <p><strong>Especialidad:</strong> <?= htmlspecialchars($doctor['especialidad']) ?></p>
                    </div>
                </div>

                <div class="card">
                    <h3>Detalles de la Cita</h3>
                    <?php foreach ($citas as $cita): ?>
                        <div class="appointment-info">
                            <p><strong>Fecha:</strong> <?= htmlspecialchars($cita['fecha']) ?></p>
                            <p><strong>Hora:</strong> <?= htmlspecialchars($cita['hora']) ?></p>
                            <p><strong>Especialidad:</strong> <?= htmlspecialchars($cita['especialidad_solicitada']) ?></p>
                            <p><strong>Doctor:</strong> <?= htmlspecialchars($cita['doctor']) ?></p>
                            <p><strong>Paciente:</strong> <?= htmlspecialchars($cita['paciente']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="card">
                    <h3>Historiales Médicos</h3>
                    <?php foreach ($historiales as $historial): ?>
                        <div class="medical-history-details">
                            <p><strong>Diagnóstico:</strong> <?= htmlspecialchars($historial['diagnostico']) ?></p>
                            <p><strong>Tratamiento:</strong> <?= htmlspecialchars($historial['tratamiento']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="section">
            <h2 class="section-header">Foro en Línea</h2>
            
            <div class="card">
                <h3>Temas de Discusión</h3>
                <ul class="topic-list">
                    <?php foreach ($temas as $tema): ?>
                        <li class="topic-item">
                            <h4><?= htmlspecialchars($tema['titulo']) ?></h4>
                            <p>Por <?= htmlspecialchars($tema['autor']) ?> - <?= htmlspecialchars($tema['fecha_creacion']) ?></p>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <div class="card" style="margin-top: 20px;">
                <h3>Mensajes y Respuestas</h3>
                
                <?php
                // Función recursiva para mostrar mensajes y sus respuestas anidadas
                function displayMessages($messages) {
                    foreach ($messages as $message) {
                        ?>
                        <div class="message">
                            <div class="message-header">
                                <span>Autor: <?= htmlspecialchars($message['autor']) ?></span>
                                <span><?= htmlspecialchars($message['fecha_publicacion']) ?></span>
                            </div>
                            <p class="message-content"><?= htmlspecialchars($message['contenido']) ?></p>
                            <div class="reaction-buttons">
                                <button>👍 (<?= $message['reacciones']['likes'] ?>)</button>
                                <button>❤️ (<?= $message['reacciones']['hearts'] ?>)</button>
                            </div>
                        </div>
                        <?php
                        if (!empty($message['respuestas'])) {
                            echo '<div class="replies">';
                            displayMessages($message['respuestas']);
                            echo '</div>';
                        }
                    }
                }
                
                displayMessages($mensajes);
                ?>
                
            </div>
        </div>
    </div>

</body>
</html>