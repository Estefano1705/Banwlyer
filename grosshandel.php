<?php
$pagePermission = 'GROSSHANDEL';
include_once 'header.php';
$post['array'] = true;
$productos = getProductos();
unset($post['array']);
$pagina = getGrosshandel();
?>
<style>
    #awe-page-loading {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: white; /* Fondo blanco */
        z-index: 9999; /* Siempre encima */
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .bg-slider-one-item:after {
        display: none !important;
    }

    @media (min-width: 1200px) {
        .featured-products.home_2 .products .product {
            width: 33.33%;
        }
    }

    @font-face {
        font-family: 'Montserrat';
    url('assets/font/Montserrat-Regular.ttf') format('truetype');
        font-weight: normal;
        font-style: normal;
    }

    @font-face {
        font-family: 'Montserrat';
    url('assets/font/Montserrat-Bold.ttf') format('truetype');
        font-weight: bold;
        font-style: normal;
    }

    * {
        font-family: 'Montserrat', sans-serif !important;
    }

    h1, h2, h3 {
        font-family: 'Montserrat', sans-serif !important;
        font-weight: bold !important;
    }

    .acc {
        color: black;
        font-family: 'Montserrat', sans-serif !important;
        font-weight: bold !important;
    }

    .acc i {
        font-size: 18px !important;
    }

    i.ti {
        font-size: 22px !important;
        color: black;
    }

    .color-ffff {
        color: #ffffff !important;
        padding: 10px 20px;
        background: rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(5px);
        border-radius: 10px;
        color: #fff;
        text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.6);
        z-index: 3;

    }

    .slider-dot-images {
        margin-bottom: 0px !important;
    }

    .bg-slider-one-item {
        background: url(assets/images/imagen4.jpg) no-repeat !important;
        position: relative;
        background-size: cover !important;
        background-position: center;

    }

    .slider-dot-images {
        position: relative;
        overflow: hidden; /* Asegúrate de ocultar cualquier cosa fuera del contenedor */
    }

    .slider-dot-images::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 14px; /* Controla la altura del desvanecimiento */
        background: linear-gradient(to bottom, white, transparent); /* Ajusta el color blanco o al tono del fondo */
        z-index: 1; /* Asegura que el degradado esté por encima de la imagen */
    }

    .slider-dot-images img {
        width: 100%; /* Asegúrate de que la imagen ocupe todo el ancho del contenedor */
        height: auto; /* Mantén sus proporciones */
        display: block; /* Corrige posibles problemas de espaciado */
    }


    .product-title-overlay {
        position: absolute;
        bottom: 0; /* Se sitúa en la parte baja del contenedor */
        width: 100%;
        padding: 10px 0;
        text-align: center;
        background: rgba(255, 255, 255, 0.3); /* Fondo semitransparente */
        backdrop-filter: blur(10px); /* Efecto de vidrio esmerilado */
        color: black; /* Color del texto */
        font-size: 17px;
        /*font-weight: bold;*/
        /*text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.5); !* Sombra del texto *!*/
        /*opacity: 0; !* Inicialmente oculto *!*/
        transition: all 0.3s ease; /* Animación suave */
        z-index: 1; /* Asegura que esté sobre la imagen */
        opacity: 1; /* Hacer visible */
        transform: translateY(0); /* Mover a su posición */
    }


    .product-title-overlay2 {
        position: absolute; /* Posición encima de la imagen */
        bottom: 0; /* Posicionado en la parte inferior */
        left: 0; /* Alineado al borde izquierdo */
        width: 100%; /* Ajusta al ancho de la imagen */
        box-sizing: border-box; /* Incluye el padding correctamente dentro del ancho */
        text-align: center; /* Centra el texto horizontalmente */
        background: rgba(255, 255, 255, 0.3); /* Fondo blanco semitransparente */
        backdrop-filter: blur(10px); /* Efecto vidrio esmerilado */
        color: black; /* Color del texto negro */
        font-size: 18px; /* Tamaño del texto */
        font-weight: bold; /* Texto en negrita */
        text-shadow: 1px 1px 5px rgba(255, 255, 255, 0.8); /* Sombra blanca */
        padding: 10px 0; /* Espaciado interno arriba/abajo */
        /*border-radius: 0 0 10px 10px; !* Redondea los bordes hacia el pie de la imagen *!*/
        z-index: 1; /* Coloca el título encima de la imagen */
    }

    .product-title-overlay2 p {
        font-size: 14px;
        font-weight: normal;
    }

    .hover-images img {
        width: 100%; /* Hace la imagen responsive */
        height: auto; /* Mantiene la proporción de la imagen */
        display: block; /* Elimina espacios blancos alrededor de la imagen */
        border-radius: 10px; /* Opcional: Bordes redondeados */
    }

    .hover-images {
        position: relative; /* Necesario para contener el título y la imagen dentro del mismo espacio */
        display: inline-block; /* Ajusta al tamaño natural de la imagen */
    }


    /* Contenedor del Banner */
    .privacy-policy-banner {
        position: fixed; /* Fijo en la ventana */
        bottom: 0; /* Aparece en la parte inferior */
        left: 0;
        width: 100%; /* Ocupa toda la anchura de la ventana */
        background: rgba(255, 255, 255, 0.9); /* Fondo blanco con transparencia */
        backdrop-filter: blur(10px); /* Efecto vidrio esmerilado */
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1); /* Sombra superior */
        padding: 20px; /* Espaciado interno general */
        font-family: Arial, sans-serif; /* Fuente legible */
        z-index: 1000; /* Siempre por encima del contenido principal */
    }

    /* Título del Banner */
    .privacy-title {
        font-size: 18px; /* Tamaño del título */
        color: #000; /* Color negro */
        font-weight: bold; /* Negrita */
        margin: 0 0 10px 0; /* Espaciado inferior */
        text-align: center; /* Centrado horizontal */
    }

    /* Descripción */
    .privacy-description {
        font-size: 14px; /* Tamaño del texto */
        color: #333; /* Color gris oscuro */
        margin: 0 0 15px 0; /* Espaciado inferior */
        text-align: center; /* Centrado */
    }

    /* Enlace */
    .learn-more {
        display: block; /* Ocupa una línea completa para ser visible */
        text-align: center; /* Centra el enlace */
        color: #007bff; /* Azul para el enlace */
        text-decoration: none; /* Sin subrayado */
        font-weight: bold; /* Negrita */
        margin-bottom: 15px; /* Espaciado inferior */
    }

    .learn-more:hover {
        color: #0056b3; /* Azul más oscuro al pasar el mouse */
        text-decoration: underline; /* Subrayado al pasar el mouse */
    }

    /* Contenedor de los botones */
    .buttons-container {
        display: flex; /* Alinea los botones horizontalmente */
        justify-content: center; /* Centra los botones dentro del espacio */
        gap: 10px; /* Espaciado entre los botones */
    }

    /* Estilos generales para los botones */
    .btn {
        height: auto;
        width: auto;
        padding: 14px 14px;
        font-size: 14px; /* Tamaño del texto */
        font-weight: bold; /* Negrita */
        border: none; /* Sin bordes */
        border-radius: 5px; /* Bordes redondeados */
        cursor: pointer; /* Icono de mano en el mouse */
        transition: background 0.3s ease; /* Transición suave en el fondo */
    }

    /* Botón "Aceptar" */
    .btn.accept {
        background: #007bff; /* Azul */
        color: white; /* Texto blanco */
    }

    .btn.accept:hover {
        background: #0056b3; /* Azul más oscuro */
    }

    /* Botón "Rechazar" */
    .btn.decline {
        background: #dc3545; /* Rojo */
        color: white; /* Texto blanco */
    }

    .btn.decline:hover {
        background: #b02a37; /* Rojo más oscuro */
    }
