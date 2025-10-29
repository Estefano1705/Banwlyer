<?php
$use_sts = true;
// iis sets HTTPS to 'off' for non-SSL requests
if ($use_sts && isset($_SERVER['HTTPS']) && $_SERVER["HTTPS"] == "on") {
    header('Strict-Transport-Security: max-age=31536000');
} elseif ($use_sts) {
    header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'], true, 301);
    // we are in cleartext at the moment, prevent further execution and output
//    die();
}
$customs = 'config/config.php';
if (!file_exists($customs)) {
//    echo "El archivo no existe en el directorio.";
    header('Location: init.php');
    die();
}

include_once 'config/init.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

//Obtiene datos de la empresa
$EmpresaInfo = infoEmpresa();
// Quita espacios y transforma en mayusculas el nombre de la empresa para convertirlo en JWT_NOMBREDELAEMPRESA
$nameJWT = 'JWT_' . strtoupper(trim($EmpresaInfo['Nombre']));

// Use HTTP Strict Transport Security to force client to use secure connections only
if (!empty($_GET['debug'])) {
//    echo __LINE__ . $_GET[$nameJWT] . '<br>';
    echo __LINE__ . " COOKIE is <pre>";
    print_r($_COOKIE);
    echo "</pre><br>";
}


$jwt = !empty($_GET[$nameJWT]) ? $_GET[$nameJWT] : (!empty($_COOKIE[$nameJWT]) ? $_COOKIE[$nameJWT] : "");
if (!empty($_GET['debug'])) {
    echo __LINE__ . "  jwt is " . $jwt . "<br>";
}
$hasSession = isset($_COOKIE[$nameJWT]); // Verificar si la cookie existe

if (!empty($jwt)) {
    $key = $config['jwt_secret'];
    $decoded = JWT::decode($jwt, new Key($key, 'HS256'));
    $user = $decoded->user;
    $jwt = "";
    if (!empty($_GET['debug'])) {
        echo __LINE__ . " user from JWT is ";
        print_r($user);
        echo "<br><hr>";
    }
    date_default_timezone_set('America/Guayaquil');
    if (!empty($user->UserRn)) {
        $userInfo = infoUsuario($user->UserRn);

        if (empty($userInfo['Roles'])) {
            header("Location: sinRol.php");
        }
//        print_r($userInfo);

//        print_r($EmpresaInfo);
//        die();
        $user->inactivitytimeout = inactivitytimeout($user->UserRn);

        if (!empty($_GET['debug'])) {
            echo __LINE__ . " user is ";
            print_r($user);
            echo __LINE__ . " inactivitytimeout " . inactivitytimeout($user->UserRn) . "<hr>";
        }
        if (!empty($_GET['debug'])) {
            echo __LINE__ . " user info is <pre>";
            print_r($userInfo);
            echo "</pre><br>";
        }
        $loggedin = new stdClass();
        $loggedin->UserRn = $user->UserRn;
        $payload = array(
            "user" => $loggedin
        );
        $jwt = JWT::encode($payload, $key, 'HS256');
        $expire_time = time() + (365 * 24 * 60 * 60);
        if (!empty($_GET['debug'])) {
            echo __LINE__ . " expire_time  is  " . $expire_time;
        }
        setcookie(strtoupper(trim($EmpresaInfo['Nombre'])) . '_user', json_encode($user), $expire_time, "/");
        setcookie($nameJWT, $jwt, $expire_time, "/");
        setcookie(strtoupper(trim($EmpresaInfo['Nombre'])) . '_layout', 'vertical', $expire_time, "/");
        setcookie(strtoupper(trim($EmpresaInfo['Nombre'])) . '_homePage', $userInfo['HomePage'], $expire_time, "/");
        if (!empty($_GET['debug'])) {
            echo __LINE__ . " COOKIE is <pre>";
            print_r($_COOKIE);
            echo "</pre><br>";
            if (!empty($paginaAdministrador)) {
                echo __LINE__ . " page admin " . $paginaAdministrador . "<br>";
            }
            else{
                echo __LINE__ . " page admin no es <br>";

            }

        }
    } else {
        header("Location: index.php");
        exit();
    }
}
if (!empty($pagePermission) && $hasSession) {
    $can_view_page = true;
    if (empty(has_permission($user->UserRn, $pagePermission))) {
        $can_view_page = false;
    }
    if (!$can_view_page) {
        header("Location: noAutorizado.php");
        exit();
    }
}

