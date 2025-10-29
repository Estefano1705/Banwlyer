<?php
include_once 'header.php';
$post['idDeProducto'] = $_GET['id'];
$post['array'] = true;
$post['relacionados'] = true;
$producto = getProductos();
unset($post['idDeProducto']);
unset($post['array']);
if (esMayorista()) {
    $precio = $producto['precioMayorista'];
} else {
    $precio = $producto['precioNormal'];
}
?>
<style>
    .fill {
        color: #FF9800 !important;
    }

    .bg-slider-one-item {
        background: url(assets/images/imagen4.jpg) no-repeat !important;
        position: relative;
        background-size: cover !important;
        background-position: center;
    }

    .product-details {
        .btn--green {
            background: black;
            color: #fff;
        }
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

    .product__stock--in {
        display: flex !important;
        align-items: center !important; /* Centra verticalmente */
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

    .slider-dot-images {
        margin-bottom: 0px !important;
    }

</style>
<link rel="stylesheet" href="gsore/assets/css/plugin/slick.css">
<link rel="stylesheet" href="gsore/assets/css/plugin/material-scrolltop.css">
<link rel="stylesheet" href="gsore/assets/css/plugin/price_range_style.css">
<link rel="stylesheet" href="gsore/assets/css/plugin/in-number.css">
<link rel="stylesheet" href="gsore/assets/css/plugin/venobox.min.css">
<link rel="stylesheet" href="gsore/assets/css/plugin/jquery.lineProgressbar.css">
<link rel="stylesheet" href="gsore/assets/css/main.css">
<body>


<div class="product-details mt-5">
    <div class="container" id="divMainContainer">
        <div class="row">

            <div class="col-md-6">
                <div class="product-gallery-box product-gallery-box--default m-b-60">
                    <div class="product-image--large product-image--large-horizontal">
                        <img class="img-fluid" id="img-zoom" src="config/<?php echo $producto['imagenDeProducto'] ?>"
                             data-zoom-image="config/<?php echo $producto['imagenDeProducto'] ?>" alt="">


                    </div>
                    <div id="gallery-zoom"
                         class="product-image--thumb product-image--thumb-horizontal pos-relative">
                        <?php
                        foreach ($producto['relacionados'] as $relacionado) : ?>
                            <a data-image="config/<?php echo $relacionado['imagenDeProducto'] ?>"
                               data-zoom-image="config/<?php echo $relacionado['imagenDeProducto'] ?>">
                                <img class="img-fluid" src="config/<?php echo $relacionado['imagenDeProducto'] ?>"
                                     alt="">
                            </a>
                        <?php endforeach; ?>

                    </div>
                </div>
            </div>


            <div class="col-md-6" style="padding-left: 24px;">
                <div class="product-details-box m-b-60">
                    <h2 class="font--regular fs-1 m-b-20"><?php echo $producto['nombreDeProducto'] ?></h2>
                    <div class="product__price m-t-5">
                        <span class="product__price product__price--large"><?php echo $precio ?></span>
                        <!--                        <span class="product__tag m-l-15 btn--tiny btn--green">-34%</span>-->
                    </div>
                    <div class="product__desc m-t-25 m-b-30">
                        <p><?php echo $producto['descripcionDeProducto'] ?></p>
                    </div>
                    <div class="product-var p-tb-30">
                        <div class="product__stock m-b-20">
                                  <span class="product__stock--in"><i
                                              class="ti ti-circle-check-filled"
                                              style="margin-right: 7px"></i> <?php echo $producto['stockDeProducto'] ?> IN STOCK</span>
                        </div>
                        <form class="quantity-scale m-l-20">
                            <span class="product-var__text">Quantity: </span>
                            <div class="value-button" id="decrease" onclick='eliminarArticulo()'>-</div>
                            <input type="number" id="number" value="0"/>
                            <input type="hidden" id="idDeProducto" value="<?php echo $producto['idDeProducto'] ?>"/>
                            <input type="hidden" id="nombreDeProducto" value="<?php echo $producto['nombreDeProducto'] ?>"/>
                            <input type="hidden" id="inputImagenDeProducto" value="config/<?php echo $producto['imagenDeProducto'] ?>"/>
                            <input type="hidden" id="precioDeProducto" value="<?php echo $precio?>"/>
                            <div class="value-button" id="increase" onclick='agregarArticulo()'>+</div>
                        </form>
                        <!--                        <div class="product-var__item">-->
                        <!--                            <div class="dynmiac_checkout--button">-->
                        <!--                                <input type="checkbox" id="buy-now-check" value="1" class="p-r-30">-->
                        <!--                                <label for="buy-now-check" class="m-b-20">I agree with the terms and-->
                        <!--                                    condition</label>-->
                        <!--                                <a href="cart.php"-->
                        <!--                                   class="btn btn--block btn--long btn--radius-tiny btn--green btn--green-hover-black text-uppercase m-r-35">Buy-->
                        <!--                                    It Now</a>-->
                        <!--                            </div>-->
                        <!--                        </div>-->
                        <!--                        <div class="product-var__item">-->
                        <!--                            <span class="product-var__text">Guaranteed safe checkout </span>-->
                        <!--                            <ul class="payment-icon m-t-5">-->
                        <!--                                <li><img src="gsore/assets/img/icon/payment/paypal.svg" alt=""></li>-->
                        <!--                                <li><img src="gsore/assets/img/icon/payment/amex.svg" alt=""></li>-->
                        <!--                                <li><img src="gsore/assets/img/icon/payment/ipay.svg" alt=""></li>-->
                        <!--                                <li><img src="gsore/assets/img/icon/payment/visa.svg" alt=""></li>-->
                        <!--                                <li><img src="gsore/assets/img/icon/payment/shoify.svg" alt=""></li>-->
                        <!--                                <li><img src="gsore/assets/img/icon/payment/mastercard.svg" alt=""></li>-->
                        <!--                                <li><img src="gsore/assets/img/icon/payment/gpay.svg" alt=""></li>-->
                        <!--                            </ul>-->
                        <!--                        </div>-->
                        <!--                        <div class="product-var__item d-flex align-items-center">-->
                        <!--                            <span class="product-var__text">Share: </span>-->
                        <!--                            <ul class="product-social m-l-20">-->
                        <!--                                <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>-->
                        <!--                                <li><a href="#"><i class="fab fa-twitter"></i></a></li>-->
                        <!--                                <li><a href="#"><i class="fab fa-pinterest-p"></i></a></li>-->
                        <!--                            </ul>-->
                        <!--                        </div>-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div><!-- End Product Details Gallery -->
<?php
include_once 'footer.php';
?>


<script src="gsore/assets/js/vendor/jquery-3.6.0.min.js"></script>
<script src="gsore/assets/js/vendor/modernizr-3.7.1.min.js"></script>
<script src="gsore/assets/js/vendor/jquery-ui.min.js"></script>
<script src="gsore/assets/js/vendor/bootstrap.bundle.min.js"></script>


<!-- Plugins JS Files -->
<script src="gsore/assets/js/plugin/slick.min.js"></script>
<script src="gsore/assets/js/plugin/jquery.countdown.min.js"></script>
<script src="gsore/assets/js/plugin/material-scrolltop.js"></script>
<script src="gsore/assets/js/plugin/price_range_script.js"></script>
<script src="gsore/assets/js/plugin/in-number.js"></script>
<script src="gsore/assets/js/plugin/jquery.elevateZoom-3.0.8.min.js"></script>
<script src="gsore/assets/js/plugin/venobox.min.js"></script>
<script src="gsore/assets/js/plugin/jquery.waypoints.js"></script>
<script src="gsore/assets/js/plugin/jquery.lineProgressbar.js"></script>

<!-- Main js file that contents all jQuery plugins activation. -->
<script src="gsore/assets/js/main.js"></script>
<script>
    var windowns = $(window);
    var owl = $(".product-tab-content");
    var owl2 = $(".product-tab-content1");
    var owl3 = $("#secondary .sidebar-slider");
    var mason = $(".tab-product-all-mason .col-md-7 .slider-one-item");
    var menu_top_header3 = $(".header-v3 .menu-top");
    var menu_level1 = $("ul.menu-level-1");
    var mega_menu = $(".mega-menu");
    var sub_menu = $(".mega-menu .sub-menu");
    var header3_menu2 = $(".header-v3 .menu-top li.level-1 .menu-level2");
    var awe_page_loading = $('.awe-page-loading');
    var container_div = $(".container");
    var widthwindow = windowns.width();
    awe_page_loading.delay(1000).fadeOut('400', function () {
        $(this).fadeOut()
    });
    if (widthwindow > parseInt(1024, 10)) {
        menu_top_header3.insertAfter($(".header-v3 .search.dropdown"));
        sub_menu.addClass("dropdown-menu");
        header3_menu2.addClass("dropdown-menu");
        menu_level1.addClass("dropdown-menu");
        mega_menu.insertAfter($(".header-top .logo"));
    } else {
        header3_menu2.removeClass("dropdown-menu");
        sub_menu.removeClass("dropdown-menu");
        menu_top_header3.insertAfter($(".header-v3 .header-top"));
        menu_level1.removeClass("dropdown-menu");
        mega_menu.insertAfter($("#header"));
    }
    windowns.on("orientationchange load resize", function () {
        var widthwindow = windowns.width();
        owl.css({
            "width": (widthwindow - parseInt(60, 10)) + "px"
        });
        owl2.css({
            "width": container_div.width() + "px"
        });
        owl3.css({
            "width": $("#secondary").width() + "px"
        });
        mason.css({
            "width": container_div.width() + "px"
        });
        if (widthwindow > parseInt(1024, 10)) {
            menu_top_header3.insertAfter($(".header-v3 .search.dropdown"));
            sub_menu.addClass("dropdown-menu");
            header3_menu2.addClass("dropdown-menu");
            menu_level1.addClass("dropdown-menu");
            mega_menu.insertAfter($(".header-top .logo"));
        } else {
            header3_menu2.removeClass("dropdown-menu");
            sub_menu.removeClass("dropdown-menu");
            menu_top_header3.insertAfter($(".header-v3 .header-top"));
            menu_level1.removeClass("dropdown-menu");
            mega_menu.insertAfter($("#header"));
        }
    });
    var menuLeft = $('.pushmenu-left');
    var menuHome6 = $('.menu-home6');
    var nav_click = $('.icon-pushmenu');
    nav_click.on("click", function (event) {
        event.stopPropagation();
        $(this).addClass('active');
        $('body').toggleClass('pushmenu-push-toleft');
        menuHome6.toggleClass('pushmenu-open');
    });
    $(".wrappage").on("click", function () {
        $(this).removeClass('active');
        $('body').removeClass('pushmenu-push-toright').removeClass('pushmenu-push-toleft');
        menuLeft.removeClass('pushmenu-open');
        menuHome6.removeClass('pushmenu-open');
        nav_click.removeClass('active');
    });
    $("#close-pushmenu").on("click", function () {
        $(this).removeClass('active');
        $('body').removeClass('pushmenu-push-toright');
        menuLeft.removeClass('pushmenu-open');
        nav_click.removeClass('active');
    });
    $("#close-pushmenu.close-left").on("click", function () {
        $('body').removeClass('pushmenu-push-toleft');
        menuHome6.removeClass('pushmenu-open');
        nav_click.removeClass('active');
    });
    // Click Icon Menu Mobile
    $(".icon-menu-mobile").on("click", function () {
        $(".navbar-nav").slideToggle();
        $(this).toggleClass("active");
    });
    $(".header-v3 .icon-menu-mobile").on("click", function () {
        menu_top_header3.slideToggle();
    });
    $('li:has(ul)').addClass('hassub');
    $('li:has(".sub-menu")').addClass('images');
    $(".sub-menu img").parent().addClass("images");
    $(".mega-menu ul li a").after('<i class="fa fa-plus"></i>');
    $(".nav-home6 li a").after('<i class="fa fa-plus"></i>');

</script>

</body>
</html>




