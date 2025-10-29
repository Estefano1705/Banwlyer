
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css"/>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css"/>
    <link rel="stylesheet" type="text/css" href="assets/vendor/owl-slider.css"/>
    <link rel="stylesheet" type="text/css" href="assets/vendor/settings.css"/>
    <link rel="stylesheet" type="text/css" href="assets/vendor/slick.css"/>
    <link rel="shortcut icon" href="assets/images/Logo.ico"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <script type="text/javascript" src="assets/js/jquery-3.2.0.min.js"></script>
    <title>BANWYLER</title>
</head>
<style>
    .popover-container {
        position: relative;
        display: inline-block;
    }

    .popover-content {
        display: none;
        position: absolute;
        top: 100%; /* Debajo del botón/enlace */
        left: 50%;
        transform: translateX(-50%);
        background-color: white;
        border: 1px solid #ddd;
        padding: 3rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        border-radius: 1rem;
        z-index: 1000;
        width: max-content;
        text-align: center;
    }

    .popover-container:hover .popover-content {
        display: block;
    }

    /* Botón para mejor apariencia */
    .popover-button {
        padding: 10px 15px;
        background-color: #007BFF;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    .popover-button:hover {
        background-color: #0056b3;
    }

    .popover-link {
        color: #007BFF;
        text-decoration: none;
        font-weight: bold;
    }

    .popover-link:hover {
        text-decoration: underline;
    }

    .btn--green {
        background-color: black;
    }

    .text h3 {
        color: black !important;
    }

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
        text-align: left; /* Centrado horizontal */
    }

    .forcefullwidth_wrapper_tp_banner {
        margin-bottom: 0px !important;
    }

    /* Título del Banner */
    .privacy-title {
        font-size: 18px; /* Tamaño del título */
        color: #000; /* Color negro */
        font-weight: bold; /* Negrita */
        margin: 0 0 10px 0; /* Espaciado inferior */
        text-align: left; /* Centrado horizontal */
    }

    /* Descripción */
    .privacy-description {
        font-size: 14px; /* Tamaño del texto */
        color: #333; /* Color gris oscuro */
        margin: 0 0 15px 0; /* Espaciado inferior */
        text-align: left; /* Centrado */
    }

    /* Enlace */
    .learn-more {
        display: block; /* Ocupa una línea completa para ser visible */
        text-align: left; /* Centra el enlace */
        color: #007bff; /* Azul para el enlace */
        text-decoration: none; /* Sin subrayado */
        font-weight: bold; /* Negrita */
        margin-bottom: 15px; /* Espaciado inferior */
    }

    .privacy-policy-banner a {
        color: black;
        font-weight: bold;
        text-decoration: underline;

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

    .modal-title {
        display: flex;
        justify-content: space-between;
        padding: 1rem 3rem;
        letter-spacing: unset;
        text-align: unset;
    }

    .modal-body p {
        margin-bottom: 1rem;
    }

    /* Botón "Aceptar" */
    .btn.accept {
        background: white; /* Azul */
        color: black; /* Texto blanco */
        border: 1px solid black;
    }

    .btn.accept:hover {
        background: #0056b3; /* Azul más oscuro */
    }

    /* Botón "Rechazar" */
    .btn.decline {
        background: white; /* Azul */
        color: black; /* Texto blanco */
        border: 1px solid black;
    }

    .btn.decline:hover {
        background: #b02a37; /* Rojo más oscuro */
    }

    .text i {
        font-size: 44px !important;
    }

    .ms-0 {
        margin-left: 0px !important;
    }

    .py-4 {
        padding-top: 1.5rem;
        padding-bottom: 1.5rem
    }

    .px-4 {
        padding-right: 3.5rem;
        padding-left: 3.5rem
    }

    .privacy-actions .btn {
        text-transform: unset !important;
        background: unset !important;
    }

    .privacy-actions {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .buttons-container {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap; /* Permite que los elementos se envuelvan */
        justify-content: center;
    }

    .buttons-container a,
    .btn {
        padding: 14px 14px;
        /* Aseguramos que cada elemento tome al menos un espacio mínimo */
        min-width: 120px;
        text-align: center;
    }

    /* Media query para pantallas pequeñas */
    @media (max-width: 768px) {
        .buttons-container {
            gap: 10px;
        }

        .buttons-container a,
        .btn {
            /* En pantallas pequeñas, hacer que dos elementos ocupen una fila */
            flex: 0 0 calc(50% - 10px); /* 50% - mitad del gap */
            min-width: auto;
        }

        /* El último elemento se centrará en la siguiente fila */
        .buttons-container .btn:last-child {
            flex: 0 0 auto;
        }
    }

    .title-footer {
        color: black;
    }

    .modal-content {
        border-radius: 2rem
    }

    .mt-4 {
        margin-top: 2.5rem !important;
    }

    .mt-5 {
        margin-top: 3.5rem !important;
    }

    .btn-dark {
        background-color: black;
        color: white !important;
    }
</style>
<body>
<div class="awe-page-loading" id="preloader">
    <div class="awe-loading-wrapper">
        <div class="awe-loading-icon">
            <img src="assets/images/Logo.png" alt="images">
        </div>
        <div class="progress">
            <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="40" aria-valuemin="0"
                 aria-valuemax="100"></div>
        </div>
    </div>
</div>
<div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-title">
                <h1>
                    <i class="ti ti-user"></i> Mein Konto                </h1>
                <button type="button" class="close" data-dismiss="modal"><i style="color: black !important;"
                                                                            class="ti ti-square-x"
                                                                            aria-hidden="true"></i>
                </button>
            </div>
            <div class="modal-body">
                                        <a href="login.php" class="popover-link">Iniciar sesión</a>
                                    </div>

            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>
<!-- End pushmenu -->
<div class="wrappage">
    <header id="header" class="header-v1 header-v3">
        <div id="topbar">
            <div class="container container-ver2">
                <div class="inner-topbar box">
                    <div class="float-left popover-container">
                        <p class="acc"><i class="ti ti-user"></i>
                            Mein Konto                        </p>
                        <div class="popover-content">
                                                                <a href="login.php">Iniciar sesión</a>
                                                            </div>
                        </div>
                    </div>
                    <div class="logo">
                        <a href="index.html" title="Uno">
                            <img src="assets/images/Logo.png" width="260px" alt="images">
                        </a>
                    </div>
                    <div class="float-right align-right">
                        <div class="box-right">
                            <div class="cart hover-menu">
                                <p class="icon-cart" title="Add to cart">
                                    <i class="icon"></i>
                                    <span class="cart-count">2</span>
                                </p>
                                <div class="cart-list list-menu">
                                    <ul class="list">
                                        <li>
                                            <a href="#" title="" class="cart-product-image"><img
                                                        src="assets/images/banana%20chips.jpg" alt="Product"></a>
                                            <div class="text">
                                                <p class="product-name">Banana Chips</p>
                                                <p class="product-price"><span class="price-old">Fr 700.00</span><span
                                                            class="price">Fr 350.00</span></p>
                                                <p class="qty">Cant:01</p>
                                            </div>
                                            <a class="close" href="#" title="close"><i
                                                        class="ti ti-trash"></i></a>
                                        </li>
                                        <li>
                                            <a href="#" title="" class="cart-product-image"><img
                                                        src="assets/images/Escocia%20Whisky.jpg" alt="Product"></a>
                                            <div class="text">
                                                <p class="product-name">Whisky</p>
                                                <p class="product-price"><span class="price-old">Fr 700.00</span><span
                                                            class="price">Fr 350.00</span></p>
                                                <p class="qty">Cant:01</p>
                                            </div>
                                            <a class="close" href="#" title="close"><i
                                                        class="ti ti-trash"></i></a>
                                        </li>
                                        <li>
                                            <a href="#" title="" class="cart-product-image"><img
                                                        src="assets/images/cafe.jpg" alt="Product"></a>
                                            <div class="text">
                                                <p class="product-name">Cafe</p>
                                                <p class="product-price"><span class="price-old">Fr 700.00</span><span
                                                            class="price">Fr 350.00</span></p>
                                                <p class="qty">Cant:01</p>
                                            </div>
                                            <a class="close" href="#" title="close"><i
                                                        class="ti ti-trash"></i></a>
                                        </li>
                                    </ul>
                                    <p class="total"><span class="left">Total:</span> <span
                                                class="right">Fr 1121.98</span></p>
                                    <div class="bottom">
                                        <a class="link-v1" href="cart.html" title="viewcart">View Cart</a>
                                        <a class="link-v1 rt" href="checkout.html" title="checkout">Check out</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="search dropdown" data-toggle="modal" data-target=".bs-example-modal-lg">
                            <i class="ti ti-user"></i>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End container -->
        </div>
        <!-- End topbar -->
        <div class="header-top">
    <div class="container container-ver2">
        <div class="box">
            <p class="icon-menu-mobile"><i class="fa fa-bars"></i></p>
            <div class="logo-mobile"><a href="index.html" title="Xanadu"><img src="assets/images/Logo.png"
                                                                              alt="Xanadu-Logo"></a></div>
            <nav class="mega-menu">
                <!-- Brand and toggle get grouped for better mobile display -->
                <ul class="nav navbar-nav" id="navbar">
                    <li class="level1"><a href="index.php" title="UNTERNEHMEN">UNTERNEHMEN</a></li><li class="level1"><a href="produkte.php" title="PRODUKTE">PRODUKTE</a></li><li class="level1"><a href="sale.php" title="SALE">SALE</a></li><li class="level1"><a href="kontakt.php" title="KONTAKT">KONTAKT</a></li>                </ul>
            </nav>
        </div>
    </div>
</div>        <!-- End header-top -->
    </header><!-- /header -->
<video id="video-banner"
       autoplay muted loop width="100%" height="auto">
    <source src="assets/images/bannerv.mp4" type="video/mp4">
    Tu navegador no soporta la reproducción de video.
</video>

<!-- End container -->
<!--    <div class="container container-ver2 space-30">-->
<!--        <div class="shipping-v2 home3-shiping space-30">-->
<!--            <div class="col-md-4 col-sm-4 col-xs-4">-->
<!--                <img src="assets/images/icon-shipping-1.png" alt="images">-->
<!--                <h3>KOSTENLOSER VERSAND</h3>-->
<!--                <p>IN JEDEN TEIL DER SCHWEIZ</p>-->
<!--            </div>-->
<!--            <div class="col-md-4 col-sm-4 col-xs-4">-->
<!--                <img src="assets/images/icon-shipping-2.png" alt="images">-->
<!--                <h3>UNTERSTUTZUNG</h3>-->
<!--                <p>24/7</p>-->
<!--            </div>-->
<!--            <div class="col-md-4 col-sm-4 col-xs-4">-->
<!--                <img src="assets/images/icon-shipping-4.png" alt="images">-->
<!--                <h3>KONTAKTIERE UNS</h3>-->
<!--                <p>+41 805 9985 </p>-->
<!--            </div>-->
<!--        </div>-->
<!--        &lt;!&ndash; End container &ndash;&gt;-->
<!--    </div>-->
<!-- End Shiping version2  -->
<div class="container container-ver2 space-30 mt-5">
    <div id="categorias" class="title-text-v2">
        <h3>Kategorie</h3>
    </div>
    <div class="row">
        <div class="col-md-4 col-sm-4">
            <a href="handwerksprodukte.html" class="hover-images" title="handwerksprodukte">
                <img class="img-responsive" src="assets/images/categoria1.jpg" alt="handwerksprodukte">
                <div class="product-title-overlay2">Handwerksprodukte
                </div>
            </a>
        </div>
        <div class="col-md-4 col-sm-4">
            <a href="aceite.html" class="hover-images" title="aceite">
                <img class="img-responsive" src="assets/images/categoria2.jpg" alt="aceite">
                <div class="product-title-overlay2">Rapsol
                </div>
            </a>
        </div>
        <div class="col-md-4 col-sm-4">
            <a href="matcha.html" class="hover-images" title="matcha">
                <img class="img-responsive" src="assets/images/categoria3.jpg" alt="matcha">
                <div class="product-title-overlay2">Matcha
                </div>
            </a>
        </div>
        <div class="col-md-4 col-sm-4">
            <a href="syrup.html" class="hover-images" title="syrup">
                <img class="img-responsive" src="assets/images/categoria4.jpg" alt="syrup">
                <div class="product-title-overlay2">Syrup
                </div>
            </a>
        </div>
        <div class="col-md-4 col-sm-4">
            <a href="cafe.html" class="hover-images" title="cafe">
                <img class="img-responsive" src="assets/images/categoria5.jpg" alt="cafe">
                <div class="product-title-overlay2">Cafe
                </div>
            </a>
        </div>
        <div class="col-md-4 col-sm-4">
            <a href="whisky.html" class="hover-images" title="whisky">
                <img class="img-responsive" src="assets/images/categoria6.jpg" alt="whisky">
                <div class="product-title-overlay2">Whisly
                </div>
            </a>
        </div>


    </div>

</div>
<div class="choose-us">
    <div class="container container-ver2">
        <div class="title-choose align-center">
            <h3>Warum Uns Wählen?</h3>
            <p>Die Wahrheit ist, dass man wirklich weiß, dass etwas biologisch ist, wenn man Käfer findet! Sie
                hätten es offensichtlich nicht so weit in einer nicht-biologischen Wachstumsumgebung geschafft, also
                besser als jede Zertifizierung oder jedes Siegel auf einer Verpackung, lässt die Anwesenheit von
                Kreaturen Sie wissen, dass die Pflanze gesund war.</p>
            <div class="align-center border-choose">
                <div class="images">
                    <img src="assets/images/bg-border-center.png" alt="icon">
                </div>
                <!--End images-->
            </div>
            <!--End border-->
        </div>
        <!--End title-->
        <div class="col-md-3 align-left">
            <div class="text">
                <h3 class="ms-0">100% Biologisch</h3>
                <p>Suspendisse ultricies nisi vel quam suscipit, et rutrum odio porttitor. </p>
            </div>
            <!--End text-->
            <div class="text">
                <h3 class="ms-0">Familiengesundheit</h3>
                <p>Suspendisse ultricies nisi vel quam suscipit, et rutrum odio porttitor. </p>
            </div>
            <!--End text-->
            <div class="text">
                <h3 class="ms-0">Always Fresh</h3>
                <p>Suspendisse ultricies nisi vel quam suscipit, et rutrum odio porttitor. </p>
            </div>
            <!--End text-->
        </div>
        <!--End col-md-3-->
        <div class="col-md-6">
            <img class="img-responsive" src="assets/images/cafefondo.png" alt="banner">
        </div>
        <!--End col-md-6-->
        <div class="col-md-3 align-right right-items">
            <div class="text">
                <h3 class="ms-0">Hohe Qualität und Reinheit</h3>
                <p>Suspendisse ultricies nisi vel quam suscipit, et rutrum odio porttitor. </p>
            </div>
            <!--End text-->
            <div class="text">
                <h3 class="ms-0">Nachhaltigkeit und Respekt für die Umwelt</h3>
                <p>Suspendisse ultricies nisi vel quam suscipit, et rutrum odio porttitor. </p>
            </div>
        </div>
        <!--End col-md-3-->
    </div>
    <!--End container-->
</div>


<div id="produkte" class="container container-ver2 space-30">
    <div class="title-text-v2">
        <h3>Produktezubereitung</h3>
    </div>
    <div class="row">
        <div class="col-md-4 col-sm-4">
            <a class="hover-images" href="matchareceipt.html" title="matcha">
                <img class="img-responsive" src="assets/images/p2.jpg" alt="matcha">
                <div class="product-title-overlay2">Matcha
                    <p>gesinn Rezept</p>
                </div>

            </a>
        </div>
        <!--End col-md-4-->
        <div class="col-md-4 col-sm-4">
            <a href="syrupreceipt.html" class="hover-images" title="Sirup de Arce">
                <img class="img-responsive" src="assets/images/p1.jpg" alt="Sirup de Arce">
                <div class="product-title-overlay2">Sirup de Arce
                    <p>gesinn Rezept</p>
                </div>
            </a>
        </div>
        <!--End col-md-4-->
        <div class="col-md-4 col-sm-4">
            <a href="cafereceipt.html" class="hover-images" title="cafe">
                <img class="img-responsive" src="assets/images/p3.jpg" alt="cafe">
                <div class="product-title-overlay2">Cafe
                    <p>gesinn Rezept</p>
                </div>
            </a>
        </div>
        <!--End col-md-4-->
    </div>
</div>
<!--End choose-us-->
<div class="space-50" style="margin-bottom: 0px !important; ">

    <video id="video-banner2"
           autoplay muted loop width="100%" height="auto">
        <source src="assets/images/footer.mp4" type="video/mp4">
        Tu navegador no soporta la reproducción de video.
    </video>

</div>
<!--End bg-slider-->
<!--End container-->
<!--    <div class="container container-ver2 blog-home1">-->
<!--        <div class="title-text-v2">-->
<!--            <div class="icon-title align-center space-20">-->
<!--                <img src="assets/images/title-lastest-from.png" alt="icon-title">-->
<!--            </div>-->
<!--            <h3>Lastest From Blog</h3>-->
<!--            <a class="link padding-bt-20" href="#" title="See all">See all</a>-->
<!--        </div>-->
<!--        &lt;!&ndash; End title &ndash;&gt;-->
<!--        <div class="blog-content owl-carousel slider-three-item">-->
<!--            <div class="item">-->
<!--                <a class="hover-images" href="#" title="images">-->
<!--                    <img class="img-responsive" src="assets/images/blog1.jpg" alt="blog">-->
<!--                </a>-->
<!--                <div class="text">-->
<!--                    <p class="date">DEC 17,2016</p>-->
<!--                    <a href="#" title="title"><h3>Learn On Organic Farms</h3></a>-->
<!--                    <p class="by">Post by <span>FreshFood</span> - 16 Comments</p>-->
<!--                </div>-->
<!--            </div>-->
<!--            &lt;!&ndash; End item &ndash;&gt;-->
<!--            <div class="item">-->
<!--                <a class="hover-images" href="#" title="images">-->
<!--                    <img class="img-responsive" src="assets/images/blog2.jpg" alt="blog">-->
<!--                </a>-->
<!--                <div class="text">-->
<!--                    <p class="date">DEC 17,2016</p>-->
<!--                    <a href="#" title="title"><h3>What is organic farming?</h3></a>-->
<!--                    <p class="by">Post by <span>FreshFood</span> - 16 Comments</p>-->
<!--                </div>-->
<!--            </div>-->
<!--            &lt;!&ndash; End item &ndash;&gt;-->
<!--            <div class="item">-->
<!--                <a class="hover-images" href="#" title="images">-->
<!--                    <img class="img-responsive" src="assets/images/blog3.jpg" alt="blog">-->
<!--                </a>-->
<!--                <div class="text">-->
<!--                    <p class="date">DEC 17,2016</p>-->
<!--                    <a href="#" title="title"><h3>Advantages of Organic Meat</h3></a>-->
<!--                    <p class="by">Post by <span>FreshFood</span> - 16 Comments</p>-->
<!--                </div>-->
<!--            </div>-->
<!--            &lt;!&ndash; End item &ndash;&gt;-->
<!--        </div>-->
<!--        &lt;!&ndash; End blog-content owl-carousel &ndash;&gt;-->
<!--    </div>-->
<!-- End container -->
<div id="back-to-top">
    <i class="ti ti-arrow-up"></i>
</div>
<footer id="footer" class="footer-v3 align-left">
    <div class="container">
        <div class="footer-inner">
            <div class="row">
                <div class="col-md-4 col-sm-6">
                    <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2692.6758308781707!2d7.639453776697052!3d47.53493839451652!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4791b9a963fa4b6d%3A0x4c4a0146c8771d46!2sBasel%2C%20Suiza!5e0!3m2!1ses!2ses!4v1682347755595!5m2!1ses!2ses"
                            width="100%"
                            height="70%"
                            style="border:0; border-radius: 10px;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                    </iframe>

                    <!-- End subscribe -->
                </div>
                <div class="col-md-2 col-sm-6">
                    <h3 class="title-footer">Banwyler</h3>
                    <ul class="list-footer">
                        <li><a href="#" title="title">Unternehmen</a></li>
                        <li><a href="#" title="title">Karriere</a></li>
                        <li><a href="#" title="title">Nachhaltigkeit</a></li>
                        <li><a href="#" title="title">Impressum</a></li>
                        <li><a href="#" title="title">AGB</a></li>
                        <li><a href="#" title="title">Datenschutz</a></li>
                    </ul>
                </div>
                <div class="col-md-2 col-sm-6">
                    <h3 class="title-footer">Kundendienst </h3>
                    <ul class="list-footer">
                        <li><a href="#" title="title">Geschäftskunden </a></li>
                        <li><a href="#" title="title">Lieferbedingungen </a></li>
                        <li><a href="#" title="title">Zahlungsbedingungen</a></li>
                    </ul>
                </div>
                <div class="col-md-2 col-sm-6">
                    <div class="social space-30">
                        <a href="#" title="t"><i class="ti ti-brand-youtube"></i></a>
                        <a href="#" title="f"><i class="ti ti-brand-facebook"></i></a>
                    </div>
                    <h3 class="title-footer">Payment Accept</h3>
                    <a href="#" title="paypal"><img src="assets/images/paypal-footer.png" alt="images"></a>
                </div>
                <div class="col-md-2 col-sm-6">
                    <div class="subscribe">
                        <form action="#" method="get" accept-charset="utf-8">
                            <input type="text"
                                   onblur="if (this.value == '') {this.value = 'Enter Your Email Address';}"
                                   onfocus="if(this.value != '') {this.value = '';}"
                                   value="Enter Your Email Address" class="input-text required-entry validate-email"
                                   title="Sign up for our newsletter" id="newsletter" name="email">
                        </form>
                    </div>
                    <!-- End subscribe -->
                </div>
            </div>
            <!-- End row -->
        </div>
        <!-- End footer-inner -->
    </div>
    <!-- End container -->
</footer>
</div>
<div class="privacy-policy-banner px-4">
    <h2 class="privacy-title">Privatsphäre</h2>
    <p class="privacy-description">
        Wirwenden Cookien an aner Technologien zur Personalisierung deines Nutzererlebnisses sowie für Marketing- und
        Analysezwecke. Erfahre mehr in unserer <a href="#">Datenschutzerklärung</a>.
    </p>
    <div class="privacy-actions">
        <div class="buttons-container">
            <a href="#">Einstellungen verwalten</a>
            <button class="btn accept">Akzeptieren</button>
            <button class="btn decline">Ablehnen</button>
        </div>
    </div>
</div>
<!-- End wrappage -->

<script type="text/javascript" src="assets/js/bootstrap.min.js"></script>
<script type="text/javascript" src="assets/js/owl.carousel.min.js"></script>
<script type="text/javascript" src="assets/js/jquery.themepunch.revolution.min.js"></script>
<script type="text/javascript" src="assets/js/jquery.themepunch.plugins.min.js"></script>
<script type="text/javascript" src="assets/js/engo-plugins.js"></script>
<script type="text/javascript" src="assets/js/slick.min.js"></script>
<script type="text/javascript" src="assets/js/store.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const preloader = document.getElementById('preloader'); // Selecciona el preloader
        const video = document.getElementById('video-banner'); // Selecciona el video

        // Escucha el evento 'canplaythrough' del video
        video.addEventListener('canplaythrough', function () {
            // Oculta el preloader cuando el video está listo
            preloader.style.display = 'none';
        });

        // Si ocurre un error y el video no se carga, oculta el preloader después de un tiempo
        video.addEventListener('error', function () {
            console.error('Error al cargar el video.');
            // Tiempo máximo de espera antes de ocultar el preloader (por ejemplo, 5 segundos)
            setTimeout(function () {
                preloader.style.display = 'none';
            }, 5000);
        });
    });

    // Función para verificar si ya se aceptaron las políticas
    function checkPolicyAcceptance() {
        const policyAccepted = localStorage.getItem('policyAccepted');
        const banner = document.querySelector('.privacy-policy-banner');

        if (policyAccepted === 'true') {
            banner.style.display = 'none';
        } else {
            banner.style.display = 'block';
        }
    }

    // Aceptar banner
    document.querySelector('.btn.accept').addEventListener('click', function () {
        localStorage.setItem('policyAccepted', 'true');
        document.querySelector('.privacy-policy-banner').style.display = 'none';
        console.log('Políticas aceptadas');
    });

    // Rechazar banner
    document.querySelector('.btn.decline').addEventListener('click', function () {
        localStorage.setItem('policyAccepted', 'false');
        document.querySelector('.privacy-policy-banner').style.display = 'none';
        console.log('Políticas rechazadas');
    });

    // Verificar el estado cuando se carga la página
    document.addEventListener('DOMContentLoaded', checkPolicyAcceptance);


</script>
</body>
</html>