if (!empty($_GET[$nameJWT])) {
    $reroute = $_SERVER['PHP_SELF'];
    if (!empty($_GET['debug'])) {
        echo __LINE__ . " GOT HERE - should reroute to " . $reroute . "<br>";
    }
    header("Location: " . $reroute);
    exit();
}
//if (!empty($_GET['debug'])) {
//    die();
//}


//print_r( $userInfo);
?>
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

    #footer.footer-v3 .footer-inner:after {
        content: none !important; /* Elimina el pseudo-elemento por completo */
        display: none !important; /* Asegura que no se renderice */
    }

    #footer.footer-v3 {
        margin-top: 0 !important;
    }

</style>
<style>
    /* Estilo del contenedor del traductor */
    #translator-container {
        position: fixed;
        bottom: 10px;
        right: 10px;
        z-index: 9999;
        display: flex;
        align-items: center;
        background-color: #007bff; /* Azul primario */
        padding: 8px 16px;
        border-radius: 25px;
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.15);
    }

    /* Estilo del icono */
    #translator-icon {
        font-size: 16px;
        color: #ffffff;
        margin-right: 8px;
    }

    .gtranslate_wrapper {
        position: fixed;
        top: 10px; /* Distancia desde la parte superior */
        left: 10px; /* Distancia desde la izquierda */
        z-index: 9999; /* Asegura que esté por encima de otros elementos */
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
                    <i class="ti ti-user"></i> <?php echo ($hasSession) ? $userInfo['Nombre'] : 'Mein Konto' ?>
                </h1>
                <button type="button" class="close" data-dismiss="modal"><i style="color: black !important;"
                                                                            class="ti ti-square-x"
                                                                            aria-hidden="true"></i>
                </button>
            </div>
            <div class="modal-body">
                <?php if ($hasSession): ?>
                    <p><b>Ultima Compra:</b> Fr.300</p>
                    <p><b>Estado:</b> En Proceso</p>
                    <div style="display: flex; justify-content: end;">
                        <a class="btn btn-dark" href="logout.php">Cerrar sesión</a>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="popover-link">Iniciar sesión</a>
                <?php endif; ?>
            </div>

        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div>

<div class="modal fade bs-search" tabindex="-1" role="dialog" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-title">
                <h1>
                    <i class="ti ti-search"></i> Buscar Productos
                </h1>
                <button type="button" class="close" data-dismiss="modal"><i style="color: black !important;"
                                                                            class="ti ti-square-x"
                                                                            aria-hidden="true"></i>
                </button>
            </div>
            <div class="modal-body">
                <input type="text" class="form-control" placeholder="Buscar Productos">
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
                            <?php echo ($hasSession) ? $userInfo['Nombre'] : 'Mein Konto'; ?>
                        </p>
                        <div class="popover-content">
                            <?php if ($hasSession): ?>
                                <p><b>Ultima Compra:</b> Fr.300</p>
                                <p><b>Estado:</b> En Proceso</p>
                                <div style="display: flex; justify-content: end; margin-top: 2rem;">
                                    <a class="btn btn-dark" href="logout.php">Cerrar sesión</a>
                                </div>
                            <?php else: ?>
                                <a href="login.php">Iniciar sesión</a>
                            <?php endif; ?>
                        </div>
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
                        </div>
                        <div class="search dropdown" data-toggle="modal" data-target=".bs-search">
                            <i id="search" class="ti ti-search"></i>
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
        <?php include 'navbar.php'; ?>
        <!-- End header-top -->
    </header><!-- /header -->