</style>
<style>

    .choose-us h2 {
        margin-bottom: 30px;
        margin-top: 20px;
    }

    .gross {
        .row {
            display: flex;
            justify-content: flex-end;
            text-align: left;
        }
    }

    li {
        margin-bottom: 20px;
    }

    @font-face {
        font-family: 'Montserrat';
    url('assets/font/Montserrat-Regular.ttf') format('truetype');
        font-weight: normal;
        font-style: normal;
    }

    @font-face {
        font-family: 'Montserrat';
    url('assets/font/Montserrat-Bold.ttf') format('truetype');
        font-weight: bold;
        font-style: normal;
    }

    .align-right {
        text-align: end !important;
    }

    .choose-us li i {
        margin-right: 10px;
        color: #80b435 !important;
        font-size: 40px !important;
    }

    .choose-us li {
        display: flex;
        align-items: center;
    }

    * {
        font-family: 'Montserrat', sans-serif !important;
    }

    h1, h2, h3 {
        font-family: 'Montserrat', sans-serif !important;
        font-weight: bold !important;
    }

    .acc {
        color: black;
        font-family: 'Montserrat', sans-serif !important;
        font-weight: bold !important;
    }

    .acc i {
        font-size: 18px !important;
    }

    i.ti {
        font-size: 22px !important;
        color: black;
    }


