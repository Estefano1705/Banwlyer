<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
session_start();
include_once 'libs/Jwt/JWT.php';
include_once 'libs/Jwt/JWK.php';
include_once 'libs/Jwt/Key.php';
include_once 'libs/Jwt/ExpiredException.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

$config = require 'config/config.php';
// Use HTTP Strict Transport Security to force client to use secure connections only
$use_sts = true;

// iis sets HTTPS to 'off' for non-SSL requests
if ($use_sts && isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') {
    header('Strict-Transport-Security: max-age=31536000');
} elseif ($use_sts) {
    header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'], true, 301);
// we are in cleartext at the moment, prevent further execution and output
    die();
}
if ($_SERVER["HTTPS"] != "on") {
    header("Location: https://" . $_SERVER["HTTP_HOST"] . $_SERVER["REQUEST_URI"]);
    exit();
}

if (!empty($_GET['jwt'])) {
    try {
        $key = $config['jwt_secret'];
        $decoded = JWT::decode($_GET['jwt'], new Key($key, 'HS256'));
        $userRn = $decoded->user->UserRn;
//        echo $userRn;
//        die();
    } catch (Exception $e) {
        $decoded = $e->getMessage();
        $userRn = new stdClass();
        $userRn->UserRn = 'invalid';
    }
    $msg = '';
    if ($decoded == 'Expired token') {
        $msg .= '<div class="text-center"><h3>El enlace a vencido</h3>';
        $msg .= '<p>Porfavor, contactese con el administrador para que vuelva a generarlo</p></div>';
    }
}
?>
<!DOCTYPE html>
<style>
    .lds-ripple {
        width: 200px !important;
    }

    .vacio {
        border-color: var(--bs-form-invalid-border-color) !important;
        padding-right: calc(1.5em + 16px);
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23FA896B'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23FA896B' stroke='none'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(.375em + 4px) center;
        background-size: calc(.75em + 8px) calc(.75em + 8px);
    }
</style>
<html lang="en">
<head>
    <!-- Title -->
    <title>Smart Web</title>
    <!-- Required Meta Tag -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta name="handheldfriendly" content="true"/>
    <meta name="MobileOptimized" content="width"/>
    <meta name="description" content="Mordenize"/>
    <meta name="author" content=""/>
    <meta name="keywords" content="Mordenize"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="./dist/images/logos/favicon.png"/>
    <!-- Owl Carousel -->
    <!-- Core Css -->
    <link id="themeColors" rel="stylesheet" href="./dist/css/style-aqua.min.css">
</head>
<body>
<!-- Preloader -->
<div class="preloader">
    <img src="./dist/images/logos/logo.png" alt="loader" class="lds-ripple img-fluid"/>
