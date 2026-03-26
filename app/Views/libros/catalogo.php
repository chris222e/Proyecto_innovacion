<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Libros - I.E. Chinchaysuyo</title>
    <link href="<?= base_url('css/catalogo.css') ?>" rel="stylesheet">
</head>
<body>

<!-- HEADER -->
<div class="header">
    <!-- Escudo SVG del colegio (simplificado con los colores institucionales) -->
    <svg class="escudo" viewBox="0 0 80 96" xmlns="http://www.w3.org/2000/svg">
        <!-- Borde dorado -->
        <path d="M4,4 L76,4 L76,70 Q40,94 4,70 Z" fill="#c8a020" />
        <!-- Fondo blanco superior -->
        <path d="M10,10 L70,10 L70,42 L10,42 Z" fill="white" />
        <!-- Fondo rojo inferior -->
        <path d="M10,42 L70,42 L70,68 Q40,86 10,68 Z" fill="#c0392b" />
        <!-- Texto IE -->
        <text x="40" y="28" text-anchor="middle" font-size="9" font-weight="800" fill="#1a2a6c" font-family="Arial">I.E.</text>
        <text x="40" y="38" text-anchor="middle" font-size="7" font-weight="700" fill="#1a2a6c" font-family="Arial">CHINCHAYSUYO</text>
        <!-- Símbolo dorado (sol inca simplificado) -->
        <circle cx="40" cy="58" r="10" fill="none" stroke="#c8a020" stroke-width="1.5"/>
        <line x1="40" y1="44" x2="40" y2="48" stroke="#c8a020" stroke-width="1.5"/>
        <line x1="40" y1="68" x2="40" y2="72" stroke="#c8a020" stroke-width="1.5"/>
        <line x1="26" y1="58" x2="30" y2="58" stroke="#c8a020" stroke-width="1.5"/>
        <line x1="50" y1="58" x2="54" y2="58" stroke="#c8a020" stroke-width="1.5"/>
        <line x1="30" y1="48" x2="33" y2="51" stroke="#c8a020" stroke-width="1.5"/>
        <line x1="47" y1="65" x2="50" y2="68" stroke="#c8a020" stroke-width="1.5"/>
        <line x1="50" y1="48" x2="47" y2="51" stroke="#c8a020" stroke-width="1.5"/>
        <line x1="33" y1="65" x2="30" y2="68" stroke="#c8a020" stroke-width="1.5"/>
    </svg>
    <div class="header-info">
        <h1>I.E. Chinchaysuyo</h1>
        <h2>Biblioteca Escolar</h2>
        <p>Sistema de Gestión de Libros</p>
    </div>
</div>

