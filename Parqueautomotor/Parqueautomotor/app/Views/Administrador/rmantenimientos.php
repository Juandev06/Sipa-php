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
                        <h4 class="page-title m-b-0"><a>REPORTE DE MANTENIMIENTOS</a></a></h4>
                    </li>
                </ul>
                <div class="section-body ">
					
                	<div class="row mt-sm-4">
                    	<div class="col-12 col-md-12 col-lg-12">
                        	<div class="card card-primary bordes_rojos">
								<!--/////////////////////////////// TABLA FACTURAS MANTENIMIENTOS ///////////////////////////////////////////////-->
                            		<div class="padding-20">
                                    <a href="<?php echo base_url('Manuales/Reporte Mantenimientos.pdf') ?>" target="_blank"><i class="fas fa-question-circle fa-3x icono_menu icono_ayuda"></i></a>
                                    <div class="form-row abs-center">
										<div class="ml-5">
                                        <h4><strong>Listado de Facturas Registradas en el Sistema</strong></h4>
                                        </div>
                                    </div>
                                    <br>
									<div class="tab-pane fade show active bordes_rojos" id="about" role="tabpanel" aria-labelledby="home-tab2">
										<div class="col-md-12 " id="contenedor_tabla">
											<div class="card">
												<div class="card-body">
													<div class="table-responsive">
														<table class="table table-striped" id="tbl-mantenimientos">
                                                            <thead>
                                                                <tr>
                                                                    <th scope="col"><center>No.</center></th>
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
                                                                </tr>
                                                            </thead>
															<tbody>
                                                                <?php
                                                                    if(count($mantenimientos) > 0){
                                                                        $count = 1;
                                                                        foreach($mantenimientos as $mantenimientos)
                                                                        {
                                                                            ?>
                                                                                <tr>
                                                                                    <td><center><?= $count++ ?></center></td>
                                                                                    <td><center><?= $mantenimientos['facturam'] ?></center></td>
                                                                                    <td><center><?= $mantenimientos['tipo'] ?></center></td>
                                                                                    <td><center><?= $mantenimientos['placa'] ?></center></td>
                                                                                    <td><center><?= $mantenimientos['fecha'] ?></center></td>
                                                                                    <td><center><?= $mantenimientos['revisado'] ?></center></td>
                                                                                    <td><center><?= $mantenimientos['detalle'] ?></center></td>
                                                                                    <td><center><?= $mantenimientos['cantidad'] ?></center></td>
                                                                                    <td><center><?= $mantenimientos['vunitario'] ?></center></td>
                                                                                    <td><center><?= $mantenimientos['iva'].' %' ?></center></td>
                                                                                    <td><center><?= $mantenimientos['vtotal'] ?></center></td>
                                                                                    <td><center><?= '$ '.$mantenimientos['totalfactura'].' =' ?></center></td>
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
                $("#tbl-mantenimientos").DataTable({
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
                    responsive: "true",
                    dom: 'Bftrip',
                    buttons: [{
                        //Botón para Excel
                        extend: 'excelHtml5',
                        footer: true,
                        title: 'Facturas de Mantenimientos Vehiculos',
                        filename: 'Reporte_de_Facturas',
                        //Aquí es donde generas el botón personalizado
                        text: '<button class="btn btn-success">Exportar a Excel <i class="fas fa-file-excel"></i></button>'
                        
                    },
                    //Botón para PDF
                    {
                        extend: 'pdf',
                        footer: true,
                        title: 'Facturas de Mantenimientos Vehiculos PDF',
                        filename: 'Reporte_de_Combustible_pdf',
                        text: '<button class="btn btn-danger">Exportar a PDF <i class="far fa-file-pdf"></i></button>'
                    },
                    ]
                });
            })
             
        </script>