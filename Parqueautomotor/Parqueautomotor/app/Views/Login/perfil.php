<!DOCTYPE html>
<html>
<head>
	<title></title>
	<!--Borramos el Cache del navegador-->
	<meta http-equiv='cache-control' content='no-cache'>
  <meta http-equiv='expires' content='0'>
  <meta http-equiv='pragma' content='no-cache'>
</head>
<body>
  <div class="main-content">
    <section class="section"> 

      <!-- Contenido Principal -->
      <div class="section-body ">
        <!-- Titulo Pagina -->
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">
                <i class="fa fa-user-circle-o  icono_menu"></i><a> EDITAR PERFIL </a>
              </h4>
            </li>
          </ul>
          <!-- Fin Titulo Pagina -->

          <div class="section-body ">
            <div class="row mt-sm-4">
              <div class="col-12 col-md-12 col-lg-4">
                <div class="card card-primary bordes_rojos">
                  <div class="card-body">
                    <center>
                      <div class="author-box-center">
                        <div id="imagePreview" class="img_perfil2 user-img-radious-style">
                        </div>
                        <div class="clearfix">
                        </div>
                        <div class="author-box-name">
                          <a href="#"></a>
                        </div>
                        <div class="author-box-job">
                          
                        </div>
                        <br>
                        <!------------------------------------------------- Editar Foto de Perfil------------------------------------------------------------>
                        <form id="Editarfotoperfil" action="#" method="post" enctype="multipart/form-data">
                          <span class="btn botones_naranjas btn-file">
                            <i class="fas fa-cloud-upload-alt"></i> Seleccionar Foto <input type="file" name="imagen_perfil" id="imagen_perfil">
                          </span>
                          <br> <br>
                          <center id="mensaje2"> 
                            <!-- Insertamos el mensaje por ajax -->    
                          </center>
                          <input type="submit" class="btn botones_naranjas btn-lg btn-block" name="subir" value="Subir Foto"/>
                        </form>
                        <!------------------------------------------------ Fin Editar Foto de Perfil------------------------------------------------------------>
                      </div>
                    </center>
                  </div>
                  <br><br>
                  <div class="card-body">
                    <center>
                      <div class="author-box-center">
                        <div class="author-box-name">
                          <strong>
                            <?php  echo session('nombres')." ".session('apellidos'); ?>
                          </strong>
                        </div>
                        <div class="author-box-job">
                        <br>
                          <?php  echo "Departamento: "." ".session('departamento'); ?>
                          <br>
                          <?php  echo "Cargo: "." ".session('cargo'); ?>
                          <br>
                          <?php  echo "Correo Empresarial: "." ".session('email'); ?>
                        </div>
                        <br>
                      </div>
                    </center>
                  </div>

                </div>  
              </div>

              
                
                
              <div class="col-12 col-md-12 col-lg-8">
                <div class="card card-primary bordes_rojos">
                  <div class="padding-20">
                    <a href="<?php echo base_url('Manuales/editar perfil.pdf') ?>" target="_blank"><i class="fas fa-question-circle fa-3x icono_menu icono_ayuda"></i></a>
                    <ul class="nav nav-tabs" id="myTab2" role="tablist">
                      <li class="nav-item">
                        <a class="nav-link active" id="home-tab2" data-toggle="tab" href="#about" role="tab" aria-selected="true">Modificar Perfil</a>
                      </li>
                    </ul>

                    <div class="tab-content tab-bordered" id="myTab3Content">

                      <div class="tab-pane fade show active " id="about" role="tabpanel" aria-labelledby="home-tab2">
                        <form method="POST" action="#" id="formactualizar" class="needs-validation" novalidate="">
                                
                          <div class="card-body">

                            <input id="idusuario" type="hidden" class="form-control bordes_naranjas"   tabindex="1"  value="<?php  echo $session['id_usuario']; ?>" >  
                            <div class="row">
                              <div class="form-group col-md-6 col-12">
                                <label for="editarnombre">Nombres</label>
                                <input id="editarnombres" type="text" class="form-control bordes_naranjas"  name="editarnombres" tabindex="1"  required autofocus>
                                <div class="invalid-feedback">
                                  Ingresa un Nombre
                                </div>
                              </div>
                              <div class="form-group col-md-6 col-12">
                                <label for="editarapellido">Apellido</label>
                                <input id="editarapellidos" type="text" class="form-control bordes_naranjas" name="editarapellidos" tabindex="1" required autofocus>
                                <div class="invalid-feedback">
                                  Ingresa un Apellidos
                                </div>
                              </div>
                            </div>

                            <div class="row">
                              <div class="form-group col-md-6 col-12">
                                <label for="editarcedula">Cedula</label>
                                <input id="editarcedula" type="number" class="form-control bordes_naranjas" name="editarcedula" tabindex="1" required autofocus>
                                <div class="invalid-feedback">
                                  Ingresa una Cedula
                                </div>
                              </div>
                              <div class="form-group col-md-6 col-12">
                                <label for="editarcelular">Telefonos</label>
                                <input id="editartelefonos" type="text" class="form-control bordes_naranjas" name="editartelefonos" tabindex="1"  required autofocus>
                                <div class="invalid-feedback">
                                  Ingresa un Telefono
                                </div>
                              </div>
                            </div>
                                    
                          </div>
                                
                          <div class="form-group">
                            <center>
                              <button type="submit" class="btn botones_naranjas " tabindex="4" name="actualizar" id="actualizar">
                                ACTUALIZAR PERFIL
                              </button>
                              <button id="habilitar_edicion" type="button" class=" btn botones_naranjas">
                                CAMBIAR CONTRASEÑA
                              </button>
                            </center>
                            <br>

                            <div class="row">
                              <div class="form-group col-md-6 col-12">
                                <label for="editarp1" id="editarp0">Contraseña Actual</label>
                                <input id="editarp1" type="text" class="form-control bordes_naranjas" name="editarp1" tabindex="1" autofocus>
                                <div class="invalid-feedback">
                                  Ingresa la Contraseña Actual
                                </div>

                                <div id="mensaje"> 
                                  <!-- Insertamos el mensaje por ajax -->    
                                </div>
                                <input id="editarp2" type="hidden" class="form-control bordes_naranjas" name="editarp2" tabindex="1" autofocus>
                              </div>
                              <div class="form-group col-md-6 col-12">
                                <label for="editardireccion" id="editarpassword1">Nueva Contraseña</label>
                                  <input id="editarpassword" type="text" class="form-control bordes_naranjas" name="editarpassword" tabindex="1" autofocus>
                                  <div class="invalid-feedback">
                                    Ingresa la Nueva Contraseña
                                  </div>
                                  <div id="mensaje3"> 
                                  <!-- Insertamos el mensaje por ajax -->    
                                  </div>
                                </div>
                              </div> 
                            </div>	

                            <div class="form-group">
                              <center>
                                <button type="submit" class="btn botones_naranjas " tabindex="4" name="actualizar" id="actualizarcontraseña">
                                  ACTUALIZAR CONTRASEÑA
                                </button>
                              </center>
                            <br>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </section>
      </div>
        
      <footer class="main-footer">
        <div class="footer-left">
          Copyright &copy; 2020 <div class="bullet"></div> Diseñado por: <a href="#" class="icono_menu">Jonnatan Franco B.</a>
        </div>
        <div class="footer-right">
        </div>
      </footer>
      <script >
        $(document).ready(function () {
          verDetalles();
          //---------------Datos del Usuario Ver Detalles-----------------------
          function verDetalles()
          { 
            //obtenermos los valores del formulario
            editarid = $("#idusuario").val();
            $("#editarp0").hide();
            $("#editarp1").hide();
            $("#editarpassword1").hide();
            $("#editarpassword").hide();
            $("#actualizarcontraseña").hide();
            //enviamos los datos por el metodo ajax
              $.ajax({
                //url donde vamos a procesar la información
                url: '<?php echo base_url("index.php/Perfil/ConsultarUsu")?>',
                type: 'POST',
                dataType: 'json',
                data: {dato1:editarid},
              })
              .done(function(data) {
              if (data['estado']=="OK##RESULTADO##")
              {
                $("#editarnombres").val(data['resultado']['nombres'])
                $("#editarapellidos").val(data['resultado']['apellidos'])
                $("#editarcedula").val(data['resultado']['cedula'])
                $("#editartelefonos").val(data['resultado']['telefonos'])
                $("#editarp2").val(data['resultado']['password'])
              }
            })
            .fail(function(data) {
              console.log(data);
            })
            .always(function() {
              console.log("complete");
            });
          }
          //---------------Fin Datos del Usuario Ver Detalles-----------------------
          //---------------Boton Habilitar Edicion---------------------------------
          $("#habilitar_edicion").click(function(event) 
          {
            $("#editarp0").show();
            $("#editarp1").show();
            $("#editarpassword1").show();
            $("#editarpassword").show();
            $("#actualizar").hide();
            $("#actualizarcontraseña").show();
            $("#editarnombres").prop("disabled", true);
            $("#editarapellidos").prop("disabled", true);
            $("#editarcedula").prop("disabled", true);
            $("#editartelefonos").prop("disabled", true);	
          });
          //---------------Fin Boton Habilitar Edicion----------------------------
          //------------------Editar Información Usuario----------------------------
          $("#actualizar").click(function(event) 
          {
            //evitamos que la página se recargue
            event.preventDefault();
            //obtenermos los valores del formulario
            editarid = $("#idusuario").val();
            editarnombres= $("#editarnombres").val()
            editarapellidos= $("#editarapellidos").val()
            editarcedula = $("#editarcedula").val()
            editartelefono= $("#editartelefonos").val()
            //enviamos los datos por el metodo ajax
            $.ajax({
              //url donde vamos a procesar la información
              url: '<?php echo base_url("index.php/Perfil/ActualizarDatos")?>',
              type: 'POST',
              dataType: 'json',
              data: {dato1:editarid, dato2:editarnombres, dato3:editarapellidos, dato4:editarcedula, dato5:editartelefono },
            })
            .done(function(respuesta) {
              console.log("success");
              if (respuesta['status'] == "OK##UPDATE") {
                //Enviamos un mensaje al usuario
                Swal.fire({
                icon: 'success',
                title: 'Exito!',
                text: 'Datos Actualizados con Exito!',
                })
                setTimeout(function(){ window.location = "<?php echo base_url('index.php/Perfil') ?>";},1500);
                //recargamos la informacion de la base de datos actualizada
                verDetalles()
              }else{
                //Enviamos un mensaje al usuario
                Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Error al Actualizar el Usuario, Intente de Nuevo !',
                })
              }
            })
            .fail(function(respuesta) {
              console.log(respuesta);
            })
          });
          //------------------Fin Editar Información Usuario----------------------------
          //-----------------------Editar Password Usuario------------------------------
          $("#actualizarcontraseña").click(function(event) 
          {
            //evitamos que la página se recargue
            event.preventDefault();
            //obtenermos los valores del formulario
            editarid = $("#idusuario").val();
            editarp1= $("#editarp1").val()
            editarp2= $("#editarp2").val()
            editarpassword = $("#editarpassword").val()
            if($("#editarp1").val().length == 0)
            {
              //Envio un Mensaje Cuando la caja de texto este vacio.
              texto_html = "<div class='text-danger' >";
              texto_html += "Digite la Contraseña Actual";
              texto_html += "</div>";
              $("#mensaje").append(texto_html);
            }else if($("#editarpassword").val().length == 0)
            {
              //Envio un Mensaje Cuando la caja de texto este vacio.
              texto_html = "<div class='text-danger' >";
              texto_html += "Digite la Nueva Contraseña";
              texto_html += "</div>";
              $("#mensaje3").append(texto_html);
            }else{
              //enviamos los datos por el metodo ajax
              $.ajax({
                //url donde vamos a procesar la información
                url: '<?php echo base_url("index.php/Perfil/ActualizarDatosPassword")?>',
                type: 'POST',
                dataType: 'json',
                data: {dato1:editarid, dato2:editarp1, dato3:editarp2, dato4:editarpassword },
              })
            .done(function(respuesta) 
            {
                console.log("success");
                if (respuesta['status'] == "OK##UPDATE") {
                  //Enviamos un mensaje al usuario
                  Swal.fire({
                  icon: 'success',
                  title: 'Exito!',
                  text: 'Password Actualizado con Exito!',
                  })
                  //recargamos la informacion de la base de datos actualizada
                  verDetalles()
                }else{
                  //Enviamos un mensaje al usuario
                  Swal.fire({
                  icon: 'error',
                  title: 'Error!',
                  text: 'Error el Password Actual Ingresado no Coincide con el del Sistema !',
                  })
                }
              })
              .fail(function(respuesta) {
                console.log(respuesta);
              })
            }
          });
          //------------------Fin Editar Password Usuario----------------------------
          
          //Previsulizar la Imagen de Perfil
          function filePreview(input){
            if (input.files && input.files[0])
            {
              var reader = new FileReader();

              reader.onload = function(e){
                $('#imagePreview').html("<img class='img_perfil2 user-img-radious-style' src='"+e.target.result+"'>");
              }
              reader.readAsDataURL(input.files[0]);
            }
          }
          $('#imagen_perfil').change(function(){
            filePreview(this);
          });
          //FIN Previsulizar la Imagen de Perfil

          //----------------------------------Subir Foto perfil----------------------------------------
          //LLamo a todo el formulario de editar foto perfil.
          $("#Editarfotoperfil").submit(function(event)
          {
            //Prevengo que se Cargue la Pagina.
            event.preventDefault();
            //Guardo todos los Datos del Formulario.
            datos_formulario= new FormData( $("#Editarfotoperfil")[0]);
            //Creo la Extructura ajax para el Envio y Recibo de Información.
            $.ajax({
              //Envio los datos al Controlador.
              url: '<?php echo base_url('index.php/Perfil/SubirFotoPerfil'); ?>',
              //Tipo de envio de Información.
              type: 'POST',
              dataType: 'json',
              //Envio de la información.
              data: datos_formulario,
              //Documentación Necesaria para Guardar Archivos.
              processData: false,  // tell jQuery not to process the data.
              contentType: false 
            })
            .done(function(resultado)
            {
              //Envio un Mensaje Cuando la foto este actualizada.
              texto_html = "<div class='alert alert-success' >";
              texto_html += " Foto Actualizada";
              texto_html += "</div>";
              $("#mensaje2").append(texto_html);
              //Recargo la Página en un Tiempo.
              //setTimeout(function(){ window.location = "<?php echo base_url('index.php/Perfil') ?>";},2000); 
            })
            .fail(function(resultado)
            {
              //Envio un Mensaje Cuando la Extención sea Diferente de jpg/png.
              texto_html = "<div class='alert alert-danger' >";
              texto_html += " ¡ERROR! Ingrese una Extención Válida jpg/png";
              texto_html += "</div>";
              $("#mensaje2").append(texto_html);
              //Recargo la Página en un Tiempo.
              //setTimeout(function(){ window.location = "<?php echo base_url('index.php/Perfil') ?>";},2000);
              console.log(resultado)
            });
          });    
          //---------------------------------- Fin Subir Foto Perfil----------------------------------------

        });
        	//------------------------Fin Script -------------------------------------------
		</script>

</body>
</html>


