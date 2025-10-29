<?php
include_once 'header.php';
?>
<link rel="stylesheet" href="gsore/assets/css/plugin/slick.css">
<link rel="stylesheet" href="gsore/assets/css/plugin/material-scrolltop.css">
<link rel="stylesheet" href="gsore/assets/css/plugin/price_range_style.css">
<link rel="stylesheet" href="gsore/assets/css/plugin/in-number.css">
<link rel="stylesheet" href="gsore/assets/css/plugin/venobox.min.css">
<link rel="stylesheet" href="gsore/assets/css/plugin/jquery.lineProgressbar.css">
<link rel="stylesheet" href="gsore/assets/css/main.css">
<style>
    .panel {
        margin-bottom: 20px !important;
        background-color: unset !important;
        border: none !important;
        -webkit-box-shadow: none !important;
        box-shadow: none !important;
    }

    .img-fluid {
        max-width: 150px;
        width: 150px;
    }

    .product-details {
        @media (min-width: 768px) {
            .btn--large {
                padding: 22px 16px;
            }
        }
    }

    .product-details {
        .btn {
            font-size: 11px !important;
        }
    }

    .fill {
        color: #FF9800 !important;
    }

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

    .justify-content-between {
        display: flex;
        justify-content: space-between;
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
        overflow: hidden;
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

    .col-lg-7 {
        padding: 20px !important;
    }

    .col-lg-5 {
        padding: 20px !important;
    }

    #billing-details div {
        padding: 0px 4px !important;
    }
</style>
<div class="product-details" style="margin-top: 25px !important;">
    <div class="container">
        <div class="row">
            <!-- Start Client Shipping Address -->
            <div class="col-lg-7">
                <div class="section-content">
                    <h5 class="section-content__title">Billing Details</h5>
                </div>
                <form action="#" method="post" class="form-box" id="formularioDeCompra">
                    <div class="row" id="billing-details">
                        <div class="col-md-6">
                            <div class="form-box__single-group">
                                <label for="form-first-name">First Name</label>
                                <input type="text" id="form-first-name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-box__single-group">
                                <label for="form-last-name">Last Name</label>
                                <input type="text" id="form-last-name">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-box__single-group">
                                <label for="form-company-name">Company Name</label>
                                <input type="text" id="form-company-name">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-box__single-group">
                                <label for="form-country">* Country</label>
                                <select id="form-country">
                                    <option value="select-country" selected>Select a country</option>
                                    <option value="BD">Bangladesh</option>
                                    <option value="US">USA</option>
                                    <option value="UK">UK</option>
                                    <option value="TR">Turkey</option>
                                    <option value="CA">Canada</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-box__single-group">
                                <label for="form-address-1">Street Address</label>
                                <input type="text" id="form-address-1" placeholder="House number and street name">
                                <input type="text" class="m-t-10" id="form-address-2"
                                       placeholder="Apartment, suite, unit etc.">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-box__single-group">
                                <label for="form-state">* Region / State</label>
                                <select id="form-state">
                                    <option value="Dha" selected>Dhaka</option>
                                    <option value="Kha">Khulna</option>
                                    <option value="Raj">Rajshahi</option>
                                    <option value="Syl">Sylet</option>
                                    <option value="Chi">Chittagong</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-box__single-group">
                                <label for="form-zipcode">* Zip/Postal Code</label>
                                <input type="text" id="form-zipcode">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-box__single-group">
                                <label for="form-phone">Phone</label>
                                <input type="text" id="form-phone">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-box__single-group">
                                <label for="form-email">Email Address</label>
                                <input type="email" id="form-email">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-box__single-group">
                                <h4>Additional information</h4>
                                <label for="form-additional-info">Order notes</label>
                                <textarea id="form-additional-info" rows="5"
                                          placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                            </div>
                        </div>
                        <!-- Add Another Shipping Address -->
                        <div class="col-md-12">
                            <div class="m-tb-20">
                                <label for="shipping-account">
                                    <input type="checkbox" name="check-account" class="shipping-account"
                                           id="shipping-account">
                                    <span>Ship to a different address?</span>
                                </label>
                                <div class="toogle-form open-shipping-account">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-box__single-group">
                                                <label for="shipping-form-first-name">First Name</label>
                                                <input type="text" id="shipping-form-first-name">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-box__single-group">
                                                <label for="shipping-form-last-name">Last Name</label>
                                                <input type="text" id="shipping-form-last-name">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-box__single-group">
                                                <label for="shipping-form-company-name">Company Name</label>
                                                <input type="text" id="shipping-form-company-name">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-box__single-group">
                                                <label for="shipping-form-country">* Country</label>
                                                <select id="shipping-form-country">
                                                    <option value="select-country" selected>Select a country</option>
                                                    <option value="BD">Bangladesh</option>
                                                    <option value="US">USA</option>
                                                    <option value="UK">UK</option>
                                                    <option value="TR">Turkey</option>
                                                    <option value="CA">Canada</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-box__single-group">
                                                <label for="shipping-form-address-1">Street Address</label>
                                                <input type="text" id="shipping-form-address-1"
                                                       placeholder="House number and street name">
                                                <input type="text" class="m-t-10" id="shipping-form-address-2"
                                                       placeholder="Apartment, suite, unit etc.">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-box__single-group">
                                                <label for="shipping-form-state">* Region / State</label>
                                                <select id="shipping-form-state">
                                                    <option value="Dha" selected>Dhaka</option>
                                                    <option value="Kha">Khulna</option>
                                                    <option value="Raj">Rajshahi</option>
                                                    <option value="Syl">Sylet</option>
                                                    <option value="Chi">Chittagong</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-box__single-group">
                                                <label for="shipping-form-zipcode">* Zip/Postal Code</label>
                                                <input type="text" id="shipping-form-zipcode">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-box__single-group">
                                                <label for="shipping-form-phone">Phone</label>
                                                <input type="text" id="shipping-form-phone">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-box__single-group">
                                                <label for="shipping-form-email">Email Address</label>
                                                <input type="email" id="shipping-form-email">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>  <!-- End Another Shipping Address -->
                    </div>
                </form>
            </div> <!-- End Client Shipping Address -->
            <!-- Start Order Wrapper -->
            <div class="col-lg-5">
                <div class="your-order-section">
                    <div class="section-content">
                        <h5 class="section-content__title">Your order</h5>
                    </div>
                    <div class="your-order-box gray-bg m-t-40 m-b-30">
                        <div class="your-order-product-info">
                            <div class="your-order-top d-flex justify-content-between">
                                <h4 class="your-order-top-left font--bold">Products</h4>
                                <h4 class="your-order-top-right font--bold">Total</h4>
                            </div>
                            <ul class="your-order-middle" id="listaDeProductosDeOrden">
                            </ul>
                            <div class="your-order-bottom d-flex justify-content-between">
                                <h4 class="your-order-bottom-left font--bold">Shipping</h4>
                                <span class="your-order-bottom-right font--semi-bold">Free shipping</span>
                            </div>
                            <div class="your-order-total d-flex justify-content-between">
                                <h5 class="your-order-total-left font--bold">Total</h5>
                                <h5 class="your-order-total-right font--bold">$<span id="granTotal"></span></h5>
                            </div>
