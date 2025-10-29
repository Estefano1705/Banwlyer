</div>
</div>
</div>
<div class="offcanvas offcanvas-end  customizer" tabindex="-1" id="offcanvasExample"
     aria-labelledby="offcanvasExampleLabel" data-simplebar="">
    <div class="d-flex align-items-center justify-content-between p-3 border-bottom">
        <h4 class="offcanvas-title fw-semibold" id="offcanvasExampleLabel">Configuraciones</h4>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-4">
        <div class="theme-option pb-4">
            <h6 class="fw-semibold fs-4 mb-1">Opciones de tema</h6>
            <div class="d-flex align-items-center gap-3 my-3">
                <a href="javascript:void(0)" onclick="toggleTheme('dist/css/style.min.css')"
                   class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center gap-2 light-theme text-dark">
                    <i class="ti ti-brightness-up fs-7 text-primary"></i>
                    <span class="text-dark">Light</span>
                </a>
                <a href="javascript:void(0)" onclick="toggleTheme('dist/css/style-dark.min.css')"
                   class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center gap-2 dark-theme text-dark">
                    <i class="ti ti-moon fs-7 "></i>
                    <span class="text-dark">Dark</span>
                </a>
            </div>
        </div>
        <div class="theme-colors pb-4">
            <h6 class="fw-semibold fs-4 mb-1">Colores</h6>
            <div class="d-flex align-items-center gap-3 my-3">
                <ul class="list-unstyled mb-0 d-flex gap-3 flex-wrap change-colors">
                    <li class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center justify-content-center">
                        <a href="javascript:void(0)"
                           class="rounded-circle position-relative d-block customizer-bgcolor skin1-bluetheme-primary active-theme "
                           onclick="toggleTheme('dist/css/style.min.css')" data-color="blue_theme"
                           data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="BLUE_THEME"><i
                                    class="ti ti-check text-white d-flex align-items-center justify-content-center fs-5"></i></a>
                    </li>
                    <li class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center justify-content-center">
                        <a href="javascript:void(0)"
                           class="rounded-circle position-relative d-block customizer-bgcolor skin2-aquatheme-primary "
                           onclick="toggleTheme('dist/css/style-aqua.min.css')" data-color="aqua_theme"
                           data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="AQUA_THEME"><i
                                    class="ti ti-check  text-white d-flex align-items-center justify-content-center fs-5"></i></a>
                    </li>
                    <li class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center justify-content-center">
                        <a href="javascript:void(0)"
                           class="rounded-circle position-relative d-block customizer-bgcolor skin3-purpletheme-primary"
                           onclick="toggleTheme('dist/css/style-purple.min.css')" data-color="purple_theme"
                           data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="PURPLE_THEME"><i
                                    class="ti ti-check  text-white d-flex align-items-center justify-content-center fs-5"></i></a>
                    </li>
                    <li class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center justify-content-center">
                        <a href="javascript:void(0)"
                           class="rounded-circle position-relative d-block customizer-bgcolor skin4-greentheme-primary"
                           onclick="toggleTheme('dist/css/style-green.min.css')" data-bs-toggle="tooltip"
                           data-bs-placement="top" data-bs-title="GREEN_THEME"><i
                                    class="ti ti-check  text-white d-flex align-items-center justify-content-center fs-5"></i></a>
                    </li>
                    <li class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center justify-content-center">
                        <a href="javascript:void(0)"
                           class="rounded-circle position-relative d-block customizer-bgcolor skin5-cyantheme-primary"
                           onclick="toggleTheme('dist/css/style-cyan.min.css')" data-bs-toggle="tooltip"
                           data-bs-placement="top" data-bs-title="CYAN_THEME"><i
                                    class="ti ti-check  text-white d-flex align-items-center justify-content-center fs-5"></i></a>
                    </li>
                    <li class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center justify-content-center">
                        <a href="javascript:void(0)"
                           class="rounded-circle position-relative d-block customizer-bgcolor skin6-orangetheme-primary"
                           onclick="toggleTheme('dist/css/style-orange.min.css')" data-bs-toggle="tooltip"
                           data-bs-placement="top" data-bs-title="ORANGE_THEME"><i
                                    class="ti ti-check  text-white d-flex align-items-center justify-content-center fs-5"></i></a>
                    </li>
                </ul>
            </div>
        </div>
        <?php
        if (empty($_COOKIE[strtoupper(trim($EmpresaInfo['Nombre'])) . '_layout'])) {
            $horizontal = 'text-primary';
            $vertical = 'text-dark';
        } else {
            if ($_COOKIE[strtoupper(trim($EmpresaInfo['Nombre'])) . '_layout'] == 'horizontal') {
                $horizontal = 'text-primary';
                $vertical = 'text-dark';
            } else {
                $horizontal = 'text-dark';
                $vertical = 'text-primary';
            }
        }
        ?>
        <div class="layout-type pb-4">
            <h6 class="fw-semibold fs-4 mb-1">Menu</h6>
            <div class="d-flex align-items-center gap-3 my-3">
                <a type="button" id="btnVertical"
                   class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center gap-2">
                    <i class="ti ti-layout-sidebar fs-6 <?php echo $vertical ?>"></i>
                    <span class="text-dark">Vertical</span>
                </a>
                <a type="button" id="btnHorizontal"
                   class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center gap-2">
                    <i class="ti ti-layout-navbar fs-6 <?php echo $horizontal ?>"></i>
                    <span class="text-dark">Horizontal</span>
                </a>
            </div>
        </div>
        <div class="container-option pb-4">
            <h6 class="fw-semibold fs-4 mb-1">Contenedor </h6>
            <div class="d-flex align-items-center gap-3 my-3">
                <a href="javascript:void(0)"
                   class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center gap-2 boxed-width text-dark">
                    <i class="ti ti-layout-distribute-vertical fs-7 <?php echo $horizontal ?>"></i>
                    <span class="text-dark">Ajustado</span>
                </a>
                <a href="javascript:void(0)"
                   class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center gap-2 full-width text-dark">
                    <i class="ti ti-layout-distribute-horizontal fs-7 <?php echo $vertical ?>"></i>
                    <span class="text-dark">Full</span>
                </a>
            </div>
        </div>
        <div class="card-with pb-4">
            <h6 class="fw-semibold fs-4 mb-1">Bordes</h6>
            <div class="d-flex align-items-center gap-3 my-3">
                <a href="javascript:void(0)"
                   class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center gap-2 text-dark cardborder">
                    <i class="ti ti-border-outer fs-7"></i>
                    <span class="text-dark">Borders</span>
                </a>
                <a href="javascript:void(0)"
                   class="rounded-2 p-9 customizer-box hover-img d-flex align-items-center gap-2 cardshadow">
                    <i class="ti ti-border-none fs-7"></i>
                    <span class="text-dark">Sombras</span>
                </a>
            </div>
        </div>
    </div>