<!-- CONTENIDO -->
<div class="container">

    <div class="section-header">
        <div>
            <h2 class="section-title">Catálogo de Libros</h2>
            <p class="section-subtitle">Gestiona préstamos y devoluciones de la colección escolar</p>
        </div>
        <span class="total-badge">📚 28 libros en total</span>
    </div>

    <!-- FILTROS POR GRADO -->
    <div class="filtros">
        <button class="filtro-btn activo" onclick="filtrar('todos', this)">Todos</button>
        <button class="filtro-btn" onclick="filtrar('1', this)">1° Secundaria</button>
        <button class="filtro-btn" onclick="filtrar('2', this)">2° Secundaria</button>
        <button class="filtro-btn" onclick="filtrar('3', this)">3° Secundaria</button>
        <button class="filtro-btn" onclick="filtrar('4', this)">4° Secundaria</button>
        <button class="filtro-btn" onclick="filtrar('5', this)">5° Secundaria</button>
    </div>

    <div class="books-grid" id="booksGrid">

        <!-- ===== 1° SECUNDARIA ===== -->

        <div class="book-card" data-grado="1">
            <div class="book-cover" style="background: linear-gradient(135deg, #ddeeff, #b8ccee);">
                📐
                <span class="grado-tag">1°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Matemática 1° Secundaria</h3>
                <p class="book-subject">📘 Matemática</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#001</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">1° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">6 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">6</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(1)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(1)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(1)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="1">
            <div class="book-cover" style="background: linear-gradient(135deg, #f0e8ff, #d8c0f0);">
                📝
                <span class="grado-tag">1°</span>
                <span class="badge prestado">✗ Prestado</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Comunicación 1° Secundaria</h3>
                <p class="book-subject">📗 Comunicación</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#002</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">1° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">5 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value rojo">0</span></div>
                </div>
                <div class="prestado-info">
                    <div class="pi-label">👤 Prestado a:</div>
                    <div class="pi-nombre">Ana Torres Quispe</div>
                    <div class="pi-fecha">📅 Devuelve: 01/04/2026</div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(2)" disabled>📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(2)">📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(2)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="1">
            <div class="book-cover" style="background: linear-gradient(135deg, #ddf5e8, #b8e0c8);">
                🔬
                <span class="grado-tag">1°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Ciencia y Tecnología 1°</h3>
                <p class="book-subject">🔭 Ciencias</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#003</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">1° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">5 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">4</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(3)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(3)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(3)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="1">
            <div class="book-cover" style="background: linear-gradient(135deg, #fff0dd, #f0d8b0);">
                🏛️
                <span class="grado-tag">1°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Historia, Geografía y Economía 1°</h3>
                <p class="book-subject">🗺️ Sociales</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#004</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">1° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">6 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">6</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(4)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(4)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(4)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="1">
            <div class="book-cover" style="background: linear-gradient(135deg, #ffeedd, #f0c8a0);">
                🌐
                <span class="grado-tag">1°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Inglés 1° Secundaria</h3>
                <p class="book-subject">🗣️ Inglés</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#005</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">1° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">4 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">3</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(5)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(5)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(5)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <!-- ===== 2° SECUNDARIA ===== -->

        <div class="book-card" data-grado="2">
            <div class="book-cover" style="background: linear-gradient(135deg, #ddeeff, #b8ccee);">
                📐
                <span class="grado-tag">2°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Matemática 2° Secundaria</h3>
                <p class="book-subject">📘 Matemática</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#006</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">2° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">6 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">5</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(6)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(6)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(6)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="2">
            <div class="book-cover" style="background: linear-gradient(135deg, #f0e8ff, #d8c0f0);">
                📝
                <span class="grado-tag">2°</span>
                <span class="badge prestado">✗ Prestado</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Comunicación 2° Secundaria</h3>
                <p class="book-subject">📗 Comunicación</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#007</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">2° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">5 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value rojo">1</span></div>
                </div>
                <div class="prestado-info">
                    <div class="pi-label">👤 Prestado a:</div>
                    <div class="pi-nombre">Carlos Mamani Flores</div>
                    <div class="pi-fecha">📅 Devuelve: 30/03/2026</div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(7)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(7)">📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(7)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="2">
            <div class="book-cover" style="background: linear-gradient(135deg, #ddf5e8, #b8e0c8);">
                🔬
                <span class="grado-tag">2°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Ciencia y Tecnología 2°</h3>
                <p class="book-subject">🔭 Ciencias</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#008</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">2° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">5 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">5</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(8)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(8)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(8)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="2">
            <div class="book-cover" style="background: linear-gradient(135deg, #fff0dd, #f0d8b0);">
                🏛️
                <span class="grado-tag">2°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Historia, Geografía y Economía 2°</h3>
                <p class="book-subject">🗺️ Sociales</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#009</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">2° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">6 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">4</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(9)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(9)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(9)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="2">
            <div class="book-cover" style="background: linear-gradient(135deg, #ffeedd, #f0c8a0);">
                🌐
                <span class="grado-tag">2°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Inglés 2° Secundaria</h3>
                <p class="book-subject">🗣️ Inglés</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#010</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">2° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">4 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">4</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(10)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(10)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(10)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <!-- ===== 3° SECUNDARIA ===== -->

        <div class="book-card" data-grado="3">
            <div class="book-cover" style="background: linear-gradient(135deg, #ddeeff, #b8ccee);">
                📐
                <span class="grado-tag">3°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Matemática 3° Secundaria</h3>
                <p class="book-subject">📘 Matemática</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#011</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">3° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">6 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">5</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(11)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(11)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(11)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="3">
            <div class="book-cover" style="background: linear-gradient(135deg, #f0e8ff, #d8c0f0);">
                📝
                <span class="grado-tag">3°</span>
                <span class="badge prestado">✗ Prestado</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Comunicación 3° Secundaria</h3>
                <p class="book-subject">📗 Comunicación</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#012</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">3° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">5 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value rojo">0</span></div>
                </div>
                <div class="prestado-info">
                    <div class="pi-label">👤 Prestado a:</div>
                    <div class="pi-nombre">Juan Pérez García</div>
                    <div class="pi-fecha">📅 Devuelve: 28/03/2026</div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(12)" disabled>📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(12)">📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(12)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="3">
            <div class="book-cover" style="background: linear-gradient(135deg, #ddf5e8, #b8e0c8);">
                🔬
                <span class="grado-tag">3°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Ciencia y Tecnología 3°</h3>
                <p class="book-subject">🔭 Ciencias</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#013</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">3° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">5 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">4</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(13)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(13)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(13)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="3">
            <div class="book-cover" style="background: linear-gradient(135deg, #fff0dd, #f0d8b0);">
                🏛️
                <span class="grado-tag">3°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Historia del Perú 3°</h3>
                <p class="book-subject">🗺️ Sociales</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#014</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">3° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">6 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">3</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(14)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(14)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(14)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="3">
            <div class="book-cover" style="background: linear-gradient(135deg, #ffeedd, #f0c8a0);">
                🌐
                <span class="grado-tag">3°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Inglés 3° Secundaria</h3>
                <p class="book-subject">🗣️ Inglés</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#015</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">3° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">4 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">2</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(15)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(15)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(15)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <!-- ===== 4° SECUNDARIA ===== -->

        <div class="book-card" data-grado="4">
            <div class="book-cover" style="background: linear-gradient(135deg, #ddeeff, #b8ccee);">
                📐
                <span class="grado-tag">4°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Matemática 4° Secundaria</h3>
                <p class="book-subject">📘 Matemática</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#016</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">4° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">6 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">6</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(16)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(16)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(16)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="4">
            <div class="book-cover" style="background: linear-gradient(135deg, #f0e8ff, #d8c0f0);">
                📝
                <span class="grado-tag">4°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Comunicación 4° Secundaria</h3>
                <p class="book-subject">📗 Comunicación</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#017</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">4° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">5 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">5</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(17)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(17)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(17)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="4">
            <div class="book-cover" style="background: linear-gradient(135deg, #ddf5e8, #b8e0c8);">
                🔬
                <span class="grado-tag">4°</span>
                <span class="badge prestado">✗ Prestado</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Ciencia y Tecnología 4°</h3>
                <p class="book-subject">🔭 Ciencias</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#018</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">4° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">5 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value rojo">2</span></div>
                </div>
                <div class="prestado-info">
                    <div class="pi-label">👤 Prestado a:</div>
                    <div class="pi-nombre">Lucía Ramos Condori</div>
                    <div class="pi-fecha">📅 Devuelve: 02/04/2026</div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(18)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(18)">📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(18)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="4">
            <div class="book-cover" style="background: linear-gradient(135deg, #fff0dd, #f0d8b0);">
                🏛️
                <span class="grado-tag">4°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Historia del Perú 4°</h3>
                <p class="book-subject">🗺️ Sociales</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#019</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">4° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">6 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">6</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(19)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(19)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(19)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="4">
            <div class="book-cover" style="background: linear-gradient(135deg, #ffeedd, #f0c8a0);">
                🌐
                <span class="grado-tag">4°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Inglés 4° Secundaria</h3>
                <p class="book-subject">🗣️ Inglés</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#020</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">4° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">4 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">4</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(20)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(20)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(20)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <!-- ===== 5° SECUNDARIA ===== -->

        <div class="book-card" data-grado="5">
            <div class="book-cover" style="background: linear-gradient(135deg, #ddeeff, #b8ccee);">
                📐
                <span class="grado-tag">5°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Matemática 5° Secundaria</h3>
                <p class="book-subject">📘 Matemática</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#021</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">5° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">6 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">6</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(21)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(21)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(21)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="5">
            <div class="book-cover" style="background: linear-gradient(135deg, #f0e8ff, #d8c0f0);">
                📝
                <span class="grado-tag">5°</span>
                <span class="badge prestado">✗ Prestado</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Comunicación 5° Secundaria</h3>
                <p class="book-subject">📗 Comunicación</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#022</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">5° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">5 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value rojo">1</span></div>
                </div>
                <div class="prestado-info">
                    <div class="pi-label">👤 Prestado a:</div>
                    <div class="pi-nombre">Diego Huanca López</div>
                    <div class="pi-fecha">📅 Devuelve: 05/04/2026</div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(22)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(22)">📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(22)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="5">
            <div class="book-cover" style="background: linear-gradient(135deg, #ddf5e8, #b8e0c8);">
                🔬
                <span class="grado-tag">5°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Ciencia y Tecnología 5°</h3>
                <p class="book-subject">🔭 Ciencias</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#023</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">5° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">5 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">5</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(23)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(23)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(23)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="5">
            <div class="book-cover" style="background: linear-gradient(135deg, #fff0dd, #f0d8b0);">
                🏛️
                <span class="grado-tag">5°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Historia del Perú 5°</h3>
                <p class="book-subject">🗺️ Sociales</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#024</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">5° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">6 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">6</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(24)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(24)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(24)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="5">
            <div class="book-cover" style="background: linear-gradient(135deg, #ffeedd, #f0c8a0);">
                🌐
                <span class="grado-tag">5°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Inglés 5° Secundaria</h3>
                <p class="book-subject">🗣️ Inglés</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#025</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">5° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">4 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">4</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(25)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(25)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(25)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="5">
            <div class="book-cover" style="background: linear-gradient(135deg, #ffe8f0, #f0b8cc);">
                ➕
                <span class="grado-tag">5°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Educación para el Trabajo 5°</h3>
                <p class="book-subject">🛠️ EPT</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#026</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">5° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">4 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">4</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(26)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(26)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(26)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="4">
            <div class="book-cover" style="background: linear-gradient(135deg, #ffe8f0, #f0b8cc);">
                ➕
                <span class="grado-tag">4°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Educación para el Trabajo 4°</h3>
                <p class="book-subject">🛠️ EPT</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#027</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">4° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">4 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">4</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(27)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(27)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(27)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

        <div class="book-card" data-grado="1">
            <div class="book-cover" style="background: linear-gradient(135deg, #ffe8f0, #f0b8cc);">
                🎨
                <span class="grado-tag">1°</span>
                <span class="badge disponible">✓ Disponible</span>
            </div>
            <div class="book-body">
                <h3 class="book-title">Arte y Cultura 1° Secundaria</h3>
                <p class="book-subject">🎭 Arte</p>
                <div class="book-info">
                    <div class="info-item"><span class="info-label">Código</span><span class="info-value">#028</span></div>
                    <div class="info-item"><span class="info-label">Grado</span><span class="info-value">1° Sec.</span></div>
                    <div class="info-item"><span class="info-label">Stock</span><span class="info-value">5 ejemplares</span></div>
                    <div class="info-item"><span class="info-label">Disponibles</span><span class="info-value verde">5</span></div>
                </div>
                <div class="btn-group">
                    <button class="btn btn-prestar" onclick="prestarLibro(28)">📤 Prestar Libro</button>
                    <button class="btn btn-devolver" onclick="devolverLibro(28)" disabled>📥 Devolver Libro</button>
                    <button class="btn btn-estado" onclick="verEstado(28)">🔍 Ver Estado</button>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    function filtrar(grado, btn) {
        // Actualizar botones activos
        document.querySelectorAll('.filtro-btn').forEach(b => b.classList.remove('activo'));
        btn.classList.add('activo');

        // Mostrar/ocultar tarjetas
        document.querySelectorAll('.book-card').forEach(card => {
            if (grado === 'todos' || card.dataset.grado === grado) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    function prestarLibro(id) {
        alert('📤 Prestar libro #' + id);
        // window.location.href = "<?= base_url('libros/prestar/') ?>" + id;
    }

    function devolverLibro(id) {
        alert('📥 Devolver libro #' + id);
        // window.location.href = "<?= base_url('libros/devolver/') ?>" + id;
    }

    function verEstado(id) {
        alert('🔍 Ver estado libro #' + id);
        // window.location.href = "<?= base_url('libros/estado/') ?>" + id;
    }
</script>

</body>
</html>