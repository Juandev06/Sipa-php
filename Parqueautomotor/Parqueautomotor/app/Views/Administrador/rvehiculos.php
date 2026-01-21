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
                <ul class="breadcrumb breadcrumb-style ">
                    <li class="breadcrumb-item">
                        <h4 class="page-title m-b-0"><a>REPORTE DE VEHICULOS</a></a></h4>
                    </li>
                </ul>
                <div class="section-body ">
					
                	<div class="row mt-sm-4">
                    	<div class="col-12 col-md-12 col-lg-12">
                        	<div class="card card-primary bordes_rojos">
								<!--/////////////////////////////// TABLA VEHICULOS ///////////////////////////////////////////////-->
                            		<div class="padding-20">
                                    <a href="<?php echo base_url('Manuales/Reporte Vehiculos.pdf') ?>" target="_blank"><i class="fas fa-question-circle fa-3x icono_menu icono_ayuda"></i></a>
                                    <div class="form-row abs-center">
										<div class="ml-5">
                                        <h4><strong>Listado de Vehiculos Registrados en el Sistema</strong></h4>
                                        </div>
                                    </div>
                                    <br>
									<div class="tab-pane fade show active bordes_rojos" id="about" role="tabpanel" aria-labelledby="home-tab2">
										<div class="col-md-12 " id="contenedor_tabla">
											<div class="card">
												<div class="card-body">
													<div class="table-responsive">
														<table class="table table-striped" id="tbl-student">
                                                            <thead>
                                                                <tr>
                                                                    <th scope="col"><center>No.</center></th>
                                                                    <th scope="col"><center>Placa</center></th>
                                                                    <th scope="col"><center>Clase</center></th>
                                                                    <th scope="col"><center>Modelo</center></th>
                                                                    <th scope="col"><center>Marca</center></th>
                                                                    <th scope="col"><center>Fecha Soat</center></th>
                                                                    <th scope="col"><center>Fecha Tecnomecánica</center></th>
                                                                    <th scope="col"><center>Fecha Impuesto</center></th>
                                                                    <th scope="col"><center>estado</center></th>
                                                                    <th scope="col"><center>Sección</center></th>
                                                                    <th scope="col"><center>Color</center></th>
                                                                    <th scope="col"><center>Capacidad</center></th>
                                                                    <th scope="col"><center>Cilindraje</center></th>
                                                                    <th scope="col"><center>Combustible</center></th>
                                                                    <th scope="col"><center>Avaluo</center></th>
                                                                    <th scope="col"><center>Tipo de Caja</center></th>
                                                                    <th scope="col"><center>N.Motor</center></th>
                                                                    <th scope="col"><center>N.Serie</center></th>
                                                                    <th scope="col"><center>N.Chasis</center></th>
                                                                    <th scope="col"><center>Propietario</center></th>
                                                                    <th scope="col"><center>Identificación</center></th>
                                                                    <th scope="col"><center>T.Propiedad</center></th>
                                                                    <th scope="col"><center>Conductor</center></th>

                                                                </tr>
                                                            </thead>
															<tbody>
                                                                <?php
                                                                    if(count($vehiculos) > 0){
                                                                        $count = 1;
                                                                        foreach($vehiculos as $vehiculo)
                                                                        {
                                                                            ?>
                                                                                <tr>
                                                                                    <td><center><?= $count++ ?></center></td>
                                                                                    <td><center><?= $vehiculo['placa'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['clase'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['modelo'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['marca'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['vsoat'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['vtmecanica'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['vimpuesto'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['estado'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['seccion'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['color'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['capacidad'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['cilindraje'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['combustible'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['avaluo'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['tcaja'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['nmotor'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['nserie'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['nchasis'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['propietario'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['identificacion'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['tpropiedad'] ?></center></td>
                                                                                    <td><center><?= $vehiculo['idconductor'] ?></center></td>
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
        
        <script src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
        <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
        


        <script >
            $(function(){
                $("#tbl-student").DataTable({
                    //Cambiamos el Idioma del Data Table
                    language: {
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
                        "paginate": {
                            "first":      "Primero",
                            "last":       "Ultimo",
                            "next":       "Próximo",
                            "previous":   "Anterior"
                        },
                        "aria": {
                            "sortAscending":  ": Activar orden de columna ascendente",
                            "sortDescending": ": Activar orden de columna desendente"
                        }
                    },
                    dom: 'Bfrtip',
                    buttons: [{
                        //Botón para Excel
                        extend: 'excel',
                        footer: true,
                        title: 'Listado de Vehiculos',
                        filename: 'Export_File',
                        //Aquí es donde generas el botón personalizado
                        text: '<button class="btn btn-success">Exportar a Excel <i class="fas fa-file-excel"></i></button>'
                    },
                    ]
                });
            })
             
        </script>