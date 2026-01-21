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
							<h4 class="page-title m-b-0"><a>REGISTRO DE VEHÍCULOS</a></a></h4>
						</li>
					</ul>
					<div class="section-body ">
						
						<div class="row mt-sm-4">
							<div class="col-12 col-md-12 col-lg-12">
								<div class="card card-primary bordes_rojos">
									<div class="padding-20">
										<!--/////////////////////////////// TABLA VEHICULOS ///////////////////////////////////////////////-->	
											<a href="<?php echo base_url('Manuales/editar vehiculos.pdf') ?>" target="_blank"><i class="fas fa-question-circle fa-3x icono_menu icono_ayuda"></i></a>
									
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
															<button type="button" class="btn botones_naranjas" data-bs-toggle="modal" data-bs-target="#registrovehiculos" id="confirmar" data-bs-whatever="@mdo">
																<i class="fas fa-cloud-upload-alt"></i>
																Registrar Vehículos al Sistema
															</button>
															
														</div>
													</div>
												</div>
												<!-- Validamos los permisos para acceder a esta opción -->
											</div>
											<div class="alert alert-danger" role="alert" id="alerta1">
												NO SE ENCONTRO EL VEHÍCULO
											</div>
											<div class="tab-pane fade show active bordes_rojos" id="about" role="tabpanel" aria-labelledby="home-tab2">
												<div class="col-md-12 " id="contenedor_tabla">
													<div class="card">
														<div class="card-header">
															<h4><strong>Estado de Vehículos</strong></h4>
														</div>
														<div class="card-body">
															<div class="table-responsive">
																<table class="table table-striped" id="#tbl-student">
																	<tr>
																	<thead>
																		<th scope="col"><center>No.</center></th>
																			<th scope="col"><center>Placa</center></th>
																			<th scope="col"><center>Seccion</center></th>
																			<th scope="col"><center>Clase</center></th>
																			<th scope="col"><center>Capacidad</center></th>
																			<th scope="col"><center>Vencimiento del Soat</center></th>
																			<th scope="col"><center>Vencimiento Tecnomécanica</center></th>
																			<th scope="col"><center>Vencimiento Impuestos</center></th>
																			<th scope="col"><center>estado</center></th>
																			<th scope="col"><center>Ver y Editar Detalles</center></th>
																		</tr>
																	<thead>
																	<tbody id="tablavehiculos">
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
										<!--/////////////////////////////// FIN TABLA VEHICULOS ///////////////////////////////////////////////-->					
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

        <!-- Modal Registro Vehiculos -->
			<div class="modal fade" id="registrovehiculos" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
					<div class="modal-content ">
						<div class="modal-header">
							<h5 class="modal-title" id="staticBackdropLabel"><strong>REGISTRAR VEHÍCULOS AL SISTEMA</strong></h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<form id="registrarvehiculo" action="#" method="post" enctype="multipart/form-data">
                                <h4>Ficha Técnica del Vehículo</h4>
                                <hr>
								<div class="row">
									<div class="form-group mx-auto col-md-3 ">
										<label for="modelo">Seleccione La Tarjeta de Propiedad (pdf):</label>
										<input type="file" name="seleccionartp" id="seleccionartp" required>
									</div>
									<div class="form-group mx-auto col-md-3">
									    <label for="doc">Seleccione el Soat (pdf):</label>
										<input type="file" name="seleccionarsoat" id="seleccionarsoat" required>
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
                                    <div class="form-group mx-auto col-md-3 ">
										<label for="modelo">Seleccione La Tecnomecánica (pdf):</label>
										<input type="file" name="seleccionarrt" id="seleccionarrt" required>
									</div>		
								</div>
                                <div class="row">
									<div class="form-group mx-auto col-md-3 ">
										<label for="modelo">Seleccione Los Impuestos (pdf):</label>
										<input type="file" name="seleccionarimp" id="seleccionarimp"  required>
									</div>
									<div class="form-group mx-auto col-md-3">
									    <label for="doc">Seleccione la Foto Frontal (PNG):</label>
										<input type="file" name="seleccionarff" id="seleccionarff" required>
									</div>
                                    <div class="form-group mx-auto col-md-3 ">
										<label for="modelo">Seleccione La Foto Lateral  (png):</label>
										<input type="file" name="seleccionarfl" id="seleccionarfl"  required>
									</div>	
								</div>
								<div class="row  ">
									<div class="form-group mx-auto col-md-3">
										<label for="registropropietario">Propietario del Vehiculo</label>
										<input type="text" class="form-control" id="registropropietario" required> 			
									</div>
									<div class="form-group mx-auto col-md-3">
										<label for="registroid">Identificación Interna</label>
										<input type="text" class="form-control" id="registroid" required > 
									</div>
                                    <div class="form-group mx-auto col-md-3">
										<label for="registrotp">Tarjeta de Propiedad No.</label>
										<input type="text" class="form-control" id="registrotp" required > 
									</div>
								</div>
								<div class="row  ">
									<div class="form-group mx-auto col-md-3">
										<label for="registrovsoat">Vencimiento del Soat</label>
										<input type="date" class="form-control" id="registrovsoat"required > 	
									</div>
									<div class="form-group mx-auto col-md-3">
										<label for="registrovtm">Vencimiento Tecno-mecánica</label>
										<input type="date" class="form-control" id="registrovtm"required > 	
									</div>
                                    <div class="form-group mx-auto col-md-3">
										<label for="registrovimpuesto">Vencimiento de los Impuestos </label>
										<input type="date" class="form-control" id="registrovimpuesto"required > 	
									</div>		
								</div>
								<div class="row  ">
                                    <div class="form-group mx-auto col-md-3">
										<label for="registroestado">Registrar Estado</label>
										<select  id="registroestado" class="form-control bordes_naranjas" required >
										<option value="">Seleccione una Opción</option>
											<option value="Activo">Activo</option>
											<option value="Inactivo">Inactivo</option> 
											<option value="Mantenimiento">Mantenimiento</option> 
										</select>	
									</div>
                                    <div class="form-group mx-auto col-md-3">
										<label for="registroseccion">Registrar Seccion</label>
										<select  id="registroseccion" class="form-control bordes_naranjas" >
											<option value="Aseo">Aseo</option>
											<option value="Acueducto">Acueducto</option>
											<option value="Alcantarillado">Alcantarillado</option>  
										</select>	
									</div>
                                    <div class="form-group mx-auto col-md-3">
										<label for="registroclase">Registrar Clase</label>
										<select  id="registroclase" class="form-control bordes_naranjas"  >
											<option value="recolector">Recolector</option>
											<option value="Camion">camion</option>
											<option value="Camioneta">Camioneta</option>  
                                            <option value="Motocicleta">Motocicleta</option> 
											<option value="Volqueta">Volqueta</option> 
										</select>	
									</div>											
								</div>
								<div class="row  ">
                                    <div class="form-group mx-auto col-md-3">
									    <label for="registroplaca">Registrar Placa</label>
										<input type="text" class="form-control" id="registroplaca" > 	
									</div>
                                    <div class="form-group mx-auto col-md-3">
									    <label for="registromodelo">Registrar Modelo</label>
										<input type="text" class="form-control" id="registromodelo" > 	
									</div>
                                    <div class="form-group mx-auto col-md-3">
										<label for="registromarca">Registrar Marca</label>
										<input type="text" class="form-control" id="registromarca" > 	
									</div>		
								</div>
                                <div class="row  ">
                                    <div class="form-group mx-auto col-md-3">
									    <label for="registrocolor">Registrar Color</label>
										<input type="text" class="form-control" id="registrocolor" > 	
									</div>
                                    <div class="form-group mx-auto col-md-3">
									    <label for="registrocapacidad">Registrar Capacidad</label>
										<input type="text" class="form-control" id="registrocapacidad" > 	
									</div>
                                    <div class="form-group mx-auto col-md-3">
										<label for="registrocilindraje">Registrar Cilindraje</label>
										<input type="text" class="form-control" id="registrocilindraje" > 	
									</div>		
								</div>
                                <div class="row  ">
                                    <div class="form-group mx-auto col-md-3">
									    <label for="registrocombustible">Registrar Combustible</label>
										<input type="text" class="form-control" id="registrocombustible" > 	
									</div>
                                    <div class="form-group mx-auto col-md-3">
									    <label for="registroavaluo">Registrar Avaluo</label>
										<input type="text" class="form-control" id="registroavaluo" > 	
									</div>
                                    <div class="form-group mx-auto col-md-3">
										<label for="registrotcaja">Registrar Tipo de Caja</label>
										<input type="text" class="form-control" id="registrotcaja" > 	
									</div>		
								</div>
                                <div class="row  ">
                                    <div class="form-group mx-auto col-md-3">
									    <label for="registronmotor">Registrar Numero del Motor</label>
										<input type="text" class="form-control" id="registronmotor" > 	
									</div>
                                    <div class="form-group mx-auto col-md-3">
									    <label for="registronserie">Registrar Numero de Serie</label>
										<input type="text" class="form-control" id="registronserie" > 	
									</div>
                                    <div class="form-group mx-auto col-md-3">
										<label for="registronchasis">Registrar Numero de Chasis</label>
										<input type="text" class="form-control" id="registronchasis" > 	
									</div>		
								</div>
								<div class="row  ">
									<div class="form-group mx-auto col-md-10" >
									<label for="regitroconductores1">Asignar un Conductor al Vehiculo</label>
									<div id="registroconductores"></div>
										
										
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
		<!-- Fin Modal Registro Vehiculos -->

		<!-- Modal Detalles del Vehiculo -->	
			<div class="modal fade" id="modal_detalles_vehiculos" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
				<div class="modal-dialog modal-xl">
					<div class="modal-content ">
						<div class="modal-header">
							<h5 class="modal-title" id="staticBackdropLabel_editar"><strong>DETALLES DEL VEHÍCULO A ACTUALIZAR</strong></h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close" id="cerrar">
							<span aria-hidden="true">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<div id="documento">
								<form class="" method="POST" action="#" id="form_editar_datos">
								
									<input type="hidden" class="form-control" id="idvehiculos" disabled>
									<h4>Ficha Técnica del Vehículo</h4>
									<hr>
									<div class="row">
										<div class="form-group mx-auto col-md-3 ">
											<label for="modelo">Seleccione La Tarjeta de Propiedad (pdf):</label>
											<input type="file" name="editartp" id="editartp" >
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="doc">Seleccione el Soat (pdf):</label>
											<input type="file" name="editarsoat" id="editarsoat">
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
										<div class="form-group mx-auto col-md-3 ">
											<label for="modelo">Seleccione La Tecnomecánica (pdf):</label>
											<input type="file" name="editarrt" id="editarrt" >
										</div>		
									</div>
									<div class="row">
										<div class="form-group mx-auto col-md-3 ">
											<label for="modelo">Seleccione Los Impuestos (pdf):</label>
											<input type="file" name="editarsi" id="editarsi" >
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="doc">Seleccione la Foto Frontal (pdf):</label>
											<input type="file" name="editarff" id="editarff">
										</div>
										<div class="form-group mx-auto col-md-3 ">
											<label for="modelo">Seleccione La Foto Lateral  (pdf):</label>
											<input type="file" name="editarfl" id="editarfl" >
										</div>	
									</div>
									
									<div class="row  ">
										<div class="form-group mx-auto col-md-3">
											<label for="registropropietario">Propietario del Vehiculo</label>
											<input type="text" class="form-control" id="editarpropietario"> 			
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="registroid">Identificación Interna</label>
											<input type="text" class="form-control" id="editarid"> 
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="editartp">Tarjeta de Propiedad No.</label>
											<input type="text" class="form-control" id="editartpropiedad"> 
										</div>
									</div>
									<div class="row  ">
										<div class="form-group mx-auto col-md-3">
											<label for="registrovsoat">Vencimiento del Soat</label>
											<input type="date" class="form-control" id="editarvsoat" > 	
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="registrovtm">Vencimiento Tecno-mecánica</label>
											<input type="date" class="form-control" id="editarvtm" > 	
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="registrovimpuesto">Vencimiento de los Impuestos </label>
											<input type="date" class="form-control" id="editarvimpuesto" > 	
										</div>		
									</div>
									<div class="row  ">
										<div class="form-group mx-auto col-md-3">
											<label for="editarestado">Editar Estado</label>
											<select  id="editarestado" class="form-control bordes_naranjas">
												<option value="Activo">Activo</option>
												<option value="Inactivo">Inactivo</option> 
												<option value="Mantenimiento">Mantenimiento</option>  
											</select>		
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="editarseccion">Editar Seccion</label>
											<select  id="editarseccion" class="form-control bordes_naranjas" >
												<option value="Aseo">Aseo</option>
												<option value="Acueducto">Acueducto</option>
												<option value="Alcantarillado">Alcantarillado</option>  
											</select>	
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="editarclase">Editar Clase</label>
											<select  id="editarclase" class="form-control bordes_naranjas"  >
												<option value="Recolector">Recolector</option>
												<option value="Camion">Camion</option>
												<option value="Camioneta">Camioneta</option>  
												<option value="Motocicleta">Motocicleta</option> 
												<option value="Volqueta">Volqueta</option>  
											</select>	
										</div>											
									</div>
									<div class="row  "> 
										<div class="form-group mx-auto col-md-3">
											<label for="registroplaca">Registrar Placa</label>
											<input type="text" class="form-control" id="editarplaca" disabled > 	
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="registromodelo">Registrar Modelo</label>
											<input type="text" class="form-control" id="editarmodelo" > 	
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="registromarca">Registrar Marca</label>
											<input type="text" class="form-control" id="editarmarca" > 	
										</div>		
									</div>
									<div class="row  ">
										<div class="form-group mx-auto col-md-3">
											<label for="registrocolor">Registrar Color</label>
											<input type="text" class="form-control" id="editarcolor" > 	
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="registrocapacidad">Registrar Capacidad</label>
											<input type="text" class="form-control" id="editarcapacidad" > 	
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="registrocilindraje">Registrar Cilindraje</label>
											<input type="text" class="form-control" id="editarcilindraje" > 	
										</div>		
									</div>
									<div class="row  ">
										<div class="form-group mx-auto col-md-3">
											<label for="registrocombustible">Registrar Combustible</label>
											<input type="text" class="form-control" id="editarcombustible" > 	
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="registroavaluo">Registrar Avaluo</label>
											<input type="text" class="form-control" id="editaravaluo" > 	
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="registrotcaja">Registrar Tipo de Caja</label>
											<input type="text" class="form-control" id="editartcaja" > 	
										</div>		
									</div>
									<div class="row  ">
										<div class="form-group mx-auto col-md-3">
											<label for="registronmotor">Registrar Numero del Motor</label>
											<input type="text" class="form-control" id="editarnmotor" > 	
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="registronserie">Registrar Numero de Serie</label>
											<input type="text" class="form-control" id="editarnserie" > 	
										</div>
										<div class="form-group mx-auto col-md-3">
											<label for="registronchasis">Registrar Numero de Chasis</label>
											<input type="text" class="form-control" id="editarnchasis" > 	
										</div>		
									</div>
									<div class="row  ">
										
											
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
										<button type="submit" class="btn botones_naranjas">Modificar</button>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
        <!-- Fin Modal Detalles Vehiculo -->


        <script >
            $(document).ready(function () 
			{
				$("#alerta1").hide();
				//FUNCIONES QUE SE EJECUTAN SEGUN SE HAYA TERMINADO DE CARGAR LA VISTA
					ConsultarVehiculos(1);
					ConsultarConductores();
					// eventos que activan el buscador 
                        $("#buscarplaca").submit(function(event) {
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
				// Registrar Vehiculos
					$("#registrarvehiculo").submit(function(event)
					{
						//Prevengo que se Cargue la Pagina.
						event.preventDefault();
						//Guardo todos los Datos del Formulario.
						datos_formulario= new FormData( $("#registrarvehiculo")[0]);
                        //Guardo en variables la informacion que viene del formulario.
						registropropietario=($("#registropropietario")).val();
                        registroid=($("#registroid")).val();
                        registrotp=($("#registrotp")).val();
                        registrovsoat=($("#registrovsoat")).val();
                        registrovtm=($("#registrovtm")).val();
                        registrovimpuesto=($("#registrovimpuesto")).val();
						registroestado=($("#registroestado")).val();
						registroseccion=($("#registroseccion")).val();
						registroclase=($("#registroclase")).val();
						registroplaca=($("#registroplaca")).val();
						registromodelo=($("#registromodelo")).val();
						registromarca=($("#registromarca")).val();
						registrocolor=($("#registrocolor")).val();
						registrocapacidad=($("#registrocapacidad")).val();
						registrocilindraje=($("#registrocilindraje")).val();
						registrocombustible=($("#registrocombustible")).val();
						registroavaluo=($("#registroavaluo")).val();
						registrotcaja=($("#registrotcaja")).val();
						registronmotor=($("#registronmotor")).val();
						registronserie=($("#registronserie")).val();
						registronchasis=($("#registronchasis")).val();
						registroconductores1=($("#registroconductores1")).val();
												
						//Agregamos la variable al FormData para enviarla por php
						datos_formulario.append('registropropietario',registropropietario);
                        datos_formulario.append('registroid',registroid);
                        datos_formulario.append('registrotp',registrotp);
                        datos_formulario.append('registrovsoat',registrovsoat);
                        datos_formulario.append('registrovtm',registrovtm);
                        datos_formulario.append('registrovimpuesto',registrovimpuesto);
						datos_formulario.append('registroestado',registroestado);
						datos_formulario.append('registroseccion',registroseccion);
						datos_formulario.append('registroclase',registroclase);
						datos_formulario.append('registroplaca',registroplaca);
						datos_formulario.append('registromodelo',registromodelo);
						datos_formulario.append('registromarca',registromarca);
						datos_formulario.append('registrocolor',registrocolor);
						datos_formulario.append('registrocapacidad',registrocapacidad);
						datos_formulario.append('registrocilindraje',registrocilindraje);
						datos_formulario.append('registrocombustible',registrocombustible);
						datos_formulario.append('registroavaluo',registroavaluo);
						datos_formulario.append('registrotcaja',registrotcaja);
						datos_formulario.append('registronmotor',registronmotor);
						datos_formulario.append('registronserie',registronserie);
						datos_formulario.append('registronchasis',registronchasis);
						datos_formulario.append('registroconductores1',registroconductores1);
						
						//Creo la Extructura ajax para el Envio y Recibo de Información.
						$.ajax({
							//Envio los datos al Controlador.
							url: '<?php echo base_url('index.php/Vehiculos/Registrarvehiculo'); ?>',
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
									text: 'La Placa ya se Encuentra Registrada en el Sistema!',
								})

							}else{
								if (resultado['estado'] == "REGISTRADO")  
								{
									//Limpiamos las cajas de texto del modal
									seleccionartp=($("#seleccionartp")).val("");
									registropropietario=($("#registropropietario")).val("");
									registroid=($("#registroid")).val("");
									registrotp=($("#registrotp")).val("");
									registrovsoat=($("#registrovsoat")).val("");
									registrovtm=($("#registrovtm")).val("");
									registrovimpuesto=($("#registrovimpuesto")).val("");
									registroestado=($("#registroestado")).val("");
									registroseccion=($("#registroseccion")).val("");
									registroclase=($("#registroclase")).val("");
									registroplaca=($("#registroplaca")).val("");
									registromodelo=($("#registromodelo")).val("");
									registromarca=($("#registromarca")).val("");
									registrocolor=($("#registrocolor")).val("");
									registrocapacidad=($("#registrocapacidad")).val("");
									registrocilindraje=($("#registrocilindraje")).val("");
									registrocombustible=($("#registrocombustible")).val("");
									registroavaluo=($("#registroavaluo")).val("");
									registrotcaja=($("#registrotcaja")).val("");
									registronmotor=($("#registronmotor")).val("");
									registronserie=($("#registronserie")).val("");
									registronchasis=($("#registronchasis")).val("");
									registroconductores1=($("#registroconductores1")).val("");
							
									datos_formulario.append('seleccionartp',seleccionartp);
									datos_formulario.append('registropropietario',registropropietario);
									datos_formulario.append('registroid',registroid);
									datos_formulario.append('registrotp',registrotp);
									datos_formulario.append('registrovsoat',registrovsoat);
									datos_formulario.append('registrovtm',registrovtm);
									datos_formulario.append('registrovimpuesto',registrovimpuesto);
									datos_formulario.append('registroestado',registroestado);
									datos_formulario.append('registroseccion',registroseccion);
									datos_formulario.append('registroclase',registroclase);
									datos_formulario.append('registroplaca',registroplaca);
									datos_formulario.append('registromodelo',registromodelo);
									datos_formulario.append('registromarca',registromarca);
									datos_formulario.append('registrocolor',registrocolor);
									datos_formulario.append('registrocapacidad',registrocapacidad);
									datos_formulario.append('registrocilindraje',registrocilindraje);
									datos_formulario.append('registrocombustible',registrocombustible);
									datos_formulario.append('registroavaluo',registroavaluo);
									datos_formulario.append('registrotcaja',registrotcaja);
									datos_formulario.append('registronmotor',registronmotor);
									datos_formulario.append('registronserie',registronserie);
									datos_formulario.append('registronchasis',registronchasis);
									datos_formulario.append('registroconductores1',registroconductores1);

									console.log(resultado)
									//Envio un Mensaje Cuando el Documento se halla subido al Sistema.
									Swal.fire
									({
										icon: 'success',
										title: 'Exito!',
										text: 'Vehículo Realizado con Exito!',
									})
									//Escondemos el modal
									$("#registrovehiculos").modal("hide");
									//Limpiamos la tabla
									$("#tablavehiculos").html(" ");
									//recargamos la informacion de la base de datos actualizada
									ConsultarVehiculos(1);
								}else{
									console.log(resultado)
									//Envio un Mensaje Cuando no se Cargue el Manual.
									Swal.fire
									({
										icon: 'error',
										title: 'Error!',
										text: 'No se Puede Registrar el Vehículo! Valida la Extencion de la Imagen debe ser .pdf',
									})
								}
							}
						});
					});    
				// Fin Registrar Vehiculos

				// Editar vehiculos
					$("#form_editar_datos").submit(function(event) 
					{
						//Prevengo que se Cargue la Pagina.
						event.preventDefault();
						//Guardo todos los Datos del Formulario.
						datos_formulario= new FormData( $("#form_editar_datos")[0]);
						//Guardo en variables la informacion que viene del formulario.
						idvehiculos=($("#idvehiculos")).val();
						editarpropietario=($("#editarpropietario")).val();
                        editarid=($("#editarid")).val();
                        editartpropiedad=($("#editartpropiedad")).val();
                        editarvsoat=($("#editarvsoat")).val();
                        editarvtm=($("#editarvtm")).val();
                        editarvimpuesto=($("#editarvimpuesto")).val();
						editarestado=($("#editarestado")).val();
						editarseccion=($("#editarseccion")).val();
						editarclase=($("#editarclase")).val();
						editarplaca=($("#editarplaca")).val();
						editarmodelo=($("#editarmodelo")).val();
						editarmarca=($("#editarmarca")).val();
						editarcolor=($("#editarcolor")).val();
						editarcapacidad=($("#editarcapacidad")).val();
						editarcilindraje=($("#editarcilindraje")).val();
						editarcombustible=($("#editarcombustible")).val();
						editaravaluo=($("#editaravaluo")).val();
						editartcaja=($("#editartcaja")).val();
						editarnmotor=($("#editarnmotor")).val();
						editarnserie=($("#editarnserie")).val();
						editarnchasis=($("#editarnchasis")).val();
						console.log(editarmarca);
						//Agregamos la variable al FormData para enviarla por php
						datos_formulario.append('idvehiculos',idvehiculos);
						datos_formulario.append('editarpropietario',editarpropietario);
                        datos_formulario.append('editarid',editarid);
                        datos_formulario.append('editartpropiedad',editartpropiedad);
                        datos_formulario.append('editarvsoat',editarvsoat);
                        datos_formulario.append('editarvtm',editarvtm);
                        datos_formulario.append('editarvimpuesto',editarvimpuesto);
						datos_formulario.append('editarestado',editarestado);
						datos_formulario.append('editarseccion',editarseccion);
						datos_formulario.append('editarclase',editarclase);
						datos_formulario.append('editarplaca',editarplaca);
						datos_formulario.append('editarmodelo',editarmodelo);
						datos_formulario.append('editarmarca',editarmarca);
						datos_formulario.append('editarcolor',editarcolor);
						datos_formulario.append('editarcapacidad',editarcapacidad);
						datos_formulario.append('editarcilindraje',editarcilindraje);
						datos_formulario.append('editarcombustible',editarcombustible);
						datos_formulario.append('editaravaluo',editaravaluo);
						datos_formulario.append('editartcaja',editartcaja);
						datos_formulario.append('editarnmotor',editarnmotor);
						datos_formulario.append('editarnserie',editarnserie);
						datos_formulario.append('editarnchasis',editarnchasis);
						//Creo la Extructura ajax para el Envio y Recibo de Información.
						$.ajax
						({
							//Envio los datos al Controlador.
							url: '<?php echo base_url('index.php/Vehiculos/EditarVehiculos'); ?>',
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
								$("#idvehiculos").val("");
								$("#editarpropietario").val("");
								$("#editarid").val("");
								$("#editarpropiedad").val("");
								$("#editarvsoat").val("");
								$("#editarvtm").val("");
								$("#editarvimpuesto").val("");
								$("#editarestado").val("");
								$("#editarclase").val("");
								$("#editarplaca").val("");
								$("#editarmodelo").val("");
								$("#editarmarca").val("");
								$("#editarcolor").val("");
								$("#editarcapacidad").val("");
								$("#editarcilindraje").val("");
								$("#editarcombustible").val("");
								$("#editaravaluo").val("");
								$("#editartcaja").val("");
								$("#editarnmotor").val("");
								$("#editarnserie").val("");
								$("#editarnchasis").val("");
								$("#editartp").val("");
								$("#editarsoat").val("");
								$("#editarrt").val("");
								$("#editarsi").val("");
								$("#editarff").val("");
								$("#editarfl").val("");

								//Envio un Mensaje Cuando la Información este actualizada.
								console.log(resultado);
								Swal.fire
								({
									icon: 'success',
									title: 'Exito!',
									text: 'Se Editó el Vehículo con Exito!',
								})
								//Escondemos el modal
								$("#modal_detalles_vehiculos").modal("hide")
								//Limpiamos la tabla
								$("#tablavehiculos").html(" ")
								//recargamos la informacion de la base de datos actualizada
								ConsultarVehiculos(1) 
							}else{
								console.log(resultado);
								Swal.fire
								({
									icon: 'error',
									title: 'Error!',
									text: 'La Extención de Imagen tiene que ser PDF!',
								})
							}
						})
						.fail(function(resultado)
						{
							//Envio un Mensaje Cuando no se Cargue el Manual.
							console.log(resultado);
							Swal.fire
							({
								icon: 'error',
								title: 'Error!',
								text: 'La Extención de Imagen de la Licencia o la Cedula tiene que ser PNG!',
							})
						});	
					});
				// Fin  Editar Vehiculos
			});
			//Funcion que trae todos los vehiculos de la BD y los imprime en la tabla 
				function ConsultarVehiculos(paginaactual)
				{
					// la pagina actual siempre sera inicializada en 1
					pagina_actual = paginaactual
					$.ajax
					({
						url: "<?php echo base_url('index.php/Vehiculos/ConsultarVehiculos')?>",
						type: 'POST',
						dataType: 'json',
						data: {pagina:pagina_actual},
					})
					.done(function(data) 
					{
						if (data['estado'] == "OK##ENCONTRADOS")
						{
							$("#tablavehiculos").html("");
							texto = "";
							for (var i = 0; i < data['resultado'].length; i++)
							{
								texto += '<tr>'
								texto += '<td>'
								texto += data['resultado'][i]['id']
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['placa']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['seccion']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['clase']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['capacidad']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['vsoat']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['vtmecanica']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['vimpuesto']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+data['resultado'][i]['estado']+'</center>'
								texto += '</td>'		
								texto +=  '<td>'
								texto +=  '<center>'
								texto +=  '<button  class="btn2 botones_naranjas fas fa-eye"  title="Ver Tarjeta de Propiedad del Vehiculo" onclick="Descargardocumento(this)">'
								texto +=  '</button>'
								texto +=  '<button  class="btn2 botones_naranjas fas fa-eye"  title="Ver Soat del Vehiculo" onclick="Descargarsoat(this)">'
								texto +=  '</button>'
								texto +=  '<button  class="btn2 botones_naranjas fas fa-eye"  title="Ver Tecnomécanica del Vehiculo" onclick="Descargartecnomecanica(this)">'
								texto +=  '</button>'
								texto +=  '<button  class="btn2 botones_naranjas fas fa-eye"  title="Ver Impuesto del Vehiculo" onclick="Descargarimpuesto(this)">'
								texto +=  '</button>'
								texto +=  '<button  class="btn2 botones_naranjas fas fa-eye"  title="Ver Foto Frontal del Vehiculo" onclick="Descargarffrontal(this)">'
								texto +=  '</button>'
								texto +=  '<button  class="btn2 botones_naranjas fas fa-eye"  title="Ver Foto Lateral del Vehiculo" onclick="Descargarflateral(this)">'
								texto +=  '</button>'
								
								<?php
									if( (session('tipo')=="Administrador") || (session('tipo')=="Administrador") || (session('permisos')=="editarconductor"))
									{
								?>
										texto +=  '<button  class="btn2 botones_naranjas" title="Modificar" data-bs-toggle="modal" data-bs-target="#modal_detalles_vehiculos" id="confirmar" data-bs-whatever="@mdo" onclick="verDetalles(this)  ">'
										texto +=  '<i class="fas fa-edit"></i>'
										texto +=  '</button>'
								<?php
									}
								?>
								texto +=   '</center>'
								texto +=   '</td>'	
							}
							$("#tablavehiculos").append(texto)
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

				function ConsultarConductores()
				{
					// la pagina actual siempre sera inicializada en 1
					$.ajax
					({
						url: "<?php echo base_url('index.php/Vehiculos/ConsultarConductores')?>",
						type: 'POST',
						dataType: 'json',
						data: {},
					})
					.done(function(data) 
					{
						if (data['estado'] == "OK##ENCONTRADOS")
						{
							//limpiamos lo que exista en el id registro conductores
							$("#registroconductores").html("");
							//Solo adicionamos el select en el id
							texto = '<select  id="registroconductores1" class="form-control bordes_naranjas" required >'
							//en el Select adicionamos la opcion
							texto += '<option value="">Seleccione el Conductor</option>'
							//Cargamos en el select lo que exista en la tabla coductores
							for (var i = 0; i < data['resultado'].length; i++)
							{
								texto += '<option value="'+data['resultado'][i]['nombres']+ ' '+data['resultado'][i]['apellidos']+'">'+ data['resultado'][i]['nombres']+ ' '+data['resultado'][i]['apellidos']+'</option>'
							}
							texto += '</select>'

							$("#registroconductores").append(texto)
							
						}
						else
						{
							ConsultarConductores()
							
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
							url: '<?php echo base_url('index.php/Vehiculos/ConsultarBuscador')?>',
							type: 'POST',
							dataType: 'json',
							data: {buscar:buscador},
						})
						.done(function(datos) 
						{
							if (datos['estado'] == "##OK##ENCONTRADO") 
							{
								$("#tablavehiculos").html("");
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
								texto += '<center>'+datos['resultado'][i]['seccion']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['clase']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['capacidad']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['vsoat']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['vtmecanica']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['vimpuesto']+'</center>'
								texto += '</td>'
								texto += '<td>'
								texto += '<center>'+datos['resultado'][i]['estado']+'</center>'
								texto += '</td>'
								
								texto +=  '<td>'
								texto +=  '<center>'
								texto +=  '<button  class="btn2 botones_naranjas fas fa-eye"  title="Ver Tarjeta de Propiedad del Vehiculo" onclick="Descargardocumento(this)">'
								texto +=  '</button>'
								texto +=  '<button  class="btn2 botones_naranjas fas fa-eye"  title="Ver Soat del Vehiculo" onclick="Descargarsoat(this)">'
								texto +=  '</button>'
								texto +=  '<button  class="btn2 botones_naranjas fas fa-eye"  title="Ver Tecnomécanica del Vehiculo" onclick="Descargartecnomecanica(this)">'
								texto +=  '</button>'
								texto +=  '<button  class="btn2 botones_naranjas fas fa-eye"  title="Ver Impuesto del Vehiculo" onclick="Descargarimpuesto(this)">'
								texto +=  '</button>'
								texto +=  '<button  class="btn2 botones_naranjas fas fa-eye"  title="Ver Foto Frontal del Vehiculo" onclick="Descargarffrontal(this)">'
								texto +=  '</button>'
								texto +=  '<button  class="btn2 botones_naranjas fas fa-eye"  title="Ver Foto Lateral del Vehiculo" onclick="Descargarflateral(this)">'
								texto +=  '</button>'
								
								<?php
									if( (session('tipo')=="Administrador") || (session('tipo')=="Administrador") || (session('permisos')=="editarconductor"))
									{
								?>
										texto +=  '<button  class="btn2 botones_naranjas" title="Modificar" data-bs-toggle="modal" data-bs-target="#modal_detalles_vehiculos" id="confirmar" data-bs-whatever="@mdo" onclick="verDetalles(this)  ">'
										texto +=  '<i class="fas fa-edit"></i>'
										texto +=  '</button>'
								<?php
									}
								?>
								texto +=   '</center>'
								texto +=   '</td>'	
							}
								$("#tablavehiculos").append(texto)
								
							}
							else
							{
								ConsultarVehiculos(1)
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
						ConsultarVehiculos(1)
					}
				}
			// Fin Buscador

			// Ver Documento
				function Descargardocumento(elemento)
				{
					//Guadamos el valor de la primera columna de la tabla vertical y horizontal seleccionada.
					documento_detalle = $(elemento).parents("tr").children().eq(0).html()
					//Creamos una variable Global 				
					base_url = '<?= base_url().'/img/Vehiculos/Tpropiedad/' ?>';
					//Enviamos los datos por ajax
					$.ajax
					({
						url: "<?php echo base_url('index.php/Vehiculos/ConsultarDoc')?>",
						type: 'POST',
						dataType: 'json',
						data: {documento_detalles:documento_detalle},
					})
					.done(function(data)
					{
						if (data['estado']=="OK##RESULTADO##")
						{	
							//Imprimimos en una ventana nueva los archivos seleccionados
							window.open( base_url+data['resultado']['stp']);
							//Limpiamos la tabla
							
							$("#tablavehiculos").html(" ")
							//recargamos la informacion de la base de datos actualizada
							ConsultarVehiculos(1);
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

				function Descargarsoat(elemento)
				{
					//Guadamos el valor de la primera columna de la tabla vertical y horizontal seleccionada.
					documento_detalle = $(elemento).parents("tr").children().eq(0).html()
					//Creamos una variable Global 				
					base_url = '<?= base_url().'/img/Vehiculos/Soat/' ?>';
					//Enviamos los datos por ajax
					$.ajax
					({
						url: "<?php echo base_url('index.php/Vehiculos/ConsultarDoc')?>",
						type: 'POST',
						dataType: 'json',
						data: {documento_detalles:documento_detalle},
					})
					.done(function(data)
					{
						if (data['estado']=="OK##RESULTADO##")
						{	
							//Imprimimos en una ventana nueva los archivos seleccionados
							window.open( base_url+data['resultado']['ssoat']);
							//Limpiamos la tabla
							$("#tablavehiculos").html(" ")
							//recargamos la informacion de la base de datos actualizada
							ConsultarVehiculos(1)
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

				function Descargartecnomecanica(elemento)
				{
					//Guadamos el valor de la primera columna de la tabla vertical y horizontal seleccionada.
					documento_detalle = $(elemento).parents("tr").children().eq(0).html()
					//Creamos una variable Global 				
					base_url = '<?= base_url().'/img/Vehiculos/Tecnomecanica/' ?>';
					//Enviamos los datos por ajax
					$.ajax
					({
						url: "<?php echo base_url('index.php/Vehiculos/ConsultarDoc')?>",
						type: 'POST',
						dataType: 'json',
						data: {documento_detalles:documento_detalle},
					})
					.done(function(data)
					{
						if (data['estado']=="OK##RESULTADO##")
						{	
							//Imprimimos en una ventana nueva los archivos seleccionados
							window.open( base_url+data['resultado']['srt']);
							//Limpiamos la tabla
							$("#tablavehiculos").html(" ")
							//recargamos la informacion de la base de datos actualizada
							ConsultarVehiculos(1)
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

				function Descargarimpuesto(elemento)
				{
					//Guadamos el valor de la primera columna de la tabla vertical y horizontal seleccionada.
					documento_detalle = $(elemento).parents("tr").children().eq(0).html()
					//Creamos una variable Global 				
					base_url = '<?= base_url().'/img/Vehiculos/Impuesto/' ?>';
					//Enviamos los datos por ajax
					$.ajax
					({
						url: "<?php echo base_url('index.php/Vehiculos/ConsultarDoc')?>",
						type: 'POST',
						dataType: 'json',
						data: {documento_detalles:documento_detalle},
					})
					.done(function(data)
					{
						if (data['estado']=="OK##RESULTADO##")
						{	
							//Imprimimos en una ventana nueva los archivos seleccionados
							window.open( base_url+data['resultado']['si']);
							//Limpiamos la tabla
							$("#tablavehiculos").html(" ")
							//recargamos la informacion de la base de datos actualizada
							ConsultarVehiculos(1)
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

				function Descargarffrontal(elemento)
				{
					//Guadamos el valor de la primera columna de la tabla vertical y horizontal seleccionada.
					documento_detalle = $(elemento).parents("tr").children().eq(0).html()
					//Creamos una variable Global 				
					base_url = '<?= base_url().'/img/Vehiculos/Ffrontal/' ?>';
					//Enviamos los datos por ajax
					$.ajax
					({
						url: "<?php echo base_url('index.php/Vehiculos/ConsultarDoc')?>",
						type: 'POST',
						dataType: 'json',
						data: {documento_detalles:documento_detalle},
					})
					.done(function(data)
					{
						if (data['estado']=="OK##RESULTADO##")
						{	
							//Imprimimos en una ventana nueva los archivos seleccionados
							window.open( base_url+data['resultado']['sff']);
							//Limpiamos la tabla
							$("#tablavehiculos").html(" ")
							//recargamos la informacion de la base de datos actualizada
							ConsultarVehiculos(1)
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

				function Descargarflateral(elemento)
				{
					//Guadamos el valor de la primera columna de la tabla vertical y horizontal seleccionada.
					documento_detalle = $(elemento).parents("tr").children().eq(0).html()
					//Creamos una variable Global 				
					base_url = '<?= base_url().'/img/Vehiculos/Flateral/' ?>';
					//Enviamos los datos por ajax
					$.ajax
					({
						url: "<?php echo base_url('index.php/Vehiculos/ConsultarDoc')?>",
						type: 'POST',
						dataType: 'json',
						data: {documento_detalles:documento_detalle},
					})
					.done(function(data)
					{
						if (data['estado']=="OK##RESULTADO##")
						{	
							//Imprimimos en una ventana nueva los archivos seleccionados
							window.open( base_url+data['resultado']['sfl']);
							//Limpiamos la tabla
							$("#tablavehiculos").html(" ")
							//recargamos la informacion de la base de datos actualizada
							ConsultarVehiculos(1)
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
						url: "<?php echo base_url('index.php/vehiculos/verDoc')?>",
						type: 'POST',
						dataType: 'json',
						data: {documento_detalles:documento_detalle},
					})
					.done(function(data) {
						if (data['estado']=="OK##RESULTADO##")
						{	
							//Imprimimos en una ventana nueva los archivos seleccionados
							$("#idvehiculos").val(data['resultado']['id'])
							$("#editarpropietario").val(data['resultado']['propietario'])
							$("#editarid").val(data['resultado']['identificacion'])
							$("#editartpropiedad").val(data['resultado']['tpropiedad'])
							$("#editarvsoat").val(data['resultado']['vsoat'])
							$("#editarvtm").val(data['resultado']['vtmecanica'])
							$("#editarvimpuesto").val(data['resultado']['vimpuesto'])
							$("#editarestado").val(data['resultado']['estado'])
							$("#editarseccion").val(data['resultado']['seccion'])
							$("#editarclase").val(data['resultado']['clase'])
							$("#editarplaca").val(data['resultado']['placa'])
							$("#editarmodelo").val(data['resultado']['modelo'])
							$("#editarmarca").val(data['resultado']['marca'])
							$("#editarcolor").val(data['resultado']['color'])
							$("#editarcapacidad").val(data['resultado']['capacidad'])
							$("#editarcilindraje").val(data['resultado']['cilindraje'])
							$("#editarcombustible").val(data['resultado']['combustible'])
							$("#editaravaluo").val(data['resultado']['avaluo'])
							$("#editartcaja").val(data['resultado']['tcaja'])
							$("#editarnmotor").val(data['resultado']['nmotor'])
							$("#editarnserie").val(data['resultado']['nserie'])
							$("#editarnchasis").val(data['resultado']['nchasis'])
							
							ConsultarVehiculos(1);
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

        </script>