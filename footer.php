<div class="privacy-policy-banner px-4">
    <h2 class="privacy-title">Privatsphäre</h2>
    <p class="privacy-description">
        Wirwenden Cookien an aner Technologien zur Personalisierung deines Nutzererlebnisses sowie für Marketing- und
        Analysezwecke. Erfahre mehr in unserer <a href="#">Datenschutzerklärung</a>.
    </p>
    <div class="privacy-actions">
        <div class="buttons-container">
            <a href="#">Einstellungen verwalten</a>
            <button class="btn accept">Akzeptieren</button>
            <button class="btn decline">Ablehnen</button>
        </div>
    </div>
</div>
<div class="gtranslate_wrapper"></div>
<script>window.gtranslateSettings = {"default_language":"de","native_language_names":true,"languages":["de","fr","it","es"],"wrapper_selector":".gtranslate_wrapper","switcher_horizontal_position":"right","switcher_vertical_position":"top","float_switcher_open_direction":"bottom"}</script>
<script src="https://cdn.gtranslate.net/widgets/latest/float.js" defer></script>


<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<script type="text/javascript" src="assets/js/bootstrap.min.js"></script>
<script type="text/javascript" src="assets/js/owl.carousel.min.js"></script>
<script type="text/javascript" src="assets/js/jquery.themepunch.revolution.min.js"></script>
<script type="text/javascript" src="assets/js/jquery.themepunch.plugins.min.js"></script>
<script type="text/javascript" src="assets/js/engo-plugins.js"></script>
<script type="text/javascript" src="assets/js/slick.min.js"></script>
<script type="text/javascript" src="assets/js/store.js"></script>

<!-- GENERAR LISTA DE PRODUCTOS -->
<script type="text/javascript" src="controllers/categoria/js/generar_lista_de_productos.js"></script>
<script type="text/javascript" src="controllers/carrito/js/carrito.js"></script>

<!-- DESCRIBIR ARTICULO -->
<script type="text/javascript" src="controllers/articulo/js/describir_articulo.js"></script>

<script>
    let esMayorista = '<?php echo esMayorista()?>';


    // Función para verificar si ya se aceptaron las políticas
    function checkPolicyAcceptance() {
        const policyAccepted = localStorage.getItem('policyAccepted');
        const banner = document.querySelector('.privacy-policy-banner');

        if (policyAccepted === 'true') {
            banner.style.display = 'none';
        } else {
            banner.style.display = 'block';
        }
    }

    // Aceptar banner
    document.querySelector('.btn.accept').addEventListener('click', function () {
        localStorage.setItem('policyAccepted', 'true');
        document.querySelector('.privacy-policy-banner').style.display = 'none';
        console.log('Políticas aceptadas');
    });

    // Rechazar banner
    document.querySelector('.btn.decline').addEventListener('click', function () {
        localStorage.setItem('policyAccepted', 'false');
        document.querySelector('.privacy-policy-banner').style.display = 'none';
        console.log('Políticas rechazadas');
    });

    // Verificar el estado cuando se carga la página
    document.addEventListener('DOMContentLoaded', checkPolicyAcceptance);


</script>
</body>
</html>