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
                                <div class="col-xl-3 col-lg-6">
                                  
                                  <div class="card l-bg-cherry">
                                    <div class="card-statistic-3 p-2">
                                      <div class="card-icon card-icon-large"><i class="fas fa-users"></i></div>
                                      <div class="mb-4">
                                        <h5 class="card-title mb-0">Conductores</h5>
                                        Activos
                                      </div>
                                      <div class="row align-items-center mb-2 d-flex">
                                        <div class="col-8">
                                          <h2 class="d-flex align-items-center mb-0" id="conductoresactivos">
                                            
                                          </h2>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>

                                <div class="col-xl-3 col-lg-6">
                                  <div class="card l-bg-blue-dark">
                                    <div class="card-statistic-3 p-2">
                                      <div class="card-icon card-icon-large"><i class="fas fa-users"></i></div>
                                      <div class="mb-4">
                                        <h5 class="card-title mb-0">Conductores</h5>
                                        En vacaciones
                                      </div>
                                      <div class="row align-items-center mb-2 d-flex">
                                        <div class="col-8">
                                          <h2 class="d-flex align-items-center mb-0"
                                          id="conductoresvacaciones">
                                            
                                          </h2>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>

                                <div class="col-xl-3 col-lg-6">
                                  <div class="card l-bg-green-dark">
                                    <div class="card-statistic-3 p-2">
                                      <div class="card-icon card-icon-large"><i class="fas fa-truck"></i></div>
                                      <div class="mb-4">
                                        <h5 class="card-title mb-0">Vehiculos</h5>
                                        Activos
                                      </div>
                                      <div class="row align-items-center mb-2 d-flex">
                                        <div class="col-8">
                                          <h2 class="d-flex align-items-center mb-0" id="vehiculosactivos">
                                            
                                          </h2>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="col-xl-3 col-lg-6">
                                  <div class="card l-bg-orange-dark">
                                    <div class="card-statistic-3 p-2">
                                      <div class="card-icon card-icon-large"><i class="fas fa-truck"></i></div>
                                      <div class="mb-4">
                                        <h5 class="card-title mb-0">Vehiculos</h5>
                                        En Mantenimiento
                                      </div>
                                      <div class="row align-items-center mb-2 d-flex">
                                        <div class="col-8">
                                          <h2 class="d-flex align-items-center mb-0" id="vehiculosmantenimiento">
                                            
                                          </h2>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              
                              <div class="row">
                              
                                  <div class="col-md-6">
                                    <div class="card">
                                      <div class="card-header">
                                        <h4><strong>Licencia de Conducción</strong></h4>
                                      </div>
                                      <div class="card-body">
                                        <div class="table-responsive">
                                          <table class="table table-striped">
                                            <thead>
                                              <tr>
                                                <th scope="col"><center>Conductor</center></th>
                                                <th scope="col"><center>Fecha de  Vencimiento</center></th>
                                                <th scope="col"><center>Dias de Vencimiento</center></th>
                                              </tr>
                                            </thead>
                                            <tbody id="tablaconsultarconductores">

                                            </tbody>
                                
                                          </table>
                                        </div>
                                        <!-- Paginador -->
                                        <div class="ml-3">
                                            <ul class="pagination justify-content-center paginador_manifiesto paginador" ></ul>
                                        </div>
                                      <!-- Fin Paginador -->
                                      </div>
                                    </div>
                                  </div>
                                  
                                  <div class="col-md-6">
                                    <div class="card">
                                      <div class="card-header">
                                          <h4><strong>Seguro del Vehiculo</strong></h4>
                                      </div>
                                      <div class="card-body">
                                        <div class="table-responsive">
                                          <table class="table table-striped">
                                            <thead>
                                              <tr>
                                                <th scope="col"><center>Placa</center></th>
                                                <th scope="col"><center>Soat</center></th>
                                                <th scope="col"><center>Tecnomecanica</center></th>
                                                <th scope="col"><center>Impuesto</center></th>
                                              </tr>
                                            </thead>
                                            <tbody id="tablaconsultarvehiculos">

                                            </tbody> 
                                          </table>
                                        </div>
                                        <!-- Paginador -->
                                        <div class="ml-3">
                                            <ul class="pagination justify-content-center paginador2" ></ul>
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

                </div>
              </div>

          
          

          </div>   
        </section>
      </div>

        
        
      <footer class="main-footer">
        <div class="footer-left">
          Copyright &copy; 2020 <div class="bullet"></div> Diseñado por: <a href="#" class="icono_menu">Jonnatan Franco B.</a>
        </div>
        <div class="footer-right">
        </div>
      </footer>
 
      <script >

        $(document).ready(function() 
        {
          consulta_contadores(); 
          Listardatosconductores(1)
          Listardatosvehiculos(1)
        });
        //Funcion que cuenta la cantidad de Conductores activos y en vacaciones
          function consulta_contadores() 
          {
              $.ajax({
                url: '<?php echo base_url("index.php/InicioAdmin/Contadores") ?>',
                type: 'POST',
                dataType: 'json',
                data: {accion:'execute'},
              })
              .done(function(data) {
                $("#conductoresactivos").html(data['conductorA'])
                $("#conductoresvacaciones").html(data['conductorV'])
                $("#vehiculosactivos").html(data['vehiculoA'])
                $("#vehiculosmantenimiento").html(data['vehiculoM'])
              })
              .fail(function(data) {
                console.log("error");
              })
              .always(function() {
                console.log("complete");
              });
          }
        // Fin Funcion que cuenta la cantidad de Conductores activos y en vacaciones

        //Funcion que imprime los datos de la licencia del conductor
          function Listardatosconductores(paginaactual)
          {
            // la pagina actual siempre sera inicializada en 1
            pagina_actual = paginaactual
            $.ajax
            ({
              url: "<?php echo base_url('index.php/InicioAdmin/ListarConductores')?>",
              type: 'POST',
              dataType: 'json',
              data: {pagina:pagina_actual},
            })
            .done(function(data) {
              if (data['estado'] == "OK##ENCONTRADOS")
              {
                var f = new Date();
                var fecha1 = moment(f.getFullYear() + "-" + (f.getMonth() +1) + "-" +f.getDate()) 
                
                $('#tablaconsultarconductores').html("")
                
                texto = "";
                for (var i = 0; i < data['resultado'].length; i++) 
                {
                  var fecha2 = moment(data['resultado'][i]['fvlicencia']) 
                  var fecha3 =fecha2.diff(fecha1, 'days')
                  texto += '<tr>'
                  texto += '<center><th scope="row">'+data['resultado'][i]['nombres']+' '+data['resultado'][i]['apellidos']+'</th></center>'
                  if (fecha3 <= 30){
                    texto +=  '<td class="btn-danger"><center>'+data['resultado'][i]['fvlicencia']+'</center></td>'
                    texto +=  '<td class="btn-danger"><center>'+fecha3+'</center></td>'
                    texto += '</tr>' ;   
                  }else{
                    if (fecha3 >= 31 && fecha3 <=60){
                    texto +=  '<td class="btn-warning"><center>'+data['resultado'][i]['fvlicencia']+'</center></td>'
                    texto +=  '<td class="btn-warning"><center>'+fecha3+'</center></td>'
                    texto += '</tr>' ;   
                  }else{
                    texto +=  '<td class="btn-success"><center>'+data['resultado'][i]['fvlicencia']+'</center></td>'
                    texto +=  '<td class="btn-success"><center>'+fecha3+'</center></td>'
                    texto += '</tr>' ; 
                  }

                  }
                    
                }
                $("#tablaconsultarconductores").append(texto)
                //imprime el paginador que viene del controlador
                $(".paginador").html(data['paginador'])  
              } 
            })
            .fail(function(data)
            {
              console.log(data);
            }) 
          }
        // Fin Funcion que imprime los datos de la licencia del conductor  
        
        //Funcion que imprime los datos del Vehiculo
          function Listardatosvehiculos(paginaactual2)
          {
            // la pagina actual siempre sera inicializada en 1
            pagina_actual2 = paginaactual2
            $.ajax
            ({
              url: "<?php echo base_url('index.php/InicioAdmin/ListarVehiculos')?>",
              type: 'POST',
              dataType: 'json',
              data: {pagina:pagina_actual2},
            })
            .done(function(data) {

              if (data['estado2'] == "OK##ENCONTRADOS")
              {
                var f = new Date();
                var fecha1 = moment(f.getFullYear() + "-" + (f.getMonth() +1) + "-" +f.getDate()) 
                
                $('#tablaconsultarvehiculos').html("")
                
                texto = "";
                for (var i = 0; i < data['resultado2'].length; i++) 
                {
                  var fecha2 = moment(data['resultado2'][i]['vsoat']) 
                  var fecha3 = moment(data['resultado2'][i]['vtmecanica'])
                  var fecha4 = moment(data['resultado2'][i]['vimpuesto'])
                  var fecha5 =fecha2.diff(fecha1, 'days')
                  var fecha6 =fecha3.diff(fecha1, 'days')
                  var fecha7 =fecha4.diff(fecha1, 'days')
                  texto += '<tr>'
                  texto += '<center><th scope="row">'+data['resultado2'][i]['placa']+'</th></center>'

                  if((fecha5 <= 30) && (fecha6 <= 30) && (fecha7 <= 30))
                  {
                    texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                    texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                    texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                    texto += '</tr>'
                  }else
                    {
                      if((fecha5 >= 31 && fecha5 <= 60) && (fecha6 >= 31 && fecha6 <= 60) && (fecha7 >= 31 && fecha7 <= 60))
                      {
                        texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                        texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                        texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                        texto += '</tr>'
                      }else
                        { 
                          if((fecha5 >= 61) && (fecha6 >= 61) && (fecha7 >= 61))
                          {
                            texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                            texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                            texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                            texto += '</tr>'
                          }else 
                            {
                              if((fecha5 >= 31 && fecha5 <= 60) && (fecha6 <= 30) && (fecha7 <= 30))
                              {
                                texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                texto += '</tr>'
                              }else 
                                {
                                  if((fecha5 >= 61) && (fecha6 <= 30) && (fecha7 <= 30))
                                  {
                                    texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                    texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                    texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                    texto += '</tr>'
                                  }else
                                    {
                                      if((fecha5 <= 30) && (fecha6 >= 31 && fecha6 <= 60) && (fecha7 <= 30))
                                      {
                                        texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                        texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                        texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                        texto += '</tr>'
                                      }else
                                        {
                                          if(  (fecha5 <= 30) && (fecha6 >= 61) && (fecha7 <= 30))
                                          {
                                            texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                            texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                            texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                            texto += '</tr>'
                                          }else
                                          {
                                            if((fecha5 <= 30) && (fecha6 <= 30) && (fecha7 >= 31 && fecha7 <= 60))
                                            {
                                              texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                              texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                              texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                              texto += '</tr>'
                                            }else
                                              {
                                                if(  (fecha5 <= 30) && (fecha6 <= 30 ) && (fecha7 >= 61))
                                                {
                                                  texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                                  texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                                  texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                                  texto += '</tr>'
                                                }else
                                                {
                                                  if(  (fecha5 <= 30) && (fecha6 >= 31 && fecha6 <= 60 ) && (fecha7 >= 31 && fecha7 <= 60))
                                                  {
                                                    texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                                    texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                                    texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                                    texto += '</tr>'
                                                  }else
                                                  {
                                                    if(  (fecha5 >= 61) && (fecha6 >= 31 && fecha6 <= 60 ) && (fecha7 >= 31 && fecha7 <= 60))
                                                    {
                                                      texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                                      texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                                      texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                                      texto += '</tr>'
                                                    }else
                                                    {
                                                      if(  (fecha5 >= 31 && fecha5 <= 60 ) && (fecha6 <= 30 ) && (fecha7 >= 31 && fecha7 <= 60))
                                                      {
                                                        texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                                        texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                                        texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                                        texto += '</tr>'
                                                      }else
                                                      {
                                                        if(  (fecha5 >= 31 && fecha5 <= 60 ) && (fecha6 >= 61 ) && (fecha7 >= 31 && fecha7 <= 60))
                                                        {
                                                          texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                                          texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                                          texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                                          texto += '</tr>'
                                                        }else
                                                        {
                                                          if(  (fecha5 <= 30 ) && (fecha6 >= 61 ) && (fecha7 >= 61))
                                                          {
                                                            texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                                            texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                                            texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                                            texto += '</tr>'
                                                          }else
                                                          {
                                                            if(  (fecha5 >= 31 && fecha5 <= 60 ) && (fecha6 >= 61 ) && (fecha7 >= 61))
                                                            {
                                                              texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                                              texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                                              texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                                              texto += '</tr>'
                                                            }else
                                                            {
                                                              if(  (fecha5 >= 61 ) && (fecha6 <= 30 ) && (fecha7 >= 61))
                                                              {
                                                                texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                                                texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                                                texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                                                texto += '</tr>'
                                                              }else
                                                              {
                                                                if(  (fecha5 >= 61 ) && (fecha6 >= 31 && fecha6 <= 60 ) && (fecha7 >= 61))
                                                                {
                                                                  texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                                                  texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                                                  texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                                                  texto += '</tr>'
                                                                }else
                                                                {
                                                                  if(  (fecha5 >= 61 ) && (fecha6 >= 61 ) && (fecha7 <= 30))
                                                                  {
                                                                    texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                                                    texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                                                    texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                                                    texto += '</tr>'
                                                                  }else
                                                                  {
                                                                    if(  (fecha5 >= 61 ) && (fecha6 >= 61 ) && (fecha7 >= 31 && fecha7 <= 60))
                                                                    {
                                                                      texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                                                      texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                                                      texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                                                      texto += '</tr>'
                                                                    }else
                                                                    {
                                                                      if(  (fecha5 <= 30 ) && (fecha6 >= 31 && fecha6 <= 60) && (fecha7 >= 61))
                                                                      {
                                                                        texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                                                        texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                                                        texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                                                        texto += '</tr>'
                                                                      }else
                                                                      {
                                                                        if(  (fecha5 >= 61 ) && (fecha6 <= 30) && (fecha7 >= 31 && fecha7 <= 60))
                                                                        {
                                                                          texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                                                          texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                                                          texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                                                          texto += '</tr>'
                                                                        }else
                                                                        {
                                                                          if( (fecha5 >= 31 && fecha5 <= 60 ) && (fecha6 >= 61) && (fecha7 <= 30))
                                                                          {
                                                                            texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                                                            texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                                                            texto +=  '<td class="btn-danger"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                                                            texto += '</tr>'
                                                                          }else
                                                                          {
                                                                            if( (fecha5 >= 31 && fecha5 <= 60 ) && (fecha6 >= 31 && fecha6 <= 60) && (fecha7 >= 61))
                                                                            {
                                                                              texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                                                              texto +=  '<td class="btn-warning"><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                                                              texto +=  '<td class="btn-success"><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                                                              texto += '</tr>'
                                                                            }else
                                                                            {
                                                                              texto +=  '<td ><center>'+data['resultado2'][i]['vsoat']+'</center></td>'
                                                                              texto +=  '<td ><center>'+data['resultado2'][i]['vtmecanica']+'</center></td>'
                                                                              texto +=  '<td ><center>'+data['resultado2'][i]['vimpuesto']+'</center></td>'
                                                                              texto += '</tr>'
                                                                            }
                                                                          }
                                                                        }
                                                                      }
                                                                    }
                                                                  }
                                                                }
                                                              }
                                                            }
                                                          }
                                                        }
                                                      }
                                                    }
                                                  }
                                                }
                                              }
                                          }
                                          
                                        }
                                    }
                                }
                            }
                        }
                    }
                        
                }
                $("#tablaconsultarvehiculos").append(texto)
                //imprime el paginador que viene del controlador
                $(".paginador2").html(data['paginador2'])  
              }
            })
            .fail(function(data)
            {
              console.log(data);
            }) 
          }
        // Fin Funcion que imprime los datos del Vehivulo 
        
  </script>

</body>
</html>


<!--
                 