</div>
<!-- Import Js Files -->
<!-- ---------------------------------------------- -->
<script src="dist/libs/jquery/dist/jquery.min.js"></script>
<script src="dist/libs/simplebar/dist/simplebar.min.js"></script>
<script src="dist/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/js-cookie@3.0.1/dist/js.cookie.min.js"></script>

<!-- ---------------------------------------------- -->
<!-- core files -->
<!-- ---------------------------------------------- -->
<script src="dist/js/app.min.js"></script>
<script src="dist/js/app.horizontal.init.js"></script>
<script src="dist/js/app-style-switcher.js"></script>
<script src="dist/js/sidebarmenu.js"></script>

<script src="dist/js/custom.js"></script>
<!--<script src="dist/libs/prismjs/prism.js"></script>-->

<!-- ---------------------------------------------- -->
<!-- current page js files -->
<!-- ---------------------------------------------- -->
<!--<script src="dist/js/apps/chat.js"></script> https://kamranahmed.info/toast-->

<script src="dist/js/plugins/toastr-init.js"></script>
<!--<script src="dist/libs/select2/dist/js/select2.full.min.js"></script>-->
<!--<script src="dist/libs/select2/dist/js/select2.min.js"></script>-->

<script>
    let url = '';
    let titulos = '';
    let child = '';
    let logoEmpresa = '<?php echo $EmpresaInfo['Logo']?>';
    let nombreEmpresa = '<?php echo $EmpresaInfo['Nombre']?>';
    let rucEmpresa = '<?php echo $EmpresaInfo['Ruc']?>';
    let paginas = '';
    let jwt = '<?php echo $jwt ?>'
    let inactivitytimeout = '<?php echo $user->inactivitytimeout * 1000 * 60 ?>';
    let Administrador = '<?php echo isAdmin($userInfo['Roles']) ?>';
    let UsuarioRn = '<?php echo $user->UserRn ?>';
    let UsuarioNombre = '<?php echo $userInfo['Nombre']?>';
    let UsuarioInfo = '<?php echo json_encode($userInfo) ?>';
    let version = '7.7'
    let userAgent = navigator.userAgent;
    let isAndroid = (userAgent.match(/Android/i) === null) ? false : true
    let isMac = /Mac/i.test(navigator.platform)


    function idleLogout() {
        var t;

        function idleLogout() {
            // your function for too long inactivity goes here
            window.location.href = 'logout.php';
        }

        function resetTimer() {
            clearTimeout(t);
            t = setTimeout(idleLogout, inactivitytimeout);  // time is in milliseconds
            // console.log("inactivitytimeout is", inactivitytimeout)
            // setCookie('jwt', jwt,.1)
        }

        window.onload = resetTimer;
        window.onmousemove = resetTimer;
        window.onmousedown = resetTimer;  // catches touchscreen presses as well
        window.ontouchstart = resetTimer; // catches touchscreen swipes as well
        window.onclick = resetTimer;      // catches touchpad clicks as well
        window.onkeydown = resetTimer;
        window.addEventListener('scroll', resetTimer, true); // improved; see comments
    }


    function setCookie(cname, cvalue, exdays) {
        var d = new Date();
        d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
        var expires = "expires=" + d.toUTCString();
        // console.log("COOKIE EXPIRES at ", expires)
        document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
    }

    $('#btnHorizontal').on('click', function () {

        setCookie('<?php
            echo strtoupper(trim($EmpresaInfo['Nombre'])) . '_layout';
            ?>', 'horizontal', 1000);

        location.reload();
    });
    $('#btnVertical').on('click', function (e) {
        setCookie('<?php
            echo strtoupper(trim($EmpresaInfo['Nombre'])) . '_layout';
            ?>', 'vertical', 1000);

        location.reload();
    });

    // Verificar si la clave 'firstVisit' existe en localStorage
    function reloadPopover() {
        var popoverTriggerList = [].slice.call(
          document.querySelectorAll('[data-bs-toggle="popover"]')
        );

        var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
          // Verificar si tiene el atributo data-bs-trigger="hover"
          var trigger = popoverTriggerEl.getAttribute('data-bs-trigger');

          // Si el trigger es hover, inicializarlo con esa configuración
          if (trigger === 'hover') {
            return new bootstrap.Popover(popoverTriggerEl, {
              trigger: 'hover' // Activar solo por hover
            });
          }

          // Si no tiene trigger o se aplica otro valor, inicializar por defecto
          return new bootstrap.Popover(popoverTriggerEl);
        });

        var tooltipTriggerList = [].slice.call(
            document.querySelectorAll('[data-bs-toggle="tooltip"]')
        );
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        console.log("Popover recargado");
    }

    $(function () {
        $(".preloader").fadeOut();
        idleLogout();
    });