</style>
<div class="gross">
    <div class="container container-ver2 space-30">
        <div class="row">
            <div class="col-md-12">
                <div class="title-text-v2">
                    <h3>Grosshandel</h3>
                </div>
                <p>
                    <img src="config/<?php echo $pagina['Imagen'] ?>" loading="lazy"
                         alt="grosshandel" width="100%">
                </p>
            </div>
        </div>
    </div>
    <div class="choose-us">
        <div class="container container-ver2">
            <div class="title-choose ">
                <p style="max-width: 100%; margin-bottom: 30px; margin-top: 20px">
                    <?php echo $pagina['Descripcion'] ?>
                </p>
                <h3><?php echo $pagina['TituloSeccion1'] ?></h3>
                <p <?php echo $pagina['TextoSeccion1'] ?></p>
                <div class="align-center border-choose">
                    <div class="images">
                        <img src="assets/images/bg-border-center.png" alt="icon">
                    </div>
                    <!--End images-->
                </div>
                <h2> <?php echo $pagina['TituloSeccion2'] ?></h2>
                <ul>
                    <?php foreach ($pagina['CaracteristicasGrosshandel'] as $item): ?>
                        <li>
                            <i class="ti ti-<?php echo htmlspecialchars($item['Icono']); ?>"></i>
                            <?php echo htmlspecialchars($item['Descripcion']); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="align-center border-choose">
                    <div class="images">
                        <img src="assets/images/bg-border-center.png" alt="icon">
                    </div>
                    <!--End images-->
                </div>
                <h2> <?php echo $pagina['TituloSeccion3'] ?></h2>

                <ul>
                    <?php foreach ($pagina['Caracteristicas2Grosshandel'] as $item): ?>
                        <li>
                            <i class="ti ti-<?php echo htmlspecialchars($item['Icono']); ?>"></i>
                            <?php echo htmlspecialchars($item['Descripcion']); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="align-center border-choose">
                    <div class="images">
                        <img src="assets/images/bg-border-center.png" alt="icon">
                    </div>
                    <!--End images-->
                </div>
                <h3> <?php echo $pagina['TituloSeccion4'] ?></h3>
                <p> <?php echo $pagina['TextoSeccion4'] ?></p>
            </div>

        </div>
    </div>
</div>
<div id="produkte" class="container container-ver2 space-30">
    <div class="title-text-v2">
        <h3 style="margin-top: 20px">Produktezubereitung</h3>
    </div>
    <div class="row">

        <?php
        foreach ($productos as $producto) : ?>

            <div class="col-md-4 col-sm-4">
                <a class="hover-images" href="articulo.php?id=<?php echo $producto['idDeProducto'] ?>">
                    <img class="img-responsive" src="config/<?php echo $producto['imagenDeProducto'] ?>"
                         alt="<?php echo $producto['nombreDeProducto'] ?>">
                    <div class="product-title-overlay2"><?php echo $producto['nombreDeProducto'] ?>
                        <p style="font-size: 1.9rem">Fr. <?php if (esMayorista()) {
                                $precio = $producto['precioMayorista'];
                            } else {
                                $precio = $producto['precioNormal'];
                            }
                            echo $precio; ?></p>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
        <!--End col-md-4-->
    </div>
</div>
<?php
include_once 'footer.php';
?>
