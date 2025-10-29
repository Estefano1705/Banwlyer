<?php
$pagePermission = 'SEEPROD';
$paginaAdministrador = true;
include_once 'headerAdmin.php';
?>
<link rel="stylesheet" href="dist/libs/dropzone/dist/min/dropzone.min.css">
<style>
    #progressWrapper {
        width: 100%;
        max-width: 600px;
        margin: 0 auto;
    }

    .progress-bar {
        background-color: #007bff; /* Azul por defecto */
        color: #ffffff; /* Texto blanco para el porcentaje */
        font-weight: bold;
    }

    .progress {
        height: 1.2rem;
    }

    .select2-container {
        width: 100% !important;
        height: calc(3.5rem + calc(var(--bs-border-width) * 2)) !important;
        min-height: calc(3.5rem + calc(var(--bs-border-width) * 2)) !important;
    }

    .dropzone {
        border: 2px dashed #f2f6f9;
        border-radius: 5px;
        color: #6e7c94;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        max-width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
    }
</style>

<title><?php echo strtoupper(trim($EmpresaInfo['Nombre'])) ?> | Productos</title>
<nav aria-label="breadcrumb" style="--bs-breadcrumb-divider: '>'" class="mb-3 ms-3">
    <h4 class="fw-semibold mb-8">Productos</h4>
    <ol class="breadcrumb">

        <li class="breadcrumb-item">
            <a href="#" class="text-primary">Admin</a>
        </li>
        <li class="breadcrumb-item active text-primary " aria-current="page">
            Administrar Productos
        </li>
    </ol>
