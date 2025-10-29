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

    .bg-slider-one-item {
        background: url(assets/images/imagen4.jpg) no-repeat !important;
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
<body>
<div class="wrappage">
    <header id="header" class="header-v1 header-v3">
        <div id="topbar">
            <div class="container container-ver2">
                <div class="inner-topbar box">
                    <div class="float-left">
                        <p class="acc"><i class="ti ti-user"></i>
                            Mein Konto</p>
                    </div>
                    <div class="logo">
                        <a href="index.php" title="Uno">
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
                                        <a class="link-v1" href="cart.php" title="viewcart">View Cart</a>
                                        <a class="link-v1 rt" href="checkout.php" title="checkout">Check out</a>
                                    </div>
                                </div>
                            </div>
                            <div class="search dropdown" data-toggle="modal" data-target=".bs-example-modal-lg">
                                <i class="ti ti-search"></i>
                            </div>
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
                    <div class="logo-mobile"><a href="index.php" title="Xanadu"><img src="assets/images/Logo.png"
                                                                                      alt="Xanadu-Logo"></a></div>
                    <nav class="mega-menu">
                        <!-- Brand and toggle get grouped for better mobile display -->
                        <ul class="nav navbar-nav" id="navbar">
                            <li class="level1"><a href="index.php" title="HOME">HOME</a></li>
                            <li class="level1"><a href="#" title="Grosshandel">Grosshandel</a></li>
                            <li class="level1"><a href="produkte.html" title="Produkte">Produkte</a></li>
                            <li class="level1"><a href="sale.html" title="Sale">Sale</a></li>
                            <li class="level1"><a href="contact.html" title="Kontakt">Kontakt</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
            <!-- End container -->
        </div>
        <!-- End header-top -->
    </header><!-- /header -->
    <div class="mx-0">
        <video id="video-banner"
               autoplay muted loop width="100%" height="auto">
            <source src="assets/images/bannerv.mp4" type="video/mp4">
            Tu navegador no soporta la reproducción de video.
        </video>
    </div>
    <div id="produkte" class="container container-ver2 space-30 mt-4">
        <div class="title-text-v2">
            <h3>Handwerks</h3>
        </div>
        <div class="row mt-4">
            <!--End col-md-4-->
            <div class="col-md-4 col-sm-4">
                <a href="artesaniasDescription.html" class="hover-images" title="handwerks">
                    <img class="img-responsive" src="assets/images/artesanias.jpg" alt="handwerks">
                    <div class="product-title-overlay2">handwerks
                        <p>Fr. 19.00</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-sm-4">
                <a href="artesaniasDescription.html" class="hover-images" title="handwerks">
                    <img class="img-responsive" src="assets/images/artesanias.jpg" alt="handwerks">
                    <div class="product-title-overlay2">handwerks
                        <p>Fr. 19.00</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-sm-4">
                <a href="artesaniasDescription.html" class="hover-images" title="handwerks">
                    <img class="img-responsive" src="assets/images/artesanias.jpg" alt="handwerks">
                    <div class="product-title-overlay2">handwerks
                        <p>Fr. 19.00</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-sm-4">
                <a href="artesaniasDescription.html" class="hover-images" title="handwerks">
                    <img class="img-responsive" src="assets/images/artesanias.jpg" alt="handwerks">
                    <div class="product-title-overlay2">handwerks
                        <p>Fr. 19.00</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-sm-4">
                <a href="artesaniasDescription.html" class="hover-images" title="handwerks">
                    <img class="img-responsive" src="assets/images/artesanias.jpg" alt="handwerks">
                    <div class="product-title-overlay2">handwerks
                        <p>Fr. 19.00</p>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-sm-4">
                <a href="artesaniasDescription.html" class="hover-images" title="handwerks">
                    <img class="img-responsive" src="assets/images/artesanias.jpg" alt="handwerks">
                    <div class="product-title-overlay2">handwerks
                        <p>Fr. 19.00</p>
                    </div>
                </a>
            </div>
            <!--End col-md-4-->
        </div>
    </div>

    <video id="video-banner"
           autoplay muted loop width="100%" height="auto">
        <source src="assets/images/categorias/artesanias.mp4" type="video/mp4">
        Tu navegador no soporta la reproducción de video.
    </video>


</div>
<script type="text/javascript" src="assets/js/bootstrap.min.js"></script>
<script type="text/javascript" src="assets/js/owl.carousel.min.js"></script>
<script type="text/javascript" src="assets/js/jquery.themepunch.revolution.min.js"></script>
<script type="text/javascript" src="assets/js/jquery.themepunch.plugins.min.js"></script>
<script type="text/javascript" src="assets/js/engo-plugins.js"></script>
<script type="text/javascript" src="assets/js/slick.min.js"></script>
<script type="text/javascript" src="assets/js/store.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var video = document.getElementById("video-banner");
        var container = document.querySelector(".tp-fullwidth-force");

        if (video && container) {
            video.addEventListener("loadedmetadata", function () {
                container.style.height = video.offsetHeight + "px"; // Ajusta la altura al vídeo
            });
        }
    });

</script>
</body>
</html>