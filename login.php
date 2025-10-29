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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
          integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>

    <title><?php echo strtoupper(trim($EmpresaInfo['Nombre'])) ?> | Login</title>
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500&display=swap');

    body {
        font-family: 'Poppins', sans-serif;
        background: #ececec;
    }

    /*------------ Login container ------------*/

    .box-area {
        width: 930px;
    }

    /*------------ Right box ------------*/

    .right-box {
        padding: 40px 30px 40px 40px;
    }

    /*------------ Custom Placeholder ------------*/

    ::placeholder {
        font-size: 16px;
    }

    .rounded-4 {
        border-radius: 20px;
    }

    .rounded-5 {
        border-radius: 30px;
    }

    .hidden {
        display: none;
    }

    .forgot-password {
        text-align: center;
        margin-top: 10px;
    }

    .forgot-password a {
        text-decoration: none;
        color: #007BFF;
    }

    .forgot-password a:hover {
        text-decoration: underline;
    }


    /*------------ For small screens------------*/

    @media only screen and (max-width: 768px) {

        .box-area {
            margin: 0 10px;

        }

        .left-box {
            height: 100px;
            overflow: hidden;
        }

        .right-box {
            padding: 20px;
        }

    }
</style>
<body>

<!----------------------- Main Container -------------------------->

<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="row border rounded-5 p-3 bg-white shadow box-area">

        <!-- Left Box (Imagen y botones) -->
        <div class="col-md-6 rounded-4 d-flex justify-content-center align-items-center flex-column left-box"
             style="background: #85ff7a;">
            <div class="featured-image mb-3">
                <img src="assets/images/1.png" class="img-fluid" style="width: 250px;">
            </div>
            <p class="text-white fs-2">Bienvenido</p>
            <small class="text-white text-center"
                   style="width: 17rem;">Elige entre iniciar sesión o registrarte</small>
            <div class="d-flex mt-3 mb-5">
                <button id="showLogin" class="btn btn-outline-light me-2">Sign In</button>
                <button id="showRegister" class="btn btn-outline-light">Sign Up</button>
            </div>
        </div>

        <!-- Right Box (Formularios) -->
        <div class="col-md-6 p-4 right-box">
            <!-- Formulario de Login -->
            <div id="loginForm" class="form-container">
                <div class="header-text mb-4">
                    <h2>Iniciar Sesión</h2>
                    <p>Ingresa tus credenciales para continuar.</p>
                </div>
                <div class="input-group mb-3">
                    <input type="text" id="usuario" class="form-control form-control-lg bg-light fs-6"
                           autocomplete="off" placeholder="Correo Electrónico" required>
                </div>
                <div class="input-group mb-3">
                    <input type="password" id="password" class="form-control form-control-lg bg-light fs-6"
                           autocomplete="off" placeholder="Contraseña" required>
                </div>
                <div class="input-group mb-3">
                    <button id="login" class="btn btn-lg btn-primary w-100 fs-6">Iniciar Sesión</button>
                </div>
                <div class="forgot-password">
                    <small><a href="#" id="forgotPasswordLink">Forgot Password?</a></small>
                </div>

            </div>

            <!-- Formulario de Registro -->
            <div id="registerForm" class="hidden form-container">
                <form id="formRegistro" novalidate>
                    <div class="header-text mb-4">
                        <h2>Registrar Cuenta</h2>
                        <p>Completa los siguientes campos para registrarte.</p>
                    </div>
                    <div class="input-group mb-3">
                        <input type="text" name="nombre" class="form-control form-control-lg bg-light fs-6"
                               placeholder="Nombre" required>
                    </div>
                    <div class="input-group mb-3">
                        <input type="email" name="correo" class="form-control form-control-lg bg-light fs-6"
                               placeholder="Correo Electrónico" required>
                        <div class="invalid-feedback">Por favor ingresa,un correo</div>

                    </div>
                    <div class="input-group mb-3">
                        <input type="password" name="password" class="form-control form-control-lg bg-light fs-6"
                               placeholder="Contraseña" required>
                        <div class="invalid-feedback">Por favor, ingresa una contraseña.</div>

                    </div>
                    <div class="input-group mb-3">
                        <input type="password" name="confirm_password"
                               class="form-control form-control-lg bg-light fs-6" placeholder="Confirmar Contraseña"
                               required>
                        <div class="invalid-feedback">Por favor, confirma la contraseña.</div>
                        <div class="invalid-feedback error-password" style="display: none; color: red;">
                            Las contraseñas no coinciden.
                        </div>

                    </div>
                    <div class="input-group mb-4 d-flex align-items-center">
                        <input type="checkbox" name="mayorista" id="mayorista" class="form-check-input me-2">
                        <label for="mayorista" class="form-check-label text-secondary">Soy Mayorista</label>
                    </div>
                    <div class="input-group mb-4 d-flex align-items-center">
                        <input type="checkbox" name="terminos" id="terminos" class="form-check-input me-2" >
                        <label for="terminos" class="form-check-label text-secondary">
                            Acepto los <a href="terminos-y-condiciones.html" target="_blank">términos y condiciones</a>
                        </label>
                    </div>
                    <div class="input-group mb-4 d-flex align-items-center">
                        <input type="checkbox" name="notificaciones" id="notificaciones" class="form-check-input me-2">
                        <label for="notificaciones" class="form-check-label text-secondary">
                            Deseo recibir noticias por correo electrónico
                        </label>
                    </div>
                    <!-- Fin de los checkboxes -->

                    <div class="input-group mb-3">
                        <button type="submit" id="registrar" class="btn btn-lg btn-primary w-100 fs-6">Registrar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel"
     aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="forgotPasswordModalLabel">¿Olvidaste tu contraseña?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Ingresa tu correo para restablecer tu contraseña.</p>
                <div class="mb-3">
                    <input type="email" id="resetEmail" class="form-control" placeholder="tu_correo@example.com"
                           required>
                    <div class="invalid-feedback">El correo no puede estar vacío.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" id="sendResetEmail" class="btn btn-primary">Enviar</button>
            </div>
        </div>
    </div>