</nav>
<div id="search" class="card card-body d-none px-3 py-4 mb-3  d-print-none">
    <div class="row align-items-center">
        <div class="col-md-5 col-lg-5 mb-lg-0 mb-md-0 mb-2">
            <form class="position-relative">
                <input type="search" id="searchProducto" autocomplete="off" class="form-control  ps-5" "
                placeholder="Buscar ..."/>
                <i class="ti ti-search position-absolute top-50 start-0 translate-middle-y fs-6 text-dark ms-3"></i>
            </form>
        </div>
        <div class="col-md-5 col-lg-5 d-flex botones col-sm-3 col-5 ps-0">
            <button class="btn btn-danger  ms-2 me-1" id="btnEliminarSeleccionados" type="button" disabled>
                <i class="ti ti-trash"></i>
            </button>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-sm-12">
        <div class="card card-body table-responsive p-3 pt-1 pb-3">
            <table style="width: 100%!important;" class="table table-hover" id="tablaProductos">
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="ProductosModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
     aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable  modal-md">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Nueva Producto
                </h4>
                <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                ></button>
            </div>
            <div class="modal-body">
                <form id="formProducto" novalidate>
                    <div class="form-floating mb-3">
                        <input id="nombreDeProducto" name="nombreDeProducto" type="text" class="form-control"
                               placeholder="nombreDeProducto"
                               autocomplete="off" required>
                        <input class="d-none" type="text" id="idDeProducto" name="idDeProducto">
                        <label><i class="ti ti-number me-2 fs-4"></i>nombre</label>
                        <div class="invalid-feedback">
                            El nombre de Producto no puede ser vacío
                        </div>
                    </div>

                    <div class="form-floating mb-3">
                        <input id="precioNormal" name="precioNormal" type="text" class="form-control"
                               placeholder="precioNormal"
                               autocomplete="off" required>
                        <label><i class="ti ti-number me-2 fs-4"></i>Precio Normal</label>
                        <div class="invalid-feedback">
                            El precio normal de Producto no puede ser vacío
                        </div>
                    </div>
                    <div class="form-floating mb-3">
                        <input id="precioMayorista" name="precioMayorista" type="text" class="form-control"
                               placeholder="precioMayorista"
                               autocomplete="off" required>
                        <label><i class="ti ti-number me-2 fs-4"></i>Precio Mayorista</label>
                        <div class="invalid-feedback">
                            El precio mayorista de Producto no puede ser vacío
                        </div>
                    </div>
                    <label><i class="ti ti-tag me-2 fs-4"></i>Categoria</label>
                    <select id="categoria" name="categoria" class="mb-3 form-control" required>
                        <?php
                        $post['array'] = true;
                        $etapas = getCategorias(); // Supón que esta función obtiene los tipos desde la base de datos
                        foreach ($etapas as $etapa) {
                            echo '<option value="' . $etapa['id'] . '">' . $etapa['nombre'] . '</option>';
                        }
                        unset($post['array']);
                        ?>
                    </select>

                    <div class="form-floating mb-3">
                        <input id="stockDeProducto" name="stockDeProducto" type="number" step="1" min="0"
                               class="form-control"
                               placeholder="stockDeProducto"
                               autocomplete="off" required>
                        <label><i class="ti ti-number me-2 fs-4"></i>Stock</label>
                        <div class="invalid-feedback">
                            Stock de Producto no puede ser vacío
                        </div>
                    </div>
                    <div class=" mb-3">
                        <label><i class="ti ti-number me-2 fs-4"></i>Descripcion</label>
                        <textarea id="descripcionDeProducto" name="descripcionDeProducto" class="form-control" cols="30"
                                  rows="7" autocomplete="off" required></textarea>
                        <div class="invalid-feedback">
                            Descripcion de Producto no puede ser vacío
                        </div>
                    </div>

                    <!-- Campo para subir imágenes -->
                    <label for="imagenes" class="mb-2"><i class="ti ti-upload me-2 fs-4"></i>Subir imágen</label>
                    <div class="dropzone mb-4" id="dropzoneProducto">
                        <div class="dz-message">
                            Arrastra las imágenes aquí o haz clic para seleccionarlas.
                        </div>
                    </div>

                    <div id="progressWrapper" style="display: none; margin-top: 20px;">
                        <div class="progress">
                            <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated"
                                 role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0"
                                 aria-valuemax="100">
                                0%
                            </div>
                        </div>
                    </div>

                    <!-- Script de Dropzone y validación -->
                    <div class="modal-footer">
                        <button type="submit"
                                class="btn btn-danger font-medium cancelar waves-effect rounded-pill px-4"
                                data-bs-dismiss="modal">
                            <div class="d-flex align-items-center">
                                <i class="ti ti-x me-2 fs-4"></i>
                                Cancelar
                            </div>
                        </button>
                        <button type="submit"
                                class="btn btn-primary font-medium setProducto waves-effect rounded-pill px-4">
                            <div class="d-flex align-items-center">
                                <i class="ti ti-send me-2 fs-4"></i>
                                Guardar
                            </div>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php if (has_permission($user->UserRn, 'ADDPROD')) {
    ?>
    <button class="btn btn-success  p-3 rounded-circle d-flex align-items-center justify-content-center customizer-btn"
            type="button" data-bs-toggle="modal"
            data-bs-target="#ProductosModal">
        <i class="icon ti ti-plus fs-5" data-bs-toggle="tooltip" data-bs-placement="top"
           data-bs-title="Agregar Producto"></i>
    </button>
<?php } ?>
<?php include_once 'footerAdmin.php'; ?>
<script src="dist/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="dist/libs/select2/dist/js/select2.min.js"></script>
<script src="dist/libs/dropzone/dist/min/dropzone.min.js"></script>

