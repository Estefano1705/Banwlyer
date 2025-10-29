<?php
include_once 'header.php';
$pagina = getUnternehmen();
?>
<style>
    .img-fluid {
        max-width: 300px;
        max-height: 300px; /* Limita la altura máxima de las imágenes */
        object-fit: contain; /* Ajusta el contenido de las imágenes sin deformarlas */
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3); /* Sombra más pronunciada (gruesa y más oscura) */
    }

    .row {
        display: flex;
        flex-wrap: wrap; /* Permite que las columnas se ajusten en pantallas pequeñas */
        justify-content: center; /* Alinea horizontalmente las columnas */
        align-items: center; /* Alinea verticalmente al centro */
        text-align: center;
        gap: 10px; /* Espaciado entre columnas */

    }

    .wrappage {
        background-image: url('config/<?php echo $pagina['Fondo']; ?>');
        background-size: cover; /* Asegura que el fondo cubra todo el espacio */
        background-position: center; /* Centra la imagen de fondo */
        background-repeat: no-repeat; /* Evita que la imagen se repita */
        width: 100%; /* Ocupa todo el ancho del contenedor */
        min-height: 100vh; /* Al menos la altura completa del viewport */
    }

    #topbar {
        background: unset;
    }

    /* Fondo alternativo para pantallas más pequeñas (móviles) */
    @media (max-width: 576px) {
        .wrappage {
            background-image: url('config/<?php echo $pagina['FondoMobil']; ?>');
        }
    }


    /* Columna ocupa 100% en pantallas pequeñas */
    .col-12 {
        flex: 0 0 100%;
        max-width: 100%;
    }

    .col-12, .col-sm-6 {
        margin-bottom: 20px; /* Añade espacio inferior entre las columnas */
    }
    .col-10 {
        flex: 0 0 83.33%; /* Tamaño del 83.33% (col-10) */
        max-width: 83.33%;
    }


    /* Columna ocupa el 50% en pantallas medianas hacia arriba */
    @media (min-width: 576px) {
        .col-sm-6 {
            flex: 0 0 calc(50% - 10px); /* Resta espacio para el gap */
            max-width: calc(50% - 10px); /* Considera el espacio entre columnas */
        }
    }

    /* Para centrar completamente la tarjeta en la pantalla */
    .col-sm-8 {
        margin: 4rem 0;
    }

    /* Aplicar algo de margen a las tarjetas para que no queden pegadas */
    .card {
        padding: 6rem 2rem;
        border: 1px solid #ddd;
        border-radius: 5px;
        display: flex; /* Convierte la tarjeta en un contenedor flex */
        flex-direction: column; /* Elementos dentro de la tarjeta dispuestos en columna */
        justify-content: center; /* Alinea los elementos verticalmente */
        align-items: center; /* Asegura que el contenido esté centrado */
        background-color: #ffffffc7;
    }
</style>
<div class="row justify-content-center">
    <div class="col-sm-8 col-10">
        <div class="card">
            <?php foreach ($pagina['Textos'] as $index => $texto): ?>
                <div class="row mb-4 align-items-center">
                    <?php
                        // Asegura que exista una imagen en Logos en esa posición
                        $imagen = isset($pagina['Logos'][$index]['imagen']) ? $pagina['Logos'][$index]['imagen'] : 'ruta/imagen_por_defecto.jpg';
                    ?>
            
                    <?php if ($index % 2 == 0): ?>
                        <div class="col-sm-6 col-12">
                            <img src="config/<?php echo $imagen; ?>" class="img-fluid" alt="Responsive image">
                        </div>
                        <div class="col-sm-6 col-12">
                            <h2 style="margin: 1rem;"><b><?php echo htmlspecialchars($texto['Titulo']); ?></b></h2>
                            <p><?php echo nl2br(htmlspecialchars($texto['Descripcion'])); ?></p>
                        </div>
                    <?php else: ?>
                        <div class="col-sm-6 col-12 order-sm-2">
                            <img src="config/<?php echo $imagen; ?>" class="img-fluid" alt="Responsive image">
                        </div>
                        <div class="col-sm-6 col-12 order-sm-1">
                            <h2 style="margin: 1rem;"><b><?php echo htmlspecialchars($texto['Titulo']); ?></b></h2>
                            <p><?php echo nl2br(htmlspecialchars($texto['Descripcion'])); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

        </div>
    </div>
</div>


<?php
include_once 'footer.php';
?>
