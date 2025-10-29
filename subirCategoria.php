<?php
$pagePermission = 'SEECAT';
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

<title><?php echo strtoupper(trim($EmpresaInfo['Nombre'])) ?> | Categorias</title>
<nav aria-label="breadcrumb" style="--bs-breadcrumb-divider: '>'" class="mb-3 ms-3">
    <h4 class="fw-semibold mb-8">Categorias</h4>
    <ol class="breadcrumb">

        <li class="breadcrumb-item">
            <a href="#" class="text-primary">Admin</a>
        </li>
        <li class="breadcrumb-item active text-primary " aria-current="page">
            Administrar Categorias
        </li>
    </ol>
</nav>
<div id="search" class="card card-body d-none px-3 py-4 mb-3  d-print-none">
    <div class="row align-items-center">
        <div class="col-md-5 col-lg-5 mb-lg-0 mb-md-0 mb-2">
            <form class="position-relative">
                <input type="search" id="searchCategoria" autocomplete="off" class="form-control  ps-5" "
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
            <table style="width: 100%!important;" class="table table-hover  text-nowrap" id="tablaCategorias">
                <thead>
                <tr>
                    <th>id</th>
                    <th><input type="checkbox" id="checkAll"/></th> <!-- Checkbox general -->
                    <th>Nombre</th>
                    <th>Imagen</th>
                    <th>Video Inicio</th>
                    <th>Video Final</th>
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="CategoriasModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
     aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable  modal-md">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Nueva Categoria
                </h4>
                <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                ></button>
            </div>
            <div class="modal-body">
                <form id="formCategoria" novalidate>
                    <div class="form-floating mb-3">
                        <input id="nombre" name="nombre" type="text" class="form-control" placeholder="nombre"
                               autocomplete="off" required>
                        <input class="d-none" type="text" id="id" name="id">
                        <label><i class="ti ti-number me-2 fs-4"></i>nombre</label>
                        <div class="invalid-feedback">
                            El nombre de Categoria no puede ser vacío
                        </div>
                    </div>
                    <!-- Reemplazo del campo Descripción por Dropzone -->
                    <!-- Campo para subir imágenes -->
                    <label for="imagenes" class="mb-2"><i class="ti ti-upload me-2 fs-4"></i>Subir imágenes</label>
                    <div class="dropzone mb-4" id="dropzoneCategoria">
                        <div class="dz-message">
                            Arrastra las imágenes aquí o haz clic para seleccionarlas.
                        </div>
                    </div>

                    <!-- Campo para subir videoInicio -->
                    <label for="videoInicioDropzone" class="mb-2">
                        <i class="ti ti-upload me-2 fs-4"></i>Subir video de inicio (requerido)
                    </label>
                    <div class="dropzone mb-4" id="videoInicioDropzone">
                        <div class="dz-message">
                            Arrastra el video aquí o haz clic para seleccionarlo.
                        </div>
                    </div>

                    <!-- Campo para subir videoFinal -->
                    <label for="videoFinalDropzone" class="mb-2">
                        <i class="ti ti-upload me-2 fs-4"></i>Subir video final (requerido)
                    </label>
                    <div class="dropzone mb-4" id="videoFinalDropzone">
                        <div class="dz-message">
                            Arrastra el video aquí o haz clic para seleccionarlo.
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
                                class="btn btn-primary font-medium setCategoria waves-effect rounded-pill px-4">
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
<?php if (has_permission($user->UserRn, 'ADDCAT')) {
    ?>
    <button class="btn btn-success  p-3 rounded-circle d-flex align-items-center justify-content-center customizer-btn"
            type="button" data-bs-toggle="modal"
            data-bs-target="#CategoriasModal">
        <i class="icon ti ti-plus fs-5" data-bs-toggle="tooltip" data-bs-placement="top"
           data-bs-title="Agregar Categoria"></i>
    </button>
<?php } ?>
<?php include_once 'footerAdmin.php'; ?>
<script src="dist/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="dist/libs/select2/dist/js/select2.min.js"></script>
<script src="dist/libs/dropzone/dist/min/dropzone.min.js"></script>

