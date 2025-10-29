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
    echo __LINE__ . $_GET[$nameJWT] . '<br>';
    echo __LINE__ . " COOKIE is <pre>";
    print_r($_COOKIE);
    echo "</pre><br>";
}

if (empty($_GET[$nameJWT]) && empty($_COOKIE[$nameJWT])) {
    header("Location: index.php");
    exit();
}
$jwt = !empty($_GET[$nameJWT]) ? $_GET[$nameJWT] : (!empty($_COOKIE[$nameJWT]) ? $_COOKIE[$nameJWT] : "");
if (!empty($_GET['debug'])) {
    echo __LINE__ . "  jwt is " . $jwt . "<br>";
}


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

        if (!empty($post['debug'])) {
            echo __LINE__ . " UserInfo es ";
            echo '<pre>';
            print_r($userInfo);
            echo '</pre>';
            echo "<br><hr>";
        }
        if (empty($userInfo['Roles'])) {
            header("Location: sinRol.php");
        }
        $user->inactivitytimeout = inactivitytimeout($user->UserRn);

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
        }
    } else {
        header("Location: index.php");
        exit();
    }
}
if (!empty($pagePermission)) {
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

//print_r( $userInfo);
?>
<!DOCTYPE html >
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta name="handheldfriendly" content="true"/>
    <meta name="MobileOptimized" content="width"/>
    <meta name="description" content="Mordenize"/>
    <meta name="author" content=""/>
    <meta name="keywords" content="Mordenize"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <!--Favicon -->
    <!--    <link rel="manifest" href="manifest.json">-->
    <link rel="shortcut icon" type="image/png" href="dist/images/logos/favicon.png"/>
    <link rel="stylesheet" href="dist/libs/owl.carousel/dist/assets/owl.carousel.min.css">

    <!--Core Css-->
    <link id="themeColors" rel="stylesheet" href="dist/css/style-aqua.min.css">
    <link rel="stylesheet" href="dist/libs/select2/dist/css/select2.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap"
          rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
          rel="stylesheet">
    <link rel="stylesheet" href="dist/css/select2.css">
    <style>
        #main-wrapper[data-layout=vertical][data-header-position=fixed] .body-wrapper > .container-fluid, #main-wrapper[data-layout=vertical][data-header-position=fixed] .body-wrapper > .container-lg, #main-wrapper[data-layout=vertical][data-header-position=fixed] .body-wrapper > .container-md, #main-wrapper[data-layout=vertical][data-header-position=fixed] .body-wrapper > .container-sm, #main-wrapper[data-layout=vertical][data-header-position=fixed] .body-wrapper > .container-xl, #main-wrapper[data-layout=vertical][data-header-position=fixed] .body-wrapper > .container-xxl {
            padding-top: calc(70px + 0px);
        }

        .text-success {
            --bs-text-opacity: 1;
            color: #398339 !important;
        }

        .bg-success {
            background: #398339 !important;
            color: white !important;
        }
        .toast-success {
            background-color: #398339 !important; /* Cambiar el color de fondo (ejemplo: verde) */
            color: #fff !important;               /* Cambiar el color del texto */
        }


        /*#main-wrapper[data-layout="horizontal"] .app-header {*/
        /*    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1) !important;*/
        /*    background: #fff;*/
        /*}*/

        /*.app-header.fixed-header {*/
        /*    box-shadow: unset !important;*/

        /*}*/

        #navPerfil .ti-settings:hover {
            animation: 0.2s fa-spin ease-in-out;
        }

        @media (max-width: 991px) {
            #navPerfil {
                border-bottom-left-radius: 25px;
                border-bottom-right-radius: 25px;
                box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075) !important;
            }
        }

        .lds-ripple {
            width: 200px !important;
        }

        .btn-success:hover {
            background-color: #398339 !important;
            border-color: #398339 !important;
        }

        .btn-success {
            background-color: #398339 !important;
            border-color: #398339 !important;
        }

        * {
            font-family: "Poppins", sans-serif;
            /*font-optical-sizing: auto;*/
            /*font-weight: < weight >;*/
            /*font-style: normal;*/
            /*font-variation-settings: "wdth" 100,*/
            /*"YTLC" 500;*/
        }

        @media (max-width: 992px) {
            #main-wrapper[data-layout="horizontal"] .app-header.fixed-header .navbar {
                background: #fff;
                padding: 0 15px;
                border-radius: 15px;
                box-shadow: 1px 0 20px 0 rgba(0, 0, 0, .12);
                margin-top: 15px;
            }

            #main-wrapper[data-layout="horizontal"] .app-header {
                box-shadow: none;
            }

            #main-wrapper[data-layout="horizontal"][data-sidebar-position="fixed"] .left-sidebar {
                padding-top: 0;
            }

            #main-wrapper[data-layout="horizontal"][data-header-position="fixed"] .left-sidebar {
                padding-top: 0;
            }

            .left-sidebar {
                z-index: 51;
            }
        }

        #preloader2 {
            position: absolute;
            top: calc(50% - 3.5px);
            left: 0;
            right: 0;
            margin: 0 auto;
        }

    </style>

<body>
<!--<div class="preloader">-->
<!--    <img src='dist/images/logos/smel.svg' alt="loader" class="lds-ripple img-fluid"/>-->
<!--</div>-->
<!--<div class="preloader" id="preparandoTodo" style="display: none !important">-->
<!--    <div class="row justify-content-center align-items-center" id="preloader2">-->
<!--        <div class="spinner-border text-primary me-4" role="status">-->
<!--            <span class="visually-hidden">Loading...</span>-->
<!--        </div>-->
<!--        <img src='dist/images/logos/smel.svg' alt="loader" class="mt-3 lds-ripple img-fluid"/>-->
<!--    </div>-->
<!---->
<!---->
<!--</div>-->
<?php
if (empty($_COOKIE[strtoupper(trim($EmpresaInfo['Nombre'])) . '_layout'])) {
    include_once 'navbar.php';
} else {
    if ($_COOKIE[strtoupper(trim($EmpresaInfo['Nombre'])) . '_layout'] == 'horizontal') {
        include_once 'navbar.php';
    } else {
        include_once 'navVertical.php';
    }
}
?>
<!--Main wrapper-->
<div class="body-wrapper">

    <?php
    if (!empty($_COOKIE[strtoupper(trim($EmpresaInfo['Nombre'])) . '_layout'])) {
        if ($_COOKIE[strtoupper(trim($EmpresaInfo['Nombre'])) . '_layout'] != 'horizontal') {
            include_once 'header-vertical.php';
            echo '<div class="container-fluid mw-100 ">';
        } else {
            echo '<div class="container-fluid ">';
        }
    } else {
        echo '<div class="container-fluid ">';
    }
    ?>

