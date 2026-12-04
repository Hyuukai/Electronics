
<?php

require_once __DIR__ . '/config/database.php';

try {

    $consulta = $pdo->query("
        SELECT *
        FROM vista_catalogo_productos
        ORDER BY marca, modelo, codigo
    ");

    $productos = $consulta->fetchAll();

} catch (PDOException $e) {

    error_log('Error al consultar catalogo: ' . $e->getMessage());

    $productos = [];
    $errorCatalogo = true;
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ferrada Electronics - Laptops</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <!-- NAVEGACION -->
    <header>

        <div class="nav wrap">

            <a href="#inicio" class="logo">

                <img src="logo.png" alt="Logo Ferrada Electronics">

                <strong>Ferrada</strong>
                <span>Electronics</span>

            </a>

            <nav aria-label="Navegación principal">

                <ul>

                    <li><a href="#inicio">Inicio</a></li>
                    <li><a href="#catalogo">Catálogo</a></li>
                    <li><a href="#contactos">Contactos</a></li>
                    <li><a href="#politica">Política</a></li>

                </ul>

            </nav>

        </div>

    </header>


    <main>

        <!-- PORTADA -->
        <section class="portada" id="inicio">

            <div class="wrap portada-grid">

                <div class="contenido-portada">

                    <p class="subtitulo">NOTEBOOKS</p>

                    <h1>
                        Ferrada<br>
                        Electronics
                    </h1>

                    <p class="descripcion">
                        Tecnología que impulsa tu futuro.
                    </p>

                    <div class="botones">

                        <a class="btn b1" href="#catalogo">
                            Explorar catálogo
                        </a>

                        <a class="btn b2" href="#contactos">
                            Consultar ofertas
                        </a>

                    </div>

                </div>

            </div>

        </section>


        <!-- CATALOGO -->
        <section id="catalogo">

            <div class="wrap">

                <h2>Catálogo</h2>

                <p class="sub">
                    <?= count($productos) ?>
                    configuraciones disponibles en nuestro catálogo.
                </p>


                <div class="catalogo-layout">


                    <!-- FILTROS -->
                    <aside class="filtros" aria-label="Filtros del catálogo">

                        <form class="form-filtros" id="form-filtros">


                            <!-- FILTRO DE PRECIO -->
                            <details open>

                                <summary>Precio máximo (USD)</summary>

                                <div class="opciones">

                                    <input
                                        type="range"
                                        id="filtro-precio"
                                        name="precio"
                                        min="400"
                                        max="1200"
                                        step="25"
                                        value="1200"
                                        aria-label="Precio máximo en dólares"
                                    >

                                    <span
                                        class="texto-precio"
                                        id="texto-precio"
                                    >
                                        Hasta USD 1,200
                                    </span>

                                </div>

                            </details>


                            <!-- FILTRO DE PROCESADOR -->
                            <details>

                                <summary>Procesador</summary>

                                <div class="opciones">

                                    <label>
                                        <input type="checkbox" name="procesador" value="Core i5">
                                        Core i5
                                    </label>

                                    <label>
                                        <input type="checkbox" name="procesador" value="Core i7">
                                        Core i7
                                    </label>

                                    <label>
                                        <input type="checkbox" name="procesador" value="Ryzen 5">
                                        Ryzen 5
                                    </label>

                                    <label>
                                        <input type="checkbox" name="procesador" value="Ryzen 7">
                                        Ryzen 7
                                    </label>

                                </div>

                            </details>


                            <!-- FILTRO DE RAM -->
                            <details>

                                <summary>Memoria RAM</summary>

                                <div class="opciones">

                                    <label>
                                        <input type="checkbox" name="ram" value="8">
                                        8 GB
                                    </label>

                                    <label>
                                        <input type="checkbox" name="ram" value="16">
                                        16 GB
                                    </label>

                                    <label>
                                        <input type="checkbox" name="ram" value="32">
                                        32 GB
                                    </label>

                                </div>

                            </details>


                            <!-- FILTRO DE ALMACENAMIENTO -->
                            <details>

                                <summary>Almacenamiento</summary>

                                <div class="opciones">

                                    <label>
                                        <input type="checkbox" name="ssd" value="256">
                                        SSD 256 GB
                                    </label>

                                    <label>
                                        <input type="checkbox" name="ssd" value="512">
                                        SSD 512 GB
                                    </label>

                                    <label>
                                        <input type="checkbox" name="ssd" value="1024">
                                        SSD 1 TB
                                    </label>

                                </div>

                            </details>


                            <!-- FILTRO DE DISPONIBILIDAD -->
                            <details open>

                                <summary>Disponibilidad</summary>

                                <div class="opciones">

                                    <label>
                                        <input type="checkbox" name="stock" value="si">
                                        Solo en stock
                                    </label>

                                </div>

                            </details>


                            <button
                                type="reset"
                                class="limpiar-filtros"
                            >
                                Limpiar filtros
                            </button>


                        </form>

                    </aside>


                    <!-- TARJETAS DE PRODUCTOS -->
                    <div class="grid">


                        <?php foreach ($productos as $producto): ?>

                            <?php

                                $codigo = $producto['codigo'];

                                $nombre = $producto['nombre_producto'];

                                $marca = $producto['marca'];

                                $modelo = $producto['modelo'];

                                $precio = (float) $producto['precio'];

                                $moneda = $producto['moneda'];

                                $stock = (int) $producto['stock_disponible'];


                                // PROCESADOR
                                $procesador = trim(
                                    ($producto['procesador'] ?? '') .
                                    (
                                        !empty($producto['generacion'])
                                        ? ' - Generacion ' . $producto['generacion']
                                        : ''
                                    )
                                );


                                // RAM
                                $ram = $producto['ram_gb'];


                                // ALMACENAMIENTO
                                $capacidad = (int) $producto['capacidad_gb'];

                                if ($capacidad >= 1024 && $capacidad % 1024 === 0) {

                                    $almacenamiento = ($capacidad / 1024) . ' TB';

                                } else {

                                    $almacenamiento = $capacidad . ' GB';

                                }


                                $tipoDisco = $producto['tipo_disco'] ?? null;

                                $almacenamientoTexto = $tipoDisco
                                    ? $tipoDisco . ' ' . $almacenamiento
                                    : $almacenamiento . ' - Tipo pendiente';


                                // DISPONIBILIDAD
                                $claseStock = $stock <= 0
                                    ? 'stock out'
                                    : ($stock <= 3 ? 'stock low' : 'stock');


                                if ($stock <= 0) {

                                    $textoStock = 'Sin stock';

                                } elseif ($stock === 1) {

                                    $textoStock = '1 unidad disponible';

                                } else {

                                    $textoStock = $stock . ' unidades disponibles';

                                }


                                // WHATSAPP
                                $mensaje = "Hola, quiero consultar por {$nombre}. Codigo: {$codigo}.";

                                $whatsapp = 'https://wa.me/59169793327?text='
                                    . rawurlencode($mensaje);

                            ?>


                            <article
                                class="card"
                                data-precio="<?= htmlspecialchars((string)$precio, ENT_QUOTES, 'UTF-8') ?>"
                            >


                                <!-- IMAGEN -->
                                <div class="ph">

                                    <div class="ph-placeholder">

                                        <span>Imagen no disponible</span>

                                    </div>

                                </div>


                                <div class="in">


                                    <!-- MARCA -->
                                    <span class="brand">

                                        <?= htmlspecialchars($marca, ENT_QUOTES, 'UTF-8') ?>

                                    </span>


                                    <!-- NOMBRE -->
                                    <h3>

                                        <?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>

                                    </h3>


                                    <!-- CODIGO -->
                                    <span class="sku">

                                        Código:
                                        <?= htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8') ?>

                                    </span>


                                    <!-- ESPECIFICACIONES -->
                                    <ul class="spec">


                                        <?php if (!empty($procesador)): ?>

                                            <li>
                                                ⚙
                                                <?= htmlspecialchars($procesador, ENT_QUOTES, 'UTF-8') ?>
                                            </li>

                                        <?php endif; ?>


                                        <?php if ($ram !== null): ?>

                                            <li>
                                                ▤ <?= (int)$ram ?> GB RAM
                                            </li>

                                        <?php endif; ?>


                                        <li>

                                            ◫
                                            <?= htmlspecialchars($almacenamientoTexto, ENT_QUOTES, 'UTF-8') ?>

                                        </li>


                                    </ul>


                                    <!-- PRECIO -->
                                    <div class="price">

                                        <?= htmlspecialchars($moneda, ENT_QUOTES, 'UTF-8') ?>

                                        <?= number_format($precio, 2, '.', ',') ?>

                                    </div>


                                    <!-- STOCK -->
                                    <div class="<?= $claseStock ?>">

                                        <?= htmlspecialchars($textoStock, ENT_QUOTES, 'UTF-8') ?>

                                    </div>


                                    <!-- BOTONES -->
                                    <div class="acts">


                                        <a class="btn b2" href="#contactos">

                                            Consultar

                                        </a>


                                        <a
                                            class="btn b1"
                                            href="<?= htmlspecialchars($whatsapp, ENT_QUOTES, 'UTF-8') ?>"
                                            target="_blank"
                                            rel="noopener"
                                        >

                                            Pedir por WhatsApp

                                        </a>


                                    </div>


                                </div>


                            </article>


                        <?php endforeach; ?>


                    </div>


                </div>

            </div>

        </section>


        <!-- BENEFICIOS -->
        <section class="beneficios">

            <div class="wrap why">

                <div>
                    <b>Calidad garantizada</b>
                    <p>Equipos originales con garantía del fabricante.</p>
                </div>

                <div>
                    <b>Experiencia técnica</b>
                    <p>Te asesoramos según tu trabajo o estudio.</p>
                </div>

                <div>
                    <b>Compra segura</b>
                    <p>Confirmamos tu pedido y stock antes del pago.</p>
                </div>

                <div>
                    <b>Soporte cercano</b>
                    <p>Atención directa por WhatsApp.</p>
                </div>

            </div>

        </section>

    </main>


    <!-- FOOTER -->
    <footer>

        <div class="wrap">

            <div class="fg">


                <div>

                    <a href="#inicio" class="logo">

                        <img src="logo.png" alt="Logo Ferrada Electronics">

                        <strong>Ferrada</strong>
                        <span>Electronics</span>

                    </a>

                    <p>Tecnología que impulsa tu futuro.</p>

                </div>


                <div id="contactos">

                    <h4>Contactos</h4>

                    <ul>

                        <li>La Paz, Bolivia</li>

                        <li>WhatsApp:</li>

                        <li>ventas@ferradaelectronics.</li>

                    </ul>

                </div>


                <div id="politica">

                    <h4>Política</h4>

                    <ul>

                        <li>Términos y condiciones</li>

                        <li>Política de privacidad</li>

                        <li>Garantía y devoluciones</li>

                    </ul>

                </div>


            </div>


            <div class="legal">

                © 2026 Ferrada Electronics.
                Precios y disponibilidad sujetos a confirmación.

            </div>


        </div>

    </footer>


    <!-- WHATSAPP FLOTANTE -->
    <a
        class="wa"
        href="https://wa.me/59169793327"
        target="_blank"
        rel="noopener"
        aria-label="WhatsApp"
    >

        <img src="WhatsApp.svg" alt="WhatsApp">

    </a>


    <!-- JAVASCRIPT DEL FILTRO DE PRECIO -->
    <script>

    document.addEventListener('DOMContentLoaded', function () {

        const filtroPrecio = document.getElementById('filtro-precio');

        const textoPrecio = document.getElementById('texto-precio');

        const formulario = document.getElementById('form-filtros');


        if (!filtroPrecio || !textoPrecio) {

            return;

        }


        function aplicarFiltroPrecio() {

            const precioMaximo = Number(filtroPrecio.value);


            textoPrecio.textContent =
                'Hasta USD ' + precioMaximo.toLocaleString('en-US');


            const tarjetas = document.querySelectorAll('#catalogo .grid .card');


            tarjetas.forEach(function (tarjeta) {

                const precioProducto = Number(tarjeta.dataset.precio);

                tarjeta.hidden = precioProducto > precioMaximo;

            });

        }


        filtroPrecio.addEventListener('input', aplicarFiltroPrecio);


        // RESTABLECER FILTRO
        formulario.addEventListener('reset', function () {

            requestAnimationFrame(aplicarFiltroPrecio);

        });


        // ESTADO INICIAL
        aplicarFiltroPrecio();


    });

    </script>


</body>

</html>
