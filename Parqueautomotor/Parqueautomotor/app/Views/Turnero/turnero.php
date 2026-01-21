<!DOCTYPE html>
<html>
<head>
	<title></title>
	<!--Borramos el Cache del navegador-->
	<meta http-equiv='cache-control' content='no-cache'>
  <meta http-equiv='expires' content='0'>
  <meta http-equiv='pragma' content='no-cache'>

  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.23/css/jquery.dataTables.min.css"/>
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css"/>
</head>
<body>
    <div class="main-content">
        <section class="section"> 
         <!-- Contenido Principal -->
          <div class="section-body ">

            
         <!-- Titulo Pagina -->
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0"><i class="fa fa-user-circle-o  icono_menu"></i><a> PANEL PRINCIPAL</a></h4>
            </li>
          </ul>
          <!-- Fin Titulo Pagina -->
              <div class="section-body ">
                <div class="row mt-sm-4">
            
                  <div class="col-12 col-md-12 col-lg-12">
                    <div class="card card-primary bordes_rojos">
                      <div class="padding-20">
                      
                      <div class="tab-content tab-bordered" id="myTab3Content">
                          <div class="tab-pane fade show active bordes_naranjas" id="about" role="tabpanel" aria-labelledby="home-tab2">
                          
                            <div class="row ">
                              <div class="col-xl-6 col-lg-6">
                                  
                                <div class="card l-bg-cherry">
                                  <div class="card-statistic-3 p-2">
                                    <div class="card-icon card-icon-large"><i class="fas fa-users"></i></div>
                                    <div class="mb-4">
                                      <center>
                                        <h1 class="card-title mb-0">Turno</h1>
                                        <br>
                                        <form class="" id="SiguienteTurno">
                                            <input type="hidden" class="form-control" id="usuario" value="<?php echo session('nombres'). " " .session('apellidos') ; ?>">
                                            <button type="submit" class="btn botones_naranjas"><h5 class="card-title mb-0">Siguiente Turno</h5></button>
                                            
                                        </form>
                                        <br>
                                      </center> 
                                    </div>
                                  </div>
                                </div>

                              </div>

                              <div class="col-xl-6 col-lg-6">
                                <div class="card l-bg-blue-dark">
                                  <div class="card-statistic-3 p-2">
                                    <div class="card-icon card-icon-large"><i class="fas fa-users"></i></div>
                                    <div class="mb-4">
                                      <center>
                                        <h1 class="card-title mb-0">Estado del Punto</h1>
                                        <br>
                                        <form>
                                            <button type="button" id="disponible" class="btn botones_naranjas" onclick="rdisponible()"><h5 class="card-title mb-0">Disponible</h5></button>
                                            <button type="button" id="nodisponible" class="btn btn-secondary" onclick="rnodisponible()"><h5 class="card-title mb-0">No Disponible</h5></button>
                                            
                                        </form>
                                        <br>
                                      </center>
                                    </div>
                                  </div>
                                </div>
                              </div>  
                            </div>
                     
                            <div class="row mt-sm-4">
                    	        <div class="col-12 col-md-12 col-lg-12">
                        	      <div class="card card-primary bordes_rojos">
								        <!--/////////////////////////////// TABLA CONDUCTORES ///////////////////////////////////////////////-->
                            		        <div class="padding-20">
                                                <br>
									                <div class="tab-pane fade show active bordes_rojos" id="about" role="tabpanel" aria-labelledby="home-tab2">
										                <div class="col-md-12 " id="contenedor_tabla">
											                <div class="card">
												                <div class="card-body">
													                <div class="table-responsive">
														                <table class="table table-striped" id="tbl-student">
                                                                            <thead>
                                                                                <tr>
                                                                                <th scope="col"><center>Registro No.</center></th>
                                                                                <th scope="col"><center>Turno</center></th>
                                                                                <th scope="col"><center>Caja</center></th>
                                                                                <th scope="col"><center>fecha</center></th>
                                                                                </tr>
                                                                            </thead>
												                            <tbody> 
                                                                                <?php
                                                                                if(count($turneros) > 0)
                                                                                {
                                                                                    $count = 1;
                                                                                    foreach($turneros as $turnero)
                                                                                    {
                                                                                ?>
                                                                                    <tr>
                                                                                    <td><center><?= $count++ ?></center></td>
                                                                                    <td><center><?= $turnero['turno'] ?></center></td>
                                                                                    <td><center><strong><?= $turnero['caja'] ?></strong></center></td>
                                                                                    <td><center><?= $turnero['fecha'] ?></center></td>
                                                                                    </tr>
                                                                                <?php
                                                                                    }
                                                                                }
                                                                                ?>
															                </tbody>
														                </table>
													                </div>
												                </div>
											                </div>
										                </div>
									                </div>
								                </div>
								            <!--///////////////////////////////// FIN TABLA CONDUCTORES /////////////////////////////////-->
							            </div>
              			          </div>
            		            </div>
                            </div> 
                        </div>
                         
                      </div>
                    </div>
                  </div>

                </div>
              </div>
          </div>   
        </section>
      </div>

        <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
        
      <footer class="main-footer">
        <div class="footer-left">
          Copyright &copy; 2020 <div class="bullet"></div> Diseñado por: <a href="#" class="icono_menu">Jonnatan Franco B.</a>
        </div>
        <div class="footer-right">
        </div>
      </footer>
 
      <script >
            $(function()
            {
                $("#tbl-student").DataTable({
                    //Cambiamos el Idioma del Data Table
                    language: 
                    {
                        "decimal":        "",
                        "emptyTable":     "No hay datos",
                        "info":           "Mostrando _START_ a _END_ de _TOTAL_ registros",
                        "infoEmpty":      "Mostrando 0 a 0 de 0 registros",
                        "infoFiltered":   "(Filtro de _MAX_ total registros)",
                        "infoPostFix":    "",
                        "thousands":      ",",
                        "lengthMenu":     "Mostrar _MENU_ registros",
                        "loadingRecords": "Cargando...",
                        "processing":     "Procesando...",
                        "search":         "Buscar:",
                        "zeroRecords":    "No se encontraron coincidencias",
                        "paginate": 
                        {
                            "first":      "Primero",
                            "last":       "Ultimo",
                            "next":       "Próximo",
                            "previous":   "Anterior"
                        },
                        "aria": 
                        {
                            "sortAscending":  ": Activar orden de columna ascendente",
                            "sortDescending": ": Activar orden de columna desendente"
                        }
                        
                    },
                    dom: 'Bfrtip',
                    buttons: 
                    [{
                    //Botón para Excel
                    extend: 'excel',
                    footer: true,
                    title: 'Listado de Conductores',
                    filename: 'Export_File',
                    //Aquí es donde generas el botón personalizado
                    text: '<button class="btn btn-success">Exportar a Excel <i class="fas fa-file-excel"></i></button>'
                    },]
                });
            })
            //Función que registra en el evento click del boton
				function rdisponible() 
				{
					//Evitamos que la pagina se recarge
                    event.preventDefault()
                    //Guardamos en variables el valor de los campos del formulario
                    usuario =$("#usuario").val();
                    estado = "Disponible";

                    //Creamos un arreglo con los Datos	
					arreglo_datos = [estado, usuario]
					console.log(usuario)

                    //Ejecutamos el metodo ajax
				    $.ajax
                    ({
						//Toda la información la enviamos al controlador que la maneja
						url: "<?php echo base_url('index.php/Rturnero/RegistrarEstado')?>",
						type: 'POST',
						dataType: 'json',
						//Creamos variables y enviamos los datos
						data: {dato1:estado, dato2:usuario},
					})
					//Si se proceso la información
					.done(function(resultado)
					{
						//Mostramos un mensaje en consola
						if (resultado['estado'] == "REGISTRADO") 
						{
                            console.log("success")
                        }
                    })	
				}

                function rnodisponible() 
				{
					//Evitamos que la pagina se recarge
                    event.preventDefault()
                    //Guardamos en variables el valor de los campos del formulario
                    usuario =$("#usuario").val();
                    estado = "No Disponible";

                    //Creamos un arreglo con los Datos	
					arreglo_datos = [estado, usuario]
					console.log(usuario)

                    //Ejecutamos el metodo ajax
				    $.ajax
                    ({
						//Toda la información la enviamos al controlador que la maneja
						url: "<?php echo base_url('index.php/Rturnero/RegistrarEstado')?>",
						type: 'POST',
						dataType: 'json',
						//Creamos variables y enviamos los datos
						data: {dato1:estado, dato2:usuario},
					})
					//Si se proceso la información
					.done(function(resultado)
					{
						//Mostramos un mensaje en consola
						if (resultado['estado'] == "REGISTRADO") 
						{
                            console.log(resultado['estado1'])
                            console.log(resultado['estado2'])
                        }
                    })	
				}
			//Fin Función

        //Función que se Ejecuta cuando la Página Cargue
			$(document).ready(function () 
			{			
				//Función Registrar Turno
					$("#SiguienteTurno").submit(function(event) {
							//Evitamos que la pagina se recarge
							event.preventDefault()
							//Guardamos en variables el valor de los campos del formulario
							turno = "1";
                            usuario =$("#usuario").val();
							
							//Creamos un arreglo con los valores de los campos del formulario	
							arreglo_datos = [turno, usuario]
							
							//Ejecutamos el metodo ajax
							$.ajax({
								//Toda la información la enviamos al controlador que la maneja
								url: "<?php echo base_url('index.php/Rturnero/RegistrarTurno')?>",
								type: 'POST',
								dataType: 'json',
								//Creamos variables y enviamos los datos
								data: {dato1:turno, dato2:usuario},
							})
							//Si se proceso la información
							.done(function(resultado)
							{
								//Mostramos un mensaje en consola
								if (resultado['estado'] == "REGISTRADO") 
								{
                                    console.log("success");
                                    console.log(resultado['estado1']);
									//Mostramos un mensaje en consola 
									setTimeout(function(){ window.location = "<?php echo base_url() ?>/index.php/Rturnero";},500);
                                    
									//enviamos un mensaje en pantalla 
									
								}else{
                                    console.log(resultado['estado']);
                                } 
							})	
					});
				//Fin Registrar Turno
			});
		//Fin Función
           
        
        </script>

    </body>
</html>

                 