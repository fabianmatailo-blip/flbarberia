<?php
session_start();
include 'conexion.php';

$clave_admin_correcta = "2009.";
$error_clave = "";

// Cerrar sesión del panel admin (Bloquear Panel)
if (isset($_GET['salir_admin'])) {
    unset($_SESSION['admin_autorizado']);
    header("Location: admin.php");
    exit();
}

// Verificar contraseña ingresada
if ($_SERVER["REQUEST_METHOD"] == "POST" and isset($_POST['clave_admin'])) {
    if ($_POST['clave_admin'] === $clave_admin_correcta) {
        $_SESSION['admin_autorizado'] = true;
    } else {
        $error_clave = "Clave de seguridad incorrecta. Acceso denegado.";
    }
}

// Si NO está autorizado, mostrar la pantalla de contraseña
if (!isset($_SESSION['admin_autorizado']) or $_SESSION['admin_autorizado'] !== true):
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Administrador | FLbarberia</title>
    <link rel="stylesheet" href="estilos.css?v=25">
    <style>
        .admin-login-bg {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background: radial-gradient(circle at center, rgba(25, 22, 14, 0.85), rgba(10, 10, 10, 0.97)), 
                        url('https://images.unsplash.com/photo-1585747860715-2ba37e788b70?auto=format&fit=crop&w=1350&q=80') center/cover fixed;
        }
        .tarjeta-boveda {
            background: rgba(24, 24, 24, 0.94);
            backdrop-filter: blur(10px);
            border: 1px solid var(--color-principal);
            border-radius: 16px;
            padding: 38px 34px;
            width: 100%;
            max-width: 440px;
            text-align: center;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.85);
            animation: subirSuave 0.6s ease-out;
        }
        .tarjeta-boveda.error-shake {
            animation: vibrarError 0.4s ease;
            border-color: #e74c3c !important;
        }
        @keyframes vibrarError {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-8px); }
            50% { transform: translateX(8px); }
            75% { transform: translateX(-6px); }
        }
        .badge-seguridad {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background-color: rgba(255, 255, 255, 0.06);
            border: 1px solid var(--color-principal);
            color: var(--color-principal);
            font-size: 11px;
            font-weight: bold;
            padding: 5px 14px;
            border-radius: 20px;
            letter-spacing: 1.5px;
            margin-bottom: 18px;
        }
        .escudo-admin {
            width: 68px;
            height: 68px;
            background: #181818;
            border: 2px solid var(--color-principal);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            margin: 0 auto 16px auto;
        }
        .tarjeta-boveda h2 { color: var(--color-principal); font-size: 27px; margin-bottom: 6px; }
        .sub-boveda { color: #aaa; font-size: 13px; line-height: 1.5; margin-bottom: 24px; }
        .grupo-input-clave { position: relative; margin-bottom: 16px; }
        .grupo-input-clave input {
            width: 100%;
            padding: 14px 45px 14px 16px;
            background-color: #151515;
            border: 1px solid #444;
            border-radius: 8px;
            color: #fff;
            font-size: 16px;
            letter-spacing: 2px;
        }
        .grupo-input-clave input:focus { outline: none; border-color: var(--color-principal); }
        .btn-ver-clave {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #aaa;
            font-size: 18px;
            cursor: pointer;
        }
        .btn-desbloquear-pro {
            width: 100%;
            padding: 14px;
            background-color: var(--color-principal);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .btn-desbloquear-pro:hover { transform: translateY(-2px); }
        .info-sistema-admin {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid #2e2e2e;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #777;
        }
        .info-sistema-admin span strong { color: #2ecc71; }
        .link-volver-boveda {
            display: inline-block;
            margin-top: 18px;
            color: var(--color-principal);
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }
    </style>
</head>
<body class="admin-login-bg">
    <div class="tarjeta-boveda <?php if($error_clave != '') echo 'error-shake'; ?>">
        <div class="badge-seguridad"><span>🛡️</span> ZONA DE CONTROL INTERNO</div>
        <div class="escudo-admin">🔐</div>
        <div class="logo" style="margin-bottom: 6px; font-size: 20px;">ADMIN <span>FLbarberia</span></div>
        <h2>Acceso Restringido</h2>
        <p class="sub-boveda">Esta área es exclusiva para la gerencia de <strong>FLbarberia</strong>. Ingresa tu credencial maestra para gestionar citas y reseñas.</p>

        <?php if($error_clave != ""): ?>
            <div class="alerta-error" style="margin-bottom: 16px;">⚠️ <?php echo $error_clave; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="grupo-input-clave">
                <input type="password" name="clave_admin" id="campo-clave-admin" placeholder="Ingresa la clave maestra..." required autofocus>
                <button type="button" class="btn-ver-clave" onclick="alternarClaveAdmin()" title="Mostrar / Ocultar clave">👁️</button>
            </div>
            <button type="submit" class="btn-desbloquear-pro">🔓 Desbloquear Panel de Control</button>
        </form>

        <a href="inicio.php" class="link-volver-boveda">← Volver a la página principal</a>

        <div class="info-sistema-admin">
            <span>Estado: <strong>● En línea</strong></span>
            <span id="reloj-admin-login">--:--:--</span>
        </div>
    </div>

    <script>
        function alternarClaveAdmin() {
            const input = document.getElementById('campo-clave-admin');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
        function actualizarRelojSeguridad() {
            const ahora = new Date();
            document.getElementById('reloj-admin-login').textContent = ahora.toLocaleTimeString();
        }
        setInterval(actualizarRelojSeguridad, 1000);
        actualizarRelojSeguridad();
    </script>
</body>
</html>
<?php
exit();
endif;

// =========================================================================
// PANEL ADMINISTRADOR DESBLOQUEADO (TRAS INGRESAR 2009.)
// =========================================================================
if (isset($_GET['accion']) and isset($_GET['id'])) {
    $cita_id = intval($_GET['id']);
    $nuevo_estado = $_GET['accion'] == 'completar' ? 'Completada' : 'Cancelada';
    $conn->query("UPDATE citas SET estado = '$nuevo_estado' WHERE id = $cita_id");
    header("Location: admin.php");
    exit();
}

if (isset($_GET['borrar_resena'])) {
    $id_resena = intval($_GET['borrar_resena']);
    $conn->query("DELETE FROM resenas WHERE id = $id_resena");
    header("Location: admin.php");
    exit();
}

$mejor_barbero = $conn->query("SELECT * FROM barberos ORDER BY cortes_mes DESC LIMIT 1")->fetch_assoc();
$total_citas = $conn->query("SELECT COUNT(*) AS total FROM citas")->fetch_assoc()['total'];
$citas_activas = $conn->query("SELECT COUNT(*) AS total FROM citas WHERE estado = 'Activa'")->fetch_assoc()['total'];
$total_resenas = $conn->query("SELECT COUNT(*) AS total FROM resenas")->fetch_assoc()['total'];

$citas = $conn->query("SELECT c.id, u.nombre AS cliente, b.nombre AS barbero, c.servicio, c.fecha, c.hora, c.estado 
                       FROM citas c 
                       JOIN usuarios u ON c.usuario_id = u.id 
                       JOIN barberos b ON c.barbero_id = b.id 
                       ORDER BY c.fecha DESC, c.hora ASC");

$resenas = $conn->query("SELECT * FROM resenas ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrador | FLbarberia</title>
    <link rel="stylesheet" href="estilos.css?v=25">
</head>
<body>
    <header>
        <div class="logo">ADMIN <span>FLbarberia</span></div>
        <nav>
            <a href="#resumen">Resumen</a>
            <a href="#citas">Citas</a>
            <a href="#resenas-admin">Reseñas</a>
            <a href="inicio.php" class="btn-nav">Ver Web Cliente</a>
            <a href="admin.php?salir_admin=1" class="btn-salir">Bloquear Panel</a>
        </nav>
    </header>

    <section id="resumen" class="seccion-destacada">
        <span class="etiqueta-dorada">PANEL DE GERENCIA</span>
        <h2>Resumen del Negocio</h2>

        <div class="barra-stats" style="margin: 25px auto 40px auto; border-radius: 12px; max-width: 1050px;">
            <div class="stat-box">
                <span class="stat-numero"><?php echo $total_citas; ?></span>
                <span class="stat-texto">Citas Totales</span>
            </div>
            <div class="stat-box">
                <span class="stat-numero" style="color: #2ecc71;"><?php echo $citas_activas; ?></span>
                <span class="stat-texto">Citas Pendientes</span>
            </div>
            <div class="stat-box">
                <span class="stat-numero"><?php echo $total_resenas; ?></span>
                <span class="stat-texto">Reseñas Publicadas</span>
            </div>
        </div>

        <div class="card-ganador">
            <span class="medalla">🏆 MEJOR BARBERO DEL MES</span>
            <h3><?php echo htmlspecialchars($mejor_barbero['nombre']); ?></h3>
            <p>Especialidad: <strong><?php echo htmlspecialchars($mejor_barbero['especialidad']); ?></strong></p>
            <p class="estadistica"><?php echo $mejor_barbero['cortes_mes']; ?> cortes realizados este mes</p>
        </div>
    </section>

    <section id="citas" class="servicios">
        <h2>Control de Citas Agendadas</h2>
        <div class="tabla-contenedor">
            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Barbero</th>
                        <th>Servicio</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($fila = $citas->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($fila['cliente']); ?></td>
                        <td><?php echo htmlspecialchars($fila['barbero']); ?></td>
                        <td><?php echo htmlspecialchars($fila['servicio']); ?></td>
                        <td><?php echo $fila['fecha']; ?></td>
                        <td><?php echo date("h:i A", strtotime($fila['hora'])); ?></td>
                        <td>
                            <span class="badge <?php echo strtolower($fila['estado']); ?>">
                                <?php echo $fila['estado']; ?>
                            </span>
                        </td>
                        <td>
                            <?php if($fila['estado'] == 'Activa'): ?>
                                <a href="admin.php?accion=completar&id=<?php echo $fila['id']; ?>" class="btn-mini-verde">Completar</a>
                                <a href="admin.php?accion=cancelar&id=<?php echo $fila['id']; ?>" class="btn-mini-rojo">Cancelar</a>
                            <?php else: ?>
                                <span>Sin acciones</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section id="resenas-admin" class="servicios">
        <h2>Moderación de Reseñas de Clientes</h2>
        <div class="tabla-contenedor">
            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Calificación</th>
                        <th>Comentario</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($res = $resenas->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($res['nombre_cliente']); ?></strong></td>
                        <td style="color: var(--color-principal);"><?php echo str_repeat("★", $res['estrellas']); ?></td>
                        <td><?php echo htmlspecialchars($res['comentario']); ?></td>
                        <td>
                            <a href="admin.php?borrar_resena=<?php echo $res['id']; ?>" class="btn-mini-rojo" onclick="return confirm('¿Eliminar este comentario?')">Eliminar</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </section>
</body>
</html>