<script>
    let editarCategoria =<?php echo has_permission($user->UserRn, 'EDITCAT')?>;
    let ultimaBarraIndex = window.location.href.lastIndexOf('/');
    let carpetaRaiz = window.location.href.substring(0, ultimaBarraIndex + 1);
    let head = '<link id="themeColors" rel="stylesheet" href="' + carpetaRaiz + 'dist/css/style-aqua.min.css">' +
        '<div class="row mb-4 align-items-center justify-content-between">' +
        '<div class="col-2">' +
        '<div class="img-fluid">' +
        '<img src="' + carpetaRaiz + 'dist/images/logos/' + logoEmpresa + '" alt="logotipo" style="max-width: 100%;">' +
        '</div>' +
        '</div>' +
        '<div class="col-6 text-end">' +
        '<h2 class="text-dark text-bold">Lista de Categorias</h2>' +
        '</div>' +
        '</div>'
    ;
    Dropzone.autoDiscover = false;
    const dropzoneCategoria = new Dropzone("#dropzoneCategoria", {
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

    const dropzoneVideoInicio = new Dropzone("#videoInicioDropzone", {
        url: "upload.php", // Ruta donde se manejarán las cargas
        maxFiles: 1, // Solo un archivo
        autoProcessQueue: false,
        maxFilesize: 200, // Tamaño máximo por archivo (en MB)
        acceptedFiles: "video/*", // Solo aceptar videos
        addRemoveLinks: true, // Mostrar el botón de eliminar
        dictRemoveFile: "Eliminar",
        dictDefaultMessage: "Arrastra el video aquí o haz clic para seleccionarlo",
        success: function (file, response) {
            console.log("Video de inicio cargado exitosamente:", response);
        },
        error: function (file, errorMessage) {
            console.error("Error al subir el video de inicio:", errorMessage);
        }
    });

    // Instancia de Dropzone para 'videoFinal'
    const dropzoneVideoFinal = new Dropzone("#videoFinalDropzone", {
        url: "upload.php", // Ruta donde se manejarán las cargas
        maxFiles: 1, // Solo un archivo
        autoProcessQueue: false,
        maxFilesize: 200, // Tamaño máximo por archivo (en MB)
        acceptedFiles: "video/*", // Solo aceptar videos
        addRemoveLinks: true, // Mostrar el botón de eliminar
        dictRemoveFile: "Eliminar",
        dictDefaultMessage: "Arrastra el video aquí o haz clic para seleccionarlo",
        success: function (file, response) {
            console.log("Video final cargado exitosamente:", response);
        },
        error: function (file, errorMessage) {
            console.error("Error al subir el video final:", errorMessage);
        }
    });

    let Categorias =   <?php echo getCategorias() ?>;
    console.log('Categorias son', Categorias);
    let tablaCategorias = $('#tablaCategorias').DataTable({
        data: Categorias,
        columns: [
            {data: 'id'},
            {
                data: null, // Columna para checkbox
                render: function (data, type, row) {
                    return `<input type="checkbox" class="checkboxCategoria" value="${row.id}">`;
                },
                orderable: false
            },
            {data: 'nombre'},
            {
                data: 'imagen',
                render: function (data, type, row) {
                    if (data != '') {
                        return `<img width="200px" src="config/${data}">`
                    } else {
                        return ``
                    }
                }
            },
            {
                data: 'videoInicio',
                render: function (data, type, row) {
                    if (data != '') {
                        return `            <video id="video-banner"
                       autoplay muted loop width="200px" height="auto">
                    <source src="config/${data}" type="video/mp4">
                    Tu navegador no soporta la reproducción de video.
                </video>`
                    } else {
                        return ''
                    }
                }
            },
            {
                data: 'VideoFinal',
                render: function (data, type, row) {
                    if (data != '') {
                        return `            <video id="video-banner"
                   autoplay muted loop width="200px" height="auto">
                <source src="config/${data}" type="video/mp4">
                Tu navegador no soporta la reproducción de video.
            </video>`

                    } else {
                        return ''
                    }

                }
            }
        ],
        columnDefs: [
            {
                targets: [0],
                visible: false,
            },
            {
                targets: 2, // Asegurar que la segunda columna (índice 1) sea tratada como numérica
                type: 'num'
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
    let mockVideoInicio
    let mockVideoFinal
    $('#searchCategoria').on('keyup', function () {
        tablaCategorias.search(this.value).draw();
    });
    $(document).ready(function () {
        toggleEliminarButton();
    });
    $('#formCategoria').on('submit', function (event) {
        event.preventDefault(); // Evita el envío por defecto del formulario

        let form = this;

        // Validar formulario
        if (form.checkValidity() === false) {
            event.stopPropagation();
            $(form).addClass('was-validated');
            return;
        }

        let formData = new FormData(form); // Crear FormData con campos del formulario

        // Agregar archivos de Dropzones
        if (dropzoneCategoria && dropzoneCategoria.getAcceptedFiles().length > 0) {
            dropzoneCategoria.getAcceptedFiles().forEach((file) => {
                formData.append('imagen', file);
            });
        }


        if (dropzoneVideoInicio && dropzoneVideoInicio.getAcceptedFiles().length > 0) {
            dropzoneVideoInicio.getAcceptedFiles().forEach((file) => {
                formData.append('videoInicio', file);
            });
        }

        if (dropzoneVideoFinal && dropzoneVideoFinal.getAcceptedFiles().length > 0) {
            dropzoneVideoFinal.getAcceptedFiles().forEach((file) => {
                formData.append('videoFinal', file);
            });
        }

        // Agregar información adicional al FormData
        let nombreCategoria = $('#nombre').val(); // Asumiendo que tienes un input con id="nombre"
        formData.append('nombreCategoria', nombreCategoria); // Agregar nombre de la categoría

        let id = $('#id').val(); // Puedes agregar más datos, como un identificador
        formData.append('id', id);


        console.log('FormData Enviado:', Array.from(formData.entries())); // Ver los datos que se están enviando

        // Petición AJAX
        $.ajax({
            url: 'config/ajax.php?function=setCategoria', // URL del backend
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
                toastr.success('Categoría guardada con éxito.');

                // Reiniciar barra de progreso y formulario
                $("#progressWrapper").fadeOut("slow", function () {
                    $("#progressBar").css('width', '0%').text('0%');
                });
                location.reload();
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


    $('#CategoriasModal').on('hide.bs.modal', function (e) {
        // console.log('Cerrando el modal.');
        $('#formCategoria')[0].reset();
        $('#formCategoria').removeClass('was-validated');
        $('#myLargeModalLabel').html('Nuevo Categoria')
        $('#id').val('')
        if (mockImage) {
            dropzoneCategoria.removeFile(mockImage);
        }
        if (mockVideoInicio) {
            dropzoneVideoInicio.removeFile(mockVideoInicio);
        }
        if (mockVideoFinal) {
            dropzoneVideoFinal.removeFile(mockVideoFinal);
        }

        editRow = null;
    });


    $('#tablaCategorias tbody').on('dblclick', 'tr', function () {
        if (editarCategoria) {
            $('#myLargeModalLabel').html('Editar Categoria')
            const rowData = tablaCategorias.row(this).data(); // Datos de la fila seleccionada
            const basePath = "config/";

            // Limpiar los Dropzones antes de agregar nuevos archivos
            dropzoneCategoria.removeAllFiles(true);
            dropzoneVideoInicio.removeAllFiles(true);
            dropzoneVideoFinal.removeAllFiles(true);

            // Agregar imagen cargada previamente al Dropzone
            if (rowData.imagen) {
                mockImage = {name: rowData.imagen, size: 12345, uploaded: true};
                dropzoneCategoria.emit("addedfile", mockImage);
                dropzoneCategoria.emit("thumbnail", mockImage, basePath + rowData.imagen);

                const customPreview = dropzoneCategoria.previewsContainer.lastChild;
                customPreview.innerHTML = ""; // Limpiar contenido predeterminado

                // Contenedor para imagen y botón
                const previewWrapper = document.createElement("div");
                previewWrapper.style.display = "flex";
                previewWrapper.style.alignItems = "center"; // Centrar verticalmente
                previewWrapper.style.justifyContent = "space-between";
                previewWrapper.style.width = "300px";
                previewWrapper.style.gap = "10px"; // Espaciado entre imagen y botón

                const imageElement = document.createElement("img");
                imageElement.src = basePath + rowData.imagen;
                imageElement.style.width = "220px"; // Tamaño para imagen
                imageElement.style.height = "auto"; // Mantener proporciones
                previewWrapper.appendChild(imageElement);

                const removeButton = createDeleteButton(mockImage, dropzoneCategoria);
                previewWrapper.appendChild(removeButton);

                customPreview.appendChild(previewWrapper);
            }

            // Video de Inicio Previo
            if (rowData.videoInicio) {
                mockVideoInicio = {name: rowData.videoInicio, size: 12345, uploaded: true};
                dropzoneVideoInicio.emit("addedfile", mockVideoInicio);

                const customPreview = dropzoneVideoInicio.previewsContainer.lastChild;
                customPreview.innerHTML = "";

                const previewWrapper = document.createElement("div");
                previewWrapper.style.display = "flex";
                previewWrapper.style.alignItems = "center"; // Centrar verticalmente
                previewWrapper.style.justifyContent = "space-between";
                previewWrapper.style.width = "300px";
                previewWrapper.style.gap = "10px";

                const videoElement = document.createElement("video");
                videoElement.controls = true;
                videoElement.src = basePath + rowData.videoInicio;
                videoElement.style.width = "220px";
                videoElement.style.height = "auto";
                previewWrapper.appendChild(videoElement);

                const removeButton = createDeleteButton(mockVideoInicio, dropzoneVideoInicio);
                previewWrapper.appendChild(removeButton);

                customPreview.appendChild(previewWrapper);
            }

            // Video Final Previo
            if (rowData.VideoFinal) {
                mockVideoFinal = {name: rowData.VideoFinal, size: 12345, uploaded: true};
                dropzoneVideoFinal.emit("addedfile", mockVideoFinal);

                const customPreview = dropzoneVideoFinal.previewsContainer.lastChild;
                customPreview.innerHTML = "";

                const previewWrapper = document.createElement("div");
                previewWrapper.style.display = "flex";
                previewWrapper.style.alignItems = "center"; // Centrar verticalmente
                previewWrapper.style.justifyContent = "space-between";
                previewWrapper.style.width = "300px";
                previewWrapper.style.gap = "10px";

                const videoElement = document.createElement("video");
                videoElement.controls = true;
                videoElement.src = basePath + rowData.VideoFinal;
                videoElement.style.width = "220px";
                videoElement.style.height = "auto";
                previewWrapper.appendChild(videoElement);

                const removeButton = createDeleteButton(mockVideoFinal, dropzoneVideoFinal);
                previewWrapper.appendChild(removeButton);

                customPreview.appendChild(previewWrapper);
            }

            $('#nombre').val(rowData.nombre);
            $('#id').val(rowData.id);

            $('#CategoriasModal').modal('show');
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
        const hasSelection = $('.checkboxCategoria:checked').length > 0;

        // Habilita el botón si hay selección, de lo contrario lo desactiva
        $('#btnEliminarSeleccionados').prop('disabled', !hasSelection);
    }

    $('#checkAll').on('click', function () {
        const isChecked = $(this).is(':checked');
        // Marcar o desmarcar todos los checkboxes
        $('.checkboxCategoria').prop('checked', isChecked);

        // Actualizar el estado del botón
        toggleEliminarButton();
    });

    // Evento al cambiar los checkboxes individuales
    $('#tablaCategorias').on('change', '.checkboxCategoria', function () {
        // Verificar si todos los checkboxes están seleccionados
        const allChecked = $('.checkboxCategoria:checked').length === $('.checkboxCategoria').length;
        $('#checkAll').prop('checked', allChecked);

        // Actualizar el estado del botón
        toggleEliminarButton();
    });

    $('#btnEliminarSeleccionados').on('click', function () {
        // Obtener los valores de los checkboxes seleccionados
        const seleccionadoRn = $('.checkboxCategoria:checked').map(function () {
            return $(this).val(); // Obtener el valor del checkbox seleccionado
        }).get();

        // Verificar que haya al menos una selección
        if (seleccionadoRn.length > 0) {
            // Mostrar alerta de confirmación al usuario
            const confirmacion = confirm('¿Estás seguro de que deseas eliminar las Categorias seleccionadas?');

            // Si el usuario confirma, realizar la acción
            console.log('seleccionadoRn', seleccionadoRn);
            if (confirmacion) {
                $.post('config/ajax.php?function=eliminarCategoria', {
                    id: JSON.stringify(seleccionadoRn),
                    varios: true
                }, function (response) {
                    // Parsear la respuesta del servidor
                    try {
                        const result = JSON.parse(response);

                        if (!result.error) {
                            // Mostrar notificación de éxito
                            toastr.success('Categorias eliminadas correctamente', 'Éxito', {
                                closeButton: true,
                                timeOut: 3000,
                                progressBar: true
                            });

                            // Actualizar la tabla eliminando las filas seleccionadas
                            seleccionadoRn.forEach(id => {
                                tablaCategorias.rows((idx, data) => data.id === id).remove().draw();
                            });

                            // Deshabilitar el botón de eliminar (ya que no hay filas seleccionadas)
                            $('#btnEliminarSeleccionados').prop('disabled', true);
                        } else {
                            // Mostrar notificación de error
                            toastr.error(result.message || 'Error al eliminar categoria', 'Error', {
                                closeButton: true,
                                timeOut: 3000,
                                progressBar: true
                            });
                        }
                    } catch (e) {
                        // Mostrar error si la respuesta no es válida o hubo un fallo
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
            toastr.warning('Por favor selecciona al menos un categoria antes de eliminar.', 'Advertencia', {
                closeButton: true,
                timeOut: 3000,
                progressBar: true
            });
        }
    });
</script>