</script>
<!--<script>-->
<!--    $(document).ready(function () {-->
<!--        // Capturar clics en los enlaces de navegación-->
<!--        $('.page').on('click', function (e) {-->
<!--            e.preventDefault(); // Evitar la recarga de página-->
<!--            var page = $(this).data('page'); // Obtener el valor del atributo data-page-->
<!--            console.log('pagina es', page)-->
<!--            // Cambiar la URL en el navegador sin recargar la página-->
<!--            history.pushState(null, '', '?page=' + page);-->
<!--            $.get(page+'.php', function (data) {-->
<!--                // Insertamos el contenido en el div con id "contenido"-->
<!--                $('#contenido-dinamico').html(data);-->
<!--            }).fail(function () {-->
<!--                // Si ocurre un error, mostramos un mensaje-->
<!--                $('#contenido-dinamico').html('<h1>404 Página no encontrada</h1>');-->
<!--            });-->
<!---->
<!---->
<!--        });-->
<!---->
<!--        // Cargar páginas según el estado inicial (para manejar back/forward del navegador)-->
<!--        $(window).on('popstate', function () {-->
<!--            var params = new URLSearchParams(window.location.search);-->
<!--            var page = params.get('page') || 'test'; // Página por defecto: test-->
<!--            loadDynamicContent(page);-->
<!--        });-->
<!---->
<!--        // Función para cargar contenido basado en el valor del parámetro `page`-->
<!--        function loadDynamicContent(page) {-->
<!--            console.log('ejecute pos')-->
<!--            $.get(page+'.php', function (data) {-->
<!--                // Insertamos el contenido en el div con id "contenido"-->
<!--                $('#contenido-dinamico').html(data);-->
<!--            }).fail(function () {-->
<!--                // Si ocurre un error, mostramos un mensaje-->
<!--                $('#contenido-dinamico').html('<h1>404 Página no encontrada</h1>');-->
<!--            });-->
<!--        }-->
<!--    });-->
<!--</script>-->


</body>

</html>