</div>

<script src="dist/libs/jquery/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="dist/js/custom.js"></script>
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
</script>

<script>
    $(document).ready(function () {
        $('#showLogin').on('click', function () {
            $('#loginForm').removeClass('hidden');
            $('#registerForm').addClass('hidden');
        });
        // Muestra el formulario de registro y oculta el de login
        $('#showRegister').on('click', function () {
            $('#registerForm').removeClass('hidden');
            $('#loginForm').addClass('hidden');
        });
        $('#formRegistro').on('submit', function (e) {
            e.preventDefault(); // Evita la recarga de la página

            const form = this;

            // Validar los campos obligatorios con HTML5
            if (!form.checkValidity()) {
                $(form).addClass('was-validated'); // Agrega los estilos de validación de Bootstrap
                return;
            }

            // Verificar si las contraseñas coinciden
            let password = $('[name="password"]').val();
            let confirmPassword = $('[name="confirm_password"]').val();
            if (password !== confirmPassword) {
                $('.error-password').show(); // Muestra el mensaje de error
                return;
            } else {
                $('.error-password').hide(); // Oculta el mensaje de error si coinciden
            }
            let terminosAceptados = $('[name="terminos"]').is(':checked');
            if (!terminosAceptados) {
                toastr.error("Debes aceptar los términos y condiciones para continuar.");
                return;
            }
            let recibirNoticias = $('[name="notificaciones"]').is(':checked');

            $.ajax({
                method: 'POST',
                url: 'config/ajax.php',
                data: {
                    function: 'setUsuario',
                    Nombre: $('[name="nombre"]').val(),
                    Usuario: $('[name="correo"]').val(),
                    Password: password,
                    Mayorista: !!$('[name="mayorista"]').is(':checked'),
                    Terminos: !!$('[name="terminos"]').is(':checked'),
                    Notificaciones: !!$('[name="notificaciones"]').is(':checked')
                },
                success: function (response) {
                    response = JSON.parse(response);
                    if (!response.error) {
                        toastr.success(
                            "Usuario Registrado correctamente"
                        );
                        console.log(response);
                        $('#formRegistro')[0].reset();
                        $('#showLogin').click()
                    } else {
                        toastr.error(response.mensaje)
                    }
                },
                error: function () {
                    toastr.error("Hubo un error al guardar usuario Por favor, intenta de nuevo.");
                }
            })
        });
        $('#forgotPasswordLink').on('click', function (e) {
            e.preventDefault();
            $('#forgotPasswordModal').modal('show');
        });
        // Enviar correo de recuperación con validación
        $('#sendResetEmail').on('click', function () {
            const email = $('#resetEmail').val();

            if (!email) {
                $('#resetEmail').addClass('is-invalid');
                return;
            }

            $('#resetEmail').removeClass('is-invalid'); // Quitar mensaje de error si el campo está correcto

            // Simular envío de datos por AJAX
            $.ajax({
                url: 'config/ajax.php?function=correoForgotPassword', // Cambia esta URL con la ruta real de tu backend
                method: 'POST',
                data: {
                    Usuario: email,
                },
                success: function (response) {
                    toastr.success(
                        "Si el correo proporcionado es correcto, revisa tu mail para restablecer tu contraseña. Si no encuentras el correo, revisa tu bandeja de spam."
                    );
                    console.log(response);
                    $('#forgotPasswordModal').modal('hide');
                },
                error: function () {
                    toastr.error("Hubo un error al enviar el correo. Por favor, intenta de nuevo.");
                }
            });


        });
        $('#login').on('click', function (e) {
            e.preventDefault();

            // Obtener valores de los campos
            let usuario = $('#usuario').val().trim();
            let password = $('#password').val().trim();
            let isValid = true;

            // Limpiar cualquier mensaje de error previo
            $('#usuario, #password').removeClass('is-invalid').removeClass('is-valid');

            // Validar el campo de usuario
            if (usuario === '') {
                $('#usuario').addClass('is-invalid'); // Agrega la clase de error de Bootstrap
                isValid = false;
            } else {
                $('#usuario').addClass('is-valid'); // Agrega la clase de éxito de Bootstrap
            }

            // Validar el campo de contraseña
            if (password === '') {
                $('#password').addClass('is-invalid');
                isValid = false;
            } else {
                $('#password').addClass('is-valid');
            }

            // Si no es válido, detener el proceso
            if (!isValid) {
                return;
            }

            // Mostrar un spinner en el botón mientras se procesa el inicio de sesión
            $(this).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Cargando...');
            $(this).prop('disabled', true); // Desactivar el botón mientras se procesa

            // Datos para la solicitud AJAX
            let url = 'config/ajax.php';
            let data = {
                function: 'preLogin',
                usuario: usuario,
                password: password
            };

            // Solicitud AJAX
            $.post(url, data, function (respuesta) {
                // Depurar la respuesta recibida
                console.log('Respuesta es:', respuesta);

                // Restablece el texto del botón
                $('#login').html('Iniciar Sesión');
                $('#login').prop('disabled', false); // Reactivar el botón

                // Procesar la respuesta del servidor
                try {
                    respuesta = JSON.parse(respuesta);

                    // Si no hay error, redireccionar al usuario
                    if (respuesta.error === false) {
                        console.log("Redirigiendo a:", respuesta.jwt);
                        window.location.replace(respuesta.jwt);
                    }

                    // Manejar mensajes según el tipo de error
                    switch (respuesta.mensaje) {
                        case 'login invalido':
                            if (respuesta.intentos === 0) {
                                toastr.error(
                                    "Superaste la cantidad de intentos, te enviaremos un correo de desbloqueo.",
                                    "Usuario Bloqueado",
                                    {closeButton: true, timeOut: 5000, progressBar: true}
                                );
                                $('#login').addClass('disabled');
                            } else {
                                toastr.error(
                                    `Usuario o contraseña incorrectos. ¡Te quedan ${respuesta.intentos} intentos!`,
                                    "Vuelve a intentarlo",
                                    {closeButton: true, timeOut: 5000, progressBar: true}
                                );
                            }
                            $('#usuario').addClass('is-invalid');
                            break;
                        case 'correo invalido':
                            toastr.error(
                                "Correo inválido. Por favor, intenta de nuevo.",
                                "Oops!!",
                                {closeButton: true, timeOut: 5000, progressBar: true}
                            );
                            $('#usuario').addClass('is-invalid');
                            break;
                        case 'Inactivo':
                            toastr.error(
                                "Usuario inactivo, contacta al administrador.",
                                "Atención",
                                {closeButton: true, timeOut: 5000, progressBar: true}
                            );
                            $('#usuario').addClass('is-invalid');
                            break;
                        case 'Vacaciones':
                            toastr.error(
                                "Usuario inactivo, contacta al administrador.",
                                "¡Disfruta tus vacaciones!",
                                {closeButton: true, timeOut: 5000, progressBar: true}
                            );
                            $('#usuario').addClass('is-invalid');
                            break;
                        case 'bloqueo':
                            toastr.error(
                                "Superaste la cantidad de intentos, te enviaremos un correo de desbloqueo.",
                                "Usuario Bloqueado",
                                {closeButton: true, timeOut: 5000, progressBar: true}
                            );
                            $('#login').addClass('disabled');
                            break;
                    }
                } catch (error) {
                    toastr.error("Error procesando la respuesta del servidor.", "Error en el sistema");
                    console.error('Error procesando JSON:', error);
                }
            }).fail(function () {
                // Error en la solicitud AJAX
                toastr.error(
                    "Ocurrió un problema al comunicarse con el servidor. Por favor, intenta de nuevo más tarde.",
                    "Error de conexión",
                    {closeButton: true, timeOut: 3000, progressBar: true}
                );
                $('#login').html('Iniciar Sesión');
                $('#login').prop('disabled', false); // Habilitar el botón nuevamente
            });
        });
    });
</script>

</body>
</html>