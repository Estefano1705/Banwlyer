<?php
include_once 'header.php';
$post['idReceta'] = $_GET['idReceta'];
$post['array'] = true;
$receta = getRecetas();
unset($post['array']);
unset($post['idReceta']);
?>
<style>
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
        \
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
<link rel="stylesheet" href="assets/main.css"/>
<script src="assets/uikit.js"></script>
<body>
<div class="receipt mt-5">
    <main id="main-container" class="main-container">
        <div class="uk-container">
            <div data-uk-grid>
                <div class="uk-width-1-2@s">
                    <div><img class="uk-border-rounded-large" src="config/<?php echo $receta['Imagen'] ?>"
                              alt="<?php echo $receta['Nombre'] ?>"></div>
                </div>
                <div class="uk-width-expand@s uk-flex uk-flex-middle">
                    <div>
                        <h1><?php echo $receta['Nombre'] ?></h1>
                        <p><?php echo $receta['Descripcion'] ?></p>
                        <div class="uk-margin-medium-top uk-child-width-expand uk-text-center uk-grid-divider"
                             data-uk-grid>
                            <div>
                                <span data-uk-icon="icon: clock; ratio: 1.4"></span>
                                <h5 class="uk-text-500 uk-margin-small-top uk-margin-remove-bottom">Active Time</h5>
                                <span class="uk-text-small"><?php echo $receta['TiempoActividad'] ?> mins</span>
                            </div>
                            <div>
                                <span data-uk-icon="icon: future; ratio: 1.4"></span>
                                <h5 class="uk-text-500 uk-margin-small-top uk-margin-remove-bottom">Total Time</h5>
                                <span class="uk-text-small"><?php echo $receta['TiempoTotal'] ?> mins</span>
                            </div>
                        </div>
                        <hr>
                        <!--                        <div data-uk-grid>-->
                        <!--                            <div class="uk-width-auto@s uk-text-small">-->
                        <!--                                <p class="uk-margin-small-top uk-margin-remove-bottom">Created by <a href="#">Alex-->
                        <!--                                        Williamns</a></p>-->
                        <!--                                <span class="uk-text-muted">21 recipes</span>-->
                        <!--                            </div>-->
                        <!--                            <div class="uk-width-expand@s uk-flex uk-flex-middle uk-flex-right@s">-->
                        <!--                                <a href="#" class="uk-icon-link" data-uk-icon="icon: plus-circle; ratio: 1.2"-->
                        <!--                                   data-uk-tooltip="title: Save Recipe"></a>-->
                        <!--                                <a href="#" class="uk-icon-link uk-margin-left" data-uk-icon="icon: cart; ratio: 1.2"-->
                        <!--                                   data-uk-tooltip="title: Shopping List"></a>-->
                        <!--                                <a href="#" class="uk-icon-link uk-margin-left" data-uk-icon="icon: print; ratio: 1.2"-->
                        <!--                                   data-uk-tooltip="title: Print Recipe"></a>-->
                        <!--                            </div>-->
                        <!--                        </div>-->
                    </div>
                </div>
            </div>
        </div>

        <div class="uk-section uk-section-default">
            <div class="uk-container uk-container-small">
                <div class="uk-grid-large" data-uk-grid>
                    <div class="uk-width-expand@m">
                        <div class="uk-article">
                            <h3>How to Make It</h3>

                            <?php foreach (json_decode($receta['Pasos'], true) as $indice => $paso): ?>
                                <div id="step-<?php echo $indice + 1 ?>" class="uk-grid-small uk-margin-medium-top"
                                     data-uk-grid>
                                    <div class="uk-width-auto">
                                        <a href="#" class="uk-step-icon" data-uk-icon="icon: check; ratio: 0.8"
                                           data-uk-toggle="target: #step-1; cls: uk-step-active"></a>
                                    </div>
                                    <div class="uk-width-expand">
                                        <h5 class="uk-step-title uk-text-500 uk-text-uppercase uk-text-primary"
                                            data-uk-leader="fill:—"><?php echo $indice + 1 ?>. Step</h5>
                                        <div class="uk-step-content"><?php echo $paso ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="uk-width-1-3@m">
                        <h3>Ingredients</h3>
                        <ul class="uk-list uk-list-large uk-list-divider uk-margin-medium-top">
                            <?php foreach (json_decode($receta['Ingredientes'], true) as $indice => $ingrediente): ?>
                                <li><?php echo $ingrediente?></li>
                            <?php endforeach; ?>
                        </ul>
<!--                        <h3 class="uk-margin-large-top">Share Recipe</h3>-->
<!--                        <div class="uk-margin-medium-top">-->
<!--                            <div data-uk-grid class="uk-child-width-auto uk-grid-small">-->
<!--                                <div>-->
<!--                                    <a href="#" data-uk-icon="icon: facebook; ratio: 0.9"-->
<!--                                       class="uk-icon-button facebook" target="_blank"></a>-->
<!--                                </div>-->
<!--                                <div>-->
<!--                                    <a href="#" data-uk-icon="icon: linkedin; ratio: 0.9"-->
<!--                                       class="uk-icon-button linkedin" target="_blank"></a>-->
<!--                                </div>-->
<!--                                <div>-->
<!--                                    <a href="#" data-uk-icon="icon: twitter; ratio: 0.9" class="uk-icon-button twitter"-->
<!--                                       target="_blank"></a>-->
<!--                                </div>-->
<!--                            </div>-->
<!--                        </div>-->
                    </div>
                </div>
            </div>
        </div>


    </main> <!-- ::::::  End  Main Container Section  ::::::  -->
</div><!-- End Product Details Gallery -->
<script type="text/javascript" src="assets/js/bootstrap.min.js"></script>
<script type="text/javascript" src="assets/js/owl.carousel.min.js"></script>
<script type="text/javascript" src="assets/js/jquery.themepunch.revolution.min.js"></script>
<script type="text/javascript" src="assets/js/jquery.themepunch.plugins.min.js"></script>
<script type="text/javascript" src="assets/js/engo-plugins.js"></script>
<script type="text/javascript" src="assets/js/slick.min.js"></script>


<!-- Main js file that contents all jQuery plugins activation. -->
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
</script>

</body>
</html>




