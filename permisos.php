<?php
$pagePermission = 'PERMISO';
$paginaAdministrador = true;
include_once 'headerAdmin.php';
?>
<title><?php echo strtoupper(trim($EmpresaInfo['Nombre'])) ?> | Permisos</title>
<nav aria-label="breadcrumb" style="--bs-breadcrumb-divider: '>'" class="mb-3 ms-3">
    <h4 class="fw-semibold mb-8">Permisos</h4>
    <ol class="breadcrumb">

        <li class="breadcrumb-item">
            <a href="#" class="text-primary">Admin</a>
        </li>
        <li class="breadcrumb-item active text-primary " aria-current="page">
            Administrar Permisos
        </li>
    </ol>
</nav>
<style>
    .accordion-button::after {
        background-size: 60%;
    }

    .list-group-item.active {
        border-color: white
    }
</style>
<div class="row">
    <div class="col-sm-4">
        <div id="roles" class="list-group card">
            <button type="button" class="list-group-item text-dark ">
                <i class="ti ti-crown fs-4 me-2"></i>
                Roles
            </button>

        </div>
    </div>
    <div class="col-sm-8 list_roles">
        <div class="accordion accordion-flush card shadow-sm" id="listPermission">

        </div>
    </div>
</div>
<?php
include_once 'footerAdmin.php';
?>
<script>
    let roles = '';
    let permisos = '';
    let rolesPermisos = '';
    let rolesNames = []
    let id = ''
    let role = ''
    let tpm = ''
    let type = ''
    let per = ''
    let val = ''

    function getRolPermisos(RolRn) {

        url = "config/ajax.php?function=getRolPermisos&RolRn=" + RolRn
        // console.log('url getRolPermisos es ', url)
        let permissionRoles = '';
        $.get(url, function (data) {
            let rolesPermisos = JSON.parse(data)
            // console.log('permission roles', rolesPermisos)
            $.each(rolesPermisos, function (index, object) {
                if (object.Type === 'checkbox') {
                    $('.permission_' + object.PermisoRn + ' .optionRole_' + object.RolRn + ' input').prop("checked", true)
                }
                if (object.Type === 'text') {
                    $('.permission_' + object.PermisoRn + ' .optionRole_' + object.RolRn + ' input').val(object.Valor)
                }
                if (object.Type === 'select') {
                    $('.permission_' + object.PermisoRn + ' .optionRole_' + object.RolRn + ' select').val(object.Valor)
                }
                if (object.Type === 'number') {
                    $('.permission_' + object.PermisoRn + ' .optionRole_' + object.RolRn + ' input').val(object.Valor)
                }

            })
        })

    }

    function getRoles() {
        url = 'config/ajax.php?function=getRoles'
        $.get(url, function (respuesta) {
            roles = JSON.parse(respuesta)
            // console.table(roles)
            $.each(roles, function (index, object) {
                $('#roles').append(
                    '<button type="button"  data-bs-id="' + object.RolRn + '" class="rolesNombres list-group-item list-group-item-action" >' +
                    '<i class="ti ti-' + object.Icono + ' fs-4 me-2"></i>' +
                    object.Nombre +
                    '</button>'
                )
            })

        })
    }

    function getPermisos() {
        url = 'config/ajax.php?function=getPermisos'
        $.get(url, function (data) {
            permisos = JSON.parse(data)
            // console.log('permisos', permisos)
            url = 'config/ajax.php?function=getRoles'
            $.get(url, function (data) {
                roles = JSON.parse(data)
                $.each(roles, function (index, object) {
                    // console.log('rol ', object)
                    $('.headerRole').append('<td width="20%" id="headerRole_' + object.RolRn + '"  class="d-none headerRole_' + object.RolRn + ' m-0 h6 text-center text-dark " style="width:20%;">' + object.Nombre + '</td>')
                    $('.permissionRow').append('<td width="20%"  data-bs-role="' + object.RolRn + '" class="text-center d-none option optionRole_' + object.RolRn + '"></td>')
                })

                $.each(permisos, function (index, object) {
                    if (object.body !== undefined) {
                        $.each(object.body, function (index, object) {
                            // console.log('object', object)
                            if (object.Type === 'checkbox') {
                                $('.permission_' + object.PermisoRn + ' .option').append('<input class="inputCheckbox"   data-bs-perm="' + object.PermisoRn + '" data-bs-type="' + object.Type + '" type="' + object.Type + '">')
                            }
                            if (object.Type === 'text') {
                                $('.permission_' + object.PermisoRn + ' .option').append('<input  data-bs-perm="' + object.PermisoRn + '" data-bs-type="' + object.Type + '"  class="form-control inputText" type="' + object.Type + '">')
                            }
                            if (object.Type === 'number') {
                                $('.permission_' + object.PermisoRn + ' .option').append('<input  data-bs-perm="' + object.PermisoRn + '" data-bs-type="' + object.Type + '"  data-bts-max="10000" class="form-control form-control-sm text-center inputNumber" type="number">')
                            }
                            if (object.Type === 'select') {
                                let options = JSON.parse(object.options)
                                let op_select = ''
                                $.each(options, function (index, object) {
                                    op_select += '<option class="">' + object + '</option>'
                                })
                                $('.permission_' + object.PermisoRn + ' .option').append('<select   class="inputSelect form-control" data-bs-perm="' + object.PermisoRn + '" data-bs-type="' + object.Type + '" >' + op_select + '</select>')
                            }
                        })

                    }
                })


                $.each(roles, function (index, object) {
                    getRolPermisos(object.RolRn)
                    // console.log('get_permision', object)
                })

            })

            $.each(permisos, function (index, object) {
                if (object.body === undefined) {

                } else {
                    // console.log('object.body', object.body)
                    let a = '<div class="table-responsive"><table class="table mb-0  table-hover"><tbody>'
                    $.each(object.body, function (index, object) {
                        a += '<tr class="text-dark permissionRow permission_' + object.PermisoRn + '"><td class="ps-4" style="width:40%;">' + object.permiso + '</td></tr>'

                    })
                    a += '<tbody></table></div>'
                    // console.log('a', a)
                    // console.log('object.header', object.header)
                    // console.log('object.header.idPermiso', object.header.PermisoRn)
                    $("#listPermission").append(
                        '<div class="accordion-item">' +
                        '<h2 class="accordion-header" id="heading' + object.header.PermisoRn + '">' +
                        '<button class="accordion-button p-0 pe-4 table-responsive " type="button" data-bs-toggle="collapse" data-bs-target="#collapse' + object.header.PermisoRn + '" aria-expanded="true" aria-controls="collapse' + object.header.PermisoRn + '">' +
                        '<table class="table mb-0"><tbody><tr class="headerRole"><td class="m-0 text-dark  " style="width:40%;"><i class="me-1 ti ti-' + object.header.Icono + '"></i> ' + object.header.Nombre + '</td><tr></tbody></table>' +
                        '</button>' +
                        '</h2>' +
                        '<div id="collapse' + object.header.PermisoRn + '" class="accordion-collapse collapse show" aria-labelledby="heading' + object.header.PermisoRn + '" data-bs-parent="#accordionExample">' +
                        '<div class="accordion-body  py-0">' +
                        a +
                        '</div>' +
                        '</div>' +
                        '</div>'
                    )
                }
            })
        })
    }

    $(document).on('click', '.rolesNombres', function (e) {
        if (rolesNames.length < 3) {
            if ($(this).hasClass('active')) {
                $(this).removeClass('active')
                id = $(this).data('bs-id')
                // console.log('desaplaste', id)
                tpm = $.inArray(id, rolesNames)
                rolesNames.splice(tpm, 1)
                $('.headerRole_' + id).addClass('d-none')
                $('.optionRole_' + id).addClass('d-none')
                // console.log(rolesNames.length)
                // console.log(rolesNames)
            } else {
                $(this).addClass('active')
                id = $(this).data('bs-id')
                // console.log('aplaste', $(this).data('bs-id'))
                rolesNames.push(id)
                $('.headerRole_' + id).removeClass('d-none')
                $('.optionRole_' + id).removeClass('d-none')
                // console.log('rolesNames:', rolesNames)
            }

        } else {

            if ($(this).hasClass('active')) {
                $(this).removeClass('active')
                id = $(this).data('bs-id')
                // console.log('desaplaste', id)
                tpm = $.inArray(id, rolesNames)
                rolesNames.splice(tpm, 1)
                $('.headerRole_' + id).addClass('d-none')
                $('.optionRole_' + id).addClass('d-none')
                // console.log('rolesNames:', rolesNames)
            } else {
                // alert('nomas tres')
                toastr.warning('Solo puedes seleccionar tres roles a la vez')
            }
        }

    })
    let data = ''
    $(document).on('change', '.inputNumber', function () {
        role = $(this).parents()[0].dataset.bsRole
        type = $(this)[0].dataset.bsType
        per = $(this)[0].dataset.bsPerm
        val = $(this)[0].value
        data = {
            RolRn: role,
            PermisoRn: per,
            Type: type,
            Valor: val
        };
        url = "config/ajax.php?function=setRolPermiso&" + $.param(data)
        // console.log('url is', url)
        $.post(url, function (data) {
            // console.log('request from server is', data)
        })

    })
    $(document).on('keyup', '.inputNumber', function () {
        role = $(this).parents()[0].dataset.bsRole
        type = $(this)[0].dataset.bsType
        per = $(this)[0].dataset.bsPerm
        val = $(this)[0].value
        data = {
            RolRn: role,
            PermisoRn: per,
            Type: type,
            Valor: val
        };
        clearTimeout(timeout)
        timeout = setTimeout(function () {
            url = "config/ajax.php?function=setRolPermiso&" + $.param(data)
            // console.log('url is', url)
            $.post(url, function (data) {
                // console.log('request from server is', data)
            })
        }, 1000)

    })
    $(document).on('change', '.inputCheckbox', function () {
        role = $(this).parents()[0].dataset.bsRole
        type = $(this)[0].dataset.bsType
        per = $(this)[0].dataset.bsPerm
        val = $(this)[0].checked
        data = {
            RolRn: role,
            PermisoRn: per,
            Type: type,
            Valor: val
        };
        url = "config/ajax.php?function=setRolPermiso&" + $.param(data)
        // console.log('url is', url)
        $.post(url, function (data) {
            // console.log('request from server is', data)
        })
    })
    let timeout = null

    $(function () {
        getRoles()
        getPermisos()
    });
</script>


