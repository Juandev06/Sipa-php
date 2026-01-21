$(document).ready(function(){

    $("#form_iniciosesion").submit(function(event) {
        alert("Hello i am here");
        event.preventDefault()
    
        cedulalogin = $("#logincedula").val()
        passwordlogin= $("#loginpassword").val()
    
        if (cedulalogin!="" && passwordlogin!="") {
        $.ajax({
            url: "<?php echo base_url('/index.php/Login/Ingreso')?>",
            type: 'POST',
            dataType: 'json',
            data: {dato1:cedulalogin, dato2:passwordlogin},
        })
        .done(function(datos) {
                if (datos['estado'] == 'OK##DATA') {
                    if (((datos['datos']['tipo']=="Administrador")||(datos['datos']['tipo']=="Usuario")||(datos['datos']['tipo']=="Superusuario"))&(datos['datos']['estado']=="Activo"))
                    {
                    texto_html = "<div class='alert alert-success' >";
                    texto_html += " Bienvenid@ ";
                    texto_html += " <br> ";
                    texto_html += "<?php echo session('nombres').' '.session('apellidos'); ?>";
                    texto_html += "</div>";
                    $("#mensaje").append(texto_html);
                    setTimeout(function(){ window.location = "<?php echo base_url() ?>/index.php/InicioAdmin";},3000);
                    }else{
                    texto_html = "<div class='alert alert-warning' >";
                    texto_html += " Tu Estado no se Encuentra Activo Comunicate con la Oficina de TI ";
                    texto_html += "</div>";
                    $("#mensaje").append(texto_html);
                    setTimeout(function(){ window.location = "<?php echo base_url() ?>/index.php";},3000);
                    }
                    
                }else{
                    texto_html = "<div class='alert alert-danger' >";
                    texto_html += " !Los datos ingresados son Incorrectos¡ ";
                    texto_html += "</div>";
                    $("#mensaje").append(texto_html);
                    setTimeout(function(){ window.location = "<?php echo base_url() ?>/Index.php";},3000);
                }
        })
        .fail(function(datos) {   
            alert(datos);
        })
        .always(function() {
            console.log("complete");
        });
    
        }
    });

    

});


    

