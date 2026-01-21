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
                        <h4 class="page-title m-b-0"><a>REGISTRO DE CONDUCTORES</a></a></h4>
                    </li>
                </ul>
                <div class="section-body ">
					
                	<div class="row mt-sm-4">
                    	<div class="col-12 col-md-12 col-lg-12">
                        	<div class="card card-primary bordes_rojos">
								<!--/////////////////////////////// TABLA CONDUCTORES ///////////////////////////////////////////////-->
                            		<div class="padding-20">	
										<a href="<?php echo base_url('Manuales/editar conductores.pdf') ?>" target="_blank"><i class="fas fa-question-circle fa-3x icono_menu icono_ayuda"></i></a>
										<div class="form-row abs-center">
											<div class="ml-5">
												<form class="form-row abs-center" action="#" method="POST" id="buscarcedula">
													<div class="form-group col-md-0">
														<input class="form-control bordes_nar
														anjas" type="search" placeholder="Buscar Cedula" aria-label="Search" id="input_buscador">
													</div>
												</form>
											</div>
											<div class="ml-5">
												<div class="form-group col-md-0">
													<div class="modal-footer">
														<button type="button" class="btn botones_naranjas" data-bs-toggle="modal" data-bs-target="#registroconductores" id="confirmar" data-bs-whatever="@mdo">
															<i class="fas fa-cloud-upload-alt"></i>
															Registrar Conductores al Sistema
														</button>
														
													</div>
												</div>
											</div>
											<!-- Validamos los permisos para acceder a esta opción -->
										</div>

										<div class="alert alert-danger" role="alert" id="alerta1">
											NO SE ENCONTRO EL CONDUCTOR
										</div>

										<div class="tab-pane fade show active bordes_rojos" id="about" role="tabpanel" aria-labelledby="home-tab2">
											<div class="col-md-12 " id="contenedor_tabla">
												<div class="card">
													<div class="card-header">
														<h4><strong>Estado de Conductores</strong></h4>
													</div>
													<div class="card-body">
														<div class="table-responsive">
															<table class="table table-striped" id="#tbl-student">
																<tr>
																<thead>
																	<th scope="col"><center>No.</center></th>
																		<th scope="col"><center>Cedula</center></th>
																		<th scope="col"><center>Nombres</center></th>
																		<th scope="col"><center>Apellidos</center></th>
																		<th scope="col"><center>Telefonos</center></th>
																		<th scope="col"><center>Expedición Licencia</center></th>
																		<th scope="col"><center>Vence Licencia</center></th>
																		<th scope="col"><center>estado</center></th>
																		<th scope="col"><center>Ver Detalles</center></th>
																	</tr>
																</thead>
																<tbody id="tablaconductores">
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

									</div>
								<!--///////////////////////////////// FIN TABLA CONDUCTOES /////////////////////////////////-->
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

		<!-- Modal Registrar Conductores -->
			<div class="modal fade" id="registroconductores" aria-labelledby="exampleModalLabel" aria-hidden="true">
				<div class="modal-dialog modal-lg">
					<div class="modal-content ">
						<div class="modal-header">
							<h5 class="modal-title" id="staticBackdropLabel"><strong>REGISTRAR CONDUCTORES AL SISTEMA</strong></h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<form id="registrarconductor" action="#" method="post" enctype="multipart/form-data">
								<div class="row">
									<div class="form-group mx-auto col-md-5 ">
										<label for="modelo">Seleccione La Licencia (png):</label>
										<input type="file" name="seleccionardocumento" id="seleccionardocumento" required>
									</div>
									<div class="form-group mx-auto col-md-5">
									<label for="doc">Seleccione La Cedula del Trabajador (PNG):</label>
											<input type="file" name="seleccionardocumento1" id="seleccionardocumento1" required>
										<!--<div class="author-box-center">
											<div id="imagePreview" class="imglicencia user-img-radious-style">
											</div>
											<div class="clearfix">
											</div>
											<div class="author-box-name">
												<a href="#"></a>
											</div>
											<div class="author-box-job">
											</div>-->
										</div>
										
									</div>
								</div>
								<div class="row  ">
										<div class="form-group mx-auto col-md-5">
											<label for="registronombres">Nombres del Conductor</label>
											<input type="text" class="form-control" id="registronombres" required> 
												
										</div>
										<div class="form-group mx-auto col-md-5">
											<label for="registroapellidos">Apellidos del Conductor</label>
											<input type="text" class="form-control" id="registroapellidos"  required> 
										</div>
								</div>
								<div class="row  ">

									<div class="form-group mx-auto col-md-5">
										<label for="registrocedula">Cedula del Conductor</label>
										<input type="number" class="form-control" id="registrocedula" required> 	
									</div>
									<div class="form-group mx-auto col-md-5">
										<label for="registrotelefonos">telefonos del Conductor</label>
										<input type="text" class="form-control" id="registrotelefonos" required> 	
									</div>
										
								</div>
								<div class="row  ">
									
									<div class="form-group mx-auto col-md-5">
										<label for="registrofelicencia">Fecha de Expedición de la Licencia</label>
										<input type="date" class="form-control" id="registrofelicencia" required> 	
									</div>
									<div class="form-group mx-auto col-md-5">
									<label for="registrofvlicencia">Fecha de Vencimiento de la Licencia</label>
										<input type="date" class="form-control" id="registrofvlicencia" required> 	
									</div>
										
								</div>

								<div class="row  ">
									<div class="form-group mx-auto col-md-10">
										<label for="registroestado">Registrar Estado</label>
										<select  id="registroestado" class="form-control bordes_naranjas" required >
											<option value="activo">Activo</option>
											<option value="inactivo">Inactivo</option>
											<option value="vacaciones">vacaciones</option>  
										</select>	
									</div>		
								</div>
								<div class="modal-footer">
									<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
									<button type="submit" class="btn botones_naranjas">Registrar</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		<!-- Fin Modal Registrar Conductores -->

		<!-- Modal Detalles del Documento Manuales -->	
			<div class="modal fade" id="modal_detalles_conductor" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
				<div class="modal-dialog modal-lg">
					<div class="modal-content ">
						<div class="modal-header">
							<h5 class="modal-title" id="staticBackdropLabel_editar"><strong>DETALLES DEL CONDUCTOR A ACTUALIZAR</strong></h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="cerrar">
							<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<div id="documento">
								<form class="" method="POST" action="#" id="form_editar_datos">
								
									<input type="hidden" class="form-control" id="idconductores" disabled>
									<div class="row">
										<div class="form-group mx-auto col-md-5 ">
											<label for="doc">Seleccione La Licencia de Conducción (PNG):</label>
											<input type="file" name="seleccionardocumentos" id="seleccionardocumentos">
										</div>
										<div class="form-group mx-auto col-md-5">
											<label for="doc">Seleccione La Cedula del Trabajador (PNG):</label>
											<input type="file" name="seleccionardocumentos1" id="seleccionardocumentos1">
											<!--<div class="author-box-center">
												<div id="imagePreview2" class="imglicencia user-img-radious-style">
												</div>
												<div class="clearfix">
												</div>
												<div class="author-box-name">
													<a href="#"></a>
												</div>
												<div class="author-box-job">
												</div>
											</div>-->
										</div>
									</div>
									<div class="row  ">
											<div class="form-group mx-auto col-md-5">
											<label for="editarnombres">Actualizar Nombres</label>
											<input type="text" class="form-control" id="editarnombres"> 
													
											</div>
											<div class="form-group mx-auto col-md-5">
												<label for="editarapellidos">Actualizar Apellidos</label>
												<input type="text" class="form-control" id="editarapellidos"> 
											</div>
									</div>

									<div class="row  ">
										<div class="form-group mx-auto col-md-5">
											<label for="editarcedula">Editar Cedula</label>
											<input type="number" class="form-control" id="editarcedula" disabled> 	
										</div>
										<div class="form-group mx-auto col-md-5">
											<label for="editartelefonos">Editar Teléfonos</label>
											<input type="text" class="form-control" id="editartelefonos"> 	
										</div>	
									</div>
									<div class="row  ">
										<div class="form-group mx-auto col-md-5">
											<label for="editarfelicencia">Editar Fecha de Expedicion de la Licencia</label>
											<input type="date" class="form-control" id="editarfelicencia"> 	
										</div>
										<div class="form-group mx-auto col-md-5">
											<label for="editarfvlicencia">Editar Fecha de vencimiento de la Licencia</label>
											<input type="date" class="form-control" id="editarfvlicencia"> 	
										</div>	
									</div>

									<div class="row  ">
										<div class="form-group mx-auto col-md-10">
											<label for="editarestado">Editar Estado</label>
											<select  id="editarestado" class="form-control bordes_naranjas">
												<option value="activo">Activo</option>
												<option value="inactivo">Inactivo</option>
												<option value="vacaciones">vacaciones</option>  
											</select>	
										</div>
											
									</div>

									<div class="modal-footer">
										<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
										<button type="submit" class="btn botones_naranjas">Actualizar</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
        <!-- Fin Modal Detalles del Documento -->

		<script >
			$(document).ready(function () 
			{
				$("#alerta1").hide();
				
				//FUNCIONES QUE SE EJECUTAN SEGUN SE HAYA TERMINADO DE CARGAR LA VISTA
					ConsultarConductores(1);
					// eventos que activan el buscador 
						$("#buscarcedula").submit(function(event) {
							event.preventDefault();
							Buscador();
						});
						$("#input_buscador").keyup(function(event) {
							event.preventDefault();
							Buscador();
						});
						$("#input_buscador").keydown(function(event) {
							$("#alerta1").hide()
						});
					//Fin evento buscador
				// Registrar Conductores
					$("#registrarconductor").submit(function(event)
					{
						//Prevengo que se Cargue la Pagina.
						event.preventDefault();
						//Guardo todos los Datos del Formulario.
						datos_formulario= new FormData( $("#registrarconductor")[0]);
                        //Guardo en variables la informacion que viene del formulario.
						registronombres=($("#registronombres")).val();
						registroapellidos=($("#registroapellidos")).val();
						registrocedula=($("#registrocedula")).val();
						registrotelefonos=($("#registrotelefonos")).val();
						registrofelicencia=($("#registrofelicencia")).val();
						registrofvlicencia=($("#registrofvlicencia")).val();
						registroestado=($("#registroestado")).val();
						//Agregamos la variable al FormData para enviarla por php
						datos_formulario.append('registronombres',registronombres);
						datos_formulario.append('registroapellidos',registroapellidos);
						datos_formulario.append('registrocedula',registrocedula);
						datos_formulario.append('registrotelefonos',registrotelefonos);
						datos_formulario.append('registrofelicencia',registrofelicencia);
						datos_formulario.append('registrofvlicencia',registrofvlicencia);
						datos_formulario.append('registroestado',registroestado);
						//Creo la Extructura ajax para el Envio y Recibo de Información.
						$.ajax({
							//Envio los datos al Controlador.
							url: '<?php echo base_url('index.php/Conductores/Registrarconductor'); ?>',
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
							if(resultado['estado'] == "ENCONTRADO") 
							{	
								console.log(resultado)
								//Envio un Mensaje Cuando no se Cargue el Manual.
								Swal.fire
								({
									icon: 'error',
									title: 'Error!',
									text: 'La Cedula ya se Encuentra Registrada en el Sistema!',
								})

							}else{
								if (resultado['estado'] == "REGISTRADO") 
								{
									//Limpiamos las cajas de texto del modal
									registronombres=($("#registronombres")).val("");
									registroapellidos=($("#registroapellidos")).val("");
									registrocedula=($("#registrocedula")).val("");
									registrotelefonos=($("#registrotelefonos")).val("");
									registrofelicencia=($("#registrofelicencia")).val("");
									registrofvlicencia=($("#registrofvlicencia")).val("");
									registroestado=($("#registroestado")).val("");
									seleccionardocumento=($("#seleccionardocumento")).val("");
									seleccionardocumento1=($("#seleccionardocumento1")).val("");
									datos_formulario.append('registronombres',registronombres);
									datos_formulario.append('registroapellidos',registroapellidos);
									datos_formulario.append('registrocedula',registrocedula);
									datos_formulario.append('registrotelefonos',registrotelefonos);
									datos_formulario.append('registrofelicencia',registrofelicencia);
									datos_formulario.append('registrofvlicencia',registrofvlicencia);
									datos_formulario.append('registroestado',registroestado);
									datos_formulario.append('seleccionardocumento',seleccionardocumento);
									datos_formulario.append('seleccionardocumento1',seleccionardocumento1);
									console.log(resultado)
									//Envio un Mensaje Cuando el Documento se halla subido al Sistema.
									Swal.fire
									({
										icon: 'success',
										title: 'Exito!',
										text: 'Condutor Realizado con Exito!',
									})
									//Escondemos el modal
									$("#registroconductores").modal("hide");
									//Limpiamos la tabla
									$("#tablaconductores").html(" ");
									//recargamos la informacion de la base de datos actualizada
									ConsultarConductores(1);
								}else{
									console.log(resultado)
									//Envio un Mensaje Cuando no se Cargue el Manual.
									Swal.fire
									({
										icon: 'error',
										title: 'Error!',
										text: 'No se Puede Registrar el Conductor! Valida la Extencion de la Imagen debe ser .pdf',
									})
								}
							}			
						});	
					});    
				// Fin Registrar Conductores
				// Editar Conductores
					$("#form_editar_datos").submit(function(event) 
					{
						//Prevengo que se Cargue la Pagina.
						event.preventDefault();
						//Guardo todos los Datos del Formulario.
						datos_formulario= new FormData( $("#form_editar_datos")[0]);
						idconductores=($("#idconductores")).val();
						editarnombres=($("#editarnombres")).val();
						editarapellidos=($("#editarapellidos")).val();
						editarcedula=($("#editarcedula")).val();
						editartelefonos=($("#editartelefonos")).val();
						editarfelicencia=($("#editarfelicencia")).val();
						editarfvlicencia=($("#editarfvlicencia")).val();
						editarestado=($("#editarestado")).val();
						//Agregamos la variable al FormData para enviarla por php
						datos_formulario.append('idconductores',idconductores);
						datos_formulario.append('editarnombres',editarnombres);
						datos_formulario.append('editarapellidos',editarapellidos);
						datos_formulario.append('editarcedula',editarcedula);
						datos_formulario.append('editartelefonos',editartelefonos);
						datos_formulario.append('editarfelicencia',editarfelicencia);
						datos_formulario.append('editarfvlicencia',editarfvlicencia);
						datos_formulario.append('editarestado',editarestado);
						//Creo la Extructura ajax para el Envio y Recibo de Información.
						$.ajax
						({
							//Envio los datos al Controlador.
							url: '<?php echo base_url('index.php/Conductores/EditarConductor'); ?>',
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
							if (resultado['estado'] == "EDITADO") 
							{
								//Limpiamos los campos
								$("#editarnombres").val("");
								$("#editarapellidos").val("");
								$("#editarcedula").val("");
								$("#editartelefonos").val("");
								$("#editarfelicencia").val("");
								$("#editarfvlicencia").val("");
								$("#editarestado").val("");
								$("#seleccionardocumentos").val("");
								$("#seleccionardocumentos1").val("");
								//Envio un Mensaje Cuando el manual este actualizado.
								console.log(resultado);
								Swal.fire
								({
									icon: 'success',
									title: 'Exito!',
									text: 'Se Editó el Conductor con Exito!',
								})
								//Escondemos el modal
								$("#modal_detalles_conductor").modal("hide")
								//Limpiamos la tabla
								$("#tablaconductores").html(" ")
								//recargamos la informacion de la base de datos actualizada
								ConsultarConductores(1) 
							}else{
								console.log(resultado);
								Swal.fire
								({
									icon: 'error',
									title: 'Error!',
									text: 'La Extención de Imagen de la Licencia o la Cedula tiene que ser PDF!',
								})
							}
						})
						.fail(function(resultado) {
							console.log(resultado);
								Swal.fire
								({
									icon: 'error',
									title: 'Error!',
									text: 'La Extención de Imagen de la Licencia o la Cedula tiene que ser PDF!',
								})
						})
					});		
				// Fin  Editar Conductores
			});
			//Funcion que trae todos los documentos de la BD y los imprime en la tabla 
				function ConsultarConductores(paginaactual)
				{
					// la pagina actual siempre sera inicializada en 1
					pagina_actual = paginaactual
					$.ajax
					({
						url: "<?php echo base_url('index.php/Conductores/ConsultarConductores')?>",
						type: 'POST',
						dataType: 'json',
						data: {pagina:pagina_actual},
					})
					.done(function(data) 
					{
						if (data['estado'] == "OK##ENCONTRADOS")
						{
							$("#tablaconductores").html("");
							texto = "";
							for (var i = 0; i < data['resultado'].length; i++)
							{
								texto += '<tr>'
								texto += '<td>'
								texto += data['resultado'][i]['idconductores']
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['cedula']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['nombres']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['apellidos']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['telefonos']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['felicencia']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['fvlicencia']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['estado']+'</center>'
								texto += '</td>'
								
								texto +=  '<td>'
								texto +=  '<center>'
								texto +=  '<button  class="btn2 botones_naranjas fas fa-eye"   title="Ver Licencia del Conductor" onclick="Descargardocumento(this)">'
								texto +=  '</button>'
								texto +=  '<button  class="btn2 botones_naranjas fas fa-eye"   title="Ver Cedula del Conductor" onclick="Descargardocumento1(this)">'
								texto +=  '</button>'
								<?php
									if( (session('tipo')=="Administrador") || (session('tipo')=="Administrador") || (session('permisos')=="editarconductor"))
									{
								?>
										texto +=  '<button  class="btn2 botones_naranjas" title="Modificar" data-bs-toggle="modal" data-bs-target="#modal_detalles_conductor" id="confirmar" data-bs-whatever="@mdo" onclick="verDetalles(this)  ">'
										texto +=  '<i class="fas fa-edit"></i>'
										texto +=  '</button>'
								<?php
									}
								?>
								texto +=   '</center>'
								texto +=   '</td>'	
							}
							$("#tablaconductores").append(texto)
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
			//Fin
			// Buscardor
				function Buscador() 
				{
					buscador = $("#input_buscador").val();
					if (buscador!="")
					{
						$.ajax
						({
							url: '<?php echo base_url('index.php/Conductores/ConsultarBuscador')?>',
							type: 'POST',
							dataType: 'json',
							data: {buscar:buscador},
						})
						.done(function(datos) 
						{
							if (datos['estado'] == "##OK##ENCONTRADO") 
							{
								$("#tablaconductores").html("");
								for (var i = 0; i < datos['resultado'].length; i++)
								{
									texto = '<tr>'
									texto += '<th scope="row">'
									texto += datos['resultado'][i]['idconductores']
									texto += '</th>'
									texto += '<td>'
									texto += '<center>'+datos['resultado'][i]['cedula']+'</center>'
									texto += '</td>'
									texto += '<td>'
									texto += '<center>'+datos['resultado'][i]['nombres']+'</center>'
									texto += '</td>'
									texto += '<td>'
									texto += '<center>'+datos['resultado'][i]['apellidos']+'</center>'
									texto += '</td>'
									texto += '<td>'
									texto += '<center>'+datos['resultado'][i]['telefonos']+'</center>'
									texto += '</td>'
									texto += '<td>'
									texto += '<center>'+datos['resultado'][i]['felicencia']+'</center>'
									texto += '</td>'
									texto += '<td>'
									texto += '<center>'+datos['resultado'][i]['fvlicencia']+'</center>'
									texto += '</td>'
									texto += '<td>'
									texto += '<center>'+datos['resultado'][i]['estado']+'</center>'
									texto += '</td>'
									texto += '<td>'
									texto +=  '<center>'
									texto +=  '<button  class="btn2 botones_naranjas fas fa-eye"   title="Ver Licencia del Conductor" onclick="Descargardocumento(this)">'
									texto +=  '</button>'
									texto +=  '<button  class="btn2 botones_naranjas fas fa-eye"   title="Ver Cedula del Conductor" onclick="Descargardocumento1(this)">'
									texto +=  '</button>'
									<?php
										if( (session('tipo')=="Administrador") || (session('tipo')=="Administrador") || (session('permisos')=="editarconductor"))
										{
									?>
											texto +=  '<button  class="btn2 botones_naranjas" title="Modificar" data-bs-toggle="modal" data-bs-target="#modal_detalles_conductor" id="confirmar" data-bs-whatever="@mdo" onclick="verDetalles(this)  ">'
											texto +=  '<i class="fas fa-edit"></i>'
											texto +=  '</button>'
									<?php
										}
									?>
									texto +=  '</center>'
									texto +=  '</td>'	
									$("#tablaconductores").append(texto)
								}
							}
							else
							{
								ConsultarConductores(1)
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
						ConsultarConductores(1)
					}
				}
			// Fin Buscador

			// Ver Documento
				function Descargardocumento(elemento)
				{
					//Guadamos el valor de la primera columna de la tabla vertical y horizontal seleccionada.
					documento_detalle = $(elemento).parents("tr").children().eq(0).html()
					//Creamos una variable Global 				
					base_url = '<?= base_url().'/img/Conductores/Licencia/' ?>';
					//Enviamos los datos por ajax
					$.ajax
					({
						url: "<?php echo base_url('index.php/Conductores/ConsultarDoc')?>",
						type: 'POST',
						dataType: 'json',
						data: {documento_detalles:documento_detalle},
					})
					.done(function(data)
					{
						if (data['estado']=="OK##RESULTADO##")
						{	
							//Imprimimos en una ventana nueva los archivos seleccionados
							window.open( base_url+data['resultado']['imagenlicencia']);
							//Limpiamos la tabla
							$("#tablaconductores").html(" ")
							//recargamos la informacion de la base de datos actualizada
							ConsultarConductores(1)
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
				function Descargardocumento1(elemento)
				{
					//Guadamos el valor de la primera columna de la tabla vertical y horizontal seleccionada.
					documento_detalle = $(elemento).parents("tr").children().eq(0).html()
					//Creamos una variable Global 				
					base_url = '<?= base_url().'/img/Conductores/Cedula/' ?>';
					//Enviamos los datos por ajax
					$.ajax
					({
						url: "<?php echo base_url('index.php/Conductores/ConsultarDoc')?>",
						type: 'POST',
						dataType: 'json',
						data: {documento_detalles:documento_detalle},
					})
					.done(function(data)
					{
						if (data['estado']=="OK##RESULTADO##")
						{	
							//Imprimimos en una ventana nueva los archivos seleccionados
							window.open( base_url+data['resultado']['imagencedula']);
							//Limpiamos la tabla
							$("#tablaconductores").html(" ")
							//recargamos la informacion de la base de datos actualizada
							ConsultarConductores(1)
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
				function verDetalles(elemento)
				{
					//Guadamos el valor de la primera columna de la tabla vertical y horizontal seleccionada.
					documento_detalle = $(elemento).parents("tr").children().eq(0).html()
					//Enviamos los datos por ajax
					$.ajax
					({
						url: "<?php echo base_url('index.php/Conductores/verDoc')?>",
						type: 'POST',
						dataType: 'json',
						data: {documento_detalles:documento_detalle},
					})
					.done(function(data) {
						if (data['estado']=="OK##RESULTADO##")
						{	
							//Imprimimos en una ventana nueva los archivos seleccionados
							$("#idconductores").val(data['resultado']['idconductores'])
							$("#editarnombres").val(data['resultado']['nombres'])
							$("#editarapellidos").val(data['resultado']['apellidos'])
							$("#editarcedula").val(data['resultado']['cedula'])
							$("#editartelefonos").val(data['resultado']['telefonos'])
							$("#editarfelicencia").val(data['resultado']['felicencia'])
							$("#editarfvlicencia").val(data['resultado']['fvlicencia'])
							$("#editarestado").val(data['resultado']['estado'])
							ConsultarConductores(1)
						}
					})
					.fail(function(data)
					{
					})
					.always(function()
					{
					});
				}
			// Fin Ver Documento

			//Previsulizar la Imagen de Perfil
				function filePreview(input)
				{
					if (input.files && input.files[0])
					{
						var reader = new FileReader();
						reader.onload = function(e)
						{
							$('#imagePreview').html("<img class='imglicencia user-img-radious-style' src='"+e.target.result+"'>");
							$('#imagePreview2').html("<img class='imglicencia user-img-radious-style' src='"+e.target.result+"'>");
						}
						reader.readAsDataURL(input.files[0]);
					}
				}
				$('#seleccionardocumento').change(function()
				{
					filePreview(this);
				});
				$('#seleccionardocumentos').change(function(){
					filePreview(this);
				});
			//Fin Previsulizar la Imagen de Perfil

			

		</script>
	</body>
</html>