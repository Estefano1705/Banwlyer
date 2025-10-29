<?php
$pagePermission = 'EDITHOME';
$paginaAdministrador = true;
include_once 'headerAdmin.php';
$pagina = getAdminHome();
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

<title><?php echo strtoupper(trim($EmpresaInfo['Nombre'])) ?> | Editar Index</title>
<nav aria-label="breadcrumb" style="--bs-breadcrumb-divider: '>'" class="mb-3 ms-3">
    <h4 class="fw-semibold mb-8">Index</h4>
    <ol class="breadcrumb">

        <li class="breadcrumb-item">
            <a href="#" class="text-primary">Admin</a>
        </li>
        <li class="breadcrumb-item active text-primary " aria-current="page">
            Administrar Index
        </li>
    </ol>
</nav>
<!-- Modal -->
<form id="formCategoria" novalidate>
    <!-- Reemplazo del campo Descripción por Dropzone -->

    <!-- Campo para subir VideoInicio -->
    <label for="VideoInicioDropzone" class="mb-2">
        <i class="ti ti-upload me-2 fs-4"></i>Subir video de inicio (requerido)
    </label>
    <div class="dropzone mb-4" id="VideoInicioDropzone">
        <div class="dz-message">
            Arrastra el video aquí o haz clic para seleccionarlo.
        </div>
    </div>

    <!-- Campo para subir VideoFinal -->
    <label for="VideoFinalDropzone" class="mb-2">
        <i class="ti ti-upload me-2 fs-4"></i>Subir video final (requerido)
    </label>
    <div class="dropzone mb-4" id="VideoFinalDropzone">
        <div class="dz-message">
            Arrastra el video aquí o haz clic para seleccionarlo.
        </div>
    </div>
    <hr>
    <h3>Caracteristicas</h3>
    <div class="row Caracteristicas">
        <?php if (!empty($pagina['Caracteristicas'])): ?>
            <?php foreach ($pagina['Caracteristicas'] as $index => $caracteristica): ?>
                <div class="col-12 col-sm-3">
                    <div class="card">
                        <div class="card-body">
                            <label class="mb-2">Título</label>
                            <input type="text" name="Caracteristicas[<?php echo $index; ?>][Titulo]"
                                   class="form-control mb-2"
                                   value="<?php echo htmlspecialchars($caracteristica['Titulo']); ?>">

                            <label class="mb-2">Descripción</label>
                            <textarea name="Caracteristicas[<?php echo $index; ?>][Descripcion]"
                                      class="form-control mb-2"
                                      rows="3"><?php echo htmlspecialchars($caracteristica['Descripcion']); ?></textarea>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>


    <hr>
    <h3>Logos</h3>
    <div class="row">
        <?php if ($pagina['Logos']): ?>
            <?php foreach ($pagina['Logos'] as $logos): ?>
                <div class="col-12 col-sm-3">
                    <div class="card">
                        <div class="card-body">
                            <label for="Logo<?php echo $logos['id'] ?>" class="mb-2">
                                <i class="ti ti-upload me-2 fs-4"></i>Subir imagen de logo (requerido)
                            </label>
                            <div class="dropzone logosImagen mb-4" id="Logo<?php echo $logos['id'] ?>">
                                <div class="dz-message">
                                    Arrastra la imagen aquí o haz clic para seleccionarlo.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif ?>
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

    <button type="submit"
            class="btn btn-primary font-medium setCategoria waves-effect rounded-pill px-4">
        <div class="d-flex align-items-center">
            <i class="ti ti-send me-2 fs-4"></i>
            Guardar
        </div>
    </button>

</form>
<?php include_once 'footerAdmin.php'; ?>
<script src="dist/libs/select2/dist/js/select2.min.js"></script>
<script src="dist/libs/dropzone/dist/min/dropzone.min.js"></script>

