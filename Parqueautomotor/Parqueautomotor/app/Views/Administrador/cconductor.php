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
					<ul class="breadcrumb breadcrumb-style ">
						<li class="breadcrumb-item">
							<h4 class="page-title m-b-0"><a>ASIGNAR CONDUCTORES A LOS VEHÍCULOS</a></a></h4>
						</li>
					</ul>
					<div class="section-body ">
						
						<div class="row mt-sm-4">
							<div class="col-12 col-md-12 col-lg-12">
								<div class="card card-primary bordes_rojos">
									<div class="padding-20">
										<!--/////////////////////////////// Tabla Combustible ///////////////////////////////////////////////-->	
											<a href="<?php echo base_url('Manuales/Asignar conductores.pdf') ?>" target="_blank"><i class="fas fa-question-circle fa-3x icono_menu icono_ayuda"></i></a>
									
											<div class="form-row abs-center">
												<div class="ml-5">
													<form class="form-row abs-center" action="#" method="POST" id="buscarplaca">
														<div class="form-group col-md-0">
															<input class="form-control bordes_nar
															anjas" type="search" placeholder="Buscar Placa" aria-label="Search" id="input_buscador">
														</div>
													</form>
												</div>
												<!--<div class="ml-5">
													<div class="form-group col-md-0">
														<div class="modal-footer">
															<button type="button" class="btn botones_naranjas" data-bs-toggle="modal" data-bs-target="#registrocombustible" id="confirmar" data-bs-whatever="@mdo" onclick="listar()">
																<i class="fas fa-cloud-upload-alt"></i>
																Registrar Combustible al Sistema
															</button>
															
														</div>
													</div>
												</div>-->
												<!-- Validamos los permisos para acceder a esta opción -->
											</div>
											<div class="alert alert-danger" role="alert" id="alerta1">
												NO SE ENCONTRO LA PLACA
											</div>
											<div class="tab-pane fade show active bordes_rojos" id="about" role="tabpanel" aria-labelledby="home-tab2">
												<div class="col-md-12 " id="contenedor_tabla">
													<div class="card">
														<div class="card-header">
															<h4><strong>Estado de Conductores Asignados</strong></h4>
														</div>
														<div class="card-body">
															<div class="table-responsive">
																<table class="table table-striped" id="#tbl-student">
																	<thead>
																		<tr>
																			<th scope="col"><center>Registro.</center></th>
																			<th scope="col"><center>Placa</center></th>
																			<th scope="col"><center>Clase</center></th>
																			<th scope="col"><center>Conductor</center></th>
																			<th scope="col"><center>Fecha de Asignación</center></th>
																			<th scope="col"><center>Asignar un Nuevo Conductor</center></th>
																		</tr>
																	</thead>
																	<tbody id="tablacombustible">
																	</tbody>
																</table>
															</div>
															<!-- Paginador -->
																<div class="ml-3">
																	<ul class="pagination justify-content-center paginador" ></ul>
																</div>
															<!-- Fin Paginador -->
														</div>
													</div>
												</div>
											</div>
										<!--/////////////////////////////// Fin Tabla Combustible ///////////////////////////////////////////////-->					
									</div>
								</div>		
							</div>
						</div>
					</div>
          		<!-- Fin Contenido Principal --> 
        	</section>
      	</div>
		<footer class="main-footer">
			<div class="footer-left">
				Copyright &copy; 2020 <div class="bullet"></div> Diseñado por  <a href="#" class="icono_menu">JONNATAN FRANCO B.</a>
			</div>
			<div class="footer-right">
			</div>
		</footer>

		<!-- Modal Detalles de la Asignación del Vehiculo-->	
			<div class="modal fade" id="modal_detalles_combustible" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
				<div class="modal-dialog modal-xl">
					<div class="modal-content ">
						<div class="modal-header">
							<h5 class="modal-title" id="staticBackdropLabel_editar"><strong>ASIGNAR UN CONDUCTOR A UN VEHÍCULO</strong></h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="cerrar">
							<span aria-hidden="true">&times;</span>
							</button>
						</div>
						
						<div class="modal-body">
							<div id="documento">
								<form class="" method="POST" action="#" id="form_editar_datos">
									
									<input type="hidden" class="form-control" id="id" disabled >
									<hr>
									
									<div class="row  ">
										<div class="form-group mx-auto col-md-6" >
											<label for="registroplacaconductores">Placa</label>
											<input type="text" class="form-control" id="registroplacaconductores" disabled > 	
										</div>
										<div class="form-group mx-auto col-md-6">
											<label for="registroconductorvehiculo">Seleccione el Conductor</label>
											<div id="registroconductorvehiculo"></div>
										</div>
									</div>

									<hr>
									
									<div class="modal-footer">
									<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
									<button type="submit" class="btn botones_naranjas">Asignar Conductor</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
        <!-- Fin Modal Detalles Combustible -->


        <script >

			//Función que Lista la placa en el evento click de registrar modal
				function listar() 
				{
					//Guardamos en variables el valor de las cajas de texto.
					Listarplaca();
				}
			//Fin Función

			//Función que se Ejecuta cuando la Página Cargue
				$(document).ready(function () 
				{
					
					//Metodos que se Ejecutan segun se Cargue la Vista

						//Ejecuta la Función Listarcombustible y las carga en la Página
						Listarvehiculos(1);
						
						// eventos 
							//Evento que esconde el Mensaje de Alerta
							$("#alerta1").hide();
							//Evento de envio de Información
							$("#buscarplaca").submit(function(event)
							{
								//Evita Volver a Cargar la Página
								event.preventDefault();
								//Ejecuta la Función Buscador
								Buscador();
							});
							//Evento Cuando el Cursor este en el Input
							$("#input_buscador").keyup(function(event) 
							{
								//Evita Volver a Cargar la Página
								event.preventDefault();
								//Ejecuta la Función Buscador
								Buscador();
							});
							//Evento Cuando el Cursor Cambie a otro Input
							$("#input_buscador").keydown(function(event) {
								//Evento que esconde el Mensaje de Alerta
								$("#alerta1").hide()
							});
						//Fin eventos

					//Fin Metodos

					// Función Asignar Conductor
						$("#form_editar_datos").submit(function(event) 
						{
							//Prevengo que se Cargue la Pagina.
							event.preventDefault();
							//Guardo todos los Datos del Formulario.
							datos_formulario= new FormData( $("#form_editar_datos")[0]);
							//Guardo en variables la informacion que viene del formulario.
							id=($("#id")).val();
							registroplacaconductores=($("#registroplacaconductores")).val();
							registroconductor=($("#registroconductor")).val();
							//Agregamos la variable al FormData para enviarla por php
							datos_formulario.append('id',id);
							datos_formulario.append('registroplacaconductores',registroplacaconductores);
							datos_formulario.append('registroconductor',registroconductor);

							//Creo la Extructura ajax para el Envio y Recibo de Información.
							$.ajax
							({
								//Envio los datos al Controlador.
								url: '<?php echo base_url('index.php/Cconductor/AsignarConductor'); ?>',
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
								console.log(resultado['estado'])
									console.log(resultado['estado2'])
									console.log(resultado['estado3'])
									console.log(resultado['estado4'])
								if (resultado['estado'] == "EDITADO") 
								{
									//Limpiamos los campos
									$("#id").val("");
									$("#registroplacaconductores").val("");
									$("#registroconductorvehiculo").html("");
									
									//Envio un Mensaje Cuando la Información este actualizada.
									Swal.fire
									({
										icon: 'success',
										title: 'Exito!',
										text: 'Asignación Realizada con Exito!',
									})
									//Escondemos el modal
									$("#modal_detalles_combustible").modal("hide")
									//Limpiamos la tabla
									$("#tablacombustible").html(" ")
									//recargamos la informacion de la base de datos actualizada
									Listarvehiculos(1) 
								}else{
									({
										icon: 'error',
										title: 'Error!',
										text: 'Error al Actualizar la Información!',
									})
								}
							})
							.fail(function(resultado)
							{
								//Envio un Mensaje Cuando no se Cargue el Manual.
								Swal.fire
								({
									icon: 'error',
										title: 'Error!',
										text: 'Error al Actualizar la Información!',
								})
							});	
						});
					// Fin Función
					
				});
			//Fin Función

			//Funcion que trae Lista de los conductores asignados de la BD y los imprime en la tabla 
				function Listarvehiculos(paginaactual)
				{
					// la pagina actual siempre sera inicializada en 1
					pagina_actual = paginaactual
					$.ajax
					({
						url: "<?php echo base_url('index.php/Cconductor/ListarVehiculos')?>",
						type: 'POST',
						dataType: 'json',
						data: {pagina:pagina_actual},
					})
					.done(function(data) 
					{
						if (data['estado'] == "OK##ENCONTRADOS")
						{
							$("#tablacombustible").html("");
							texto = "";
							for (var i = 0; i < data['resultado'].length; i++)
							{
								texto += '<tr>'
								texto += '<td>'
								texto += data['resultado'][i]['id']
								texto += '</b>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['placa']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['clase']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['idconductor']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['fcreacion']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto +=  '<center>'
								<?php
									if( (session('tipo')=="Administrador") || (session('tipo')=="Administrador") || (session('permisos')=="editarconductor"))
									{
								?>
										texto +=  '<button  class="btn2 botones_naranjas" title="Modificar" data-bs-toggle="modal" data-bs-target="#modal_detalles_combustible" id="confirmar" data-bs-whatever="@mdo" onclick="verDetalles(this)  ">'
										texto +=  '<i class="fas fa-edit"></i>'
										texto +=  '</button>'
								<?php
									}
								?>
								texto +=   '</center>'
								texto +=   '</td>'	
							}
							$("#tablacombustible").append(texto)
							//imprime el paginador que viene del controlador
							$(".paginador").html(data['paginador'])
						}
					})
					.fail(function(data) 
					{
					})
					.always(function()
					{
					});		
				} 	
			//Fin Función

			// Funcion que Consulta una Placa y la Lista en la Tabla
				function Buscador() 
				{
					buscador = $("#input_buscador").val();
					if (buscador!="")
					{
						$.ajax
						({
							url: '<?php echo base_url('index.php/Cconductor/ConsultarBuscador')?>',
							type: 'POST',
							dataType: 'json',
							data: {buscar:buscador},
						})
						.done(function(datos) 
						{
							if (datos['estado'] == "##OK##ENCONTRADO") 
							{
								$("#tablacombustible").html("");
								texto = "";
								for (var i = 0; i < datos['resultado'].length; i++)
							{
								texto += '<tr>'
								texto += '<td>'
								texto += datos['resultado'][i]['id']
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['placa']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['clase']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['idconductor']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['fcreacion']+'</center>'
								texto += '</td>'
								texto += '<td>'

								texto +=   '<center>'
								<?php
									if( (session('tipo')=="Administrador") || (session('tipo')=="Administrador") || (session('permisos')=="editarconductor"))
									{
								?>
										texto +=  '<button  class="btn2 botones_naranjas" title="Modificar" data-bs-toggle="modal" data-bs-target="#modal_detalles_combustible" id="confirmar" data-bs-whatever="@mdo" onclick="verDetalles(this)  ">'
										texto +=  '<i class="fas fa-edit"></i>'
										texto +=  '</button>'
								<?php
									}
								?>
								texto +=   '</center>'
								texto +=   '</td>'	
							}
								$("#tablacombustible").append(texto)
								
							}
							else
							{
								Listarvehiculos(1)
								$("#alerta1").fadeIn();
							}
						})
						.fail(function(datos)
						{
							console.log("Error");
						})
						.always(function()
						{
							console.log("complete");
						});
					}
					else
					{
						Listarvehiculos(1)
					}
				}
			// Fin Función Consultar

			// Ver Detalles de la Placa del Vehiculo 
				function verDetalles(elemento)
				{
					//Guadamos el valor de la primera columna de la tabla vertical y horizontal seleccionada.
					documento_detalle = $(elemento).parents("tr").children().eq(0).html()
					//Enviamos los datos por ajax
					$.ajax
					({
						url: "<?php echo base_url('index.php/Cconductor/VerConductor')?>",
						type: 'POST',
						dataType: 'json',
						data: {documento_detalles:documento_detalle},
					})
					.done(function(data) {
						if (data['estado']=="OK##RESULTADO##")
						{	
							//Imprimimos en una ventana nueva los archivos seleccionados
							$("#id").val(data['resultado']['id'])
							$("#registroplacaconductores").val(data['resultado']['placa'])
							//limpiamos lo que exista en el id registro conductores
							$("#registroconductorvehiculo").html("");
							texto = '<select  id="registroconductor" class="form-control bordes_naranjas" required >'
							//en el Select adicionamos la opcion
							texto += '<option value="'+data['resultado']['idconductor']+'"> <strong>'+ data['resultado']['idconductor']+'</strong></option>'
							for (var i = 0; i < data['resultado2'].length; i++)
							{
								texto += '<option value="'+data['resultado2'][i]['nombres']+ ' '+data['resultado2'][i]['apellidos']+'">'+data['resultado2'][i]['nombres']+ ' '+data['resultado2'][i]['apellidos']+'</option>'
							}
							texto += '</select>'

							$("#registroconductorvehiculo").append(texto)
						}else{
							if (data['estado']=="Error"){
								console.log("Error");
								console.log(data['resultado2']);
								console.log(data['resultado']);
							}
						}
					})
					.fail(function(data)
					{
						console.log("Error");
						
					})
					.always(function()
					{
						console.log("complete");
					});
				}
			// Fin Ver Detalles

        </script>
		