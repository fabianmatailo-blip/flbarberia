<?php
session_start();
if (!isset($_SESSION['usuario']) or !isset($_SESSION['id'])) {
    header("Location: logout.php");
    exit();
}
include 'conexion.php';

$usuario_id = $_SESSION['id'];
$nombre_usuario = $_SESSION['usuario'];
$mensaje_cita = isset($_GET['cita_ok']) ? "¡Cita agendada con éxito!" : "";
$mensaje_resena = isset($_GET['resena_ok']) ? "¡Gracias por compartir tu opinión!" : "";

// Procesar nueva cita
if ($_SERVER["REQUEST_METHOD"] == "POST" and isset($_POST['agendar_cita'])) {
    $barbero_id = $_POST['barbero_id'];
    $servicio = $_POST['servicio'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    $sql_cita = "INSERT INTO citas (usuario_id, barbero_id, servicio, fecha, hora) 
                 VALUES ('$usuario_id', '$barbero_id', '$servicio', '$fecha', '$hora')";
    if ($conn->query($sql_cita) === TRUE) {
        header("Location: inicio.php?cita_ok=1");
        exit();
    }
}

// Procesar nueva reseña
if ($_SERVER["REQUEST_METHOD"] == "POST" and isset($_POST['publicar_resena'])) {
    $estrellas = intval($_POST['estrellas']);
    if ($estrellas < 1 or $estrellas > 5) {
        $estrellas = 5;
    }
    $texto_limpio = trim($_POST['comentario'], " \t\n\r\0\x0B\"'");
    $comentario = $conn->real_escape_string($texto_limpio);
    $nombre_seguro = $conn->real_escape_string($nombre_usuario);

    if ($comentario != "") {
        $sql_resena = "INSERT INTO resenas (nombre_cliente, estrellas, comentario) 
                       VALUES ('$nombre_seguro', '$estrellas', '$comentario')";
        if ($conn->query($sql_resena) === TRUE) {
            header("Location: inicio.php?resena_ok=1#zona-resenas");
            exit();
        }
    }
}

$barberos_select = $conn->query("SELECT * FROM barberos");
$barberos_equipo = $conn->query("SELECT * FROM barberos");
$lista_resenas = $conn->query("SELECT * FROM resenas ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLbarberia | Estilo & Corte</title>
    <link rel="stylesheet" href="estilos.css?v=25">
</head>
<body>
    <header>
        <div class="logo">FL<span>barberia</span></div>
        <nav>
            <a href="#" id="nav-inicio" class="link-activo" onclick="mostrarSeccion('inicio', this); return false;">Inicio</a>
            <a href="#" id="nav-servicios" onclick="mostrarSeccion('servicios', this); return false;">Servicios</a>
            <a href="#" id="nav-agendar" onclick="mostrarSeccion('agendar', this); return false;">Agendar Cita</a>
            <a href="#" id="nav-productos" onclick="mostrarSeccion('productos', this); return false;">Productos</a>
            <a href="#" id="nav-galeria" onclick="mostrarSeccion('galeria', this); return false;">Galería</a>
            <a href="#" id="nav-promos" onclick="mostrarSeccion('promos', this); return false;">Promociones</a>
            <a href="#" id="nav-contacto" onclick="mostrarSeccion('contacto', this); return false;">Ubicación</a>
            
            <!-- Botón de acceso al panel administrador -->
            <a href="admin.php" class="btn-admin-interrogacion" title="Administración">?</a>

            <span class="user-greeting">Hola, <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
            <a href="logout.php" class="btn-salir">Cerrar Sesión</a>
        </nav>
    </header>

    <!-- VISTA 1: INICIO DINÁMICO -->
    <section id="inicio" class="vista-seccion activa">
        <div class="cinta-noticias">
            <div class="cinta-contenido">
                💈 BIENVENIDO A FLBARBERIA • RESERVA TU CITA ONLINE SIN HACER FILA • MARTES Y MIÉRCOLES 2X1 EN DÚO DE AMIGOS • BEBIDA DE CORTESÍA EN CADA SERVICIO • DESCUENTO ESPECIAL A UNIVERSITARIOS 💈
            </div>
        </div>

        <div class="hero-dinamico">
            <div class="animar-entrada">
                <div class="estado-vivo">
                    <span class="punto-verde" id="indicador-color"></span>
                    <span id="texto-estado-local">Verificando horario...</span>
                </div>
                <div class="subtitulo-top">TRADICIÓN • ESTILO • PRECISIÓN</div>
                <h1>Tu estilo, <span>nuestra pasión</span></h1>
                <p class="frase-rotativa" id="frase-dinamica">Cortes clásicos, fades modernos y arreglo de barba profesional.</p>
                <div class="botones-hero">
                    <a href="#" class="btn-principal" onclick="mostrarSeccion('agendar', document.getElementById('nav-agendar')); return false;">Reservar Cita Ahora</a>
                    <a href="#" class="btn-secundario-hero" onclick="mostrarSeccion('servicios', document.getElementById('nav-servicios')); return false;">Explorar Servicios</a>
                    <a href="#" class="btn-secundario-hero" onclick="mostrarSeccion('promos', document.getElementById('nav-promos')); return false;">Ver Promociones</a>
                </div>
            </div>
        </div>

        <div class="barra-stats revelar">
            <div class="stat-box">
                <span class="stat-numero contador" data-objetivo="8" data-prefijo="+">0</span>
                <span class="stat-texto">Años de Experiencia</span>
            </div>
            <div class="stat-box">
                <span class="stat-numero contador" data-objetivo="2500" data-prefijo="+">0</span>
                <span class="stat-texto">Clientes Satisfechos</span>
            </div>
            <div class="stat-box">
                <span class="stat-numero contador" data-objetivo="100" data-sufijo="%">0</span>
                <span class="stat-texto">Higiene Garantizada</span>
            </div>
            <div class="stat-box">
                <span class="stat-numero">4.9 ★</span>
                <span class="stat-texto">Calificación Promedio</span>
            </div>
        </div>

        <div class="bloque-historia revelar">
            <div class="historia-texto">
                <span class="etiqueta-dorada">NUESTRA ESENCIA</span>
                <h2>Más que un corte, una experiencia VIP</h2>
                <p>En <strong>FLbarberia</strong> fusionamos el arte clásico de la barbería tradicional con las últimas tendencias en degradados urbanos, visagismo y cuidado facial masculino.</p>
                <p>Nos enfocamos en cada detalle: diagnóstico previo de tu tipo de cabello, herramientas esterilizadas frente a ti, toallas calientes con aceites esenciales y un ambiente relajado con música y bebida incluida.</p>
                <div class="pilares">
                    <div class="pilar-tag">✂️ Barberos Especialistas</div>
                    <div class="pilar-tag">☕ Café o Bebida Gratis</div>
                    <div class="pilar-tag">🧴 Productos Importados</div>
                    <div class="pilar-tag">📶 Wi-Fi y Zona Lounge</div>
                </div>
            </div>
            <div class="historia-img">
                <img src="https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=800&q=80" alt="Interior FLbarberia">
            </div>
        </div>

        <div class="pasos-seccion revelar">
            <h2>¿Cómo funciona tu visita?</h2>
            <p class="subtitulo-sec">Olvídate de esperar horas en el local, agenda en menos de 1 minuto</p>
            <div class="grid-extra">
                <div class="card">
                    <div class="paso-num">1</div>
                    <h3>Elige tu Servicio</h3>
                    <p>Selecciona entre corte fade, barba con toalla caliente, limpieza facial o combos completos.</p>
                </div>
                <div class="card">
                    <div class="paso-num">2</div>
                    <h3>Escoge Barbero y Hora</h3>
                    <p>Selecciona a tu barbero favorito, el día y la hora exacta que mejor se adapte a tu rutina.</p>
                </div>
                <div class="card">
                    <div class="paso-num">3</div>
                    <h3>Disfruta la Experiencia</h3>
                    <p>Llega a tu hora reservada, relájate con una bebida de cortesía y sal con tu mejor imagen.</p>
                </div>
            </div>
        </div>

        <div class="seccion-inicio-extra revelar">
            <h2>Nuestros Maestros Barberos</h2>
            <p class="subtitulo-sec">Profesionales apasionados listos para asesorarte</p>
            <div class="grid-extra">
                <?php while($eq = $barberos_equipo->fetch_assoc()): ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($eq['nombre']); ?></h3>
                    <p>Especialidad: <strong><?php echo htmlspecialchars($eq['especialidad']); ?></strong></p>
                    <p style="font-size: 13px; color: #888;">+<?php echo $eq['cortes_mes']; ?> cortes realizados este mes</p>
                    <a href="#" class="btn-principal" style="padding: 8px 18px; font-size: 13px;" onclick="mostrarSeccion('agendar', document.getElementById('nav-agendar')); return false;">Agendar con él</a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="pasos-seccion revelar">
            <h2>Preguntas Frecuentes</h2>
            <p class="subtitulo-sec">Resolvemos tus dudas antes de tu cita</p>
            <div class="faq-contenedor">
                <div class="faq-item">
                    <button class="faq-pregunta" onclick="toggleFaq(this)">
                        <span>¿Qué métodos de pago aceptan en el local?</span>
                        <span>+</span>
                    </button>
                    <div class="faq-respuesta">
                        Aceptamos efectivo, transferencias bancarias directas y todas las tarjetas de débito o crédito sin recargo adicional.
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-pregunta" onclick="toggleFaq(this)">
                        <span>¿Atienden cortes para niños?</span>
                        <span>+</span>
                    </button>
                    <div class="faq-respuesta">
                        ¡Por supuesto! Contamos con barberos con mucha paciencia y experiencia en cortes infantiles y juveniles.
                    </div>
                </div>
                <div class="faq-item">
                    <button class="faq-pregunta" onclick="toggleFaq(this)">
                        <span>¿Con cuánto tiempo de anticipación debo llegar a mi cita?</span>
                        <span>+</span>
                    </button>
                    <div class="faq-respuesta">
                        Te recomendamos llegar 5 minutos antes de tu hora agendada para recibirte con una bebida y preparar tu estación.
                    </div>
                </div>
            </div>
        </div>

        <div id="zona-resenas" class="servicios revelar">
            <h2>Lo que dicen nuestros clientes</h2>
            <p class="subtitulo-sec">Experiencias reales de quienes confían en nuestras manos</p>
            
            <div class="grid-extra">
                <?php while($r = $lista_resenas->fetch_assoc()): ?>
                <div class="card">
                    <div class="estrellas">
                        <?php echo str_repeat("★", $r['estrellas']) . str_repeat("☆", 5 - $r['estrellas']); ?>
                    </div>
                    <p>"<?php echo htmlspecialchars($r['comentario']); ?>"</p>
                    <span style="font-size: 15px;">— <?php echo htmlspecialchars($r['nombre_cliente']); ?></span>
                </div>
                <?php endwhile; ?>
            </div>

            <div class="caja-nueva-resena">
                <h3>Deja tu calificación</h3>
                <p style="font-size: 13px; color: #aaa;">Publicando como <strong style="color: #fff;"><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong></p>
                
                <?php if($mensaje_resena != "") echo "<p class='alerta' style='margin-top: 10px;'>$mensaje_resena</p>"; ?>

                <form method="POST" action="#zona-resenas">
                    <div class="selector-estrellas">
                        <input type="radio" id="star5" name="estrellas" value="5" checked><label for="star5" title="5 estrellas">★</label>
                        <input type="radio" id="star4" name="estrellas" value="4"><label for="star4" title="4 estrellas">★</label>
                        <input type="radio" id="star3" name="estrellas" value="3"><label for="star3" title="3 estrellas">★</label>
                        <input type="radio" id="star2" name="estrellas" value="2"><label for="star2" title="2 estrellas">★</label>
                        <input type="radio" id="star1" name="estrellas" value="1"><label for="star1" title="1 estrella">★</label>
                    </div>

                    <textarea name="comentario" placeholder="Cuéntanos cómo fue tu experiencia en FLbarberia..." required></textarea>
                    <button type="submit" name="publicar_resena">Publicar Opinión</button>
                </form>
            </div>
        </div>

        <footer>
            <p><strong>FLbarberia</strong> • Estilo, tradición y precisión masculina</p>
            <p style="margin-top: 8px; font-size: 12px;">Av. Principal #450, Local 12 • Lunes a Sábado 9:00 AM - 8:00 PM</p>
        </footer>
    </section>

    <!-- VISTA 2: SERVICIOS -->
    <section id="servicios" class="servicios vista-seccion">
        <span class="etiqueta-dorada">CATÁLOGO PROFESIONAL</span>
        <h2>Nuestros Servicios</h2>
        <p class="subtitulo-sec">Selecciona una categoría o haz clic en "Reservar" para agendar tu turno al instante</p>

        <div class="filtros-servicios">
            <button class="btn-filtro activo" onclick="filtrarServicios('todos', this)">Todos (6)</button>
            <button class="btn-filtro" onclick="filtrarServicios('cabello', this)">Cortes & Barba</button>
            <button class="btn-filtro" onclick="filtrarServicios('facial', this)">Cuidado Facial</button>
            <button class="btn-filtro" onclick="filtrarServicios('estilo', this)">Color & Estilo</button>
        </div>

        <div class="grid-extra" id="contenedor-servicios">
            <div class="card card-servicio" data-categoria="cabello">
                <div class="img-servicio-box">
                    <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=600&q=80" alt="Corte Clásico / Fade">
                    <span class="badge-flotante">🔥 MÁS PEDIDO</span>
                </div>
                <div class="contenido-servicio">
                    <h3>Corte Clásico / Fade</h3>
                    <p>Degradado con navaja o máquina, lavado refrescante y peinado adaptado a tu rostro.</p>
                    <div class="meta-servicio">
                        <span>⏱️ 45 min</span>
                        <span class="precio-tag">$10.00</span>
                    </div>
                    <button class="btn-reservar-card" onclick="seleccionarYAgendar('Corte Clásico / Fade ($10)')">Reservar este servicio</button>
                </div>
            </div>

            <div class="card card-servicio" data-categoria="cabello">
                <div class="img-servicio-box">
                    <img src="https://images.unsplash.com/photo-1599351431202-1e0f0137899a?auto=format&fit=crop&w=600&q=80" alt="Perfilado de Barba">
                    <span class="badge-flotante badge-oscuro">TRADICIONAL</span>
                </div>
                <div class="contenido-servicio">
                    <h3>Perfilado de Barba</h3>
                    <p>Ritual con toalla caliente, vaporizador, navaja tradicional y aceites esenciales.</p>
                    <div class="meta-servicio">
                        <span>⏱️ 30 min</span>
                        <span class="precio-tag">$7.00</span>
                    </div>
                    <button class="btn-reservar-card" onclick="seleccionarYAgendar('Perfilado de Barba ($7)')">Reservar este servicio</button>
                </div>
            </div>

            <div class="card card-servicio" data-categoria="cabello" style="border-color: var(--color-principal);">
                <div class="img-servicio-box">
                    <img src="https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=600&q=80" alt="Combo Elite Completo">
                    <span class="badge-flotante">⭐ RECOMENDADO</span>
                </div>
                <div class="contenido-servicio">
                    <h3>Combo Elite Completo</h3>
                    <p>Corte de cabello + arreglo de barba con toalla caliente + mascarilla negra purificante.</p>
                    <div class="meta-servicio">
                        <span>⏱️ 1h 15m</span>
                        <span class="precio-tag">$15.00</span>
                    </div>
                    <button class="btn-reservar-card" onclick="seleccionarYAgendar('Combo Elite Completo ($15)')">Reservar este servicio</button>
                </div>
            </div>

            <div class="card card-servicio" data-categoria="facial">
                <div class="img-servicio-box">
                    <img src="https://images.unsplash.com/photo-1622286342621-4bd786c2447c?auto=format&fit=crop&w=600&q=80" alt="Diseño de Cejas">
                    <span class="badge-flotante badge-oscuro">DETALLE</span>
                </div>
                <div class="contenido-servicio">
                    <h3>Diseño de Cejas</h3>
                    <p>Perfilado limpio, simétrico y natural realizado con navaja de precisión o cera.</p>
                    <div class="meta-servicio">
                        <span>⏱️ 15 min</span>
                        <span class="precio-tag">$4.00</span>
                    </div>
                    <button class="btn-reservar-card" onclick="seleccionarYAgendar('Diseño de Cejas ($4)')">Reservar este servicio</button>
                </div>
            </div>

            <div class="card card-servicio" data-categoria="facial">
                <div class="img-servicio-box">
                    <img src="https://images.unsplash.com/photo-1512690459411-b9245aed614b?auto=format&fit=crop&w=600&q=80" alt="Limpieza Facial VIP">
                    <span class="badge-flotante badge-oscuro">RELAX VIP</span>
                </div>
                <div class="contenido-servicio">
                    <h3>Limpieza Facial VIP</h3>
                    <p>Exfoliación profunda, vapor de ozono, extracción de impurezas y mascarilla hidratante.</p>
                    <div class="meta-servicio">
                        <span>⏱️ 40 min</span>
                        <span class="precio-tag">$12.00</span>
                    </div>
                    <button class="btn-reservar-card" onclick="seleccionarYAgendar('Limpieza Facial VIP ($12)')">Reservar este servicio</button>
                </div>
            </div>

            <div class="card card-servicio" data-categoria="estilo">
                <div class="img-servicio-box">
                    <img src="https://images.unsplash.com/photo-1605497788044-5a32c7078486?auto=format&fit=crop&w=600&q=80" alt="Tinte / Platinado">
                    <span class="badge-flotante badge-oscuro">CAMBIO DE LOOK</span>
                </div>
                <div class="contenido-servicio">
                    <h3>Tinte / Platinado</h3>
                    <p>Coloración profesional, reflejos o platinado completo con tratamiento protector capilar.</p>
                    <div class="meta-servicio">
                        <span>⏱️ 1h 30m</span>
                        <span class="precio-tag">$25.00</span>
                    </div>
                    <button class="btn-reservar-card" onclick="seleccionarYAgendar('Tinte / Platinado ($25)')">Reservar este servicio</button>
                </div>
            </div>
        </div>
    </section>

    <!-- VISTA 3: AGENDAR CITA -->
    <section id="agendar" class="seccion-destacada vista-seccion <?php if($mensaje_cita != '') echo 'activa'; ?>">
        <span class="etiqueta-dorada">RESERVA ONLINE SIN FILAS</span>
        <h2>Agendar una Cita</h2>
        <p class="subtitulo-sec">Completa los datos de tu turno y visualiza tu ticket de reserva en tiempo real</p>

        <div class="contenedor-reserva-grid">
            <div class="form-container caja-reserva-form">
                <?php if($mensaje_cita != "") echo "<p class='alerta'>$mensaje_cita</p>"; ?>
                
                <form method="POST" action="">
                    <label class="label-reserva">1. ¿Qué servicio deseas?</label>
                    <select name="servicio" id="select-servicio-cita" onchange="actualizarTicket()" required>
                        <option value="" data-precio="$0.00" data-duracion="--">Selecciona un servicio...</option>
                        <option value="Corte Clásico / Fade ($10)" data-precio="$10.00" data-duracion="45 min">Corte Clásico / Fade ($10.00)</option>
                        <option value="Perfilado de Barba ($7)" data-precio="$7.00" data-duracion="30 min">Perfilado de Barba ($7.00)</option>
                        <option value="Combo Elite Completo ($15)" data-precio="$15.00" data-duracion="1h 15m">Combo Elite Completo ($15.00)</option>
                        <option value="Diseño de Cejas ($4)" data-precio="$4.00" data-duracion="15 min">Diseño de Cejas ($4.00)</option>
                        <option value="Limpieza Facial VIP ($12)" data-precio="$12.00" data-duracion="40 min">Limpieza Facial VIP ($12.00)</option>
                        <option value="Tinte / Platinado ($25)" data-precio="$25.00" data-duracion="1h 30m">Tinte / Platinado ($25.00)</option>
                    </select>

                    <label class="label-reserva">2. Elige tu barbero especialista</label>
                    <select name="barbero_id" id="select-barbero-cita" onchange="actualizarTicket()" required>
                        <option value="">Elige tu barbero...</option>
                        <?php while($b = $barberos_select->fetch_assoc()): ?>
                            <option value="<?php echo $b['id']; ?>">
                                <?php echo htmlspecialchars($b['nombre']); ?> (<?php echo htmlspecialchars($b['especialidad']); ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>

                    <label class="label-reserva">3. Selecciona la fecha</label>
                    <input type="date" name="fecha" id="input-fecha-cita" onchange="actualizarTicket()" required min="<?php echo date('Y-m-d'); ?>">

                    <label class="label-reserva">4. Horarios disponibles (Haz clic en uno)</label>
                    <div class="grid-horas">
                        <button type="button" class="btn-hora" onclick="elegirHora('09:00', '09:00 AM', this)">09:00 AM</button>
                        <button type="button" class="btn-hora" onclick="elegirHora('10:30', '10:30 AM', this)">10:30 AM</button>
                        <button type="button" class="btn-hora" onclick="elegirHora('12:00', '12:00 PM', this)">12:00 PM</button>
                        <button type="button" class="btn-hora" onclick="elegirHora('14:30', '02:30 PM', this)">02:30 PM</button>
                        <button type="button" class="btn-hora" onclick="elegirHora('16:00', '04:00 PM', this)">04:00 PM</button>
                        <button type="button" class="btn-hora" onclick="elegirHora('17:30', '05:30 PM', this)">05:30 PM</button>
                        <button type="button" class="btn-hora" onclick="elegirHora('19:00', '07:00 PM', this)">07:00 PM</button>
                    </div>
                    <input type="time" name="hora" id="input-hora-cita" required>

                    <button type="submit" name="agendar_cita" style="margin-top: 10px;">Confirmar Reserva VIP</button>
                </form>
            </div>

            <div class="columna-ticket">
                <div class="ticket-vip">
                    <div class="ticket-header">
                        <span>💈 TICKET DE RESERVA</span>
                        <span class="ticket-badge">EN VIVO</span>
                    </div>
                    <div class="ticket-body">
                        <div class="ticket-fila">
                            <span>Cliente:</span>
                            <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>
                        </div>
                        <div class="ticket-fila">
                            <span>Servicio:</span>
                            <strong id="resumen-servicio">Sin seleccionar</strong>
                        </div>
                        <div class="ticket-fila">
                            <span>Barbero:</span>
                            <strong id="resumen-barbero">Sin seleccionar</strong>
                        </div>
                        <div class="ticket-fila">
                            <span>Fecha:</span>
                            <strong id="resumen-fecha">--/--/----</strong>
                        </div>
                        <div class="ticket-fila">
                            <span>Hora:</span>
                            <strong id="resumen-hora">--:--</strong>
                        </div>
                        <div class="ticket-fila">
                            <span>Duración aprox.:</span>
                            <strong id="resumen-duracion">--</strong>
                        </div>
                    </div>
                    <div class="ticket-footer">
                        <span>Total a pagar en local:</span>
                        <span class="ticket-total" id="resumen-precio">$0.00</span>
                    </div>
                </div>

                <div class="info-reserva-extra">
                    <h4>✨ Tu reserva incluye sin costo extra:</h4>
                    <ul>
                        <li>☕ Bebida de cortesía (café, agua o refresco).</li>
                        <li>🧴 Diagnóstico capilar y asesoría de estilo.</li>
                        <li>⏱️ Tolerancia de 10 minutos sobre tu hora agendada.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- VISTA 4: PRODUCTOS -->
    <section id="productos" class="servicios vista-seccion">
        <span class="etiqueta-dorada">TIENDA OFICIAL FLBARBERIA</span>
        <h2>Productos de Barbería</h2>
        <p class="subtitulo-sec">Llévate el cuidado profesional a casa. Agrega productos a tu bolsa y recógelos en el local</p>

        <div class="filtros-servicios">
            <button class="btn-filtro-prod activo" onclick="filtrarProductos('todos', this)">Todos (6)</button>
            <button class="btn-filtro-prod" onclick="filtrarProductos('cabello', this)">Cabello & Peinado</button>
            <button class="btn-filtro-prod" onclick="filtrarProductos('barba', this)">Cuidado de Barba</button>
            <button class="btn-filtro-prod" onclick="filtrarProductos('facial', this)">Afeitado & Piel</button>
        </div>

        <div class="layout-tienda">
            <div class="grid-productos">
                <div class="card card-producto" data-cat-prod="cabello">
                    <div class="img-servicio-box">
                        <img src="https://images.unsplash.com/photo-1626808642875-0aa545482dfb?auto=format&fit=crop&w=600&q=80" alt="Cera Mate Alta Fijación">
                        <span class="badge-flotante">🔥 TOP VENTAS</span>
                    </div>
                    <div class="contenido-servicio">
                        <div>
                            <div class="prod-rating">★★★★★ <span>(48)</span></div>
                            <h3>Cera Mate Alta Fijación</h3>
                            <p>Control duradero durante 24h sin brillo graso ni residuos blancos.</p>
                            <div class="prod-specs">
                                <span>📦 100 g</span>
                                <span>🌲 Aroma Sándalo</span>
                            </div>
                        </div>
                        <div>
                            <div class="meta-servicio">
                                <span>Fijación: <strong>Fuerte</strong></span>
                                <span class="precio-tag">$12.00</span>
                            </div>
                            <button class="btn-reservar-card" onclick="agregarAlCarrito('Cera Mate Alta Fijación', 12.00)">+ Agregar a mi bolsa</button>
                        </div>
                    </div>
                </div>

                <div class="card card-producto" data-cat-prod="barba" style="border-color: var(--color-principal);">
                    <div class="img-servicio-box">
                        <img src="https://images.unsplash.com/photo-1608248597279-f99d160bfcbc?auto=format&fit=crop&w=600&q=80" alt="Aceite Hidratante de Barba">
                        <span class="badge-flotante">⭐ PREMIUM</span>
                    </div>
                    <div class="contenido-servicio">
                        <div>
                            <div class="prod-rating">★★★★★ <span>(62)</span></div>
                            <h3>Aceite Hidratante de Barba</h3>
                            <p>Fórmula con aceite de argán, jojoba y vitamina E. Suaviza el vello rebelde.</p>
                            <div class="prod-specs">
                                <span>💧 50 ml</span>
                                <span>🌿 Argán & Cedro</span>
                            </div>
                        </div>
                        <div>
                            <div class="meta-servicio">
                                <span>Acabado: <strong>Brillo Natural</strong></span>
                                <span class="precio-tag">$14.00</span>
                            </div>
                            <button class="btn-reservar-card" onclick="agregarAlCarrito('Aceite Hidratante de Barba', 14.00)">+ Agregar a mi bolsa</button>
                        </div>
                    </div>
                </div>

                <div class="card card-producto" data-cat-prod="facial">
                    <div class="img-servicio-box">
                        <img src="https://images.unsplash.com/photo-1556228578-0d85b1a4d571?auto=format&fit=crop&w=600&q=80" alt="Loción After Shave">
                        <span class="badge-flotante badge-oscuro">REFRESCANTE</span>
                    </div>
                    <div class="contenido-servicio">
                        <div>
                            <div class="prod-rating">★★★★☆ <span>(31)</span></div>
                            <h3>Loción After Shave</h3>
                            <p>Calma la irritación al instante, desinfecta y cierra los poros tras el afeitado.</p>
                            <div class="prod-specs">
                                <span>💧 150 ml</span>
                                <span>❄️ Menta & Eucalipto</span>
                            </div>
                        </div>
                        <div>
                            <div class="meta-servicio">
                                <span>Efecto: <strong>Frío Intenso</strong></span>
                                <span class="precio-tag">$10.00</span>
                            </div>
                            <button class="btn-reservar-card" onclick="agregarAlCarrito('Loción After Shave', 10.00)">+ Agregar a mi bolsa</button>
                        </div>
                    </div>
                </div>

                <div class="card card-producto" data-cat-prod="cabello">
                    <div class="img-servicio-box">
                        <img src="https://images.unsplash.com/photo-1597354984706-fac992d9306f?auto=format&fit=crop&w=600&q=80" alt="Polvo Texturizador">
                        <span class="badge-flotante badge-oscuro">VOLUMEN</span>
                    </div>
                    <div class="contenido-servicio">
                        <div>
                            <div class="prod-rating">★★★★★ <span>(40)</span></div>
                            <h3>Polvo Texturizador</h3>
                            <p>Aporta volumen extremo desde la raíz con acabado 100% seco y natural.</p>
                            <div class="prod-specs">
                                <span>📦 20 g</span>
                                <span>✨ Sin Grasa</span>
                            </div>
                        </div>
                        <div>
                            <div class="meta-servicio">
                                <span>Fijación: <strong>Media-Alta</strong></span>
                                <span class="precio-tag">$13.00</span>
                            </div>
                            <button class="btn-reservar-card" onclick="agregarAlCarrito('Polvo Texturizador', 13.00)">+ Agregar a mi bolsa</button>
                        </div>
                    </div>
                </div>

                <div class="card card-producto" data-cat-prod="barba">
                    <div class="img-servicio-box">
                        <img src="https://images.unsplash.com/photo-1621607512214-68297480165e?auto=format&fit=crop&w=600&q=80" alt="Bálsamo Modelador Barba">
                        <span class="badge-flotante badge-oscuro">CONTROL</span>
                    </div>
                    <div class="contenido-servicio">
                        <div>
                            <div class="prod-rating">★★★★★ <span>(27)</span></div>
                            <h3>Bálsamo Modelador de Barba</h3>
                            <p>Manteca de karité y cera de abeja para domar barbas largas y darles forma.</p>
                            <div class="prod-specs">
                                <span>📦 60 g</span>
                                <span>🍯 Karité & Miel</span>
                            </div>
                        </div>
                        <div>
                            <div class="meta-servicio">
                                <span>Fijación: <strong>Moldeable</strong></span>
                                <span class="precio-tag">$15.00</span>
                            </div>
                            <button class="btn-reservar-card" onclick="agregarAlCarrito('Bálsamo Modelador de Barba', 15.00)">+ Agregar a mi bolsa</button>
                        </div>
                    </div>
                </div>

                <div class="card card-producto" data-cat-prod="facial">
                    <div class="img-servicio-box">
                        <img src="https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?auto=format&fit=crop&w=600&q=80" alt="Mascarilla Carbón Activado">
                        <span class="badge-flotante">NUEVO</span>
                    </div>
                    <div class="contenido-servicio">
                        <div>
                            <div class="prod-rating">★★★★★ <span>(19)</span></div>
                            <h3>Mascarilla Carbón Activado</h3>
                            <p>Elimina puntos negros, exceso de grasa e impurezas faciales.</p>
                            <div class="prod-specs">
                                <span>💧 120 ml</span>
                                <span>🖤 Carbón & Bambú</span>
                            </div>
                        </div>
                        <div>
                            <div class="meta-servicio">
                                <span>Uso: <strong>2 veces/sem</strong></span>
                                <span class="precio-tag">$11.00</span>
                            </div>
                            <button class="btn-reservar-card" onclick="agregarAlCarrito('Mascarilla Carbón Activado', 11.00)">+ Agregar a mi bolsa</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bolsa-compras">
                <div class="bolsa-header">
                    <span>🛍️ MI BOLSA DE PRODUCTOS</span>
                    <span class="bolsa-contador" id="contador-items">0</span>
                </div>
                <div class="bolsa-lista" id="lista-carrito">
                    <p class="bolsa-vacia">Aún no has agregado productos.<br>Haz clic en <strong>"+ Agregar a mi bolsa"</strong> en cualquier artículo.</p>
                </div>
                <div class="bolsa-footer">
                    <div class="bolsa-total-fila">
                        <span>Total estimado:</span>
                        <strong id="total-carrito">$0.00</strong>
                    </div>
                    <button class="btn-principal" style="width: 100%; margin-top: 12px;" onclick="apartarProductos()">Apartar para recoger en local</button>
                    <p id="mensaje-apartado" style="color: #2ecc71; font-size: 13px; margin-top: 10px; display: none; font-weight: bold;"></p>
                </div>
            </div>
        </div>
    </section>

    <!-- VISTA 5: GALERÍA -->
    <section id="galeria" class="servicios vista-seccion">
        <span class="etiqueta-dorada">PORTAFOLIO & TRANSFORMACIONES</span>
        <h2>Galería de Estilos</h2>
        <p class="subtitulo-sec">Desliza el comparador, vota por tus cortes favoritos o haz clic en cualquier foto para ampliarla</p>

        <div class="comparador-contenedor">
            <div class="comparador-info">
                <span class="badge-flotante" style="position: static; margin-bottom: 10px; display: inline-block;">✨ TRANSFORMACIÓN EN VIVO</span>
                <h3>Antes & Después: Cambio de Look</h3>
                <p>Arrastra la barra hacia la izquierda o derecha para comparar el resultado final de nuestro servicio <strong>Combo Elite Completo</strong>.</p>
                <button class="btn-principal" style="margin-top: 10px;" onclick="seleccionarYAgendar('Combo Elite Completo ($15)')">Quiero este cambio de look</button>
            </div>

            <div class="comparador-visor" id="visor-antes-despues">
                <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=800&q=85" alt="Después del corte" class="img-comparador">
                <span class="etiqueta-ad etiqueta-despues">DESPUÉS</span>

                <div class="comparador-capa-antes" id="capa-antes">
                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=800&q=85" alt="Antes del corte" class="img-comparador">
                    <span class="etiqueta-ad etiqueta-antes">ANTES</span>
                </div>

                <div class="comparador-linea" id="linea-comparador">
                    <div class="comparador-circulo">↔</div>
                </div>
                <input type="range" min="5" max="95" value="50" class="comparador-slider" oninput="moverComparador(this.value)">
            </div>
        </div>

        <div class="filtros-servicios">
            <button class="btn-filtro-gal activo" onclick="filtrarGaleria('todos', this)">Todos (6)</button>
            <button class="btn-filtro-gal" onclick="filtrarGaleria('fades', this)">Fades & Degradados</button>
            <button class="btn-filtro-gal" onclick="filtrarGaleria('barba', this)">Barba & Ritual</button>
            <button class="btn-filtro-gal" onclick="filtrarGaleria('clasico', this)">Clásicos & Color</button>
        </div>

        <div class="grid-galeria-pro">
            <div class="card-galeria-pro" data-cat-gal="fades">
                <div class="galeria-foto-wrap" onclick="abrirLightboxIndice(0)">
                    <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=600&q=80" alt="Mid Fade Texturizado">
                    <div class="galeria-overlay"><span>🔍 Ampliar Foto</span></div>
                    <span class="badge-flotante">FADE</span>
                </div>
                <div class="galeria-info">
                    <div class="galeria-meta">
                        <span>💈 Carlos Mendoza</span>
                        <button type="button" class="btn-like" onclick="darLike(this)">❤️ <span>142</span></button>
                    </div>
                    <h3>Mid Fade Texturizado</h3>
                    <p>Degradado medio limpio con textura superior y contornos definidos a navaja.</p>
                    <button class="btn-reservar-card" onclick="seleccionarYAgendar('Corte Clásico / Fade ($10)')">Pedir este estilo</button>
                </div>
            </div>

            <div class="card-galeria-pro" data-cat-gal="barba" style="border-color: var(--color-principal);">
                <div class="galeria-foto-wrap" onclick="abrirLightboxIndice(1)">
                    <img src="https://images.unsplash.com/photo-1599351431202-1e0f0137899a?auto=format&fit=crop&w=600&q=80" alt="Barba Esculpida VIP">
                    <div class="galeria-overlay"><span>🔍 Ampliar Foto</span></div>
                    <span class="badge-flotante">🔥 TENDENCIA</span>
                </div>
                <div class="galeria-info">
                    <div class="galeria-meta">
                        <span>💈 Andrés Silva</span>
                        <button type="button" class="btn-like" onclick="darLike(this)">❤️ <span>198</span></button>
                    </div>
                    <h3>Barba Esculpida VIP</h3>
                    <p>Líneas definidas con navaja, toalla caliente e hidratación profunda.</p>
                    <button class="btn-reservar-card" onclick="seleccionarYAgendar('Perfilado de Barba ($7)')">Pedir este estilo</button>
                </div>
            </div>

            <div class="card-galeria-pro" data-cat-gal="clasico">
                <div class="galeria-foto-wrap" onclick="abrirLightboxIndice(2)">
                    <img src="https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=600&q=80" alt="Corte Clásico Ejecutivo">
                    <div class="galeria-overlay"><span>🔍 Ampliar Foto</span></div>
                    <span class="badge-flotante badge-oscuro">CLÁSICO</span>
                </div>
                <div class="galeria-info">
                    <div class="galeria-meta">
                        <span>💈 Javier Rojas</span>
                        <button type="button" class="btn-like" onclick="darLike(this)">❤️ <span>115</span></button>
                    </div>
                    <h3>Corte Clásico Ejecutivo</h3>
                    <p>Elegancia y precisión a tijera con peinado clásico de larga duración.</p>
                    <button class="btn-reservar-card" onclick="seleccionarYAgendar('Combo Elite Completo ($15)')">Pedir este estilo</button>
                </div>
            </div>

            <div class="card-galeria-pro" data-cat-gal="fades">
                <div class="galeria-foto-wrap" onclick="abrirLightboxIndice(3)">
                    <img src="https://images.unsplash.com/photo-1622286342621-4bd786c2447c?auto=format&fit=crop&w=600&q=80" alt="Low Fade + Perfilado">
                    <div class="galeria-overlay"><span>🔍 Ampliar Foto</span></div>
                    <span class="badge-flotante badge-oscuro">URBANO</span>
                </div>
                <div class="galeria-info">
                    <div class="galeria-meta">
                        <span>💈 Carlos Mendoza</span>
                        <button type="button" class="btn-like" onclick="darLike(this)">❤️ <span>164</span></button>
                    </div>
                    <h3>Low Fade + Perfilado</h3>
                    <p>Desvanecido bajo con transición limpia y detalle de cejas natural.</p>
                    <button class="btn-reservar-card" onclick="seleccionarYAgendar('Corte Clásico / Fade ($10)')">Pedir este estilo</button>
                </div>
            </div>

            <div class="card-galeria-pro" data-cat-gal="barba">
                <div class="galeria-foto-wrap" onclick="abrirLightboxIndice(4)">
                    <img src="https://images.unsplash.com/photo-1585747860715-2ba37e788b70?auto=format&fit=crop&w=600&q=80" alt="Combo Completo + Ritual">
                    <div class="galeria-overlay"><span>🔍 Ampliar Foto</span></div>
                    <span class="badge-flotante">⭐ ELITE</span>
                </div>
                <div class="galeria-info">
                    <div class="galeria-meta">
                        <span>💈 Andrés Silva</span>
                        <button type="button" class="btn-like" onclick="darLike(this)">❤️ <span>210</span></button>
                    </div>
                    <h3>Combo Completo + Ritual</h3>
                    <p>Corte, barba esculpida y limpieza facial para una renovación total.</p>
                    <button class="btn-reservar-card" onclick="seleccionarYAgendar('Combo Elite Completo ($15)')">Pedir este estilo</button>
                </div>
            </div>

            <div class="card-galeria-pro" data-cat-gal="clasico">
                <div class="galeria-foto-wrap" onclick="abrirLightboxIndice(5)">
                    <img src="https://images.unsplash.com/photo-1605497788044-5a32c7078486?auto=format&fit=crop&w=600&q=80" alt="Platinado & Iluminaciones">
                    <div class="galeria-overlay"><span>🔍 Ampliar Foto</span></div>
                    <span class="badge-flotante badge-oscuro">COLOR</span>
                </div>
                <div class="galeria-info">
                    <div class="galeria-meta">
                        <span>💈 Javier Rojas</span>
                        <button type="button" class="btn-like" onclick="darLike(this)">❤️ <span>183</span></button>
                    </div>
                    <h3>Platinado & Iluminaciones</h3>
                    <p>Tonos cenizos y platinados con protección capilar profesional.</p>
                    <button class="btn-reservar-card" onclick="seleccionarYAgendar('Tinte / Platinado ($25)')">Pedir este estilo</button>
                </div>
            </div>
        </div>

        <div id="lightbox-modal" class="lightbox-fondo" onclick="cerrarLightbox(event)">
            <div class="lightbox-caja">
                <button class="lightbox-cerrar" onclick="cerrarLightboxDirecto()">×</button>
                <button class="lightbox-flecha flecha-izq" onclick="cambiarFotoLightbox(-1)">❮</button>
                <button class="lightbox-flecha flecha-der" onclick="cambiarFotoLightbox(1)">❯</button>
                
                <img id="lb-img" src="" alt="Vista ampliada">
                <div class="lightbox-texto">
                    <span id="lb-contador" style="color: var(--color-principal); font-size: 12px; font-weight: bold;">1 / 6</span>
                    <h3 id="lb-titulo"></h3>
                    <p id="lb-desc"></p>
                    <button class="btn-principal" id="lb-btn-reservar">Reservar este estilo ahora</button>
                </div>
            </div>
        </div>
    </section>

    <!-- VISTA 6: PROMOCIONES -->
    <section id="promos" class="servicios vista-seccion">
        <span class="etiqueta-dorada">BENEFICIOS Y DESCUENTOS EXCLUSIVOS</span>
        <h2>Promociones Especiales</h2>
        <p class="subtitulo-sec">Copia tu código promocional o reserva directamente con descuento aplicado</p>

        <div class="banner-countdown">
            <div class="countdown-texto">
                <span class="badge-flotante" style="position: static; margin-right: 8px;">⚡ OFERTA RELÁMPAGO</span>
                <span>Los combos especiales de esta semana terminan en:</span>
            </div>
            <div class="reloj-promo">
                <div class="tiempo-caja"><strong id="promo-horas">08</strong><span>HRS</span></div>
                <span class="dos-puntos">:</span>
                <div class="tiempo-caja"><strong id="promo-minutos">45</strong><span>MIN</span></div>
                <span class="dos-puntos">:</span>
                <div class="tiempo-caja"><strong id="promo-segundos">30</strong><span>SEG</span></div>
            </div>
        </div>

        <div class="grid-promos-pro">
            <div class="card-promo-pro">
                <div class="promo-img-box">
                    <img src="https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=600&q=80" alt="Dúo de Amigos">
                    <span class="promo-tag-roja">MARTES Y MIÉRCOLES</span>
                    <span class="promo-ahorro">AHORRA $10</span>
                </div>
                <div class="promo-cuerpo">
                    <h3>Dúo de Amigos 2x1.5</h3>
                    <p>Ven acompañado y ambos reciben corte clásico o fade + perfilado de cejas con navaja.</p>
                    <ul class="promo-lista-beneficios">
                        <li>✔ 2 Cortes Clásicos / Fade</li>
                        <li>✔ 2 Diseños de Cejas</li>
                        <li>✔ 2 Bebidas de cortesía</li>
                    </ul>
                    <div class="promo-precios">
                        <span class="precio-antes">$28.00</span>
                        <span class="precio-ahora">$18.00 <small>(2 personas)</small></span>
                    </div>
                    <div class="cupon-box">
                        <span>Código: <strong>DUOELITE</strong></span>
                        <button type="button" class="btn-copiar-cupon" onclick="copiarCupon('DUOELITE', this)">📋 Copiar</button>
                    </div>
                    <button class="btn-principal" style="width: 100%;" onclick="seleccionarYAgendar('Corte Clásico / Fade ($10)')">Reservar esta promo</button>
                </div>
            </div>

            <div class="card-promo-pro promo-destacada">
                <div class="promo-img-box">
                    <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=600&q=80" alt="Corte Universitario">
                    <span class="promo-tag-roja">ESTUDIANTES</span>
                    <span class="promo-ahorro">20% DTO</span>
                </div>
                <div class="promo-cuerpo">
                    <h3>Corte Universitario</h3>
                    <p>Presentando tu carnet estudiantil o matrícula vigente de lunes a jueves en cualquier horario.</p>
                    <ul class="promo-lista-beneficios">
                        <li>✔ Corte Fade o Clásico a elección</li>
                        <li>✔ Lavado refrescante incluido</li>
                        <li>✔ Peinado con cera mate</li>
                    </ul>
                    <div class="promo-precios">
                        <span class="precio-antes">$10.00</span>
                        <span class="precio-ahora">$8.00</span>
                    </div>
                    <div class="cupon-box">
                        <span>Código: <strong>UNIV20</strong></span>
                        <button type="button" class="btn-copiar-cupon" onclick="copiarCupon('UNIV20', this)">📋 Copiar</button>
                    </div>
                    <button class="btn-principal" style="width: 100%;" onclick="seleccionarYAgendar('Corte Clásico / Fade ($10)')">Reservar con carnet</button>
                </div>
            </div>

            <div class="card-promo-pro">
                <div class="promo-img-box">
                    <img src="https://images.unsplash.com/photo-1599351431202-1e0f0137899a?auto=format&fit=crop&w=600&q=80" alt="Experiencia VIP">
                    <span class="promo-tag-roja">PACK NOVIO / EVENTO</span>
                    <span class="promo-ahorro">AHORRA $7</span>
                </div>
                <div class="promo-cuerpo">
                    <h3>Experiencia VIP Total</h3>
                    <p>El paquete definitivo para bodas, graduaciones o eventos importantes. Sal impecable de pies a cabeza.</p>
                    <ul class="promo-lista-beneficios">
                        <li>✔ Corte + Arreglo de Barba VIP</li>
                        <li>✔ Limpieza Facial + Mascarilla</li>
                        <li>✔ Bebida premium de cortesía</li>
                    </ul>
                    <div class="promo-precios">
                        <span class="precio-antes">$29.00</span>
                        <span class="precio-ahora">$22.00</span>
                    </div>
                    <div class="cupon-box">
                        <span>Código: <strong>VIPTOTAL</strong></span>
                        <button type="button" class="btn-copiar-cupon" onclick="copiarCupon('VIPTOTAL', this)">📋 Copiar</button>
                    </div>
                    <button class="btn-principal" style="width: 100%;" onclick="seleccionarYAgendar('Combo Elite Completo ($15)')">Reservar Pack VIP</button>
                </div>
            </div>
        </div>
    </section>

    <!-- VISTA 7: UBICACIÓN Y HORARIOS -->
    <section id="contacto" class="seccion-destacada vista-seccion">
        <span class="etiqueta-dorada">ENCUÉNTRANOS FÁCILMENTE</span>
        <h2>Ubicación y Horarios</h2>
        <p class="subtitulo-sec">Visítanos en nuestra sede principal, calcula tu tiempo de llegada o conoce nuestras instalaciones</p>

        <div class="grid-ubicacion-top">
            <div class="card-ubicacion">
                <div class="icono-ubi">📍</div>
                <h3>Dirección Principal</h3>
                <p>Av. Principal #450, Centro Comercial Plaza Elite, Local 12 (Planta Baja).</p>
                <span class="tag-ubi">🚗 Estacionamiento privado gratuito</span>
                <button type="button" class="btn-copiar-ubi" onclick="copiarDatoContacto('Av. Principal #450, C.C. Plaza Elite, Local 12', this)">📋 Copiar dirección</button>
            </div>

            <div class="card-ubicacion" style="border-color: var(--color-principal);">
                <div class="icono-ubi">🕒</div>
                <h3>Horario de Atención</h3>
                <p><strong>Lunes a Sábado:</strong> 9:00 AM - 8:00 PM<br><strong>Domingos:</strong> 10:00 AM - 4:00 PM</p>
                <span class="tag-ubi">● Abierto toda la semana</span>
                <button type="button" class="btn-copiar-ubi" onclick="mostrarSeccion('agendar', document.getElementById('nav-agendar'))">📅 Reservar mi turno</button>
            </div>

            <div class="card-ubicacion">
                <div class="icono-ubi">📞</div>
                <h3>Contacto Directo</h3>
                <p><strong>WhatsApp:</strong> +593 99 123 4567<br><strong>Instagram:</strong> @flbarberia</p>
                <span class="tag-ubi">⚡ Respuesta en menos de 5 min</span>
                <div class="acciones-contacto-mini">
                    <a href="https://wa.me/593991234567?text=Hola%20FLbarberia,%20quisiera%20hacer%20una%20consulta" target="_blank" class="btn-whatsapp">💬 WhatsApp</a>
                    <button type="button" class="btn-copiar-ubi" onclick="copiarDatoContacto('+593 99 123 4567', this)">📋 Copiar N°</button>
                </div>
            </div>
        </div>

        <div class="layout-mapa-contacto">
            <div class="caja-mapa-pro">
                <div class="mapa-header">
                    <span>🗺️ MAPA DE UBICACIÓN EN VIVO</span>
                    <a href="https://maps.google.com/?q=Cuenca,Ecuador" target="_blank" class="link-google-maps">Abrir en Google Maps ↗</a>
                </div>
                <div class="iframe-mapa-wrap">
                    <iframe 
                        src="https://www.openstreetmap.org/export/embed.html?bbox=-79.0150%2C-2.9050%2C-78.9950%2C-2.8920&amp;layer=mapnik&amp;marker=-2.8985%2C-79.0050" 
                        loading="lazy" 
                        title="Mapa FLbarberia">
                    </iframe>
                </div>
                <div class="mapa-footer-tips">
                    <span>🚌 A 1 cuadra de parada central</span>
                    <span>♿ Acceso 100% inclusivo</span>
                    <span>🛡️ Zona segura iluminada</span>
                </div>
            </div>

            <div class="columna-derecha-ubi">
                <div class="caja-horarios-semana">
                    <h4>📅 Horarios Detallados por Día</h4>
                    <ul class="lista-dias-horario" id="lista-dias-semana">
                        <li data-dia="1"><span>Lunes</span><strong>09:00 AM - 08:00 PM</strong></li>
                        <li data-dia="2"><span>Martes (2x1 Dúo)</span><strong>09:00 AM - 08:00 PM</strong></li>
                        <li data-dia="3"><span>Miércoles (2x1 Dúo)</span><strong>09:00 AM - 08:00 PM</strong></li>
                        <li data-dia="4"><span>Jueves</span><strong>09:00 AM - 08:00 PM</strong></li>
                        <li data-dia="5"><span>Viernes</span><strong>09:00 AM - 08:30 PM</strong></li>
                        <li data-dia="6"><span>Sábado</span><strong>09:00 AM - 08:30 PM</strong></li>
                        <li data-dia="0"><span>Domingo</span><strong>10:00 AM - 04:00 PM</strong></li>
                    </ul>
                </div>

                <div class="caja-consulta-rapida">
                    <h4>✉️ Envíanos una Consulta Rápida</h4>
                    <form onsubmit="enviarConsultaRapida(event)">
                        <input type="text" id="consulta-asunto" placeholder="Ej: Cotización corte para evento o grupo..." required>
                        <textarea id="consulta-mensaje" placeholder="Escribe tu duda aquí y te responderemos al instante..." required></textarea>
                        <button type="submit" class="btn-principal" style="width: 100%;">Enviar Mensaje Directo</button>
                    </form>
                    <p id="confirmacion-consulta" style="color: #2ecc71; font-size: 13px; margin-top: 10px; display: none; font-weight: bold;"></p>
                </div>
            </div>
        </div>

        <div class="caja-calculadora-ruta">
            <div class="ruta-izq">
                <span class="badge-flotante" style="position: static; margin-bottom: 8px; display: inline-block;">🧭 GUÍA DE LLEGADA</span>
                <h3>¿Desde qué sector nos visitas?</h3>
                <p>Selecciona tu punto de partida para calcular el tiempo estimado de viaje y la mejor ruta hasta nuestro local.</p>
            </div>
            <div class="ruta-der">
                <select id="select-sector-origen" onchange="calcularTiempoLlegada()">
                    <option value="">Selecciona tu sector de origen...</option>
                    <option value="centro">Parque Calderón / Centro Histórico</option>
                    <option value="vergel">Sector El Vergel / Av. 12 de Abril</option>
                    <option value="mall">Mall del Río / Autopista</option>
                    <option value="yanuncay">Av. Solano / Estadio / Yanuncay</option>
                    <option value="totoracocha">Totoracocha / Terminal Terrestre</option>
                </select>
                <div class="resultado-ruta" id="resultado-ruta-box">
                    <span>Selecciona un sector para ver tiempos en auto, bus y referencia.</span>
                </div>
            </div>
        </div>

        <div class="bloque-instalaciones">
            <span class="etiqueta-dorada">CONOCE NUESTRO ESPACIO</span>
            <h3 class="titulo-instalaciones">Instalaciones diseñadas para tu comodidad</h3>
            <div class="grid-instalaciones">
                <div class="card-instalacion">
                    <img src="https://images.unsplash.com/photo-1585747860715-2ba37e788b70?auto=format&fit=crop&w=600&q=80" alt="Estaciones VIP">
                    <div class="inst-info">
                        <h4>💈 6 Estaciones Profesionales</h4>
                        <p>Sillones hidráulicos reclinables de cuero, iluminación LED de precisión y herramientas esterilizadas.</p>
                    </div>
                </div>
                <div class="card-instalacion">
                    <img src="https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=600&q=80" alt="Zona Lounge">
                    <div class="inst-info">
                        <h4>☕ Zona Lounge & Barra de Café</h4>
                        <p>Sala de espera climatizada con pantalla deportiva, Wi-Fi de alta velocidad y bebidas de cortesía.</p>
                    </div>
                </div>
                <div class="card-instalacion">
                    <img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=600&q=80" alt="Lavacabezas Spa">
                    <div class="inst-info">
                        <h4>🧖‍♂️ Área de Lavado & Spa Facial</h4>
                        <p>Espacio relajante con vaporizadores de ozono y toallas calientes aromáticas.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="banner-cta-ubicacion">
            <div>
                <h3>¿Listo para renovar tu estilo hoy mismo?</h3>
                <p>Evita filas reservando tu turno en menos de 1 minuto o escríbenos directo.</p>
            </div>
            <div class="botones-hero">
                <button type="button" class="btn-principal" onclick="mostrarSeccion('agendar', document.getElementById('nav-agendar'))">Agendar Cita Ahora</button>
                <a href="https://wa.me/593991234567" target="_blank" class="btn-secundario-hero">Hablar por WhatsApp</a>
            </div>
        </div>
    </section>

    <script src="script.js?v=25"></script>
    <?php if($mensaje_cita != ""): ?>
    <script>
        mostrarSeccion('agendar', document.getElementById('nav-agendar'));
    </script>
    <?php endif; ?>
</body>
</html>