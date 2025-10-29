<div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-sidebartype="full"
     data-sidebar-position="fixed" data-header-position="fixed">

    <!--Header Start-->
    <header class="app-header d-print-none d-none">
        <nav class="navbar navbar-expand-lg navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item menuHorizontal d-block d-lg-none">
                    <a class="nav-link sidebartoggler ms-n3" id="sidebarCollapse" href="javascript:void(0)">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>
                <li class="nav-item  menuHorizontal d-none d-lg-block ">
                    <a href="#" class="text-nowrap nav-link">
                        <img src="dist/images/logos/smel.svg" class="dark-logo" width="133" alt=""/>
                    </a>
                </li>
            </ul>
            <div class="d-block d-lg-none">
                <a href="#" class="text-nowrap nav-link">
                    <img src="dist/images/logos/smel.svg" width="133" alt=""/>
                </a>
            </div>
            <button class="navbar-toggler p-0 border-0" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="p-2">
                      <i class="ti ti-dots fs-7"></i>
                    </span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <div id="navPerfil" class="d-flex align-items-center justify-content-between px-4 px-lg-8">
                    <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-center">
                        <li class="nav-item dropdown">
                            <!--                            <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2"-->
                            <!--                               data-bs-toggle="dropdown" aria-expanded="false">-->
                            <!--                                <i class="ti ti-bell-ringing"></i>-->
                            <!--                                <div class="notification bg-primary rounded-circle"></div>-->
                            <!--                            </a>-->
                            <div class="dropdown-menu content-dd dropdown-menu-end dropdown-menu-animate-up"
                                 aria-labelledby="drop2">
                                <div class="d-flex align-items-center justify-content-between py-3 px-7">
                                    <h5 class="mb-0 fs-5 fw-semibold"> Notifications</h5>
                                    <span class="badge bg-primary rounded-4 px-3 py-1 lh-sm"> 5 new</span>
                                </div>
                                <div class="message-body" data-simplebar>
                                    <a href="javascript:void(0)"
                                       class="py-6 px-7 d-flex align-items-center dropdown-item">
                                        <span class="me-3">
                                          <img src="dist/images/profile/user-1.jpg" alt="user" class="rounded-circle"
                                               width="48"
                                               height="48"/>
                                        </span>
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold"> Roman Joined the Team!</h6>
                                            <span class="d-block"> Congratulate him </span>
                                        </div>
                                    </a>
                                    <a href="javascript:void(0)"
                                       class="py-6 px-7 d-flex align-items-center dropdown-item">
                                        <span class="me-3">
                                          <img src="dist/images/profile/user-2.jpg" alt="user" class="rounded-circle"
                                               width="48"
                                               height="48"/>
                                        </span>
                                        <div class="w-75 d-inline-block v-middle">
                                            <h6 class="mb-1 fw-semibold"> new message</h6>
                                            <span class="d-block"> Salma sent you new message </span>
                                        </div>
                                    </a>
                                </div>
                                <div class="py-6 px-7 mb-1">
                                    <button class="btn btn-outline-primary w-100"> See All Notifications</button>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <aside class="left-sidebar">
        <!-- Sidebar scroll-->
        <div>
            <div class="brand-logo d-flex align-items-center justify-content-between">
                <a href="#" class="text-nowrap logo-img">
                    <img src="dist/images/logos/smel.svg" class="dark-logo" width="180" alt=""/>
                </a>
                <div class="close-btn d-lg-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                    <i class="ti ti-x fs-8"></i>
                </div>
            </div>
            <!-- Sidebar navigation-->
            <nav class="sidebar-nav scroll-sidebar" data-simplebar>
                <ul id="sidebarnav">
                    <?php
                    $post['UserRn'] = $user->UserRn;
                    $rol = getRolUsuario();
                    $navbar = getPaginas($rol);
                    unset($post['UserRn']);
                    $titulos = [];
                    foreach ($navbar['titulos'] as $titulo) {
                        $titulos[$titulo['PermisoRn']]['Nombre'] = $titulo['Nombre'];
                        $titulos[$titulo['PermisoRn']]['Icono'] = $titulo['Icono'];
                    }
                    foreach ($navbar['paginas'] as $pagina) {
                        $titulos[$pagina['Titulo']]['paginas'][] = $pagina;
                    }
                    if (!empty($_GET['debug'])) {
                        echo json_encode($titulos);
                        die();
                    }

                    $nav = '';
                    foreach ($titulos as $titulo) {
                        if (!empty($titulo['paginas'])) {
                            $nav .= '<li class="sidebar-item">';
                            $nav .= '<a class="sidebar-link has-arrow" href="#" aria-expanded="false">';
                            $nav .= '<span class="d-flex">';
                            $nav .= '<i class="ti ti-' . $titulo['Icono'] . '"></i>';
                            $nav .= '</span>';
                            $nav .= '<span class="hide-menu">' . $titulo['Nombre'] . '</span>';
                            $nav .= '</a>';
                            $nav .= '<ul aria-expanded="false" class="collapse first-level">';
                            foreach ($titulo['paginas'] as $pagina) {
                                $nav .= '<li class="sidebar-item">';
//                                $nav .= '<a href="?page=' . strtolower($pagina['Nombre']) . ' " class="sidebar-link page ms-3" data-page="' . strtolower($pagina['Nombre']) . '">';
                                $nav .= '<a href=" ' . $pagina['Url'] . ' " class="sidebar-link ms-3">';
                                $nav .= '<div class=" d-flex align-items-center justify-content-center">';
                                $nav .= '<i class=" fs-4 ti ti-' . $pagina['Icono'] . '"></i>';
                                $nav .= '</div>';
                                $nav .= '<span class="hide-menu"> ' . $pagina['Nombre'] . '</span>';
                                $nav .= '</a>';
                                $nav .= '</li>';
                            }
                            $nav .= ' </ul > ';
                            $nav .= '</li > ';

                        }
                    }
                    echo $nav;
                    ?>
                </ul>
                <div class="unlimited-access hide-menu bg-light-primary position-relative my-7 mb-0 rounded d-block d-lg-none"
                     style="bottom: -50px">
                    <div class="hstack gap-3">
                        <div class="john-img">
                            <img src="dist/images/profile/<?php echo $userInfo['Avatar'] ?>" class="rounded-circle"
                                 width="40" height="40" alt="">
                        </div>
                        <div class="john-title">
                            <h6 class="mb-0 fs-2 fw-semibold"><?php echo $userInfo['Nombre'] ?></h6>
                        </div>
                        <a href="logout.php" class="border-0 bg-transparent text-primary ms-auto" tabindex="0"
                           type="button"
                           aria-label="logout" data-bs-toggle="tooltip" data-bs-placement="top"
                           data-bs-title="Cerrar Sesión">
                            <i class="ti ti-power fs-6"></i>
                        </a>
                    </div>
                </div>
            </nav>
            <!-- End Sidebar navigation -->
        </div>
        <!-- End Sidebar scroll-->
    </aside>
