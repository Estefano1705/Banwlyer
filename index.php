<?php
include_once 'header.php';
$post['array'] = true;
$categorias = getCategorias();
$recetas = getRecetas();
unset($post['array']);
$pagina = getAdminHome();
?>

<video id="video-banner"
       autoplay muted loop width="100%" height="auto">
    <source src="config/<?php echo $pagina['VideoInicio'] ?>" type="video/mp4">
    Tu navegador no soporta la reproducción de video.
</video>

<!-- End container -->
<!--    <div class="container container-ver2 space-30">-->
<!--        <div class="shipping-v2 home3-shiping space-30">-->
<!--            <div class="col-md-4 col-sm-4 col-xs-4">-->
<!--                <img src="assets/images/icon-shipping-1.png" alt="images">-->
<!--                <h3>KOSTENLOSER VERSAND</h3>-->
<!--                <p>IN JEDEN TEIL DER SCHWEIZ</p>-->
<!--            </div>-->
<!--            <div class="col-md-4 col-sm-4 col-xs-4">-->
<!--                <img src="assets/images/icon-shipping-2.png" alt="images">-->
<!--                <h3>UNTERSTUTZUNG</h3>-->
<!--                <p>24/7</p>-->
<!--            </div>-->
<!--            <div class="col-md-4 col-sm-4 col-xs-4">-->
<!--                <img src="assets/images/icon-shipping-4.png" alt="images">-->
<!--                <h3>KONTAKTIERE UNS</h3>-->
<!--                <p>+41 805 9985 </p>-->
<!--            </div>-->
<!--        </div>-->
<!--        &lt;!&ndash; End container &ndash;&gt;-->
<!--    </div>-->
<!-- End Shiping version2  -->
<div class="container container-ver2 space-30 mt-5">
    <div id="categorias" class="title-text-v2">
        <h3>Kategorie</h3>
    </div>
    <div class="row">
        <?php foreach ($categorias as $categoria): ?>
            <div class="col-md-4 col-sm-4">
                <a href="categoria.php?id=<?php echo $categoria['id'] ?>" class="hover-images">
                    <img class="img-responsive" src="config/<?php echo $categoria['imagen'] ?>"
                         alt="<?php echo $categoria['nombre'] ?>">
                    <div class="product-title-overlay2"><?php echo $categoria['nombre'] ?>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

</div>
<div class="choose-us">
    <div class="container container-ver2">
        <div class="title-choose align-center">
            <h3><?php echo $pagina['TituloSeccion'] ?></h3>
            <p><?php echo $pagina['DescripcionSeccion'] ?></p>
            <div class="align-center border-choose">
                <div class="images">
                    <img src="assets/images/bg-border-center.png" alt="icon">
                </div>
                <!--End images-->
            </div>
            <!--End border-->
        </div>
        <!--End title-->
        <div class="col-md-3 align-left">
            <?php if ($pagina['Caracteristicas']): ?>
                <?php foreach (array_slice($pagina['Caracteristicas'], 0, 3) as $caracteristica): ?>
                    <div class="text">
                        <h3 class="ms-0"><?php echo $caracteristica['Titulo'] ?></h3>
                        <p><?php echo $caracteristica['Descripcion'] ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <!--End col-md-3-->
        <div class="col-md-6">
            <img class="img-responsive" src="assets/images/cafefondo.png" alt="banner">
        </div>
        <!--End col-md-6-->
        <div class="col-md-3 align-right right-items">
            <?php if ($pagina['Caracteristicas']): ?>
                <?php foreach (array_slice($pagina['Caracteristicas'], 3, 3) as $caracteristica): ?>
                    <div class="text">
                        <h3 class="ms-0"><?php echo $caracteristica['Titulo'] ?></h3>
                        <p><?php echo $caracteristica['Descripcion'] ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <!--End col-md-3-->
    </div>
    <!--End container-->
</div>


