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
							<h4 class="page-title m-b-0"><a>REGISTRO DE COMBUSTIBLE</a></a></h4>
						</li>
					</ul>
					<div class="section-body ">
						
						<div class="row mt-sm-4">
							<div class="col-12 col-md-12 col-lg-12">
								<div class="card card-primary bordes_rojos">
									<div class="padding-20">
										<!--/////////////////////////////// Tabla Combustible ///////////////////////////////////////////////-->	
											<a href="<?php echo base_url('Manuales/editar combustible.pdf') ?>" target="_blank"><i class="fas fa-question-circle fa-3x icono_menu icono_ayuda"></i></a>
									
											<div class="form-row abs-center">
												<div class="ml-5">
													<form class="form-row abs-center" action="#" method="POST" id="buscarplaca">
														<div class="form-group col-md-0">
															<input class="form-control bordes_nar
															anjas" type="search" placeholder="Buscar Placa" aria-label="Search" id="input_buscador">
														</div>
													</form>
												</div>
												<div class="ml-5">
													<div class="form-group col-md-0">
														<div class="modal-footer">
															<button type="button" class="btn botones_naranjas" data-bs-toggle="modal" data-bs-target="#registrocombustible" id="confirmar" data-bs-whatever="@mdo" onclick="listar()">
																<i class="fas fa-cloud-upload-alt"></i>
																Registrar Combustible al Sistema
															</button>
															
														</div>
													</div>
												</div>
												<!-- Validamos los permisos para acceder a esta opción -->
											</div>
											<div class="alert alert-danger" role="alert" id="alerta1">
												NO SE ENCONTRO LA PLACA
											</div>
											<div class="tab-pane fade show active bordes_rojos" id="about" role="tabpanel" aria-labelledby="home-tab2">
												<div class="col-md-12 " id="contenedor_tabla">
													<div class="card">
														<div class="card-header">
															<h4><strong>Estado de Combustible</strong></h4>
														</div>
														<div class="card-body">
															<div class="table-responsive">
																<table class="table table-striped" id="#tbl-student">
																	<thead>
																		<tr>
																			<th scope="col"><center>Registro.</center></th>
																			<th scope="col"><center>Placa</center></th>
																			<th scope="col"><center>Fecha</center></th>
																			<th scope="col"><center>Tipo de Combustible</center></th>
																			<th scope="col"><center>Kilometraje</center></th>
																			<th scope="col"><center>Precio Galón</center></th>
																			<th scope="col"><center>Número de Galones</center></th>
																			<th scope="col"><center>Total a Pagar</center></th>
																			<th scope="col"><center>Número de Factura</center></th>
																			<th scope="col"><center>Editar Detalles</center></th>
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

        <!-- Modal Registro Combustible -->
			<div class="modal fade" id="registrocombustible" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
					<div class="modal-content ">
						<div class="modal-header">
							<h5 class="modal-title" id="staticBackdropLabel"><strong>REGISTRAR COMBUSTIBLE AL SISTEMA</strong></h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<form id="registrarcombustible" action="#" method="post" enctype="multipart/form-data">
                                <h4>Gasto Combustible del Vehiculo</h4>
                                <hr>
								<div class="row  ">
									<div class="form-group mx-auto col-md-3" >
										<label for="regitrocombustible1">Seleccione la Placa</label>
										<div id="registroplacacombustible"></div>
									</div>
									<div class="form-group mx-auto col-md-3">
										<label for="registrotipoc">Seleccione el Tipo de Combustible</label>
										<select  id="registrotipoc" class="form-control bordes_naranjas" required  >
											<option value="">Seleccione una Opción</option>
											<option value="Acpm">Acpm</option>
											<option value="Gasolina">Gasolina</option>
											<option value="Gas">Gas</option>         
										</select>	
									</div>
                                    <div class="form-group mx-auto col-md-3">
										<label for="registrofechac">Fecha</label>
										<input type="date" class="form-control" id="registrofechac" required > 
									</div>
								</div>

								<div class="row  ">
									<div class="form-group mx-auto col-md-3">
										<label for="registrokm">Digite el Kilometraje</label>
										<input type="number" class="form-control" id="registrokm" required > 	
									</div>
									<div class="form-group mx-auto col-md-3">
										<label for="registroprecioc">Digite el Precio del Galón</label>
										<input type="number" class="form-control" id="registroprecioc" required > 	
									</div>
                                    <div class="form-group mx-auto col-md-3">
										<label for="registrogalonesc">Digite el Numero de Galones </label>
										<input type="number" class="form-control" id="registrogalonesc" step="any"  required > 	
									</div>		
								</div>

								<hr>
								<div class="row">

									<div class="form-group mx-auto col-md-4">
										<label for="registrototalc">Total Combustible </label>
										<input type="number" class="form-control" id="registrototalc" step="any" required> 	
									</div>
									<div class="form-group mx-auto col-md-4">
										<label for="registrofac">Digite el Numero de Factura del Combustible </label>
										<input type="text" class="form-control" id="registrofac" required > 	
									</div>
									 	
								</div>
								<hr>

								<div class="modal-footer">
									<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
									<button type="submit" class="btn botones_naranjas">Registrar</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		<!-- Fin Modal Registro Combustible -->

		<!-- Modal Detalles del Combustible-->	
			<div class="modal fade" id="modal_detalles_combustible" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
				<div class="modal-dialog modal-xl">
					<div class="modal-content ">
						<div class="modal-header">
							<h5 class="modal-title" id="staticBackdropLabel_editar"><strong>DETALLES DEL COMBUSTIBLE A ACTUALIZAR</strong></h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="cerrar">
							<span aria-hidden="true">&times;</span>
							</button>
						</div>
						
						<div class="modal-body">
							<div id="documento">
								<form class="" method="POST" action="#" id="form_editar_datos">
									
									<input type="hidden" class="form-control" id="idcombustible" disabled >
									<hr>
									
									<div class="row  ">
										<div class="form-group mx-auto col-md-3">
											<label for="editarplaca">Placa del Vehiculo</label>
											<input type="text" class="form-control" id="editarplaca" disabled> 			
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="registrotipoc">Editar el Tipo de Combustible</label>
											<select  id="editartipoc" class="form-control bordes_naranjas" required disabled >
												<option value="Acpm">Acpm</option>
												<option value="Gasolina">Gasolina</option>
												<option value="Gas">Gas</option>         
											</select> 
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="fecha">Editar Fecha </label>
											<input type="date" class="form-control" id="editarfecha" required disabled>
										</div>
									</div>

									<div class="row  ">
										<div class="form-group mx-auto col-md-3">
											<label for="editarkm">Editar Kilometraje</label> :</label>
											<input type="number" class="form-control" id="editarkm" required disabled> 	
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="editarprecioc">Editar Precio del Galón</label>
											<input type="number" class="form-control" id="editarprecioc"  required disabled>	
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="editarngalones">Editar Numero de Galones</label>
											<input type="number" class="form-control" id="editarngalones" step="any"  required disabled>	
										</div>		
									</div>

									<hr>

									<div class="row">
										<div class="form-group mx-auto col-md-4">
											<label for="editartotalc">Total Combustible </label>
											<input type="number" class="form-control" id="editartotalc" step="any" required disabled > 	
										</div>
										<div class="form-group mx-auto col-md-4">
											<label for="editarfac">Digite el Numero de Factura del Combustible </label>
											<input type="text" class="form-control" id="editarfac" required disabled > 	
										</div>
									</div>

									<hr>
									
									<div class="modal-footer">
										<button id="habilitar_edicion" type="button" class=" btn botones_naranjas ml-3"> Habilitar para Editar <i class="fas fa-edit"></i></button>
										<button id="modificar" type="submit" class="btn botones_naranjas" disabled>Modificar</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
        <!-- Fin Modal Detalles Combustible -->


        <script >

			//Función que imprime en una caja de texto un valor cuando el cursor ya no este en el
				/*function myFunction() 
				{
					//Guardamos en variables el valor de las cajas de texto.
					registroprecioc=($("#registroprecioc")).val();
					registrogalonesc=($("#registrogalonesc")).val();
					//Realizamos la multiplicacion y la guardamos en una variable.
					registrototalc=registroprecioc*registrogalonesc;
					//Guardamos el id de la caja de texto en una variable.
					var x = document.getElementById("registrototalc");
					//Imprimimos el valor de una variable en un id de caja de texto.
					x.value = x.value.innerHTML = registrototalc;
				}*/
				/*function myFunction2() 
				{
					//Guardamos en variables el valor de las cajas de texto.
					editarprecioc=($("#editarprecioc")).val();
					editarngalones=($("#editarngalones")).val();
					//Realizamos la multiplicacion y la guardamos en una variable.
					totalc=editarprecioc*editarngalones;
					//Guardamos el id de la caja de texto en una variable.
					var x = document.getElementById("editartotalc");
					//Imprimimos el valor de una variable en un id de caja de texto.
					x.value = x.value.innerHTML = totalc;
				}*/
			//Fin Función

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
						Listarcombustible(1);
						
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

					//Función Registrar Combustible
						$("#registrarcombustible").submit(function(event)
						{
							//Prevengo que se Cargue la Pagina.
							event.preventDefault();
							//Guardo todos los Datos del Formulario.
							datos_formulario= new FormData( $("#registrarcombustible")[0]);
							//Guardo en variables la informacion que viene del formulario.
							registroplaca=($("#registroplaca")).val();
							registrotipoc=($("#registrotipoc")).val();
							registrofechac=($("#registrofechac")).val();
							registrokm=($("#registrokm")).val();
							registroprecioc=($("#registroprecioc")).val();
							registrogalonesc=($("#registrogalonesc")).val();
							registrototalc=($("#registrototalc")).val();
							registrofac=($("#registrofac")).val();
							
							//Agregamos la variable al FormData para enviarla por php
							datos_formulario.append('registroplaca',registroplaca);
							datos_formulario.append('registrotipoc',registrotipoc);
							datos_formulario.append('registrofechac',registrofechac);
							datos_formulario.append('registrokm',registrokm);
							datos_formulario.append('registroprecioc',registroprecioc);
							datos_formulario.append('registrogalonesc',registrogalonesc);
							datos_formulario.append('registrototalc',registrototalc);
							datos_formulario.append('registrofac',registrofac);
							
							//Creo la Extructura ajax para el Envio y Recibo de Información.
							$.ajax({
								//Envio los datos al Controlador.
								url: '<?php echo base_url('index.php/Combustible/RegistrarCombustible'); ?>',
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
									//Envio un Mensaje de Error Cuando la Factura ya este Registrada en el Sistema.
									Swal.fire
									({
										icon: 'error',
										title: 'Error!',
										text: 'La Factura ya se Encuentra Registrada en el Sistema!',
									})
								}else{
									if(resultado['estado'] == "REGISTRADO") 
									{	
										//Limpiamos las cajas del texto del Modal
										registroplaca=($("#registroplaca")).val("");
										registrotipoc=($("#registrotipoc")).val("");
										registrofechac=($("#registrofechac")).val("");
										registrokm=($("#registrokm")).val("");
										registroprecioc=($("#registroprecioc")).val("");
										registrogalonesc=($("#registrogalonesc")).val("");
										registrototalc=($("#registrototalc")).val("");
										registrofac=($("#registrofac")).val("");
										//Envio un Mensaje Cuando se Registre la Información al Sistema.
										Swal.fire
										({
											icon: 'success',
											title: 'Exito!',
											text: 'Combustible Registrado en el Sistema!',
										})
										//Escondemos el modal
										$("#registrocombustible").modal("hide");
										//Limpiamos la tabla
										$("#tablacombustible").html(" ");
										//recargamos la informacion de la base de datos actualizada
										Listarcombustible(1);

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
								
							});
						});    
					//Fin Función 

					// Función Actualizar Combustible
						$("#form_editar_datos").submit(function(event) 
						{
							//Prevengo que se Cargue la Pagina.
							event.preventDefault();
							//Guardo todos los Datos del Formulario.
							datos_formulario= new FormData( $("#form_editar_datos")[0]);
							//Guardo en variables la informacion que viene del formulario.
							idcombustible=($("#idcombustible")).val();
							editarplaca=($("#editarplaca")).val();
							editartipoc=($("#editartipoc")).val();
							editarfecha=($("#editarfecha")).val();
							editarprecioc=($("#editarprecioc")).val();
							editarkm=($("#editarkm")).val();
							editarngalones=($("#editarngalones")).val();
							editartotalc=($("#editartotalc")).val();
							editarfac=($("#editarfac")).val();
							//Agregamos la variable al FormData para enviarla por php
							datos_formulario.append('idcombustible',idcombustible);
							datos_formulario.append('editarplaca',editarplaca);
							datos_formulario.append('editartipoc',editartipoc);
							datos_formulario.append('editarfecha',editarfecha);
							datos_formulario.append('editarprecioc',editarprecioc);
							datos_formulario.append('editarkm',editarkm);
							datos_formulario.append('editarngalones',editarngalones);
							datos_formulario.append('editartotalc',editartotalc);
							datos_formulario.append('editarfac',editarfac);
							
							//Creo la Extructura ajax para el Envio y Recibo de Información.
							$.ajax
							({
								//Envio los datos al Controlador.
								url: '<?php echo base_url('index.php/Combustible/EditarCombustible'); ?>',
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
									$("#idcombustible").val("");
									$("#editarplaca").val("");
									$("#editartipoc").val("");
									$("#editarfecha").val("");
									$("#editarprecioc").val("");
									$("#editarngalones").val("");
									$("#editarkm").val("");
									$("#editartotalc").val("");
									$("#editarfac").val("");

									//Envio un Mensaje Cuando la Información este actualizada.
									Swal.fire
									({
										icon: 'success',
										title: 'Exito!',
										text: 'Información Actualizada con Exito!',
									})
									//Escondemos el modal
									$("#modal_detalles_combustible").modal("hide")
									//Limpiamos la tabla
									$("#tablacombustible").html(" ")
									//recargamos la informacion de la base de datos actualizada
									Listarcombustible(1) 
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

			//Funcion que trae Lista el Combustible de la BD y los imprime en la tabla 
				function Listarcombustible(paginaactual)
				{
					// la pagina actual siempre sera inicializada en 1
					pagina_actual = paginaactual
					$.ajax
					({
						url: "<?php echo base_url('index.php/Combustible/ListarCombustible')?>",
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
								texto += data['resultado'][i]['idcombustible']
								texto += '</b>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['placa']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['fecha']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['tcombustible']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['kilometraje']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['precio']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['ngalones']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+'$ '+data['resultado'][i]['total']+'='+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['factura']+'</center>'
								texto += '</td>'		
								texto +=  '<td>'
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

				function Listarplaca()
				{
					$.ajax
					({
						url: "<?php echo base_url('index.php/Combustible/ListarPlaca')?>",
						type: 'POST',
						dataType: 'json',
						data: {},
					})
					.done(function(data) 
					{
						if (data['estado'] == "OK##ENCONTRADOS")
						{
							//limpiamos lo que exista en el id registro conductores
							$("#registroplacacombustible").html("");
							//Solo adicionamos el select en el id
							texto = '<select  id="registroplaca" class="form-control bordes_naranjas" required >'
							//en el Select adicionamos la opcion
							texto += '<option value="">Seleccione la Placa a Registrar</option>'
							//Cargamos en el select lo que exista en la tabla coductores
							for (var i = 0; i < data['resultado'].length; i++)
							{
								texto += '<option value="'+data['resultado'][i]['placa']+'">'+ data['resultado'][i]['placa']+'</option>'
							}
							texto += '</select>'

							$("#registroplacacombustible").append(texto)
							
						}
						else
						{
							Listarplaca()
							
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

			// Funcion que Consulta una Placa y la Lista en la Tablar
				function Buscador() 
				{
					buscador = $("#input_buscador").val();
					if (buscador!="")
					{
						$.ajax
						({
							url: '<?php echo base_url('index.php/Combustible/ConsultarBuscador')?>',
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
								texto += '<td><center><b>'
								texto += datos['resultado'][i]['idcombustible']
								texto += '</center></b></td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['fecha']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['placa']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['tcombustible']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['kilometraje']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['precio']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['ngalones']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['total']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['factura']+'</center>'
								texto += '</td>'
								texto +=  '<td>'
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
								
							}
							else
							{
								Listarcombustible(1)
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
						Listarcombustible(1)
					}
				}
			// Fin Función Consultar

			// Ver Detalles del Combustible
				function verDetalles(elemento)
				{
					//Guadamos el valor de la primera columna de la tabla vertical y horizontal seleccionada.
					documento_detalle = $(elemento).parents("tr").children().eq(0).html()
					console.log(documento_detalle);
					//Enviamos los datos por ajax
					$.ajax
					({
						url: "<?php echo base_url('index.php/Combustible/VerCombustible')?>",
						type: 'POST',
						dataType: 'json',
						data: {documento_detalles:documento_detalle},
					})
					.done(function(data) {
						if (data['estado']=="OK##RESULTADO##")
						{	
							//Imprimimos en una ventana nueva los archivos seleccionados
							$("#idcombustible").val(data['resultado']['idcombustible'])
							$("#editarplaca").val(data['resultado']['placa'])
							$("#editartipoc").val(data['resultado']['tcombustible'])
							$("#editarfecha").val(data['resultado']['fecha'])
							$("#editarkm").val(data['resultado']['kilometraje'])
							$("#editarprecioc").val(data['resultado']['precio'])
							$("#editarngalones").val(data['resultado']['ngalones'])
							$("#editartotalc").val(data['resultado']['total'])
							$("#editarfac").val(data['resultado']['factura'])
							//deshabilitar todos los campos
							$("#editartipoc").prop('disabled', 'true')
							$("#editarfecha").prop('disabled', 'true')
							$("#editarkm").prop('disabled', 'true')
							$("#editarprecioc").prop('disabled', 'true')
							$("#editarngalones").prop('disabled', 'true')
							$("#editarfac").prop('disabled', 'true')
							$("#editartotalc").prop('disabled', 'true')
							$("#modificar").prop('disabled', 'true')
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
					//habilita los campos que se pueden editar
					$("#habilitar_edicion").click(function(event) 
					{
						$("#editartipoc").removeAttr('disabled');
						$("#editarfecha").removeAttr('disabled');
						$("#editarkm").removeAttr('disabled');
						$("#editarprecioc").removeAttr('disabled');
						$("#editarngalones").removeAttr('disabled');
						$("#editarfac").removeAttr('disabled');
						$("#editartotalc").removeAttr('disabled');
						$("#modificar").removeAttr('disabled');
					});
				}
			// Fin Ver Detalles

        </script>
		