<!--                            <div class="payment-method">-->
<!--                                <div class="payment-accordion element-mrg">-->
<!--                                    <div class="panel-group" id="accordion">-->
<!--                                        <div class="panel payment-accordion">-->
<!--                                            <div class="panel-heading" id="method-one">-->
<!--                                                <h4 class="panel-title">-->
<!--                                                    <a class="collapsed d-flex justify-content-between align-items-center"-->
<!--                                                       data-bs-toggle="collapse" href="#method1" aria-expanded="false">-->
<!--                                                        Direct bank transfer <i class="ti ti-chevron-down"></i>-->
<!--                                                    </a>-->
<!--                                                </h4>-->
<!--                                            </div>-->
<!--                                            <div id="method1" class="panel-collapse collapse"-->
<!--                                                 data-bs-parent="#accordion">-->
<!--                                                <div class="panel-body">-->
<!--                                                    <p>Please send a check to Store Name, Store Street, Store Town,-->
<!--                                                        Store State / County, Store Postcode.</p>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                        <div class="panel payment-accordion">-->
<!--                                            <div class="panel-heading" id="method-two">-->
<!--                                                <h4 class="panel-title">-->
<!--                                                    <a class="collapsed d-flex justify-content-between align-items-center"-->
<!--                                                       data-bs-toggle="collapse" href="#method2" aria-expanded="false">-->
<!--                                                        Check payments <i class="ti ti-chevron-down"></i>-->
<!--                                                    </a>-->
<!--                                                </h4>-->
<!--                                            </div>-->
<!--                                            <div id="method2" class="panel-collapse collapse"-->
<!--                                                 data-bs-parent="#accordion">-->
<!--                                                <div class="panel-body">-->
<!--                                                    <p>Please send a check to Store Name, Store Street, Store Town,-->
<!--                                                        Store State / County, Store Postcode.</p>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                        <div class="panel payment-accordion">-->
<!--                                            <div class="panel-heading" id="method-three">-->
<!--                                                <h4 class="panel-title">-->
<!--                                                    <a class="collapsed d-flex justify-content-between align-items-center"-->
<!--                                                       data-bs-toggle="collapse" href="#method3" aria-expanded="false">-->
<!--                                                        Cash on delivery <i class="ti ti-chevron-down"></i>-->
<!--                                                    </a>-->
<!--                                                </h4>-->
<!--                                            </div>-->
<!--                                            <div id="method3" class="panel-collapse collapse"-->
<!--                                                 data-bs-parent="#accordion">-->
<!--                                                <div class="panel-body">-->
<!--                                                    <p>Please send a check to Store Name, Store Street, Store Town,-->
<!--                                                        Store State / County, Store Postcode.</p>-->
<!--                                                </div>-->
<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>-->
                        </div>
                    </div>
                    <div class="text-center">
                        <button class="btn btn--small btn--radius btn--green btn--green-hover-black btn--uppercase font--bold"
                                type="button" onclick="generar_pedido()">
                            PLACE ORDER
                        </button>
                    </div>
                </div>
            </div> <!-- End Order Wrapper -->
        </div>
    </div>
</div><!-- End Product Details Gallery -->
<div id="back-to-top">
    <i class="ti ti-arrow-up"></i>
</div>
<script type="text/javascript" src="assets/js/bootstrap.min.js"></script>
<script type="text/javascript" src="assets/js/owl.carousel.min.js"></script>
<script type="text/javascript" src="assets/js/jquery.themepunch.revolution.min.js"></script>
<script type="text/javascript" src="assets/js/jquery.themepunch.plugins.min.js"></script>
<script type="text/javascript" src="assets/js/engo-plugins.js"></script>
<script type="text/javascript" src="assets/js/slick.min.js"></script>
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
<script src="controllers/carrito/js/carrito.js"></script>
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
    $(".mega-menu ul li a").after('<i class="ti ti-plus"></i>');
    $(".nav-home6 li a").after('<i class="ti ti-plus"></i>');
    mostrar_orden();
</script>
</body>
</html>