</div>
<div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-sidebartype="full" data-sidebar-position="fixed"
     data-header-position="fixed">
    <div class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
        <div class="d-flex align-items-center justify-content-center w-100">
            <div class="row justify-content-center w-100">
                <div class="col-md-8 col-lg-6 col-xxl-3">
                    <div class="card mb-0">
                        <div class="card-body pt-5">
                            <a href="index.php" class="text-nowrap logo-img text-center d-block mb-4">
                                <img src="./dist/images/logos/logo.png" width="180" alt="">
                            </a>
                            <?php
                            if ($msg != '') {
                                echo $msg;
                            } else { ?>
                                <div class="mb-5 text-center">
                                    <p class="mb-0 ">
                                        Gracias por registrarte en Altura. Ahora Registraremos tu contraseña para tu
                                        inicio de Sesion
                                    </p>
                                </div>
                                <form>
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Contraseña</label>
                                        <input autocomplete="off" type="password" class="form-control" id="password"
                                               name="password"
                                        >
                                        <div class="invalid-feedback errorPassword">
                                            Ingresa una contraseña
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="passwordC" class="form-label">Confirma tu contraseña</label>
                                        <input autocomplete="off" type="password" class="form-control" id="passwordC"
                                               name="passwordC"
                                        >
                                        <div class="invalid-feedback errorPasswordC">
                                            Confrima tu contraseña
                                        </div>
                                        <div class="invalid-feedback errorPasswordN">
                                            Las contraseñas no coinciden
                                        </div>
                                    </div>
                                    <!--                <a href="./authentication-login.html" class="btn btn-light-primary text-primary w-100 py-8">Regresar al I</a>-->
                                </form>
                                <a id="save" class="btn btn-primary w-100 py-8 mb-3">Registrar
                                    Contraseña</a>
                                <a id="loadingPassword" style="display: none"
                                   class="btn disabled btn-primary w-100 py-8 mb-3">
                                        <span class="spinner-border spinner-border-sm" role="status"
                                              aria-hidden="true"></span>
                                    Cargando...</a>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--  Import Js Files -->
<script src="./dist/libs/jquery/dist/jquery.min.js"></script>
<script src="./dist/libs/simplebar/dist/simplebar.min.js"></script>
<script src="./dist/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<!--  core files -->
<script src="./dist/js/app.min.js"></script>
<script src="./dist/js/app.init.js"></script>
<script src="./dist/js/app-style-switcher.js"></script>
<script src="./dist/js/sidebarmenu.js"></script>
<script src="./dist/js/plugins/toastr-init.js"></script>

<script src="./dist/js/custom.js"></script>
<script>
    let url = '';
    let userRn = '<?php  echo $userRn;?>';
    let data = '';
    $(document).ready(function () {
        if (userRn === 'invalid') {
            toastr.error(
                "Tiempo de expiracion de esta url es inalida, genera otro link de reseteo de contraseña",
                "Error Token Vencido",
                {
                    closeButton: true,
                    timeOut: 6000,
                    progressBar: true,
                    onHidden: function () {
                        window.location = 'login.php'
                    }
                }
            );

        }
    })

    $('#save').on('click', function (e) {
        e.preventDefault()
        let passwordC = $('#passwordC').val()
        let password = $('#password').val()
        console.log('userRn', userRn)
        if (passwordC === '') {
            $('.errorPasswordC').show()
            $('#passwordC').addClass('vacio')
        } else {
            $('.errorPasswordC').hide()
            $('#passwordC').removeClass('vacio')
        }
        if (password === '') {
            $('.errorPassword').show()
            $('#password').addClass('vacio')
        } else {
            $('.errorPassword').hide()
            $('#password').removeClass('vacio')
        }
        if ((password !== passwordC)) {
            $('.errorPasswordN').show()
            $('#passwordC').addClass('vacio')
            toastr.error(
                "Las contraseñas no coinciden",
                "Error",
                {
                    closeButton: true,
                    timeOut: 2000,
                    progressBar: true
                }
            );
        } else {
            if ((password !== '') && (passwordC !== '')) {
                $('#save').hide()
                $('#cambiarContraseña').show()
                url = 'config/ajax.php?function=setResetPassword&' + '&new=' + password + '&UserRn=' + userRn;
                console.log('url set Password', url)
                $.post(url, function (response) {
                        console.log('respuesta set password', response)
                        response = JSON.parse(response)
                        console.log('respuesta set password', response)
                        $('#save').show()
                        $('#cambiarContraseña').hide()
                        if (response.error === false) {
                            toastr.success(
                                "Contraseña Actualizada Correctamente",
                                "Editado",
                                {
                                    closeButton: true,
                                    timeOut: 2000,
                                }
                            );
                            window.location = 'index.php'
                        } else {
                            toastr.error(
                                "Ocurrio un error",
                                "Error",
                                {
                                    closeButton: true,
                                    timeOut: 2000,
                                }
                            );
                        }
                    }
                )
            }
        }


    })
    $('#passwordC').on('keyup', function () {
        if ($('#passwordC').val() !== '') {
            $('.errorPasswordC').hide()
            $('.errorPasswordN').hide()
            $('#passwordC').removeClass('vacio')
        }
    })
    $('#password').on('keyup', function () {
        if ($('#password').val() !== '') {
            $('.errorPassword').hide()
            $('.errorPasswordN').hide()
            $('#password').removeClass('vacio')
            $('#passwordC').removeClass('vacio')
        }
    })
</script>
</body>
</html>