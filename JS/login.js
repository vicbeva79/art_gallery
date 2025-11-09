$(document).ready(function(){

    $("#formRegistro").on("submit", function(e){
        e.preventDefault();
        $.ajax({
            url: "../INC/registro.php",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(res){
                Swal.fire({
                    icon: res.status === "ok" ? 'success' : 'error',
                    title: res.status === "ok" ? 'Registro exitoso' : 'Error',
                    text: res.mensaje
                }).then(() => {
                    if(res.status === "ok"){
                        window.location = "login.php";
                    }
                });
            }
        });
    });

    $("#formLogin").on("submit", function(e){
        e.preventDefault();
        $.ajax({
            url: "../INC/login.php",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(res){
                Swal.fire({
                    icon: res.status === "ok" ? 'success' : 'error',
                    title: res.status === "ok" ? 'Bienvenido' : 'Error',
                    text: res.mensaje
                }).then(() => {
                    if(res.status === "ok"){
                        window.location = "index.php";
                    }
                });
            }
        });
    });

});