<script>
    let editarProducto =<?php echo has_permission($user->UserRn, 'EDITPROD')?>;
    Dropzone.autoDiscover = false;
    const dropzoneProducto = new Dropzone("#dropzoneProducto", {
        url: "upload.php",
        maxFiles: 1,
        autoProcessQueue: false,
        maxFilesize: 25,
        acceptedFiles: "image/*",
        addRemoveLinks: true,
        dictRemoveFile: "Eliminar",
        dictDefaultMessage: "Arrastra las imágenes aquí o haz clic para seleccionarlas",
        success: function (file, response) {
            console.log("Archivo subido exitosamente:", response);
        },
        error: function (file, errorMessage) {
            console.error("Error al subir el archivo:", errorMessage);
        }
    });


    let Productos =   <?php echo getProductos() ?>;
    console.log('Productos son', Productos);
    let tablaProductos = $('#tablaProductos').DataTable({
        data: Productos,
        columns: [
            {data: 'idDeProducto', title: 'ID del Producto'}, // Encabezado de esta columna
            {
                data: null, // Columna para checkbox
                title: '<input type="checkbox" id="checkAll">', // Checkbox general en el encabezado
                render: function (data, type, row) {
                    return `<input type="checkbox" class="checkboxProducto" value="${row.idDeProducto}">`;
                },
                orderable: false
            },
            {data: 'nombreDeProducto', title: 'Nombre del Producto'}, // Columna con título
            {
                data: 'imagenDeProducto',
                title: 'Imagen',
                render: function (data) {
                    return data ? `<img width="100px" src="config/${data}">` : '';
                }
            },
            {data: 'precioNormal', title: 'Precio Normal'},
            {data: 'precioMayorista', title: 'Precio Mayorista'},
            {data: 'descripcionDeProducto', title: 'Descripción'},
            {data: 'stockDeProducto', title: 'Stock'},
            {data: 'categoria', title: 'Categoría'},
            {data: 'nombreCategoria', title: 'Categoría'}
        ],

        columnDefs: [
            {
                targets: [0],
                visible: false,
            },
            {
                targets: 2, // Asegurar que la segunda columna (índice 1) sea tratada como numérica
                width: '25%'
            },
            {
                targets: 8, // Asegurar que la segunda columna (índice 1) sea tratada como numérica
                visible: false
            },
            {
                targets: 6, // Asegurar que la segunda columna (índice 1) sea tratada como numérica
                width: '35%'
            }
        ],
        order:
            [[2, 'asc']],
        dom:
            'Brtip',
        responsive:
            true,
        scrollX:
            true,
        info:
            false,
        language:
            {
                loadingRecords: '',
                zeroRecords:
                    '',
                paginate:
                    {
                        previous: '<i class="ti ti-caret-left">',
                        next:
                            '<i class="ti ti-caret-right">'
                    }
            }
        ,
        pageLength: 25,
        bLengthChange:
            false,
        initComplete:

            function () {
                // $('#loading').hide();
                $('#search').removeClass('d-none');
            }
    })
    let editRow = null;
    let mockImage
    $('#searchProducto').on('keyup', function () {
        tablaProductos.search(this.value).draw();
    });
    $(document).ready(function () {
        toggleEliminarButton();
    });
    $('#formProducto').on('submit', function (event) {
        event.preventDefault(); // Evita el envío por defecto del formulario

        let form = this;

        // Validar formulario
        if (form.checkValidity() === false) {
            event.stopPropagation();
            $(form).addClass('was-validated');
            return;
        }

        let formData = new FormData(form); // Crear FormData con campos del formulario
        let formSolo = {}

        // Agregar archivos de Dropzones
        if (dropzoneProducto && dropzoneProducto.getAcceptedFiles().length > 0) {
            dropzoneProducto.getAcceptedFiles().forEach((file) => {
                formData.append('imagenDeProducto', file);
            });
        }

        $('#formProducto').find('input, select, textarea').each(function () {
            let name = $(this).attr('name');
            let value = $(this).val();
            if (name) {
                formData.append(name, value);
                formSolo[name] = value;
            }
        });

        console.log('FormData Enviado:', Array.from(formData.entries())); // Ver los datos que se están enviando

        // Petición AJAX
        $.ajax({
            url: 'config/ajax.php?function=setProducto', // URL del backend
            type: 'POST',
            data: formData,
            processData: false, // No procesar datos
            contentType: false, // No establecer automáticamente el encabezado Content-Type
            beforeSend: function () {
                // Mostrar barra de progreso antes de iniciar el envío
                $("#progressWrapper").show();
                $("#progressBar").css('width', '0%').text('0%');
            },
            xhr: function () {
                let xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function (evt) {
                    if (evt.lengthComputable) {
                        let porcentaje = (evt.loaded / evt.total) * 100;
                        console.log(`Progreso: ${porcentaje.toFixed(2)}%`);
                        $("#progressBar").css('width', porcentaje + '%').text(porcentaje.toFixed(2) + '%');
                    }
                }, false);
                return xhr;
            },
            success: function (response) {
                console.log("Respuesta del servidor:", response);
                response = JSON.parse(response);
                toastr.success('Categoría guardada con éxito.');

                // Reiniciar barra de progreso y formulario
                $("#progressWrapper").fadeOut("slow", function () {
                    $("#progressBar").css('width', '0%').text('0%');
                });

                if (editRow === null) {
                    formSolo.idDeProducto = response.idDeProducto;
                    formSolo.imagenDeProducto = response.imagenDeProducto;
                    formSolo.nombreCategoria = $('#categoria').find(':selected').text();
                    var newRow = tablaProductos.row.add(formSolo).draw(false).node();
                    $(newRow).prependTo(tablaProductos.table().body());
                    var rowIndex = tablaProductos.row(newRow).index();
                    console.log("Número de fila: ", rowIndex);
                    console.log("editRow en nuevo cliente es ", rowIndex);
                    editRow = null;
                } else {
                    const actualizarArray = (original, cambios) => {
                        // Clonar el objeto original para no modificarlo directamente
                        const actualizado = {...original};

                        // Iterar sobre las claves en el nuevo array de cambios
                        for (const key in cambios) {
                            // Verificar si el valor es diferente; si sí, actualizarlo
                            if (cambios[key] !== original[key]) {
                                actualizado[key] = cambios[key];
                            }
                        }

                        return actualizado; // Devolver el nuevo objeto actualizado
                    };
                    formSolo.nombreCategoria = $('#categoria').find(':selected').text();
                    formSolo.imagenDeProducto = response.imagenDeProducto;
                    console.log("imagenDeProducto", response.imagenDeProducto);
                    const resultado = actualizarArray(tablaProductos.row(editRow).data(), formSolo);
                    console.log("resultado", resultado);
                    tablaProductos.row(editRow).data(resultado).draw(true);
                    editRow = null;
                }
                $('#guardar').hide()
                $('#cargando').show()
                $('.btnGuardar').removeClass('disabled')
                $('.cancelar').removeClass('disabled')
                form.reset();
                $(form).removeClass('was-validated');
                $('.btn-close').fadeIn();
                $("#ProductosModal").modal('hide'); // Cerrar el modal

            },
            error: function (xhr, status, error) {
                console.error("Error al enviar datos:", error);
                toastr.error("Hubo un error al guardar la categoría.");

                // Ocultar barra de progreso
                $("#progressWrapper").fadeOut("slow", function () {
                    $("#progressBar").css('width', '0%').text('0%');
                });
            }
        });
    });


    $('#ProductosModal').on('hide.bs.modal', function (e) {
        // console.log('Cerrando el modal.');
        $('#formProducto')[0].reset();
        $('#formProducto').removeClass('was-validated');
        $('#myLargeModalLabel').html('Nuevo Producto')
        $('#idDeProducto').val('')
        if (mockImage) {
            dropzoneProducto.removeFile(mockImage);
        }
        editRow = null;
    });


    $('#tablaProductos tbody').on('dblclick', 'tr', function () {
        if (editarProducto) {
            editRow = this._DT_RowIndex;
            $('#myLargeModalLabel').html('Editar Producto')
            const rowData = tablaProductos.row(this).data(); // Datos de la fila seleccionada
            $.each(rowData, function (key, value) {
                $('#' + key).val(value);
            })

            // console.log('rowData', rowData);
            const basePath = "config/";

            // Limpiar los Dropzones antes de agregar nuevos archivos
            dropzoneProducto.removeAllFiles(true);

            // Agregar imagenDeProducto cargada previamente al Dropzone
            if (rowData.imagenDeProducto) {
                mockImage = {name: rowData.imagenDeProducto, size: 12345, uploaded: true};
                dropzoneProducto.emit("addedfile", mockImage);
                dropzoneProducto.emit("thumbnail", mockImage, basePath + rowData.imagenDeProducto);

                const customPreview = dropzoneProducto.previewsContainer.lastChild;
                customPreview.innerHTML = ""; // Limpiar contenido predeterminado

                // Contenedor para imagenDeProducto y botón
                const previewWrapper = document.createElement("div");
                previewWrapper.style.display = "flex";
                previewWrapper.style.alignItems = "center"; // Centrar verticalmente
                previewWrapper.style.justifyContent = "space-between";
                previewWrapper.style.width = "300px";
                previewWrapper.style.gap = "10px"; // Espaciado entre imagenDeProducto y botón

                const imageElement = document.createElement("img");
                imageElement.src = basePath + rowData.imagenDeProducto;
                imageElement.style.width = "220px"; // Tamaño para imagenDeProducto
                imageElement.style.height = "auto"; // Mantener proporciones
                previewWrapper.appendChild(imageElement);

                const removeButton = createDeleteButton(mockImage, dropzoneProducto);
                previewWrapper.appendChild(removeButton);

                customPreview.appendChild(previewWrapper);
            }


            $('#nombreDeProducto').val(rowData.nombreDeProducto);
            $('#idDeProducto').val(rowData.idDeProducto);

            $('#ProductosModal').modal('show');
        }
    });

    // Función para crear botón de eliminar
    function createDeleteButton(file, dropzoneInstance) {
        const button = document.createElement("button");
        button.textContent = "Eliminar";
        button.classList.add("btn", "btn-danger", "btn-sm", "eliminarDropzone");
        button.onclick = function () {
            file.previewElement.remove(); // Elimina el elemento visual de Dropzone
            dropzoneInstance.removeFile(file); // Actualiza los archivos de Dropzone

            // Mostrar mensaje predeterminado si Dropzone está vacío
            if (dropzoneInstance.files.length === 0) {
                dropzoneInstance.hiddenFileInput.parentNode
                    .querySelector(".dz-default")
                    .classList.remove("d-none");
            }

            console.log("Eliminando archivo...", file.name);

            if (file.uploaded) {
                // Lógica opcional para eliminar del servidor
                $.ajax({
                    url: "config/ajax.php?function=deleteFile",
                    type: "POST",
                    data: {filename: file.name},
                    success: function (response) {
                        console.log("Archivo eliminado correctamente:", response);
                    },
                    error: function (xhr, status, error) {
                        console.error("Error al eliminar el archivo:", error);
                    }
                });
            }
        };
        return button;
    }


    $('.cancelar').on('click', function (e) {
        e.preventDefault();
    })

    function toggleEliminarButton() {
        // Verifica si al menos un checkbox está marcado
        const hasSelection = $('.checkboxProducto:checked').length > 0;

        // Habilita el botón si hay selección, de lo contrario lo desactiva
        $('#btnEliminarSeleccionados').prop('disabled', !hasSelection);
    }

    $('#checkAll').on('click', function () {
        const isChecked = $(this).is(':checked');
        // Marcar o desmarcar todos los checkboxes
        $('.checkboxProducto').prop('checked', isChecked);

        // Actualizar el estado del botón
        toggleEliminarButton();
    });

    // Evento al cambiar los checkboxes individuales
    $('#tablaProductos').on('change', '.checkboxProducto', function () {
        // Verificar si todos los checkboxes están seleccionados
        const allChecked = $('.checkboxProducto:checked').length === $('.checkboxProducto').length;
        $('#checkAll').prop('checked', allChecked);

        // Actualizar el estado del botón
        toggleEliminarButton();
    });

    $('#btnEliminarSeleccionados').on('click', function () {
        // Obtener los valores de los checkboxes seleccionados
        const seleccionadoRn = $('.checkboxProducto:checked').map(function () {
            return $(this).val(); // Obtener el valor del checkbox seleccionado
        }).get();

        // Verificar que haya al menos una selección
        if (seleccionadoRn.length > 0) {
            // Mostrar alerta de confirmación al usuario
            const confirmacion = confirm('¿Estás seguro de que deseas eliminar las Productos seleccionadas?');

            // Si el usuario confirma, realizar la acción
            console.log('seleccionadoRn', seleccionadoRn);
            if (confirmacion) {
                $.post('config/ajax.php?function=eliminarProducto', {
                    idDeProducto: JSON.stringify(seleccionadoRn),
                    varios: true
                }, function (response) {
                    // Parsear la respuesta del servidor
                    try {
                        const result = JSON.parse(response);

                        if (!result.error) {
                            // Mostrar notificación de éxito
                            toastr.success('Productos eliminadas correctamente', 'Éxito', {
                                closeButton: true,
                                timeOut: 3000,
                                progressBar: true
                            });

                            // Actualizar la tabla eliminando las filas seleccionadas
                            seleccionadoRn.forEach(idDeProducto => {
                                tablaProductos.rows((idDeProductox, data) => data.idDeProducto === idDeProducto).remove().draw();
                            });

                            // Deshabilitar el botón de eliminar (ya que no hay filas seleccionadas)
                            $('#btnEliminarSeleccionados').prop('disabled', true);
                        } else {
                            // Mostrar notificación de error
                            toastr.error(result.message || 'Error al eliminar Producto', 'Error', {
                                closeButton: true,
                                timeOut: 3000,
                                progressBar: true
                            });
                        }
                    } catch (e) {
                        // Mostrar error si la respuesta no es válidDeProductoa o hubo un fallo
                        toastr.error('Ocurrió un error al procesar la eliminación', 'Error', {
                            closeButton: true,
                            timeOut: 3000,
                            progressBar: true
                        });
                    }
                });
            }
        } else {
            // Agregar mensaje opcional si intentan eliminar sin seleccionar nada (precaución adicional)
            toastr.warning('Por favor selecciona al menos un Producto antes de eliminar.', 'Advertencia', {
                closeButton: true,
                timeOut: 3000,
                progressBar: true
            });
        }
    });
</script>



