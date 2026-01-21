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
							<h4 class="page-title m-b-0"><a>REGISTRO DE MANTENIMIENTOS</a></a></h4>
						</li>
					</ul>
					<div class="section-body ">
						
						<div class="row mt-sm-4">
							<div class="col-12 col-md-12 col-lg-12">
								<div class="card card-primary bordes_rojos">
									<div class="padding-20">
										<!--/////////////////////////////// Tabla Mantenimientos ///////////////////////////////////////////////-->	
											<a href="<?php echo base_url('Manuales/editar Mantenimientos.pdf') ?>" target="_blank"><i class="fas fa-question-circle fa-3x icono_menu icono_ayuda"></i></a>
									
											<div class="form-row abs-center">
												<div class="ml-5">
													<form class="form-row abs-center" action="#" method="POST" id="buscarplaca">
														<div class="form-group col-md-0">
															<input class="form-control bordes_nar
															anjas" type="search" placeholder="Buscar Factura" aria-label="Search" id="input_buscador">
														</div>
													</form>
												</div>
												<div class="ml-5">
													<div class="form-group col-md-0">
														<div class="modal-footer">
															<button type="button" class="btn botones_naranjas" data-bs-toggle="modal" data-bs-target="#registromantenimiento" id="confirmar" data-bs-whatever="@mdo" onclick="listar()">
																<i class="fas fa-cloud-upload-alt"></i>
																Registrar Mantenimientos al Sistema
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
															<h4><strong>Listado de Facturas de Mantenimientos</strong></h4>
														</div>
														<div class="card-body">
															<div class="table-responsive">
																<table class="table table-striped" id="#tbl-student">
																	<thead>
																		<tr>
																			<th scope="col"><center>Registro.</center></th>
																			<th scope="col"><center>No. Factura</center></th>
																			<th scope="col"><center>Tipo</center></th>
																			<th scope="col"><center>Placa</center></th>
																			<th scope="col"><center>Fecha</center></th>
																			<th scope="col"><center>Revisado por</center></th>
																			<th scope="col"><center>Item</center></th>
																			<th scope="col"><center>cantidad</center></th>
																			<th scope="col"><center>V.unitario</center></th>
																			<th scope="col"><center>Iva</center></th>
																			<th scope="col"><center>Total</center></th>
																			<th scope="col"><center>Total Factura</center></th>
																			<th scope="col"><center>Editar Detalles</center></th>
																		</tr>
																	</thead>
																	<tbody id="tablamantenimiento">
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

        <!-- Modal Registro Mantenimientos -->
			<div class="modal fade" id="registromantenimiento" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
					<div class="modal-content ">
						<div class="modal-header">
							<h5 class="modal-title" id="staticBackdropLabel"><strong>REGISTRAR FACTURAS AL SISTEMA</strong></h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<form id="registrarmantenimiento" action="#" method="post" enctype="multipart/form-data">
                                <h4>Mantenimientos del Vehiculo</h4>
                                <hr>
								<div class="row  ">
                                    <div class="form-group mx-auto col-md-3">
										<label for="registrofacturam">Registar Numero de Factura</label>
										<input type="text" class="form-control" id="registrofacturam" required> 
									</div>
									<div class="form-group mx-auto col-md-3" >
										<label for="regitrocombustible1">Seleccione la Placa</label>
										<div id="registroplacamantenimiento"></div>
									</div>
                                    <div class="form-group mx-auto col-md-3">
										<label for="registrofechac">Seleccione la Fecha</label>
										<input type="date" class="form-control" id="registrofechac" required > 
									</div>
                                    
								</div>

                                <div class="row  ">
                                    <div class="form-group mx-auto col-md-4">
										<label for="registrotipovehiculo">Seleccione el Tipo de Vehiculo</label>
										<select  id="registrotipovehiculo" class="form-control bordes_naranjas" required>
                                            <option value="">Escoja una Opción</option>
											<option value="Recolector">Recolector</option>
											<option value="Camion">Camion</option>
											<option value="Camioneta">Camioneta</option>  
											<option value="Motocicleta">Motocicleta</option>  
										</select>	
									</div>	
									<div class="form-group mx-auto col-md-4">
										<label for="registrorevisado">Revisado Por</label>
										<input type="text" class="form-control" id="registrorevisado" required> 	
									</div>
                                    	
								</div>
                                <hr>

								<div class="row  ">
									<div class="form-group mx-auto col-md-6">
										<label for="registrodescripcion">Digite la Descripción del Item</label>
										<input type="text" class="form-control" id="registrodescripcion" required> 	
									</div>
                                    <div class="form-group mx-auto col-md-6">
										<label for="registroiva">Digite el Iva del Item</label>
										<input type="number" class="form-control" id="registroiva" step="any"> 	
									</div>
										
								</div>
                                <div class="row  ">
									<div class="form-group mx-auto col-md-3">
										<label for="registrocantidad">Digite la Cantidad</label>
										<input type="number" class="form-control" id="registrocantidad" required> 	
									</div>
									<div class="form-group mx-auto col-md-3">
										<label for="registrovunitario">Digite el Valor Unitario</label>
										<input type="number" class="form-control" id="registrovunitario" step="any" onfocusout="myFunction()" required> 	
									</div>
                                    <div class="form-group mx-auto col-md-3">
										<label for="registrovtotal">Valor Total </label>
										<input type="number" class="form-control" id="registrovtotal" step="any" required> 	
									</div>		
								</div>


								<hr>
								<div class="row">

									<div class="form-group mx-auto col-md-4">
										<label for="registrototalm">Total Factura </label>
										<input type="number" class="form-control" id="registrototalm" required> 	
									</div>
									 	
								</div>
								<hr>

								<div class="modal-footer">
                                    <button type="submit" class="btn botones_naranjas">Registrar otro Item a la Factura</button>
									<button type="button" class="btn btn-secondary" id="botonfinalizar" data-dismiss="modal">Finalizar la Factura</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		<!-- Fin Modal Registro Combustible -->

		<!-- Modal Detalles del Combustible-->	
			<div class="modal fade" id="modal_detalles_mantenimientos" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
				<div class="modal-dialog modal-xl">
					<div class="modal-content ">
						<div class="modal-header">
							<h5 class="modal-title" id="staticBackdropLabel_editar"><strong>DETALLES DEL ITEM A ACTUALIZAR</strong></h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="cerrar">
							<span aria-hidden="true">&times;</span>
							</button>
						</div>
						
						<div class="modal-body">
							<div id="documento">
								<form class="" method="POST" action="#" id="form_editar_datos">
									
									<input type="hidden" class="form-control" id="idmantenimientos" disabled >
									<hr>
									<div class="row  ">
										<div class="form-group mx-auto col-md-3">
											<label for="editarfacturam">Registar Numero de Factura</label>
											<input type="text" class="form-control" id="editarfacturam" required disabled> 
										</div>
										<div class="form-group mx-auto col-md-3" >
											<label for="editarplacamantenimiento">Seleccione la Placa</label>
											<input type="text" class="form-control" id="editarplaca" disabled> 	
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="editarfechac">Seleccione la Fecha</label>
											<input type="date" class="form-control" id="editarfechac" required disabled> 
										</div>
										
									</div>

									<div class="row  ">
										<div class="form-group mx-auto col-md-4">
											<label for="editartipovehiculo">Seleccione el Tipo de Vehiculo</label>
											<select  id="editartipovehiculo" class="form-control bordes_naranjas" required disabled>
												<option value="">Escoja una Opción</option>
												<option value="Recolector">Recolector</option>
												<option value="Camion">Camion</option>
												<option value="Camioneta">Camioneta</option>  
												<option value="Motocicleta">Motocicleta</option>  
											</select>	
										</div>	
										<div class="form-group mx-auto col-md-4">
											<label for="editarrevisado">Revisado Por</label>
											<input type="text" class="form-control" id="editarrevisado" required disabled> 	
										</div>
											
									</div>
									<hr>

									<div class="row  ">
										<div class="form-group mx-auto col-md-6">
											<label for="editardescripcion">Digite la Descripción del Item</label>
											<input type="text" class="form-control" id="editardescripcion" required disabled> 	
										</div>
										<div class="form-group mx-auto col-md-6">
											<label for="editariva">Digite el Iva del Item</label>
											<input type="number" class="form-control" id="editariva" step="any" disabled> 	
										</div>
											
									</div>
									<div class="row  ">
										<div class="form-group mx-auto col-md-3">
											<label for="editarcantidad">Digite la Cantidad</label>
											<input type="number" class="form-control" id="editarcantidad" required disabled> 	
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="editarvunitario">Digite el Valor Unitario</label>
											<input type="number" class="form-control" id="editarvunitario" step="any" onfocusout="myFunction2()" required disabled> 	
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="editarvtotal">Valor Total </label>
											<input type="number" class="form-control" id="editarvtotal" step="any" required disabled> 	
										</div>		
									</div>


									<hr>
									<div class="row">

										<div class="form-group mx-auto col-md-4">
											<label for="editartotalm">Total Factura </label>
											<input type="number" class="form-control" id="editartotalm" required disabled> 	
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
				function myFunction() 
				{
					//Guardamos en variables el valor de las cajas de texto.
					registrocantidad=($("#registrocantidad")).val();
					registrovunitario=($("#registrovunitario")).val();
                    registroiva=($("#registroiva")).val();
                    
                    if(registroiva == "")
                    {
                        //Realizamos la multiplicacion y la guardamos en una variable.
                        registrovtotal=registrocantidad*registrovunitario;
                        //Guardamos el id de la caja de texto en una variable.
                        var x = document.getElementById("registrovtotal");
                        //Imprimimos el valor de una variable en un id de caja de texto.
                        x.value = x.value.innerHTML = registrovtotal;
                        
                    }else{
                        //Realizamos la multiplicacion y la guardamos en una variable.
                        total=registrocantidad*registrovunitario;
                        registrovtotal=((total*registroiva)/100)+total;
                        //Guardamos el id de la caja de texto en una variable.
                        var x = document.getElementById("registrovtotal");
                        //Imprimimos el valor de una variable en un id de caja de texto.
                        x.value = x.value.innerHTML = registrovtotal;
                    }
					
				}
				function myFunction2() 
				{
					editarcantidad=($("#editarcantidad")).val();
					editarvunitario=($("#editarvunitario")).val();
                    editariva=($("#editariva")).val();
                    
                    if(editariva == "")
                    {
                        //Realizamos la multiplicacion y la guardamos en una variable.
                        editarvtotal=editarcantidad*editarvunitario;
                        //Guardamos el id de la caja de texto en una variable.
                        var x = document.getElementById("editarvtotal");
                        //Imprimimos el valor de una variable en un id de caja de texto.
                        x.value = x.value.innerHTML = editarvtotal;
                        
                    }else{
                        //Realizamos la multiplicacion y la guardamos en una variable.
                        total=editarcantidad*editarvunitario;
                        editarvtotal=((total*editariva)/100)+total;
                        //Guardamos el id de la caja de texto en una variable.
                        var x = document.getElementById("editarvtotal");
                        //Imprimimos el valor de una variable en un id de caja de texto.
                        x.value = x.value.innerHTML = editarvtotal;
                    }
				}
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
						Listarmantenimiento(1);
						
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
						$("#registrarmantenimiento").submit(function(event)
						{
							//Prevengo que se Cargue la Pagina.
							event.preventDefault();
							//Guardo todos los Datos del Formulario.
							datos_formulario= new FormData( $("#registrarmantenimiento")[0]);
							//Guardo en variables la informacion que viene del formulario.
							registroplaca=($("#registroplaca")).val();
                            registrofacturam=($("#registrofacturam")).val();
							registrofechac=($("#registrofechac")).val();
                            registrotipovehiculo=($("#registrotipovehiculo")).val();
                            registrorevisado=($("#registrorevisado")).val();
                            registrodescripcion=($("#registrodescripcion")).val();
                            registrocantidad=($("#registrocantidad")).val();
                            registroiva=($("#registroiva")).val();
                            registrovunitario=($("#registrovunitario")).val();
                            registrovtotal=($("#registrovtotal")).val();
							registrototalm=($("#registrototalm")).val();
							
							
							//Agregamos la variable al FormData para enviarla por php
							datos_formulario.append('registroplaca',registroplaca);
                            datos_formulario.append('registrofacturam',registrofacturam);
							datos_formulario.append('registrofechac',registrofechac);
                            datos_formulario.append('registrotipovehiculo',registrotipovehiculo);
                            datos_formulario.append('registrorevisado',registrorevisado);
                            datos_formulario.append('registrodescripcion',registrodescripcion);
                            datos_formulario.append('registrocantidad',registrocantidad);
                            datos_formulario.append('registroiva',registroiva);
                            datos_formulario.append('registrovunitario',registrovunitario);
                            datos_formulario.append('registrovtotal',registrovtotal);
							datos_formulario.append('registrototalm',registrototalm);
							
							//Creo la Extructura ajax para el Envio y Recibo de Información.
							$.ajax({
								//Envio los datos al Controlador.
								url: '<?php echo base_url('index.php/Mantenimientos/RegistrarMantenimiento'); ?>',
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
                                    console.log(resultado);
									//Envio un Mensaje de Error Cuando la Factura ya este Registrada en el Sistema.
									Swal.fire
									({
										icon: 'error',
										title: 'Error!',
										text: 'Error al Registrar la Informacion al Sistema!',
									})
								}else{
									if(resultado['estado'] == "REGISTRADO") 
									{	
										//deshabilitamos cajas de input
										$("#registrofacturam").prop('disabled', 'true');
										$("#registroplaca").prop('disabled', 'true');
										$("#registrofechac").prop('disabled', 'true');
										$("#registrotipovehiculo").prop('disabled', 'true');
										$("#registrorevisado").prop('disabled', 'true');
										$("#registrototalm").prop('disabled', 'true');
										                                        
										//Limpiamos las cajas del texto del Modal
										registroiva=($("#registroiva")).val("");
										registrocantidad=($("#registrocantidad")).val("");
										registrovunitario=($("#registrovunitario")).val("");
										registrovtotal=($("#registrovtotal")).val("");
										//Envio un Mensaje Cuando se Registre la Información al Sistema.
                                        console.log(resultado);
										Swal.fire
										({
											icon: 'success',
											title: 'Exito!',
											text: 'Factura/Item Registrado en el Sistema!',
										})
										//Limpiamos la tabla
										$("#tablamantenimiento").html(" ");
										//recargamos la informacion de la base de datos actualizada
										Listarmantenimiento(1);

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
							//habilita los campos que se pueden editar
							$("#botonfinalizar").click(function(event) 
							{
								$("#registrofacturam").removeAttr('disabled');
								$("#registroplaca").removeAttr('disabled');
								$("#registrofechac").removeAttr('disabled');
								$("#registrotipovehiculo").removeAttr('disabled');
								$("#registrorevisado").removeAttr('disabled');
								$("#registrototalm").removeAttr('disabled');

								//Limpiamos las cajas del texto del Modal
								registrofacturam=($("#registrofacturam")).val("");
								registroplaca=($("#registroplaca")).val("");
								registrofechac=($("#registrofechac")).val("");
								registrotipovehiculo=($("#registrotipovehiculo")).val("");
								registrorevisado=($("#registrorevisado")).val("");
								registrototalm=($("#registrototalm")).val("");
								registroiva=($("#registroiva")).val("");
								registrocantidad=($("#registrocantidad")).val("");
								registrovunitario=($("#registrovunitario")).val("");
								registrovtotal=($("#registrovtotal")).val("");
								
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
							idmantenimientos=($("#idmantenimientos")).val();
                            editardescripcion=($("#editardescripcion")).val();
                            editarcantidad=($("#editarcantidad")).val();
                            editariva=($("#editariva")).val();
                            editarvunitario=($("#editarvunitario")).val();
                            editarvtotal=($("#editarvtotal")).val();
							editartotalm=($("#editartotalm")).val();
							
							//Agregamos la variable al FormData para enviarla por php
							datos_formulario.append('idmantenimientos',idmantenimientos);
							datos_formulario.append('editardescripcion',editardescripcion);
							datos_formulario.append('editarcantidad',editarcantidad);
							datos_formulario.append('editariva',editariva);
							datos_formulario.append('editarvunitario',editarvunitario);
							datos_formulario.append('editarvtotal',editarvtotal);
							datos_formulario.append('editartotalm',editartotalm);
							
							
							//Creo la Extructura ajax para el Envio y Recibo de Información.
							$.ajax
							({
								//Envio los datos al Controlador.
								url: '<?php echo base_url('index.php/Mantenimientos/EditarCombustible'); ?>',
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
									$("#idmantenimientos").val("");
									$("#editardescripcion").val("");
									$("#editarcantidad").val("");
									$("#editariva").val("");
									$("#editarvunitario").val("");
									$("#editarvtotal").val("");
									$("#editartotalm").val("");

									//Envio un Mensaje Cuando la Información este actualizada.
									Swal.fire
									({
										icon: 'success',
										title: 'Exito!',
										text: 'Información Actualizada con Exito!',
									})
									//Escondemos el modal
									$("#modal_detalles_mantenimientos").modal("hide")
									//Limpiamos la tabla
									$("#tablamantenimiento").html(" ")
									//recargamos la informacion de la base de datos actualizada
									Listarmantenimiento(1) 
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
				function Listarmantenimiento(paginaactual)
				{
					// la pagina actual siempre sera inicializada en 1
					pagina_actual = paginaactual
					$.ajax
					({
						url: "<?php echo base_url('index.php/Mantenimientos/ListarMantenimientos')?>",
						type: 'POST',
						dataType: 'json',
						data: {pagina:pagina_actual},
					})
					.done(function(data) 
					{
						if (data['estado'] == "OK##ENCONTRADOS")
						{
							$("#tablamantenimiento").html("");
							texto = "";
							for (var i = 0; i < data['resultado'].length; i++)
							{
								texto += '<tr>'
								texto += '<td>'
								texto += data['resultado'][i]['idmantenimientos']
								texto += '</b>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['facturam']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['tipo']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['placa']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['fecha']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['revisado']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['detalle']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['cantidad']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+'$ '+data['resultado'][i]['vunitario']+' ='+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['iva']+' %'+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+'$ '+data['resultado'][i]['vtotal']+' ='+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+'$ '+data['resultado'][i]['totalfactura']+' ='+'</center>'
								texto += '</td>'		
								texto +=  '<td>'
								texto +=  '<center>'
								<?php
									if( (session('tipo')=="Administrador") || (session('tipo')=="Administrador") || (session('permisos')=="editarconductor"))
									{
								?>
										texto +=  '<button  class="btn2 botones_naranjas" title="Modificar" data-bs-toggle="modal" data-bs-target="#modal_detalles_mantenimientos" id="confirmar" data-bs-whatever="@mdo" onclick="verDetalles(this)  ">'
										texto +=  '<i class="fas fa-edit"></i>'
										texto +=  '</button>'
								<?php
									}
								?>
								texto +=   '</center>'
								texto +=   '</td>'	
							}
							$("#tablamantenimiento").append(texto)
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
						url: "<?php echo base_url('index.php/Mantenimientos/ListarPlaca')?>",
						type: 'POST',
						dataType: 'json',
						data: {},
					})
					.done(function(data) 
					{
						if (data['estado'] == "OK##ENCONTRADOS")
						{
							//limpiamos lo que exista en el id registro conductores
							$("#registroplacamantenimiento").html("");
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

							$("#registroplacamantenimiento").append(texto)
							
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

			// Funcion que Consulta una Plata y la Lista en la Tablar
				function Buscador() 
				{
					buscador = $("#input_buscador").val();
					if (buscador!="")
					{
						$.ajax
						({
							url: '<?php echo base_url('index.php/Mantenimientos/ConsultarBuscador')?>',
							type: 'POST',
							dataType: 'json',
							data: {buscar:buscador},
						})
						.done(function(datos) 
						{
							if (datos['estado'] == "##OK##ENCONTRADO") 
							{
								$("#tablamantenimiento").html("");
								texto = "";
								for (var i = 0; i < datos['resultado'].length; i++)
							{


								texto += '<tr>'
								texto += '<td>'
								texto += datos['resultado'][i]['idmantenimientos']
								texto += '</b>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['facturam']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['tipo']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['placa']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['fecha']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['revisado']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['detalle']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['cantidad']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+'$ '+datos['resultado'][i]['vunitario']+' ='+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['iva']+' %'+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+'$ '+datos['resultado'][i]['vtotal']+' ='+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+'$ '+datos['resultado'][i]['totalfactura']+' ='+'</center>'
								texto += '</td>'		
								texto +=  '<td>'
								texto +=  '<center>'
								<?php
									if( (session('tipo')=="Administrador") || (session('tipo')=="Administrador") || (session('permisos')=="editarconductor"))
									{
								?>
										texto +=  '<button  class="btn2 botones_naranjas" title="Modificar" data-bs-toggle="modal" data-bs-target="#modal_detalles_mantenimientos" id="confirmar" data-bs-whatever="@mdo" onclick="verDetalles(this)  ">'
										texto +=  '<i class="fas fa-edit"></i>'
										texto +=  '</button>'
								<?php
									}
								?>
								texto +=   '</center>'
								texto +=   '</td>'	
							}
								$("#tablamantenimiento").append(texto)
								
							}
							else
							{
								Listarmantenimiento(1)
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
						Listarmantenimiento(1)
					}
				}
			// Fin Función Consultar

			// Ver Detalles del Combustible
				function verDetalles(elemento)
				{
					//Guadamos el valor de la primera columna de la tabla vertical y horizontal seleccionada.
					documento_detalle = $(elemento).parents("tr").children().eq(0).html()
					//Enviamos los datos por ajax
					$.ajax
					({
						url: "<?php echo base_url('index.php/Mantenimientos/VerMantenimientos')?>",
						type: 'POST',
						dataType: 'json',
						data: {documento_detalles:documento_detalle},
					})
					.done(function(data) {
						if (data['estado']=="OK##RESULTADO##")
						{	
							//Imprimimos en una ventana nueva los archivos seleccionados
							$("#idmantenimientos").val(data['resultado']['idmantenimientos'])
							$("#editarplaca").val(data['resultado']['placa'])
							$("#editarfacturam").val(data['resultado']['facturam'])
							$("#editarfechac").val(data['resultado']['fecha'])
							$("#editartipovehiculo").val(data['resultado']['tipo'])
							$("#editarrevisado").val(data['resultado']['revisado'])
							$("#editardescripcion").val(data['resultado']['detalle'])
							$("#editarcantidad").val(data['resultado']['cantidad'])
							$("#editariva").val(data['resultado']['iva'])
							$("#editarvunitario").val(data['resultado']['vunitario'])
							$("#editarvtotal").val(data['resultado']['vtotal'])
							$("#editartotalm").val(data['resultado']['totalfactura'])

							//deshabilitar todos los campos
							$("#editardescripcion").prop('disabled', 'true')
							$("#editarcantidad").prop('disabled', 'true')
							$("#editariva").prop('disabled', 'true')
							$("#editarvunitario").prop('disabled', 'true')
							$("#editarvtotal").prop('disabled', 'true')
							$("#editartotalm").prop('disabled', 'true')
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
						$("#editardescripcion").removeAttr('disabled');
						$("#editarcantidad").removeAttr('disabled');
						$("#editariva").removeAttr('disabled');
						$("#editarvunitario").removeAttr('disabled');
						$("#editarvtotal").removeAttr('disabled');
						$("#editartotalm").removeAttr('disabled');
						$("#modificar").removeAttr('disabled');
					});
				}
			// Fin Ver Detalles

        </script>
		