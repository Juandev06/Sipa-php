<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!--Borramos el Cache del navegador-->
        <meta http-equiv='cache-control' content='no-cache'>
        <meta http-equiv='expires' content='0'>
        <meta http-equiv='pragma' content='no-cache'>
        <!-- Bootstrap core CSS -->
        
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>/bootstrap5/css/bootstrap.min.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>/css/Principal/estilologin.css">
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>/bootstrap5/css/app.min.css">
        <link rel="shortcut icon" href="<?php echo base_url() ?>/img/logo.png"> 
        <script src="<?php echo base_url(); ?>/js/moments.js"></script>
        <script src="https://kit.fontawesome.com/88e2f49abe.js" crossorigin="anonymous"></script>
        <title>Ingreso al Sistema</title>
    </head>
    <body>
    
    <div class="loader"></div>
    <div id="app">
        <section class="section">
        <div class="container mt-5">
        <br>
        
        <div class="text-center">
            <img src="<?php echo base_url(); ?>/img/logosipa.PNG" alt="Parque Automotor" > 
        </div>
        <br><br><br>
        
        <!-- Login-->
        <div class="row">
            <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
                <div class="cards card-primary">
                <div class="card card-header">
                    <h5>BIENVENIDOS</h5>
                </div>
                <div class="card-body">
                
                    <form  class="needs-validation" id="form_iniciosesion" method="POST" action="#" novalidate="">
                    
                        <div class="form-group">
                            <label for="exampleInputcedula">Cedula :</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="logincedula" placeholder="Ingrese su cedula" aria-label="Ingrese su cedula" aria-describedby="addon_user" required>
                                <div class="input-group-append">
                                    <button type="reset" class=" botones" id="addon_user"><i class="fas fa-user-circle"></i></button>
                                </div>
                                <div class="invalid-feedback">
                                    Ingresa tu Cedula
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="exampleInputPassword1">Contraseña : </label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="loginpassword" placeholder="Ingrese su contraseña" aria-label="Ingrese su contraseña" aria-describedby="loginpassword" autocomplete="off" required>
                                <div class="input-group-append">
                                <button class=" botones" id="addon_password" onclick="mostrarContrasena()" title="Mostrar u Ocultar Contraseña"><i class="fas fa-eye"></i></button>
                                </div>
                                <div class="invalid-feedback">
                                    Ingresa tu Contraseña
                                </div>
                            </div>
                        </div> 
                        
                        <center id="mensaje"> 
                        <!-- Insertamos el mensaje por ajax -->    
                        </center>
                        
                        <div class="form-group">
                            <button type="submit" id="iniciar" class="boton">
                                INGRESAR
                            </button>
                        </div>	
                    </form>
                </div>
                </div>
                
            </div>
            </div>
        </div>
        </section>
    </div>
        <!-- Option 1: Bootstrap Bundle with Popper -->
        <script src="<?php echo base_url(); ?>/bootstrap5/js/bootstrap.bundle.min.js"></script>
        <!-- Bootstrap core JavaScript -->
        <script src="<?php echo base_url(); ?>/js/app.min.js"></script>
        <script src="<?php echo base_url(); ?>/js/scripts.js"></script>
        
        <!-- ajax -->
        <script>
            function mostrarContrasena(){
                var tipo = document.getElementById("loginpassword");
                if(tipo.type == "password"){
                    tipo.type = "text";
                }else{
                    tipo.type = "password";
                }
            }
            $("#form_iniciosesion").submit(function(event) {
                event.preventDefault()

                cedulalogin = $("#logincedula").val()
                passwordlogin= $("#loginpassword").val()

                if (cedulalogin!="" && passwordlogin!="") {
                $.ajax({
                    url: "<?php echo base_url('index.php/Login/Ingreso')?>",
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
                            texto_html += datos['datos']['nombres'] +' ' +datos['datos']['apellidos'];
                            texto_html += "</div>";
                            $("#mensaje").append(texto_html);
                            setTimeout(function(){ window.location = "<?php echo base_url() ?>/index.php/InicioAdmin";},3000);
                            }else if(((datos['datos']['tipo']=="AT1")||(datos['datos']['tipo']=="AT2")||(datos['datos']['tipo']=="Turnero"))&(datos['datos']['estado']=="Activo"))
                            {
                                texto_html = "<div class='alert alert-success' >";
                                texto_html += " Bienvenid@ ";
                                texto_html += " <br> ";
                                texto_html += datos['datos']['nombres'] +' ' +datos['datos']['apellidos'];
                                texto_html += "</div>";
                                $("#mensaje").append(texto_html);
                                setTimeout(function(){ window.location = "<?php echo base_url() ?>/index.php/Rturnero";},3000);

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
                    console.log("Error en login:", datos);
                })
                .always(function() {
                    console.log("complete");
                });

                }
            });
        </script>
    </body>
</html>