<div id="produkte" class="container container-ver2 space-30">
    <div class="title-text-v2">
        <h3>Produktezubereitung</h3>
    </div>
    <div class="row">
        <?php foreach ($recetas as $receta): ?>
            <div class="col-md-4 col-sm-4">
                <a class="hover-images" href="receipt.php?idReceta=<?php echo $receta['idReceta'] ?>">
                    <img class="img-responsive" src="config/<?php echo $receta['Imagen'] ?>"
                         alt="<?php echo $receta['Nombre'] ?>">
                    <div class="product-title-overlay2"><?php echo $receta['Nombre'] ?>
                        <p>gesinn Rezept</p>
                    </div>

                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<!--End choose-us-->
<div class="space-50" style="margin-bottom: 0px !important; ">

    <video id="video-banner2"
           autoplay muted loop width="100%" height="auto">
        <source src="config/<?php echo $pagina['VideoFinal'] ?>" type="video/mp4">
        Tu navegador no soporta la reproducción de video.
    </video>

</div>

<div class="container" style="background: rgba(0,0,0,0.17);">
    <div class="brand-content owl-carousel owl-loaded owl-drag">
        <?php if ($pagina['Logos']): ?>
            <?php foreach ($pagina['Logos'] as $logo): ?>
                <div class="items">
                    <a href="#" title="brand">
                        <img class="img-fluid" src="config/<?php echo $logo['imagen'] ?>" alt="Brand">
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!--End bg-slider-->
<!--End container-->

<!-- End container -->
<div id="back-to-top">
    <i class="ti ti-arrow-up"></i>
</div>
<footer id="footer" class="footer-v3 align-left">
    <div class="container">
        <div class="footer-inner">
            <div class="row">
                <div class="col-md-4 col-sm-6">
                    <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2692.6758308781707!2d7.639453776697052!3d47.53493839451652!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4791b9a963fa4b6d%3A0x4c4a0146c8771d46!2sBasel%2C%20Suiza!5e0!3m2!1ses!2ses!4v1682347755595!5m2!1ses!2ses"
                            width="100%"
                            height="70%"
                            style="border:0; border-radius: 10px;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                    </iframe>

                    <!-- End subscribe -->
                </div>
                <div class="col-md-2 col-sm-6">
                    <h3 class="title-footer">Banwyler</h3>
                    <ul class="list-footer">
                        <li><a href="#" title="title">HOME</a></li>
                        <li><a href="#" title="title">Karriere</a></li>
                        <li><a href="#" title="title">Nachhaltigkeit</a></li>
                        <li><a href="#" title="title">Impressum</a></li>
                        <li><a href="#" title="title">AGB</a></li>
                        <li><a href="#" title="title">Datenschutz</a></li>
                    </ul>
                </div>
                <div class="col-md-2 col-sm-6">
                    <h3 class="title-footer">Kundendienst </h3>
                    <ul class="list-footer">
                        <li><a href="#" title="title">Geschäftskunden </a></li>
                        <li><a href="#" title="title">Lieferbedingungen </a></li>
                        <li><a href="#" title="title">Zahlungsbedingungen</a></li>
                    </ul>
                </div>
                <div class="col-md-2 col-sm-6">
                    <div class="social space-30">
                        <a href="#" title="t"><i class="ti ti-brand-youtube"></i></a>
                        <a href="#" title="f"><i class="ti ti-brand-facebook"></i></a>
                    </div>
                    <h3 class="title-footer">Payment Accept</h3>
                    <a href="#" title="paypal"><img src="assets/images/paypal-footer.png" alt="images"></a>
                </div>
            </div>
            <!-- End row -->
        </div>
        <!-- End footer-inner -->
    </div>
    <!-- End container -->
</footer>
</div>
<?php
include_once 'footer.php';
?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const preloader = document.getElementById('preloader'); // Selecciona el preloader
        const video = document.getElementById('video-banner'); // Selecciona el video

        // Escucha el evento 'canplaythrough' del video
        video.addEventListener('canplaythrough', function () {
            // Oculta el preloader cuando el video está listo
            preloader.style.display = 'none';
        });

        // Si ocurre un error y el video no se carga, oculta el preloader después de un tiempo
        video.addEventListener('error', function () {
            console.error('Error al cargar el video.');
            // Tiempo máximo de espera antes de ocultar el preloader (por ejemplo, 5 segundos)
            setTimeout(function () {
                preloader.style.display = 'none';
            }, 5000);
        });
    });
</script>
