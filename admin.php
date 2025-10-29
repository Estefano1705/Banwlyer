<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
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
$customs = 'config/config.php';
if (!file_exists($customs)) {
//    echo "El archivo no existe en el directorio.";
    header('Location: init.php');
    die();
}
include_once 'config/init.php';
//Obtiene datos de la empresa
$EmpresaInfo = infoEmpresa();
//print_r($EmpresaInfo);
// Quita espacios y transforma en mayusculas el nombre de la empresa para convertirlo en JWT_NOMBREDELAEMPRESA
$nameJWT = 'JWT_' . strtoupper(trim($EmpresaInfo['Nombre']));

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
    <title><?php echo strtoupper(trim($EmpresaInfo['Nombre'])) ?> | Login</title>
    <!-- Required Meta Tag -->
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <!--    <link rel="manifest" href="manifest.json">-->
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta name="handheldfriendly" content="true"/>
    <meta name="MobileOptimized" content="width"/>
    <meta name="description" content="Mordenize"/>
    <meta name="author" content=""/>
    <meta name="keywords" content="Mordenize"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="dist/images/logos/favicon.png"/>
    <!-- Owl Carousel -->
    <link rel="stylesheet" href="dist/libs/owl.carousel/dist/assets/owl.carousel.min.css">
    <!-- Core Css -->
    <link id="themeColors" rel="stylesheet" href="dist/css/style-aqua.min.css">
</head>
<body>
<!-- Preloader -->
<div class="preloader">
    <img src='dist/images/logos/smel.svg' alt="loader" class="lds-ripple img-fluid"/>
</div>
<!-- Body Wrapper -->
<div class="page-wrapper" id="main-wrapper" data-layout="horizontal" data-navbarbg="skin6" data-sidebartype="full"
     data-sidebar-position="fixed" data-header-position="fixed">
    <div class="position-relative overflow-hidden radial-gradient min-vh-100">
        <div class="position-relative z-index-5">
            <div class="row">
                <div class="col-xl-7 col-xxl-8">
                    <a href="index.php" class="text-nowrap logo-img d-block px-4 py-9 w-100">
                        <img src="dist/images/logos/smel.svg" width="180" alt="">
                    </a>
                    <div class="d-none d-xl-flex align-items-center justify-content-center"
                         style="height: calc(100vh - 80px);">
                        <img src="dist/images/logos/fondo.svg" alt="" class="img-fluid" width="500">
                    </div>
                </div>
                <div id="cardLogin" class="col-xl-5 col-xxl-4">
                    <div class="authentication-login min-vh-100 bg-body row justify-content-center align-items-center p-4">
                        <div class="col-sm-8 col-md-6 col-xl-9">
                            <h2 class="mb-3 fs-7 fw-bolder">Bienvenido a <?php echo strtoupper(trim($EmpresaInfo['Nombre']))?></h2>
                            <p class=" mb-9">Tu administrador Virtual</p>
                            <form class=" ">
                                <div class="mb-3">
                                    <label for="usuario" class="form-label">Usuario</label>
                                    <input type="email" class="form-control " id="usuario">
                                    <div class="invalid-feedback errorUsuario">
                                        El usuario no puede ser vacio
                                    </div>
                                    <div class="invalid-feedback errorUsuario2">
                                        Revisa tus credenciales
                                    </div>
                                    <div class="invalid-feedback errorUsuario3">
                                        Ingresa un correo valido
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label for="password" class="form-label">Contraseña</label>
                                    <input type="password" aria-autocomplete="none" autocomplete="off"
                                           class="form-control" id="password">
                                    <div class="invalid-feedback errorPassword">
                                        Ingresa contraseña
                                    </div>
                                </div>
                                <button id="login" class="btn btn-primary w-100 py-8 mb-4 rounded-2">Iniciar Sesión
                                </button>
                            </form>
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <a role="button" id="forgot" class="text-primary fw-medium">Olvidaste la contraseña?</a>
                            </div>
                        </div>
                    </div>

                </div>
                <div style="display: none" id="cardReset" class="col-xl-5 col-xxl-4">
                    <div class="card mb-0 shadow-none rounded-0 min-vh-100 h-100">
                        <div class="d-flex align-items-center w-100 h-100">
                            <div class="card-body">
                                <div class="mb-5">
                                    <h2 class="fw-bolder fs-7 mb-3">Olvidaste tu contraseña?</h2>
                                    <p class="mb-0 ">
                                        Por favor ingrese su email y nosostros enviaremos un link para resetear su
                                        contraseña.
                                    </p>
                                </div>
                                <form>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email </label>
                                        <input autocomplete="off" type="email" class="form-control" id="email"
                                               aria-describedby="emailHelp">
                                    </div>
                                    <a id="forgotPassword" class="btn btn-primary w-100 py-8 mb-3">Resetear
                                        Contraseña</a>
                                    <a id="loadingPassword" disabled="" style="display: none"
                                       class="btn btn-primary w-100 py-8 mb-3">
                                        <span class="spinner-border spinner-border-sm" role="status"
                                              aria-hidden="true"></span>
                                        Cargando...</a>
                                    <a role="button" id="signIn" class="btn btn-light-primary text-primary w-100 py-8">Quiero
                                        Iniciar
                                        Sesión</a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<div
        class="modal fade"
        id="modalReset"
        data-bs-backdrop="static"
        data-bs-keyboard="false"
        tabindex="-1"
        aria-labelledby="staticBackdropLabel"
        aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Correo Enviado !!!
                </h4>
            </div>
            <div class="modal-body">
                <p>
                    Si, el correo que nos proporcionaste es correcto hemos enviado un link para el reseteo , si no lo
                    encuentras revisa tu bandeja de correos no deseados
                </p>
            </div>
            <div class="modal-footer">
                <button
                        id="closeReset"
                        type="button"
                        class="btn btn-primary  font-medium waves-effect text-start"
                        data-bs-dismiss="modal">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Import Js Files -->
