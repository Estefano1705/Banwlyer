<?php
include_once 'header.php';
?>
<style>

    .bg-slider-one-item {
        background: url(assets/images/categoria2.jpg) no-repeat !important;
        position: relative;
        background-size: cover !important;
        background-position: center;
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
        border-radius: 0 0 10px 10px; /* Redondea los bordes hacia el pie de la imagen */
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

    .choose-us h2 {
        margin-bottom: 0px;
        margin-top: 8px;
    }

    .choose-us .title-choose p {
        max-width: 100%;
    }

    .bg-slider-one-item:after {
        display: none !important;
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
    .mt-4 {
        margin-top: 3.5rem !important;
    }


</style>
<div id="produkte" class="container container-ver2 space-30">
    <div class="title-text-v2">
        <h3 class="mt-4">Aceite</h3>
    </div>
    <div class="row mt-4">
        <!--End col-md-4-->
        <div class="col-md-4 col-sm-4">
            <a href="aceiteDescription.html" class="hover-images" title="aceite">
                <img class="img-responsive" src="assets/images/aceite%20de%20colza%20suiza.jpg" alt="aceite">
                <div class="product-title-overlay2">Aceite
                    <p>Fr. 7.00</p>
                </div>
            </a>
        </div>
        <div class="col-md-4 col-sm-4">
            <a href="aceiteDescription.html" class="hover-images" title="aceite">
                <img class="img-responsive" src="assets/images/aceite%20de%20colza%20suiza.jpg" alt="aceite">
                <div class="product-title-overlay2">Aceite
                    <p>Fr. 7.00</p>
                </div>
            </a>
        </div>
        <div class="col-md-4 col-sm-4">
            <a href="aceiteDescription.html" class="hover-images" title="aceite">
                <img class="img-responsive" src="assets/images/aceite%20de%20colza%20suiza.jpg" alt="aceite">
                <div class="product-title-overlay2">Aceite
                    <p>Fr. 7.00</p>
                </div>
            </a>
        </div>
        <div class="col-md-4 col-sm-4">
            <a href="aceiteDescription.html" class="hover-images" title="aceite">
                <img class="img-responsive" src="assets/images/aceite%20de%20colza%20suiza.jpg" alt="aceite">
                <div class="product-title-overlay2">Aceite
                    <p>Fr. 7.00</p>
                </div>
            </a>
        </div>
        <div class="col-md-4 col-sm-4">
            <a href="aceiteDescription.html" class="hover-images" title="aceite">
                <img class="img-responsive" src="assets/images/aceite%20de%20colza%20suiza.jpg" alt="aceite">
                <div class="product-title-overlay2">Aceite
                    <p>Fr. 7.00</p>
                </div>
            </a>
        </div>
        <div class="col-md-4 col-sm-4">
            <a href="aceiteDescription.html" class="hover-images" title="aceite">
                <img class="img-responsive" src="assets/images/aceite%20de%20colza%20suiza.jpg" alt="aceite">
                <div class="product-title-overlay2">Aceite
                    <p>Fr. 7.00</p>
                </div>
            </a>
        </div>
        <!--End col-md-4-->
    </div>
</div>
<div class="space-50" style="margin-bottom: 0px !important; ">

    <video id="video-banner2"
           autoplay muted loop width="100%" height="auto">
        <source src="assets/images/categorias/colza.mp4" type="video/mp4">
        Tu navegador no soporta la reproducción de video.
    </video>

</div>
<?php
include_once 'footer.php';
?>
