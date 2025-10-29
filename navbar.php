<?php
if ($hasSession) {
    $post['UserRn'] = $user->UserRn;
    $rol = getRolUsuario();
    unset($post['UserRn']);
} else {
    $rol = ['USER']; // Rol para usuario Final
//    die();
}
$navbar = getPaginas($rol);
//        print_r($navbar);
?>
<div class="header-top">
    <div class="container container-ver2">
        <div class="box">
            <p class="icon-menu-mobile"><i class="fa fa-bars"></i></p>
            <div class="logo-mobile"><a href="index.php" title="Xanadu"><img src="assets/images/Logo.png"
                                                                              alt="Xanadu-Logo"></a></div>
            <nav class="mega-menu">
                <!-- Brand and toggle get grouped for better mobile display -->
                <ul class="nav navbar-nav" id="navbar">
                    <?php
                    foreach ($navbar['paginas'] as $pagina) {
                        echo '<li class="level1"><a href="' . $pagina['Url'] . '" title="' . $pagina['Nombre'] . '">' . $pagina['Nombre'] . '</a></li>';
                    }
                    ?>
                </ul>
            </nav>
        </div>
    </div>
</div>