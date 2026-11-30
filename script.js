// Cambiar entre las pestañas del menú superior (Inicio, Servicios, Agendar Cita, etc.)
function mostrarSeccion(idSeccion, elementoMenu) {
    document.querySelectorAll('.vista-seccion').forEach(sec => {
        sec.classList.remove('activa');
    });
    document.querySelectorAll('nav a').forEach(link => {
        link.classList.remove('link-activo');
    });

    const seccionDestino = document.getElementById(idSeccion);
    if (seccionDestino) {
        seccionDestino.classList.add('activa');
    }
    if (elementoMenu) {
        elementoMenu.classList.add('link-activo');
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Acordeón de Preguntas Frecuentes
function toggleFaq(boton) {
    const item = boton.parentElement;
    const signo = boton.querySelector('span:last-child');
    item.classList.toggle('abierto');
    signo.textContent = item.classList.contains('abierto') ? '−' : '+';
}

// Filtrar tarjetas de servicios por categoría
function filtrarServicios(categoria, boton) {
    document.querySelectorAll('.btn-filtro').forEach(btn => btn.classList.remove('activo'));
    boton.classList.add('activo');

    document.querySelectorAll('.card-servicio').forEach(card => {
        const catCard = card.getAttribute('data-categoria');
        if (categoria === 'todos') {
            card.style.display = 'flex';
        } else if (catCard === categoria) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

// Llevar al formulario de cita con el servicio preseleccionado
function seleccionarYAgendar(nombreServicio) {
    mostrarSeccion('agendar', document.getElementById('nav-agendar'));
    const selectServicio = document.getElementById('select-servicio-cita');
    if (selectServicio) {
        selectServicio.value = nombreServicio;
        actualizarTicket();
    }
}

// Convertir hora de 24h a formato 12h (AM / PM)
function formatearHora12(hora24) {
    if (!hora24) return '--:--';
    const partes = hora24.split(':');
    let horas = parseInt(partes[0], 10);
    const minutos = partes[1];
    const periodo = horas >= 12 ? 'PM' : 'AM';
    horas = horas % 12 ? horas % 12 : 12;
    const horasTexto = horas < 10 ? '0' + horas : horas;
    return horasTexto + ':' + minutos + ' ' + periodo;
}

// Seleccionar horario rápido desde los botones
function elegirHora(hora24, horaTexto, boton) {
    document.querySelectorAll('.btn-hora').forEach(b => b.classList.remove('seleccionada'));
    boton.classList.add('seleccionada');
    document.getElementById('input-hora-cita').value = hora24;
    document.getElementById('resumen-hora').textContent = horaTexto;
}

// Actualizar el Ticket VIP en tiempo real
function actualizarTicket() {
    const selServicio = document.getElementById('select-servicio-cita');
    if (!selServicio) return;

    const opcionServicio = selServicio.options[selServicio.selectedIndex];
    if (selServicio.value && opcionServicio) {
        const precio = opcionServicio.getAttribute('data-precio');
        const duracion = opcionServicio.getAttribute('data-duracion');
        document.getElementById('resumen-servicio').textContent = selServicio.value.split(' (')[0];
        document.getElementById('resumen-precio').textContent = precio ? precio : '$0.00';
        document.getElementById('resumen-duracion').textContent = duracion ? duracion : '--';
    } else {
        document.getElementById('resumen-servicio').textContent = 'Sin seleccionar';
        document.getElementById('resumen-precio').textContent = '$0.00';
        document.getElementById('resumen-duracion').textContent = '--';
    }

    const selBarbero = document.getElementById('select-barbero-cita');
    const opcionBarbero = selBarbero.options[selBarbero.selectedIndex];
    document.getElementById('resumen-barbero').textContent = (selBarbero.value && opcionBarbero)
        ? opcionBarbero.text.split(' (')[0]
        : 'Sin seleccionar';

    const fechaVal = document.getElementById('input-fecha-cita').value;
    document.getElementById('resumen-fecha').textContent = fechaVal ? fechaVal : '--/--/----';

    const horaVal = document.getElementById('input-hora-cita').value;
    document.getElementById('resumen-hora').textContent = formatearHora12(horaVal);
}

// Inicializar animaciones y eventos cuando carga la página
document.addEventListener("DOMContentLoaded", () => {
    // 1. Frases dinámicas rotativas
    const frases = [
        "Cortes clásicos, fades modernos y arreglo de barba profesional.",
        "Ritual tradicional con toalla caliente y navaja de precisión.",
        "Reserva tu turno online sin filas ni tiempos de espera.",
        "Asesoría de imagen personalizada por maestros barberos."
    ];
    let indiceFrase = 0;
    const elementoFrase = document.getElementById("frase-dinamica");

    if (elementoFrase) {
        setInterval(() => {
            indiceFrase = (indiceFrase + 1) % frases.length;
            elementoFrase.style.opacity = 0;
            elementoFrase.style.transform = "translateY(-8px)";
            setTimeout(() => {
                elementoFrase.textContent = frases[indiceFrase];
                elementoFrase.style.opacity = 1;
                elementoFrase.style.transform = "translateY(0)";
            }, 400);
        }, 4000);
    }

    // 2. Indicador dinámico de horario (Abierto / Cerrado)
    const horaActual = new Date().getHours();
    const textoEstado = document.getElementById("texto-estado-local");
    const indicadorColor = document.getElementById("indicador-color");

    if (textoEstado && indicadorColor) {
        if (horaActual >= 9 && horaActual < 20) {
            textoEstado.textContent = "ABIERTO AHORA • Cierra a las 8:00 PM";
        } else {
            textoEstado.textContent = "CERRADO AHORA • Abrimos mañana 9:00 AM";
            indicadorColor.style.backgroundColor = "#e74c3c";
            indicadorColor.style.boxShadow = "0 0 8px #e74c3c";
        }
    }

    // 3. Animación de contadores numéricos
    document.querySelectorAll('.contador').forEach(contador => {
        const objetivo = +contador.getAttribute('data-objetivo');
        const prefijo = contador.getAttribute('data-prefijo') ? contador.getAttribute('data-prefijo') : '';
        const sufijo = contador.getAttribute('data-sufijo') ? contador.getAttribute('data-sufijo') : '';
        let actual = 0;
        const incremento = Math.ceil(objetivo / 45);

        const timer = setInterval(() => {
            actual += incremento;
            if (actual >= objetivo) {
                contador.textContent = prefijo + objetivo.toLocaleString() + sufijo;
                clearInterval(timer);
            } else {
                contador.textContent = prefijo + actual.toLocaleString() + sufijo;
            }
        }, 35);
    });

    // 4. Animación de aparición al hacer scroll
    function revisarScroll() {
        document.querySelectorAll('.revelar').forEach(el => {
            const top = el.getBoundingClientRect().top;
            if (top < window.innerHeight - 80) {
                el.classList.add('visible');
            }
        });
    }
    window.addEventListener('scroll', revisarScroll);
    revisarScroll();

    // 5. Sincronizar hora manual en Agendar Cita
    const inputHora = document.getElementById('input-hora-cita');
    if (inputHora) {
        inputHora.addEventListener('input', function() {
            document.querySelectorAll('.btn-hora').forEach(b => b.classList.remove('seleccionada'));
            actualizarTicket();
        });
    }

    // 6. Ocultar alertas automáticamente después de 4 segundos
    document.querySelectorAll(".alerta").forEach(alerta => {
        setTimeout(() => {
            alerta.style.transition = "opacity 0.6s ease";
            alerta.style.opacity = "0";
            setTimeout(() => alerta.remove(), 600);
        }, 4000);
    });
});
// --- FUNCIONES DE TIENDA DE PRODUCTOS Y BOLSA ---
let carritoProductos = [];

function filtrarProductos(categoria, boton) {
    document.querySelectorAll('.btn-filtro-prod').forEach(btn => btn.classList.remove('activo'));
    boton.classList.add('activo');

    document.querySelectorAll('.card-producto').forEach(card => {
        const cat = card.getAttribute('data-cat-prod');
        if (categoria === 'todos') {
            card.style.display = 'flex';
        } else if (cat === categoria) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

function agregarAlCarrito(nombre, precio) {
    carritoProductos.push({ nombre: nombre, precio: precio });
    actualizarVistaCarrito();
}

function quitarDelCarrito(indice) {
    carritoProductos.splice(indice, 1);
    actualizarVistaCarrito();
}

function actualizarVistaCarrito() {
    const lista = document.getElementById('lista-carrito');
    const contador = document.getElementById('contador-items');
    const totalEl = document.getElementById('total-carrito');
    const msgApartado = document.getElementById('mensaje-apartado');

    if (msgApartado) msgApartado.style.display = 'none';
    contador.textContent = carritoProductos.length;

    if (carritoProductos.length === 0) {
        lista.innerHTML = '<p class="bolsa-vacia">Aún no has agregado productos.<br>Haz clic en <strong>"+ Agregar a mi bolsa"</strong> en cualquier artículo.</p>';
        totalEl.textContent = '$0.00';
        return;
    }

    let html = '';
    let sumaTotal = 0;

    carritoProductos.forEach((item, index) => {
        sumaTotal += item.precio;
        html += `
            <div class="item-bolsa">
                <div class="item-bolsa-info">
                    <strong>${item.nombre}</strong>
                    <span>$${item.precio.toFixed(2)}</span>
                </div>
                <button class="btn-quitar-item" onclick="quitarDelCarrito(${index})" title="Quitar">×</button>
            </div>
        `;
    });

    lista.innerHTML = html;
    totalEl.textContent = '$' + sumaTotal.toFixed(2);
}

function apartarProductos() {
    const msgApartado = document.getElementById('mensaje-apartado');
    if (carritoProductos.length === 0) {
        alert('Agrega al menos un producto a tu bolsa primero.');
        return;
    }
    msgApartado.textContent = '✅ ¡Pedido apartado! Tus productos estarán listos en recepción.';
    msgApartado.style.display = 'block';
    carritoProductos = [];
    setTimeout(() => {
        actualizarVistaCarrito();
    }, 3500);
}
// --- FUNCIONES DE GALERÍA Y VISOR LIGHTBOX ---
function filtrarGaleria(categoria, boton) {
    document.querySelectorAll('.btn-filtro-gal').forEach(btn => btn.classList.remove('activo'));
    boton.classList.add('activo');

    document.querySelectorAll('.card-galeria-pro').forEach(card => {
        const cat = card.getAttribute('data-cat-gal');
        if (categoria === 'todos') {
            card.style.display = 'flex';
        } else if (cat === categoria) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}
// --- FUNCIONES DE GALERÍA DINÁMICA, COMPARADOR Y LIGHTBOX ---
function moverComparador(porcentaje) {
    const capaAntes = document.getElementById('capa-antes');
    const linea = document.getElementById('linea-comparador');
    if (capaAntes && linea) {
        capaAntes.style.width = porcentaje + '%';
        linea.style.left = porcentaje + '%';
    }
}

function darLike(boton) {
    const spanNum = boton.querySelector('span');
    let votos = parseInt(spanNum.textContent, 10);
    if (boton.classList.contains('liked')) {
        boton.classList.remove('liked');
        spanNum.textContent = votos - 1;
    } else {
        boton.classList.add('liked');
        spanNum.textContent = votos + 1;
    }
}

function filtrarGaleria(categoria, boton) {
    document.querySelectorAll('.btn-filtro-gal').forEach(btn => btn.classList.remove('activo'));
    boton.classList.add('activo');

    document.querySelectorAll('.card-galeria-pro').forEach(card => {
        const cat = card.getAttribute('data-cat-gal');
        if (categoria === 'todos') {
            card.style.display = 'flex';
        } else if (cat === categoria) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

const fotosGaleria = [
    {
        img: 'https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=1000&q=85',
        titulo: 'Mid Fade Texturizado',
        desc: 'Degradado medio limpio con textura superior y acabado mate natural. Ideal para rostros ovalados y cuadrados.',
        servicio: 'Corte Clásico / Fade ($10)'
    },
    {
        img: 'https://images.unsplash.com/photo-1599351431202-1e0f0137899a?auto=format&fit=crop&w=1000&q=85',
        titulo: 'Barba Esculpida VIP',
        desc: 'Perfilado simétrico con navaja tradicional, vapor de ozono, toalla caliente y aceite de sándalo.',
        servicio: 'Perfilado de Barba ($7)'
    },
    {
        img: 'https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=1000&q=85',
        titulo: 'Corte Clásico Ejecutivo',
        desc: 'Corte tradicional trabajado a tijera y peine con acabado pulcro y elegante para el día a día.',
        servicio: 'Combo Elite Completo ($15)'
    },
    {
        img: 'https://images.unsplash.com/photo-1622286342621-4bd786c2447c?auto=format&fit=crop&w=1000&q=85',
        titulo: 'Low Fade + Perfilado de Cejas',
        desc: 'Desvanecido bajo suave combinado con limpieza y simetría natural de cejas a navaja.',
        servicio: 'Corte Clásico / Fade ($10)'
    },
    {
        img: 'https://images.unsplash.com/photo-1585747860715-2ba37e788b70?auto=format&fit=crop&w=1000&q=85',
        titulo: 'Combo Completo + Ritual Facial',
        desc: 'Cambio de imagen integral: corte fade, arreglo de barba con vapor y mascarilla negra purificante.',
        servicio: 'Combo Elite Completo ($15)'
    },
    {
        img: 'https://images.unsplash.com/photo-1605497788044-5a32c7078486?auto=format&fit=crop&w=1000&q=85',
        titulo: 'Platinado & Iluminaciones',
        desc: 'Decoloración controlada con matizante plata y tratamiento hidratante para mantener el brillo.',
        servicio: 'Tinte / Platinado ($25)'
    }
];

let indiceLightboxActual = 0;

function abrirLightboxIndice(indice) {
    indiceLightboxActual = indice;
    const item = fotosGaleria[indice];
    document.getElementById('lb-img').src = item.img;
    document.getElementById('lb-titulo').textContent = item.titulo;
    document.getElementById('lb-desc').textContent = item.desc;
    document.getElementById('lb-contador').textContent = (indice + 1) + ' / ' + fotosGaleria.length;

    const btnReservar = document.getElementById('lb-btn-reservar');
    btnReservar.onclick = function() {
        cerrarLightboxDirecto();
        seleccionarYAgendar(item.servicio);
    };

    document.getElementById('lightbox-modal').classList.add('abierto');
}

function cambiarFotoLightbox(direccion) {
    indiceLightboxActual = (indiceLightboxActual + direccion + fotosGaleria.length) % fotosGaleria.length;
    abrirLightboxIndice(indiceLightboxActual);
}

function cerrarLightboxDirecto() {
    document.getElementById('lightbox-modal').classList.remove('abierto');
}

function cerrarLightbox(evento) {
    if (evento.target.id === 'lightbox-modal') {
        cerrarLightboxDirecto();
    }
}

// --- FUNCIONES DE PROMOCIONES (CONTADOR Y CUPONES) ---
function copiarCupon(codigo, boton) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(codigo);
    }
    const textoOriginal = boton.textContent;
    boton.textContent = '✅ ¡Copiado!';
    boton.style.backgroundColor = '#27ae60';
    boton.style.color = '#fff';

    setTimeout(() => {
        boton.textContent = textoOriginal;
        boton.style.backgroundColor = '';
        boton.style.color = '';
    }, 2000);
}

// Iniciar reloj regresivo de promociones
let segundosRestantesPromo = (8 * 3600) + (45 * 60) + 30;
setInterval(() => {
    const elHoras = document.getElementById('promo-horas');
    const elMin = document.getElementById('promo-minutos');
    const elSeg = document.getElementById('promo-segundos');

    if (elHoras && elMin && elSeg && segundosRestantesPromo > 0) {
        segundosRestantesPromo--;
        const h = Math.floor(segundosRestantesPromo / 3600);
        const m = Math.floor((segundosRestantesPromo % 3600) / 60);
        const s = segundosRestantesPromo % 60;

        elHoras.textContent = h < 10 ? '0' + h : h;
        elMin.textContent = m < 10 ? '0' + m : m;
        elSeg.textContent = s < 10 ? '0' + s : s;
    }
}, 1000);

// --- FUNCIONES DE UBICACIÓN, HORARIO ACTUAL Y CONSULTA ---
function copiarDatoContacto(texto, boton) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(texto);
    }
    const original = boton.textContent;
    boton.textContent = '✅ ¡Copiado!';
    boton.style.borderColor = '#2ecc71';
    boton.style.color = '#2ecc71';

    setTimeout(() => {
        boton.textContent = original;
        boton.style.borderColor = '';
        boton.style.color = '';
    }, 2000);
}

// --- CALCULADORA DE TIEMPO DE LLEGADA ---
function calcularTiempoLlegada() {
    const sector = document.getElementById('select-sector-origen').value;
    const caja = document.getElementById('resultado-ruta-box');

    const rutas = {
        centro: '🚗 <strong>6 min en auto</strong> • 🚶 <strong>18 min a pie</strong><br>Ruta directa bajando por la calle principal hacia Plaza Elite.',
        vergel: '🚗 <strong>5 min en auto</strong> • 🚌 <strong>8 min en bus</strong><br>Acceso rápido por la Av. 12 de Abril con parqueadero frente al local.',
        mall: '🚗 <strong>12 min en auto</strong> • 🚌 <strong>18 min en bus</strong><br>Toma la avenida principal directo hacia el centro comercial.',
        yanuncay: '🚗 <strong>8 min en auto</strong> • 🚌 <strong>12 min en bus</strong><br>Sube por la Av. Solano hasta el redondel y gira a la derecha.',
        totoracocha: '🚗 <strong>10 min en auto</strong> • 🚌 <strong>15 min en bus</strong><br>Líneas de bus directas con parada a 1 cuadra de Plaza Elite.'
    };

    if (sector && rutas[sector]) {
        caja.innerHTML = rutas[sector];
        caja.style.borderColor = '#d4af37';
    } else {
        caja.innerHTML = '<span>Selecciona un sector para ver tiempos en auto, bus y referencia.</span>';
        caja.style.borderColor = '#444';
    }
}
// --- SISTEMA MAESTRO DE CAMBIO DE COLOR GLOBAL ---
const paletaColores = {
    '': '#d4af37',          // Dorado Elite
    'tema-rojo': '#e63946', // Rojo Barbería
    'tema-azul': '#3b82f6', // Azul VIP
    'tema-verde': '#10b981',// Verde Esmeralda
    'tema-cobre': '#f97316' // Naranja Cobre
};

function cambiarTema(nombreTema) {
    // 1. Quitar temas anteriores y poner el nuevo en el body
    document.body.classList.remove('tema-rojo', 'tema-azul', 'tema-verde', 'tema-cobre');
    if (nombreTema && paletaColores[nombreTema]) {
        document.body.classList.add(nombreTema);
    }

    // 2. Actualizar la variable CSS directamente en la raíz del documento
    const colorHex = paletaColores[nombreTema] || '#d4af37';
    document.documentElement.style.setProperty('--color-principal', colorHex);

    // 3. Forzar cambio también en elementos que tenían style="#d4af37" en el HTML
    document.querySelectorAll('[style]').forEach(el => {
        if (el.classList.contains('bolita-tema')) return; // No tocar las bolitas del menú
        const estilo = el.getAttribute('style');
        if (estilo && (estilo.includes('212, 175, 55') || estilo.includes('#d4af37') || el.dataset.tieneColorTema)) {
            el.dataset.tieneColorTema = '1';
            if (el.style.borderColor) el.style.borderColor = colorHex;
            if (el.style.color) el.style.color = colorHex;
            if (el.style.backgroundColor) el.style.backgroundColor = colorHex;
        }
    });

    // 4. Guardar elección en el navegador para todas las páginas
    localStorage.setItem('temaBarberiaElite', nombreTema);
}cv
// Ejecutar automáticamente al abrir index.php, registro.php, inicio.php o admin.php
window.addEventListener('DOMContentLoaded', () => {
    const temaGuardado = localStorage.getItem('temaBarberiaElite') || '';
    cambiarTema(temaGuardado);
});