<script>
    let editarCategoria =<?php echo has_permission($user->UserRn, 'EDITCAT')?>;
    let Pagina = '<?php echo json_encode($pagina)?>';
    const caracteristicas = [];
    const mockImages = {}; // Para guardar cada mockImage con un identificador
    console.log('Pagina', Pagina);
    if (Pagina != '') {
        Pagina = JSON.parse(Pagina)
    }
    Dropzone.autoDiscover = false;
    const dropzoneVideoInicio = new Dropzone("#VideoInicioDropzone", {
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
    // Instancia de Dropzone para 'VideoFinal'
    const dropzoneVideoFinal = new Dropzone("#VideoFinalDropzone", {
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


    $.each(Pagina.Logos, function (index, value) {
        new Dropzone("#Logo" + value.id, {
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
    })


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

        $('.logosImagen').each(function () {
            const dropzoneInstance = this.dropzone;
            const idLogo = $(this).attr('id'); // ej: "Logo1"

            if (dropzoneInstance && dropzoneInstance.getAcceptedFiles().length > 0) {
                dropzoneInstance.getAcceptedFiles().forEach((file) => {
                    formData.append(`imagenes[${idLogo}][]`, file);
                });
            }
        });


        if (dropzoneVideoInicio && dropzoneVideoInicio.getAcceptedFiles().length > 0) {
            dropzoneVideoInicio.getAcceptedFiles().forEach((file) => {
                formData.append('VideoInicio', file);
            });
        }

        if (dropzoneVideoFinal && dropzoneVideoFinal.getAcceptedFiles().length > 0) {
            dropzoneVideoFinal.getAcceptedFiles().forEach((file) => {
                formData.append('VideoFinal', file);
            });
        }

        $('.Caracteristicas .card-body').each(function () {
            const titulo = $(this).find('input').val();
            const descripcion = $(this).find('textarea').val();
            caracteristicas.push({
                Titulo: titulo,
                Descripcion: descripcion
            });
        });

        formData.append('Caracteristicas', JSON.stringify(caracteristicas));
        console.log('FormData Enviado:', Array.from(formData.entries())); // Ver los datos que se están enviando

        // Petición AJAX
        $.ajax({
            url: 'config/ajax.php?function=setHome', // URL del backend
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
                // location.reload();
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


    // Función para crear botón de eliminar
    function createDeleteButton(file, dropzoneInstance) {
        const button = document.createElement("button");
        button.textContent = "Eliminar";
        button.classList.add("btn", "btn-danger", "btn-sm", "eliminarDropzone");
        button.onclick = function () {
            file.previewElement.remove(); // Elimina el elemento visual de Dropzone
            dropzoneInstance.removeFile(file); // Actualiza los archivos de Dropzone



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

    $(document).ready(function () {

        if (editarCategoria) {
            const basePath = "config/";

            // Limpiar los Dropzones antes de agregar nuevos archivos
            dropzoneVideoInicio.removeAllFiles(true);
            dropzoneVideoFinal.removeAllFiles(true);

            // Video de Inicio Previo
            if (Pagina.VideoInicio) {
                mockVideoInicio = {name: Pagina.VideoInicio, size: 12345, uploaded: true};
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
                videoElement.src = basePath + Pagina.VideoInicio;
                videoElement.style.width = "220px";
                videoElement.style.height = "auto";
                previewWrapper.appendChild(videoElement);

                const removeButton = createDeleteButton(mockVideoInicio, dropzoneVideoInicio);
                previewWrapper.appendChild(removeButton);

                customPreview.appendChild(previewWrapper);
            }

            // Video Final Previo
            if (Pagina.VideoFinal) {
                mockVideoFinal = {name: Pagina.VideoFinal, size: 12345, uploaded: true};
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
                videoElement.src = basePath + Pagina.VideoFinal;
                videoElement.style.width = "220px";
                videoElement.style.height = "auto";
                previewWrapper.appendChild(videoElement);

                const removeButton = createDeleteButton(mockVideoFinal, dropzoneVideoFinal);
                previewWrapper.appendChild(removeButton);

                customPreview.appendChild(previewWrapper);
            }

            $.each(Pagina.Logos, function (index, value) {

                const mockImageKey = "mockImage" + value.id;
                const mockImage = {
                    name: "imagen_" + value.id + ".jpg",
                    size: 12345
                };

                const logoDropzone = $('#Logo' + value.id).get(0).dropzone;
                mockImages[mockImageKey] = mockImage;

                logoDropzone.emit("addedfile", mockImage);
                logoDropzone.emit("thumbnail", mockImage, basePath + value.imagen);

                const customPreview = logoDropzone.previewsContainer.lastChild;
                customPreview.innerHTML = "";

                const previewWrapper = document.createElement("div");
                previewWrapper.style.display = "flex";
                previewWrapper.style.alignItems = "center";
                previewWrapper.style.justifyContent = "space-between";
                previewWrapper.style.width = "185px";
                previewWrapper.style.gap = "10px";

                const imageElement = document.createElement("img");
                imageElement.src = basePath + value.imagen;
                imageElement.style.width = "100px";
                imageElement.style.background = "black";
                imageElement.style.height = "auto";
                previewWrapper.appendChild(imageElement);

                const removeButton = createDeleteButton(mockImage, logoDropzone);
                previewWrapper.appendChild(removeButton);

                customPreview.appendChild(previewWrapper);
            });
        }
    })
</script>



