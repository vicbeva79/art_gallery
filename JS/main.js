$(document).ready(function(){

    cargarGaleria();

    $("#formCuadro").on("submit", function(e){
        e.preventDefault();
        var formData = new FormData(this);

        $.ajax({
            url: "../INC/subir_cuadro.php",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function(respuesta){
                if (respuesta.status === "ok") {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: respuesta.mensaje,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    $("#formCuadro")[0].reset();
                    cargarGaleria();
                } else {
                    Swal.fire('Error', respuesta.mensaje, 'error');
                }
            },
            error: function(){
                Swal.fire('Error', 'Error al comunicarse con el servidor', 'error');
            }
        });
    });

    function cargarGaleria(){
        $.ajax({
            url: "../INC/listar_cuadros.php",
            type: "GET",
            dataType: "json",
            success: function(data){
                var html = "";
                data.forEach(function(cuadro){
                    html += `
                        <div class="col-md-3 mb-4">
                            <div class="card shadow-sm">
                                <img src="../uploads/${cuadro.imagen}" class="card-img-top" alt="${cuadro.nombre}">
                                <div class="card-body">
                                    <h5 class="card-title">${cuadro.nombre}</h5>
                                    <p class="card-text">Autor: ${cuadro.autor}</p>
                                    <p class="card-text text-muted">$${cuadro.precio}</p>
                                </div>
                            </div>
                        </div>
                    `;
                });
                $("#galeria").html(html);
            },
            error: function(){
                Swal.fire('Error', 'No se pudo cargar la galería', 'error');
            }
        });
    }

});

