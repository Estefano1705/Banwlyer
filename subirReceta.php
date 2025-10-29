<?php
$pagePermission = 'SEERECET';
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

<title><?php echo strtoupper(trim($EmpresaInfo['Nombre'])) ?> | Recetas</title>
<nav aria-label="breadcrumb" style="--bs-breadcrumb-divider: '>'" class="mb-3 ms-3">
    <h4 class="fw-semibold mb-8">Recetas</h4>
    <ol class="breadcrumb">

        <li class="breadcrumb-item">
            <a href="#" class="text-primary">Admin</a>
        </li>
        <li class="breadcrumb-item active text-primary " aria-current="page">
            Administrar Recetas
        </li>
    </ol>
</nav>
<div id="search" class="card card-body d-none px-3 py-4 mb-3  d-print-none">
    <div class="row align-items-center">
        <div class="col-md-5 col-lg-5 mb-lg-0 mb-md-0 mb-2">
            <form class="position-relative">
                <input type="search" id="searchReceta" autocomplete="off" class="form-control  ps-5" "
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
            <table style="width: 100%!important;" class="table table-hover" id="tablaRecetas">
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="RecetasModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
     aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable  modal-md">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h4 class="modal-title" id="myLargeModalLabel">
                    Nueva Receta
                </h4>
                <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                ></button>
            </div>
            <div class="modal-body">
                <form id="formReceta" novalidate>
                    <div class="form-floating mb-3">
                        <input id="Nombre" name="Nombre" type="text" class="form-control"
                               placeholder="Nombre"
                               autocomplete="off" required>
                        <input class="d-none" type="text" id="idReceta" name="idReceta">
                        <label><i class="ti ti-number me-2 fs-4"></i>Nombre</label>
                        <div class="invalid-feedback">
                            El Nombre de Receta no puede ser vacío
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-12">
                            <div class="form-floating mb-3">
                                <input id="TiempoActividad" name="TiempoActividad" type="number" class="form-control"
                                       placeholder="Tiempo Actividad"
                                       autocomplete="off">
                                <label><i class="ti ti-time me-2 fs-4"></i>Tiempo Actividad</label>
                            </div>
                        </div>
                        <div class="col-sm-6 col-12">
                            <div class="form-floating mb-3">
                                <input id="TiempoTotal" name="TiempoTotal" type="number" class="form-control"
                                       placeholder="Tiempo Total"
                                       autocomplete="off">
                                <label><i class="ti ti-time me-2 fs-4"></i>Tiempo Total</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label><i class="ti ti-carrot me-2 fs-4 mb-2"></i>Ingredientes</label>
                        <div id="ingredientes-container">
                            <div class="d-flex align-items-center mb-2 ingrediente-item">
                                <input type="text" class="form-control Ingrediente"
                                       placeholder="Ingrediente"
                                       autocomplete="off">
                                <button type="button" class="btn btn-success btn-sm ms-2 agregar-ingrediente">+</button>
                                <button type="button" class="btn btn-danger btn-sm ms-2 eliminar-ingrediente">-</button>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label><i class="ti ti-number me-2 fs-4 mb-2"></i>Pasos</label>
                        <div id="pasos-container">
                            <div class="d-flex align-items-center mb-2 paso-item">
                                   <textarea name="Pasos" class="form-control Paso" cols="30" rows="2"
                                             autocomplete="off"
                                             placeholder="Descripción del paso"></textarea>
                                <button type="button" class="btn btn-success btn-sm ms-2 agregar-paso">+</button>
                                <button type="button" class="btn btn-danger btn-sm ms-2 eliminar-paso">-</button>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label><i class="ti ti-receipt me-2 fs-4 mb-2"></i>Descripcion</label>
                        <textarea name="Descripcion" id="Descripcion" class="form-control" cols="30" rows="2"
                                  autocomplete="off"
                                  placeholder="Descripción" required></textarea>
                    </div>

                    <!-- Campo para subir imágenes -->
                    <label for="imagenes" class="mb-2"><i class="ti ti-upload me-2 fs-4"></i>Subir imágen</label>
                    <div class="dropzone mb-4" id="dropzoneReceta">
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
                                class="btn btn-primary font-medium setReceta waves-effect rounded-pill px-4">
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
<?php if (has_permission($user->UserRn, 'ADDRECET')) {
    ?>
    <button class="btn btn-success  p-3 rounded-circle d-flex align-items-center justify-content-center customizer-btn"
            type="button" data-bs-toggle="modal"
            data-bs-target="#RecetasModal">
        <i class="icon ti ti-plus fs-5" data-bs-toggle="tooltip" data-bs-placement="top"
           data-bs-title="Agregar Receta"></i>
    </button>
<?php } ?>
<?php include_once 'footerAdmin.php'; ?>
<script src="dist/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="dist/libs/select2/dist/js/select2.min.js"></script>
<script src="dist/libs/dropzone/dist/min/dropzone.min.js"></script>

