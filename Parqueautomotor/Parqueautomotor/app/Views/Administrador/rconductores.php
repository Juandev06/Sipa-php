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
                        <h4 class="page-title m-b-0"><a>REPORTE DE CONDUCTORES</a></a></h4>
                    </li>
                </ul>
                <div class="section-body ">
					
                	<div class="row mt-sm-4">
                    	<div class="col-12 col-md-12 col-lg-12">
                        	<div class="card card-primary bordes_rojos">
								<!--/////////////////////////////// TABLA CONDUCTORES ///////////////////////////////////////////////-->
                            		<div class="padding-20">
                                    <a href="<?php echo base_url('Manuales/Reporte Conductores.pdf') ?>" target="_blank"><i class="fas fa-question-circle fa-3x icono_menu icono_ayuda"></i></a>
                                    <div class="form-row abs-center">
										<div class="ml-5">
                                        <h4><strong>Listado de Conductores Registrados en el Sistema</strong></h4>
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
                                                                    <th scope="col"><center>Cedula</center></th>
                                                                    <th scope="col"><center>Nombres</center></th>
                                                                    <th scope="col"><center>Apellidos</center></th>
                                                                    <th scope="col"><center>Telefonos</center></th>
                                                                    <th scope="col"><center>Dirección</center></th>
                                                                    <th scope="col"><center>Expedición Licencia</center></th>
                                                                    <th scope="col"><center>Vence Licencia</center></th>
                                                                    <th scope="col"><center>estado</center></th>
                                                                </tr>
                                                            </thead>
															<tbody>
                                                                <?php
                                                                    if(count($conductores) > 0){
                                                                        $count = 1;
                                                                        foreach($conductores as $conductor)
                                                                        {
                                                                            ?>
                                                                                <tr>
                                                                                    <td><center><?= $count++ ?></center></td>
                                                                                    <td><center><?= $conductor['cedula'] ?></center></td>
                                                                                    <td><center><?= $conductor['nombres'] ?></center></td>
                                                                                    <td><center><?= $conductor['apellidos'] ?></center></td>
                                                                                    <td><center><?= $conductor['telefonos'] ?></center></td>
                                                                                    <td><center><?= $conductor['direccion'] ?></center></td>
                                                                                    <td><center><?= $conductor['felicencia'] ?></center></td>
                                                                                    <td><center><?= $conductor['fvlicencia'] ?></center></td>
                                                                                    <td><center><?= $conductor['estado'] ?></center></td>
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
                        title: 'Listado de Conductores',
                        filename: 'Export_File',
                        //Aquí es donde generas el botón personalizado
                        text: '<button class="btn btn-success">Exportar a Excel <i class="fas fa-file-excel"></i></button>'
                    },
                    //Botón para PDF
                    {
                        extend: 'pdf',
                        footer: true,
                        title: 'Listado de Conductores PDF',
                        filename: 'Export_File_pdf',
                        text: '<button class="btn btn-danger">Exportar a PDF <i class="far fa-file-pdf"></i></button>'
                    },
                    ]
                });
            })
             
        </script>
		