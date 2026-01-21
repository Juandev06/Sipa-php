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
					<h4 class="page-title m-b-0"><i class="fa fa-user-circle-o  icono_menu"></i><a> USUARIOS</a></h4>
					</li>
				</ul>
				<div class="section-body ">
					<div class="row mt-sm-4">
			
						<div class="col-12 col-md-12 col-lg-12">
							<div class="card card-primary bordes_rojos">
								<div class="padding-20">
						
									<a href="<?php echo base_url('Manuales/editar usuarios.pdf') ?>" target="_blank"><i class="fas fa-question-circle fa-3x icono_menu icono_ayuda"></i></a>
			
									<div class="form-row abs-center">
										<div class="ml-5">
											<form class="form-row abs-center" action="#" method="POST" id="form_buscar">
												<div class="form-group col-md-0">
													<input class="form-control bordes_naranjas" type="search" placeholder="Buscar" aria-label="Search" id="input_buscador">
												</div>
											</form>
										</div>
								
										<div class="form-group col-md-0 ml-3">
											<button type="button" class="btn botones_naranjas" data-bs-toggle="modal" data-bs-target="#registrar_usuario" id="confirmar" data-bs-whatever="@mdo">
											<i class="fas fa-cloud-upload-alt"></i>
											Registrar Usuarios
											</button>
										</div>
									</div>

									<div class="alert alert-danger" role="alert" id="alert_usuarios">
										NO SE ENCONTRO EL DOCUMENTO
									</div>

									<div class="tab-pane fade show active bordes_rojos" id="about" role="tabpanel" aria-labelledby="home-tab2">
							
										<div class="col-md-12" id="contenedor_tabla">
											<div class="card">
												<div class="card-header">
													<h4><strong>Estado de los Usuarios</strong></h4>
												</div>
												<div class="card-body">
													<div class="table-responsive">
														<table class="table table-striped">
															<thead>
																<tr>
																	<th scope="col "><center>Cedula</center></th>
																	<th scope="col"><center>Nombres</center></th>
																	<th scope="col"><center>Apellidos</center></th>
																	<th scope="col"><center>Celular</center></th>
																	<th scope="col"><center>Email Corporativo</center></th>
																	<th scope="col"><center>Departamento</center></th>	
																	<th scope="col"><center>Cargo</center></th>	
																	<th scope="col"><center>Estado</center></th>
																	<th scope="col"><center>Tipo</center></th>	
																	<th scope="col"><center>Permisos</center></th>		
																	<th scope="col"><center>Ver Detalles</center></th>
																</tr>
															</thead>
															<tbody id="tabla_usuarios_inicio">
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
		
		<!-- Modal Registrar Usuario -->
			<div class="modal fade" id="registrar_usuario" aria-labelledby="exampleModalLabel" aria-hidden="true">
				<div class="modal-dialog modal-lg">
					<div class="modal-content ">
						<div class="modal-header">
				
							<h5 class="modal-title" id="staticBackdropLabel"><strong>Registrar Usuarios</strong></h5>
				
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">

							<form class="" id="formregistrousuarios">

								<div class="row">

									<div class="form-group mx-auto col-md-5 ">
										<label for="modelo">Nombre del Usuario :</label>
										<input type="text" class="form-control" id="registronombres" required>
									</div>
									<div class="form-group mx-auto col-md-5">
										<label for="modelo">apellidos :</label>
										<input type="text" class="form-control" id="registroapellidos" required>
									</div>

								</div>
								<div class="row  ">

										<div class="form-group mx-auto col-md-5">
											<label for="vencimiento_tecno">Cedula</label>
											<input type="text" class="form-control" id="registrocedula" required> 
												
										</div>
										<div class="form-group mx-auto col-md-5">
											<label for="vencimiento_tecno">Contraseña</label>
											<input type="text" class="form-control" id="registropassword" placeholder="Serviciudad1" required> 
										</div>
								
								</div>

								<div class="row">

									<div class="form-group mx-auto col-md-5">
										<label for="color">Numero Telefonico</label>
										<input type="text" class="form-control" id="registrotelefonos" required>
									</div>
									<div class="form-group mx-auto col-md-5">
										<label for="vencimiento_soat">Correo Corporativo</label>
										<input type="text" class="form-control" id="registroemail" required>
									</div>

								</div>

								<div class="row">

									<div class="form-group mx-auto col-md-5">
										<label for="Departamento">Departamento:</label>
										<select  id="registrodepartamento" class="form-control bordes_naranjas">
											<option value="Gerencia">Gerencia</option>
											<option value="Secretaria General">Secretaría General</option>
											<option value="Director de Control Interno Disciplinario">Director de Control Interno Disciplinario</option> 
											<option value="Subgerencia Administrativa y Financiera">Subgerencia Administrativa y Financiera</option> 
											<option value="Subgerencia de Planeacion">Subgerencia de Planeación</option> 
											<option value="Subgerencia Comercial y de Mercadeo">Subgerencia Comercial y de Mercadeo</option> 
											<option value="Subgerencia Tecnica y Operativa">Subgerencia Tecnica y Operativa</option>  
										</select>
									</div>
									<div class="form-group mx-auto col-md-5">
										<label for="cargo">Cargo</label>
										<input type="text" class="form-control" id="registrocargo" required>
									</div>

								</div>
						
								<div class="row  ">

									<div class="form-group mx-auto col-md-5">
										<label for="estado">Estado :</label>
										<select  id="registroestado" class="form-control bordes_naranjas">
											<option value="Activo">Activo</option>
											<option value="Inactivo">Inactivo</option>
											<option value="Vacaciones">Vacaciones</option>  
										</select>
									</div>
									<div class="form-group mx-auto col-md-5">
										<label for="tipo">Tipo :</label>
										<select  id="registrotipo" class="form-control bordes_naranjas">
											<option value="Administrador">Administrador</option>
											<option value="Superusuario">Super Usuario</option>
											<option value="Usuario">Usuario</option>  
											<option value="UsuariosNuevos">Usuarios Nuevos</option> 
											<option value="AT1">Atencion al Cliente 1</option> 
											<option value="AT2">Atencion al Cliente 2</option> 
											<option value="Reconexion">Reconexión</option> 
											<option value="Micromedicion">Micromedición</option> 
											<option value="Cartera">Cartera</option> 
											<option value="Turnero">Turnero</option> 
										</select>
									</div>

								</div>

								<div class="modal-footer">

									<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
									<button type="submit" class="btn botones_naranjas">Registrar</button>

								</div>

							</form>

							<div class="modal-footer"></div>
						</div>
					</div>
				</div>
			</div>
		<!-- Fin Modal Registrar Usuario -->

		<!-- Modal Editar Usuario -->
		
			<div class="modal fade" id="modal_detalles_usuario" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
				<div class="modal-dialog modal-lg">
					<div class="modal-content ">
						<div class="modal-header">
							<h5 class="modal-title" id="staticBackdropLabel_editar"><strong>DETALLES USUARIOS</strong></h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<form class="" method="POST" action="#" id="form_editar_datos">
							
								<input type="hidden" class="form-control" id="idusuario" disabled>
								<hr>
		
								<div class="row">

									<div class="form-group mx-auto col-md-5 ">
										<label for="modelo">Nombre del Usuario :</label>
										<input type="text" class="form-control" id="editarnombres" required disabled>
									</div>
									<div class="form-group mx-auto col-md-5">
										<label for="modelo">apellidos :</label>
										<input type="text" class="form-control" id="editarapellidos" required disabled>
									</div>

								</div>

								<div class="row  ">

									<div class="form-group mx-auto col-md-5">
										<label for="vencimiento_tecno">Cedula</label>
										<input type="text" class="form-control" id="editarcedula" required disabled> 				
									</div>
									<div class="form-group mx-auto col-md-5">
										<label for="vencimiento_tecno">Contraseña</label>
										<input type="text" class="form-control" id="editarpassword"  required disabled> 
									</div>
										
								</div>

								<div class="row">

									<div class="form-group mx-auto col-md-5">
										<label for="color">Numero Telefonico</label>
										<input type="text" class="form-control" id="editartelefonos" required disabled>
									</div>
									<div class="form-group mx-auto col-md-5">
										<label for="vencimiento_soat">Correo Corporativo</label>
										<input type="text" class="form-control" id="editaremail" required disabled>
									</div>

								</div>

								<div class="row">

									<div class="form-group mx-auto col-md-5">
										<label for="Departamento">Departamento:</label>
										<select  id="editardepartamento" class="form-control bordes_naranjas" disabled>
											<option value="Gerencia">Gerencia</option>
											<option value="Secretaria General">Secretaría General</option>
											<option value="Director de Control Interno Disciplinario">Director de Control Interno Disciplinario</option> 
											<option value="Subgerencia Administrativa y Financiera">Subgerencia Administrativa y Financiera</option> 
											<option value="Subgerencia de Planeacion">Subgerencia de Planeación</option> 
											<option value="Subgerencia Comercial y de Mercadeo">Subgerencia Comercial y de Mercadeo</option> 
											<option value="Subgerencia Tecnica y Operativa">Subgerencia Tecnica y Operativa</option>  
										</select>
									</div>
									<div class="form-group mx-auto col-md-5">
										<label for="cargo">Cargo</label>
										<input type="text" class="form-control" id="editarcargo" required disabled>
									</div>

								</div>
									
								<div class="row  ">

									<div class="form-group mx-auto col-md-5">
										<label for="estado">Estado :</label>
										<select  id="editarestado" class="form-control bordes_naranjas" disabled>
											<option value="Activo">Activo</option>
											<option value="Inactivo">Inactivo</option>
											<option value="Vacaciones">Vacaciones</option>  
										</select>
									</div>
									<div class="form-group mx-auto col-md-5">
										<label for="tipo">Tipo :</label>
										<select  id="editartipo" class="form-control bordes_naranjas" disabled >
											<option value="Administrador">Administrador</option>
											<option value="Superusuario">Super Usuario</option>
											<option value="Usuario">Usuario</option>  
											<option value="UsuariosNuevos">Usuarios Nuevos</option> 
											<option value="AT1">Atencion al Cliente 1</option> 
											<option value="AT2">Atencion al Cliente 2</option> 
											<option value="Reconexion">Reconexión</option> 
											<option value="Micromedicion">Micromedición</option> 
											<option value="Cartera">Cartera</option> 
											<option value="Turnero">Turnero</option> 
										</select>
									</div>

								</div>

								<div class="row  ">

									<div class="form-group mx-auto col-md-11">
										<label for="estado">Permisos :</label>
										<select  id="permisos" class="form-control bordes_naranjas" disabled>
										<option value="ntp">Sin Permisos</option>
											<option value="editarconductor">Editar el Conductor</option>
											<option value="editarvehiculo">Editar el Vehiculo</option>
											
										</select>
									</div>
			
								</div>
								<hr>

								<div class="modal-footer">
									<button id="habilitar_edicion" type="button" class=" btn botones_naranjas ml-3"> Habilitar para Editar <i class="fas fa-edit"></i></button>
									<button type="submit" class="btn botones_naranjas" id="modificar" disabled>Modificar</button>
								</div>
							</form>
						</div>

					</div>
				</div>
			</div>
		<!-- Fin Modal Editar Usuario -->
		
		<script >
			//Función que se Ejecuta cuando la Página Cargue
				$(document).ready(function () 
				{
					//Metodos que se Ejecutan segun se Cargue la Vista

						//Ejecuta la Función ConsultarDatosUsuario y las carga en la Página
						ConsultarDatosUsuarios(1);

						//Eventos

							//Evento que esconde el Mensaje de Alerta
							$("#alert_usuarios").hide();
						 	//Evento de envio de Información
							$("#form_buscar").submit(function(event)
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
							$("#input_buscador").keydown(function(event) 
							{
								//Evento que esconde el Mensaje de Alerta
								$("#alert_usuarios").hide()
							});
						//Fin eventos
						
						//Función Registrar Usuarios
						$("#formregistrousuarios").submit(function(event) {
							//Evitamos que la pagina se recarge
							event.preventDefault()
							//Guardamos en variables el valor de los campos del formulario
							nombres = $("#registronombres").val()
							apellidos = $("#registroapellidos").val()
							cedula = $("#registrocedula").val()
							password = $("#registropassword").val()
							telefonos = $("#registrotelefonos").val()
							email=$("#registroemail").val()
							departamento = $("#registrodepartamento").val()
							cargo= $("#registrocargo").val()
							tipo = $("#registrotipo").val()
							estado = $("#registroestado").val()
							//Creamos un arreglo con los valores de los campos del formulario	
							arreglo_datos = [nombres, apellidos, cedula, password, telefonos, email, departamento, cargo, tipo, estado ]
							
							//Ejecutamos el metodo ajax
							$.ajax({
								//Toda la información la enviamos al controlador que la maneja
								url: "<?php echo base_url('index.php/Usuarios/RegistrarUsuarios')?>",
								type: 'POST',
								dataType: 'json',
								//Creamos variables y enviamos los datos
								data: {dato1:nombres, dato2:apellidos, dato3:cedula, dato4:password, dato5:telefonos, dato6:email, dato7:departamento, dato8:cargo, dato9:tipo, dato10:estado},
							})
							//Si se proceso la información
							.done(function(resultado)
							{
								//Mostramos un mensaje en consola
								console.log("success");
								if (resultado['estado'] == "ENCONTRADO") 
								{
									//Mostramos un mensaje en consola 
									console.log(resultado);
									//enviamos un mensaje en pantalla 
									Swal.fire({
										icon: 'error',
										title: 'ERROR!',
										text: 'ERROR REGISTRANDO EL USUARIO INTENTE DE NUEVO!',
										footer: 'EL USUARIO YA EXISTE EN EL SISTEMA.'
									})	
								}else{
									if(resultado['estado'] == "REGISTRADO") 
									{	
										//Limpiamos los campos del modal
										$("#registronombres").val("")
										$("#registroapellidos").val("")
										$("#registropassword").val("")
										$("#registrocedula").val("")
										$("#registrotelefonos").val("")
										$("#registroemail").val("")
										$("#registrodepartamento").val("")
										$("#registrocargo").val("")
										$("#registroestado").val("")
										$("#registrotipo").val("")
										//Escondemos el modal
										$("#registrar_usuario").modal("hide")
										//enviamos un mensaje en pantalla   
										Swal.fire({
											icon: 'success',
											title: 'EXITO!',
											text: 'USUARIO REGISTRADO CON EXITO!',
										})
										//Recargamos la consulta y mostramos en pantalla los datos insertados
										ConsultarDatosUsuarios();
									}else{
										//Envio un Mensaje de error Cuando no se Registre la Información al Sistema.
										Swal.fire
										({
											icon: 'error',
											title: 'Error!',
											text: 'Error al Registrar la Información!',
										})  
									}   
								}     
							})	
						});
						//-------------------------------------------Fin Registrar Usuarios----------------------------------
						//-------------------------------------------Editar Usuarios----------------------------------
						$("#form_editar_datos").submit(function(event) {
							//evitamos que la página se recargue
							event.preventDefault();
							//obtenermos los valores del formulario
							editarid = $("#idusuario").val()
							editarnombres= $("#editarnombres").val()
							editarapellidos= $("#editarapellidos").val()
							editarpassword = $("#editarpassword").val()
							editarcedula = $("#editarcedula").val()
							editartelefono= $("#editartelefonos").val()
							editaremail= $("#editaremail").val()
							editardepartamento= $("#editardepartamento").val()
							editarcargo= $("#editarcargo").val()
							editarestado= $("#editarestado").val()
							editartipo= $("#editartipo").val()
							permisos= $("#permisos").val()
							//enviamos los datos por el metodo ajax
							$.ajax({
								//url donde vamos a procesar la información
								url: '<?php echo base_url("index.php/Usuarios/ActualizarDatos")?>',
								type: 'POST',
								dataType: 'json',
								data: {dato1:editarid, dato2:editarnombres, dato3:editarapellidos, dato4:editarcedula, dato5:editartelefono, dato6:editaremail, dato7:editardepartamento, dato8:editarcargo, dato9:editarestado, dato10:editartipo, dato11:editarpassword, dato12:permisos},
							})
							.done(function(respuesta) {
								console.log("success");
								if (respuesta['status'] == "OK##UPDATE") {
									//Escondemos el modal
									$("#modal_detalles_usuario").modal("hide")
									//Enviamos un mensaje al usuario
									Swal.fire({
									icon: 'success',
									title: 'Exito!',
									text: 'Usuario Actualizado con Exito!',
									})
									//Limpiamos la tabla
									$("#tabla_usuarios_inicio").html(" ")
									//recargamos la informacion de la base de datos actualizada
									ConsultarDatosUsuarios(1)
									
								}else{
									//escondemos el modal
									$("#modal_detalles_usuario").modal("hide")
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

			
				});
			//Fin Función

			//FUNCION QUE TRAE TODOS LOS USUARIOS DE LA TABLA USUARIOS Y LOS IMPRIME 
				function ConsultarDatosUsuarios(paginaactual) 
				{
					// la pagina actual siempre sera inicializada en 1
					pagina_actual = paginaactual
					$.ajax({
						url: "<?php echo base_url('index.php/Usuarios/ConsultarUsuarios')?>",
						type: 'POST',
						dataType: 'json',
						data: {pagina:pagina_actual},
					})
					.done(function(data) 
					{
						if (data['estado'] == "OK##ENCONTRADOS")
						{
							$("#tabla_usuarios_inicio").html("");
							texto = "";
							for (var i = 0; i < data['resultado'].length; i++)
							{
								texto += '<tr>'
								texto += '<td>'
								texto += data['resultado'][i]['cedula']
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
								texto += '<center>'+data['resultado'][i]['email']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['departamento']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['cargo']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['estado']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['tipo']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['permisos']+'</center>'
								texto += '</td>'
								texto +=  '<td>'
								texto +=  '<center>'
								texto +=  '<button type="type="button" class="btn botones_naranjas" data-bs-toggle="modal" data-bs-target="#modal_detalles_usuario" id="confirmar" data-bs-whatever="@mdo" onclick=" verDetalles(this) ">'
								texto +=  '<i class="fas fa-edit"></i>'
								texto +=   '</button>'
								texto +=   '</center>'
								texto +=   '</td>'

								
							}
						
							$("#tabla_usuarios_inicio").append(texto)
							//imprime el paginador que viene del controlador
							$(".paginador").html(data['paginador'])
						}
					})
					.fail(function(data) 
					{
						console.log("error"); 
					})		
				} 
			//Fin Función

			//----------------------------------BUSCADOR ----------------------------------------
				function Buscador() 
				{

					buscador = $("#input_buscador").val();

					if (buscador!="")
					{
						$.ajax({
							url: '<?php echo base_url('index.php/Usuarios/ConsultarBuscador')?>',
							type: 'POST',
							dataType: 'json',
							data: {buscar:buscador},
						})
						.done(function(datos) 
						{
							if (datos['estado'] == "##OK##ENCONTRADO") 
							{
								$("#tabla_usuarios_inicio").html("");

								for (var i = 0; i < datos['resultado'].length; i++)
								{
									texto = '<tr>'
									texto += '<th scope="row">'
									texto += datos['resultado'][i]['cedula']
									texto += '</th>'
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
									texto += '<center>'+datos['resultado'][i]['email']+'</center>'
									texto += '</td>'
									texto += '<td>'
									texto += '<center>'+datos['resultado'][i]['departamento']+'</center>'
									texto += '</td>'
									texto += '<td>'
									texto += '<center>'+datos['resultado'][i]['cargo']+'</center>'
									texto += '</td>'
									texto += '<td>'
									texto += '<center>'+datos['resultado'][i]['estado']+'</center>'
									texto += '</td>'
									texto += '<td>'
									texto += '<center>'+datos['resultado'][i]['tipo']+'</center>'
									texto += '</td>'
									texto += '<td>'
									texto += '<center>'+datos['resultado'][i]['permisos']+'</center>'
									texto += '</td>'
									texto +=  '<td>'
									texto +=  '<center>'
									texto +=  '<button type="type="button" class="btn botones_naranjas" data-bs-toggle="modal" data-bs-target="#modal_detalles_usuario" id="confirmar" data-bs-whatever="@mdo" onclick=" verDetalles(this) ">'
									texto +=  '<i class="fas fa-edit"></i>'
									texto +=   '</button>'
									texto +=   '</center>'
									texto +=   '</td>'	

									$("#tabla_usuarios_inicio").append(texto)
								}

							}else
							{
								console.log("No se Encontró la Cédula.")
								ConsultarDatosUsuarios(1)
								$("#alert_usuarios").fadeIn();
							}
						})
						.fail(function(datos)
						{
						})
						.always(function()
						{
							console.log("complete");
						});
					}else
					{
						ConsultarDatosUsuarios(1)
					}

				}
			//-------------------------------- FIN BUSCADOR ---------------------------------------
			//----------------------------------EDITAR DATOS --------------------------------------------------------
				function verDetalles(elemento)
				{
					usuarios_detalle = $(elemento).parents("tr").children().eq(0).html()
					$.ajax({
						url: "<?php echo base_url('index.php/Usuarios/ConsultarUsu')?>",
						type: 'POST',
						dataType: 'json',
						data: {usuarios_detalles:usuarios_detalle},
					})
					.done(function(data) {
						if (data['estado']=="OK##RESULTADO##")
						{
							$("#idusuario").val(data['resultado']['id_usuario'])
							$("#editarnombres").val(data['resultado']['nombres'])
							$("#editarapellidos").val(data['resultado']['apellidos'])
							$("#editarpassword").val(data['resultado']['password'])
							$("#editarcedula").val(data['resultado']['cedula'])
							$("#editartelefonos").val(data['resultado']['telefonos'])
							$("#editaremail").val(data['resultado']['email'])
							$("#editardepartamento").val(data['resultado']['departamento'])
							$("#editarcargo").val(data['resultado']['cargo'])
							$("#editarestado").val(data['resultado']['estado'])
							$("#editartipo").val(data['resultado']['tipo'])
							$("#permisos").val(data['resultado']['permisos'])
							//deshabilitar todos los campos
							$("#editarnombres").prop('disabled', 'true')
							$("#editarapellidos").prop('disabled', 'true')
							$("#editarcedula").prop('disabled', 'true')
							$("#editarpassword").prop('disabled', 'true')
							$("#editartelefonos").prop('disabled', 'true')
							$("#editaremail").prop('disabled', 'true')
							$("#editardepartamento").prop('disabled', 'true')
							$("#editarcargo").prop('disabled', 'true')
							$("#editarestado").prop('disabled', 'true')
							$("#editartipo").prop('disabled', 'true')
							$("#guardar_cambios").prop('disabled', 'true')
							$("#permisos").prop('disabled', 'true')
							$("#modificar").prop('disabled', 'true')
						}
					})
					.fail(function(data) {
						console.log("Error");
					})
					.always(function() {
						console.log("complete");
					});
					//habilita los campos que se pueden editar
					$("#habilitar_edicion").click(function(event) 
					{
						$("#editarnombres").removeAttr('disabled');
						$("#editarapellidos").removeAttr('disabled');
						$("#editarpassword").removeAttr('disabled');
						$("#editarcedula").removeAttr('disabled');
						$("#editartelefonos").removeAttr('disabled');
						$("#editaremail").removeAttr('disabled');
						$("#editardepartamento").removeAttr('disabled');
						$("#editarcargo").removeAttr('disabled');
						$("#editarestado").removeAttr('disabled');
						$("#editartipo").removeAttr('disabled');
						$("#guardar_cambios").removeAttr('disabled');
						$("#permisos").removeAttr('disabled');
						$("#modificar").removeAttr('disabled');
					});
				}
        	//------------------------FIN EDITAR DATOS -------------------------------------------


		</script>
	</body>
</html>