<script src="dist/libs/jquery/dist/jquery.min.js"></script>
<script src="dist/libs/simplebar/dist/simplebar.min.js"></script>
<script src="dist/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<!-- core files -->
<script src="dist/js/app.min.js"></script>
<script src="dist/js/app.horizontal.init.js"></script>
<script src="dist/js/sidebarmenu.js"></script>

<script src="dist/js/custom.js"></script>
<!-- current page js files -->
<script src="dist/libs/owl.carousel/dist/owl.carousel.min.js"></script>
<script src="dist/js/plugins/toastr-init.js"></script>
<script>
    let url = ''
    let respuesta = ''
    let data = ''


    function obtenerCookie(nombre) {
        let nombreEQ = nombre + "=";
        let cookies = document.cookie.split(';');
        for (let i = 0; i < cookies.length; i++) {
            let cookie = cookies[i];
            while (cookie.charAt(0) === ' ') {
                cookie = cookie.substring(1, cookie.length);
            }
            if (cookie.indexOf(nombreEQ) === 0) {
                return cookie.substring(nombreEQ.length, cookie.length);
            }
        }
        return null;
    }

    // Ejemplo de uso
    let jwt = obtenerCookie('<?php echo $nameJWT ?>');
    if (jwt) {
        console.log('tengo jwt', jwt);
        //console.log('tengo jwt', obtenerCookie('<?php //echo strtoupper(trim($EmpresaInfo['Nombre'])).'_homePage'?>//'));
        let homepageNew = obtenerCookie('<?php echo strtoupper(trim($EmpresaInfo['Nombre'])) . '_homePage'?>');
        window.location.href = homepageNew;
    }
    $('#login').on('click', function (e) {
        e.preventDefault()
        let usuario = $('#usuario').val()
        let password = $('#password').val()
        if (usuario === '') {
            $('.errorUsuario').show()
            $('#usuario').addClass('vacio')
        } else {
            $('.errorUsuario').hide()
            $('#usuario').removeClass('vacio')
        }
        if (password === '') {
            $('.errorPassword').show()
            $('#password').addClass('vacio')
        } else {
            $('.errorPassword').hide()
            $('#password').removeClass('vacio')
        }
        if ((password !== '') && (usuario !== '')) {
            $(this).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Cargando...')
            url = 'config/ajax.php'
            data = {
                function: 'preLogin',
                usuario: usuario,
                password: password
            }
            console.log('url', url)
            $.post(url, data, function (respuesta) {
                console.log('respuesta es', respuesta)
                respuesta = JSON.parse(respuesta)
                $('#login').html('Iniciar Sesion')
                console.log(respuesta)
                if (respuesta.error === false) {
                    console.log("SHOULD REDIRECT to ", respuesta.jwt);
                    window.location.replace(respuesta.jwt);
                }
                if (respuesta.mensaje === 'login invalido') {
                    if (respuesta.intentos  === 0) {
                        toastr.error(
                            "Superaste la cantidad de intentos, te enviaremos un correo de desbloqueo",
                            "Usuario Bloqueado",
                            {
                                closeButton: true,
                                timeOut: 3000,
                                progressBar: true
                            }
                        );
                        $('#login').addClass('disabled')
                    } else {
                        toastr.error(
                            "Usuario o contraseña incorrectos",
                            "Vuelve a intentarlo! Te quedan " + respuesta.intentos + " intentos",
                            {
                                closeButton: true,
                                timeOut: 1500,
                                progressBar: true
                            }
                        );
                    }
                    $('.errorUsuario2').show()
                    $('#usuario').addClass('vacio')
                }
                if (respuesta.mensaje === 'correo invalido') {
                    toastr.error(
                        "Correo  Invalido",
                        " Ups!!! Vuelve a intentarlo",
                        {
                            closeButton: true,
                            timeOut: 1500,
                            progressBar: true
                        }
                    );
                    $('.errorUsuario3').show()
                    $('#usuario').addClass('vacio')
                }
                if (respuesta.mensaje === 'Inactivo') {
                    toastr.error(
                        "Usuario Inactivo, contacta al administrador",
                        "Atencion",
                        {
                            closeButton: true,
                            timeOut: 1500,
                            progressBar: true
                        }
                    );
                    $('.errorUsuario3').show()
                    $('#usuario').addClass('vacio')
                }
                if (respuesta.mensaje === 'Vacaciones') {
                    toastr.error(
                        "Usuario Inactivo, contacta al administrador",
                        "Disfruta tus vacaciones",
                        {
                            closeButton: true,
                            timeOut: 1500,
                            progressBar: true
                        }
                    );
                    $('.errorUsuario3').show()
                    $('#usuario').addClass('vacio')
                }
                if (respuesta.mensaje === 'bloqueo') {
                    toastr.error(
                        "Superaste la cantidad de intentos, te enviaremos un correo de desbloqueo",
                        "Usuario Bloqueado",
                        {
                            closeButton: true,
                            timeOut: 3000,
                            progressBar: true
                        }
                    );
                    $('#login').addClass('disabled')
                }
            })
        }

    })
    $('#usuario').on('keyup', function () {
        if ($('#usuario').val() !== '') {
            $('.errorUsuario').hide()
            $('.errorUsuario2').hide()
            $('.errorUsuario3').hide()
            $('#usuario').removeClass('vacio')
        }
    })
    $('#password').on('keyup', function () {
        if ($('#usuario').val() !== '') {
            $('.errorPassword').hide()
            $('.errorUsuario2').hide()
            $('#password').removeClass('vacio')
            $('#usuario').removeClass('vacio')
        }
    })
    $('#forgot').on('click', function (e) {
        e.preventDefault()
        $('#cardReset').fadeIn();
        $('#cardLogin').fadeOut();
    })
    $('#signIn').on('click', function (e) {
        e.preventDefault()
        $('#cardReset').fadeOut();
        $('#cardLogin').fadeIn();
    })
    $('#forgotPassword').on('click', function (e) {
        e.preventDefault()
        url = 'config/ajax.php?function=correoForgotPassword&Usuario=' + $('#email').val()
        console.log('url reset', url)
        $('#loadingPassword').show()
        $('#forgotPassword').hide()
        $.post(url, function (response) {
            console.log('reset password response', response)
            $('#loadingPassword').hide()
            $('#forgotPassword').show()
            response = JSON.parse(response)
            console.log('reset password response', response)
            if (response.error === false) {
                {
                    $('#modalReset').modal('show')
                }
            }
        })
    })
    $('#closeReset').on('click', function (e) {
        e.preventDefault()
        location.reload()
    })
    $(document).ready(function () {

    })

</script>
</body>
</html>