<script>
    let editarReceta =<?php echo has_permission($user->UserRn, 'EDITRECET')?>;
    Dropzone.autoDiscover = false;
    const dropzoneReceta = new Dropzone("#dropzoneReceta", {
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


    let Recetas =   <?php echo getRecetas() ?>;
    console.log('Recetas son', Recetas);
    let tablaRecetas = $('#tablaRecetas').DataTable({
        data: Recetas,
        columns: [
            {data: 'idReceta', title: 'ID Receta'}, // Encabezado de esta columna
            {
                data: null, // Columna para checkbox
                title: '<input type="checkbox" id="checkAll">', // Checkbox general en el encabezado
                render: function (data, type, row) {
                    return `<input type="checkbox" class="checkboxReceta" value="${row.idReceta}">`;
                },
                orderable: false
            },
            {data: 'Nombre', title: 'Nombre de Receta'}, // Columna con título
            {
                data: 'Imagen',
                title: 'Imagen',
                render: function (data) {
                    return data ? `<img width="100px" src="config/${data}">` : '';
                }
            },
            {data: 'Descripcion', title: 'Descripcion'},
            {data: 'TiempoActividad', title: 'Tiempo Actividad'},
            {data: 'TiempoTotal', title: 'Tiempo Total'},
            {
                data: 'Pasos',
                title: 'Pasos',
                render: function (data, type, row) {
                    if (data) {
                        const pasos = JSON.parse(data); // Parsear el JSON
                        return pasos.map((paso, index) => `<div>${paso}</div>`).join(''); // Mostrar cada paso en una línea nueva
                    }
                    return 'Sin pasos';
                }
            },
            {
                data: 'Ingredientes',
                title: 'Ingredientes',
                render: function (data, type, row) {
                    if (data) {
                        const ingredientes = JSON.parse(data); // Parsear el JSON
                        return ingredientes.map((ingrediente, index) => `<div>${ingrediente}</div>`).join(''); // Mostrar cada ingrediente en una línea nueva
                    }
                    return 'Sin ingredientes';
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
                width: '25%'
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
    $('#searchReceta').on('keyup', function () {
        tablaRecetas.search(this.value).draw();
    });
    $(document).ready(function () {
        toggleEliminarButton();
    });
    $('#formReceta').on('submit', function (event) {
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
        if (dropzoneReceta && dropzoneReceta.getAcceptedFiles().length > 0) {
            dropzoneReceta.getAcceptedFiles().forEach((file) => {
                formData.append('Imagen', file);
            });
        }

        $('#formReceta').find('input', 'textarea').each(function () {
            let name = $(this).attr('name');
            let value = $(this).val();
            if (name && name !== "Pasos" && name !== "Ingredientes") {
                formData.append(name, $(this).val().trim());
            }

        });
        const Pasos = Array.from(document.querySelectorAll('.Paso')).map(paso => paso.value.trim());

        // Tomar los valores de los campos con la clase "Ingrediente"
        const Ingredientes = Array.from(document.querySelectorAll('.Ingrediente')).map(ingrediente => ingrediente.value.trim());

        // Mostrar los arrays en la consola
        // console.log('Pasos:', pasos);
        // console.log('Ingredientes:', ingredientes);
        formData.append('Pasos', JSON.stringify(Pasos));
        formSolo['Pasos'] = JSON.stringify(Pasos);

        formData.append('Ingredientes', JSON.stringify(Ingredientes));
        formSolo['Ingredientes'] = JSON.stringify(Ingredientes);


        console.log('FormData Enviado:', Array.from(formData.entries())); // Ver los datos que se están enviando

        // Petición AJAX
        $.ajax({
            url: 'config/ajax.php?function=setReceta', // URL del backend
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
                    formSolo.idReceta = response.idReceta;
                    formSolo.Imagen = response.Imagen;
                    var newRow = tablaRecetas.row.add(formSolo).draw(false).node();
                    $(newRow).prependTo(tablaRecetas.table().body());
                    var rowIndex = tablaRecetas.row(newRow).index();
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
                    formSolo.Imagen = response.Imagen;
                    console.log("Imagen", response.Imagen);
                    const resultado = actualizarArray(tablaRecetas.row(editRow).data(), formSolo);
                    console.log("resultado", resultado);
                    tablaRecetas.row(editRow).data(resultado).draw(true);
                    editRow = null;
                }
                $('#guardar').hide()
                $('#cargando').show()
                $('.btnGuardar').removeClass('disabled')
                $('.cancelar').removeClass('disabled')
                form.reset();
                $(form).removeClass('was-validated');
                $('.btn-close').fadeIn();
                $("#RecetasModal").modal('hide'); // Cerrar el modal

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


    $('#RecetasModal').on('hide.bs.modal', function (e) {
        // console.log('Cerrando el modal.');
        $('#formReceta')[0].reset();
        $('#formReceta').removeClass('was-validated');
        $('#myLargeModalLabel').html('Nuevo Receta')
        $('#idReceta').val('')
        $('#pasos-container').html(`
               <div class="d-flex align-items-center mb-2 paso-item">
                   <textarea class="form-control Paso" cols="30" rows="2" autocomplete="off"
                       placeholder="Descripción del paso"></textarea>
                   <button type="button" class="btn btn-success btn-sm ms-2 agregar-paso">+</button>
                   <button type="button" class="btn btn-danger btn-sm ms-2 eliminar-paso">-</button>
               </div>
           `);
        $('#ingredientes-container').html(`
               <div class="d-flex align-items-center mb-2 ingrediente-item">
                   <input type="text" name="Ingredientes" class="form-control Ingrediente"
                       placeholder="Ingrediente" autocomplete="off">
                   <button type="button" class="btn btn-success btn-sm ms-2 agregar-ingrediente">+</button>
                   <button type="button" class="btn btn-danger btn-sm ms-2 eliminar-ingrediente">-</button>
               </div>
           `);


        if (mockImage) {
            dropzoneReceta.removeFile(mockImage);
        }
        editRow = null;
    });


    $('#tablaRecetas tbody').on('dblclick', 'tr', function () {
        if (editarReceta) {
            editRow = this._DT_RowIndex;
            $('#myLargeModalLabel').html('Editar Receta')
            const rowData = tablaRecetas.row(this).data(); // Datos de la fila seleccionada
            $.each(rowData, function (key, value) {
                $('#' + key).val(value);

            })
            // Procesar el campo "Pasos" (array en formato JSON)
            if (rowData.Pasos) {
                const pasosArray = JSON.parse(rowData.Pasos); // Parsear el array JSON
                const pasosContainer = $('#pasos-container');
                pasosContainer.html(''); // Limpiar contenedor de pasos dinámicos (por si hay datos anteriores)

                pasosArray.forEach((paso, index) => {
                    const pasoElement = `
                        <div class="d-flex align-items-center mb-2 paso-item">
                            <textarea class="form-control Paso" cols="30" rows="2" autocomplete="off"
                                placeholder="Descripción del paso">${paso}</textarea>
                            <button type="button" class="btn btn-success btn-sm ms-2 agregar-paso">+</button>
                            <button type="button" class="btn btn-danger btn-sm ms-2 eliminar-paso">-</button>
                        </div>
                    `;
                    pasosContainer.append(pasoElement); // Añadir dinámicamente cada paso
                });
            }

            // Procesar el campo "Ingredientes" (array en formato JSON)
            if (rowData.Ingredientes) {
                const ingredientesArray = JSON.parse(rowData.Ingredientes); // Parsear el array JSON
                const ingredientesContainer = $('#ingredientes-container');
                ingredientesContainer.html(''); // Limpiar contenedor de ingredientes dinámicos

                ingredientesArray.forEach((ingrediente, index) => {
                    const ingredienteElement = `
                        <div class="d-flex align-items-center mb-2 ingrediente-item">
                            <input type="text" name="Ingredientes" class="form-control Ingrediente"
                                placeholder="Ingrediente" autocomplete="off" value="${ingrediente}">
                            <button type="button" class="btn btn-success btn-sm ms-2 agregar-ingrediente">+</button>
                            <button type="button" class="btn btn-danger btn-sm ms-2 eliminar-ingrediente">-</button>
                        </div>
                    `;
                    ingredientesContainer.append(ingredienteElement); // Añadir dinámicamente cada ingrediente
                });
            }


            // console.log('rowData', rowData);
            const basePath = "config/";

            // Limpiar los Dropzones antes de agregar nuevos archivos
            dropzoneReceta.removeAllFiles(true);

            // Agregar Imagen cargada previamente al Dropzone
            if (rowData.Imagen) {
                mockImage = {name: rowData.Imagen, size: 12345, uploaded: true};
                dropzoneReceta.emit("addedfile", mockImage);
                dropzoneReceta.emit("thumbnail", mockImage, basePath + rowData.Imagen);

                const customPreview = dropzoneReceta.previewsContainer.lastChild;
                customPreview.innerHTML = ""; // Limpiar contenido predeterminado

                // Contenedor para Imagen y botón
                const previewWrapper = document.createElement("div");
                previewWrapper.style.display = "flex";
                previewWrapper.style.alignItems = "center"; // Centrar verticalmente
                previewWrapper.style.justifyContent = "space-between";
                previewWrapper.style.width = "300px";
                previewWrapper.style.gap = "10px"; // Espaciado entre Imagen y botón

                const imageElement = document.createElement("img");
                imageElement.src = basePath + rowData.Imagen;
                imageElement.style.width = "220px"; // Tamaño para Imagen
                imageElement.style.height = "auto"; // Mantener proporciones
                previewWrapper.appendChild(imageElement);

                const removeButton = createDeleteButton(mockImage, dropzoneReceta);
                previewWrapper.appendChild(removeButton);

                customPreview.appendChild(previewWrapper);
            }


            $('#Nombre').val(rowData.Nombre);
            $('#idReceta').val(rowData.idReceta);

            $('#RecetasModal').modal('show');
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
        const hasSelection = $('.checkboxReceta:checked').length > 0;

        // Habilita el botón si hay selección, de lo contrario lo desactiva
        $('#btnEliminarSeleccionados').prop('disabled', !hasSelection);
    }

    $('#checkAll').on('click', function () {
        const isChecked = $(this).is(':checked');
        // Marcar o desmarcar todos los checkboxes
        $('.checkboxReceta').prop('checked', isChecked);

        // Actualizar el estado del botón
        toggleEliminarButton();
    });

    // Evento al cambiar los checkboxes individuales
    $('#tablaRecetas').on('change', '.checkboxReceta', function () {
        // Verificar si todos los checkboxes están seleccionados
        const allChecked = $('.checkboxReceta:checked').length === $('.checkboxReceta').length;
        $('#checkAll').prop('checked', allChecked);

        // Actualizar el estado del botón
        toggleEliminarButton();
    });

    $('#btnEliminarSeleccionados').on('click', function () {
        // Obtener los valores de los checkboxes seleccionados
        const seleccionadoRn = $('.checkboxReceta:checked').map(function () {
            return $(this).val(); // Obtener el valor del checkbox seleccionado
        }).get();

        // Verificar que haya al menos una selección
        if (seleccionadoRn.length > 0) {
            // Mostrar alerta de confirmación al usuario
            const confirmacion = confirm('¿Estás seguro de que deseas eliminar las Recetas seleccionadas?');

            // Si el usuario confirma, realizar la acción
            console.log('seleccionadoRn', seleccionadoRn);
            if (confirmacion) {
                $.post('config/ajax.php?function=eliminarReceta', {
                    idReceta: JSON.stringify(seleccionadoRn),
                    varios: true
                }, function (response) {
                    // Parsear la respuesta del servidor
                    try {
                        const result = JSON.parse(response);

                        if (!result.error) {
                            // Mostrar notificación de éxito
                            toastr.success('Recetas eliminadas correctamente', 'Éxito', {
                                closeButton: true,
                                timeOut: 3000,
                                progressBar: true
                            });

                            // Actualizar la tabla eliminando las filas seleccionadas
                            seleccionadoRn.forEach(idReceta => {
                                tablaRecetas.rows((idRecetax, data) => data.idReceta === idReceta).remove().draw();
                            });

                            // Deshabilitar el botón de eliminar (ya que no hay filas seleccionadas)
                            $('#btnEliminarSeleccionados').prop('disabled', true);
                        } else {
                            // Mostrar notificación de error
                            toastr.error(result.message || 'Error al eliminar Receta', 'Error', {
                                closeButton: true,
                                timeOut: 3000,
                                progressBar: true
                            });
                        }
                    } catch (e) {
                        // Mostrar error si la respuesta no es válidRecetaa o hubo un fallo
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
            toastr.warning('Por favor selecciona al menos un Receta antes de eliminar.', 'Advertencia', {
                closeButton: true,
                timeOut: 3000,
                progressBar: true
            });
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        // Delegación de evento para los contenedores
        document.getElementById('pasos-container').addEventListener('click', function (e) {
            if (e.target.classList.contains('agregar-paso')) {
                agregarPaso();
            } else if (e.target.classList.contains('eliminar-paso')) {
                const pasoItem = e.target.closest('.paso-item');
                if (pasoItem) {
                    pasoItem.remove();
                }
            }
        });

        document.getElementById('ingredientes-container').addEventListener('click', function (e) {
            if (e.target.classList.contains('agregar-ingrediente')) {
                agregarIngrediente();
            } else if (e.target.classList.contains('eliminar-ingrediente')) {
                const ingredienteItem = e.target.closest('.ingrediente-item');
                if (ingredienteItem) {
                    ingredienteItem.remove();
                }
            }
        });

        // Función para agregar un nuevo campo de paso
        function agregarPaso() {
            const pasosContainer = document.getElementById('pasos-container');
            const newPaso = document.createElement('div');
            newPaso.className = 'd-flex align-items-center mb-2 paso-item';
            newPaso.innerHTML = `
                   <textarea class="form-control Paso" cols="30" rows="2" autocomplete="off" placeholder="Descripción del paso"></textarea>
                   <button type="button" class="btn btn-success btn-sm ms-2 agregar-paso">+</button>
                   <button type="button" class="btn btn-danger btn-sm ms-2 eliminar-paso">-</button>
               `;
            pasosContainer.appendChild(newPaso);
        }

        // Función para agregar un nuevo campo de ingrediente
        function agregarIngrediente() {
            const ingredientesContainer = document.getElementById('ingredientes-container');
            const newIngrediente = document.createElement('div');
            newIngrediente.className = 'd-flex align-items-center mb-2 ingrediente-item';
            newIngrediente.innerHTML = `
                   <input type="text"  class="form-control Ingrediente" placeholder="Ingrediente" autocomplete="off">
                   <button type="button" class="btn btn-success btn-sm ms-2 agregar-ingrediente">+</button>
                   <button type="button" class="btn btn-danger btn-sm ms-2 eliminar-ingrediente">-</button>
               `;
            ingredientesContainer.appendChild(newIngrediente);
        }
    });

</script>



