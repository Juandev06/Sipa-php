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
                                <h4 class="page-title m-b-0"><i class="fa fa-user-circle-o  icono_menu"></i><a> SALA DE ESPERA</a></h4>
                            </li>
                        </ul>
                    <!-- Fin Titulo Pagina -->

                    <!-- Cuerpo de la Pagina -->
                        <div class="section-body ">
                            <div class="row mt-sm-4">
            
                                <div class="col-12 col-md-12 col-lg-12">
                                    <div class="card card-primary bordes_rojos">
                                        <div class="padding-20">
                      
                                            <div class="tab-content tab-bordered" id="myTab3Content">
                                                <div class="tab-pane fade show active bordes_naranjas" id="about" role="tabpanel" aria-labelledby="home-tab2">
                                                    <div class="row ">

                                                        <div class="col-xl-6 col-lg-6">
                                                            <div class="card l-bg-cherry">
                                                                <div class="card-statistic-3 p-2">
                                                                    <div class="card-icon card-icon-large">
                                                                        <i class="fas fa-users"></i>
                                                                    </div>
                                                                    <div class="mb-4">
                                                                        <center>
                                                                            <br>
                                                                            <h1 class="text1">Atención al Cliente 1</h1>
                                                                            <br>
                                                                            <h1  id="at1"></h1>
                                                                            <h1  id="at11"></h1>
                                                                            <br>
                                                                        </center> 
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-xl-6 col-lg-6">
                                                            <div class="card l-bg-blue-dark">
                                                                <div class="card-statistic-3 p-2">
                                                                    <div class="card-icon card-icon-large">
                                                                        <i class="fas fa-users"></i>
                                                                    </div>
                                                                    <div class="mb-4">
                                                                        <center>
                                                                            <br>
                                                                            <h1 class="text1">Atención al Cliente 2</h1>
                                                                            <br>
                                                                            <h1  id="at2"> </h1>
                                                                            <h1  id="at22"></h1>
                                                                        </center>
                                                                        <br>
                                                                        <audio src="<?php echo base_url() ?>/mp3/doorbell.mp3" autoplay></audio>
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

                                <input type="hidden" class="form-control" id="turnosonido">

                            </div>
                        </div>
                    <!-- Fin Cuerpo de la Pagina --> 

                </div>
            <!-- Fin Contenido Principal -->
        </section>
    </div>

        
    <footer class="main-footer">
        <div class="footer-left">
          Copyright &copy; 2020 <div class="bullet"></div> Diseñado por: <a href="#" class="icono_menu">Jonnatan Franco B.</a>
        </div>
        <div class="footer-right">
        </div>
    </footer>
 
    <script>
        $(document).ready(function() 
        { 
            consultarturno();
            sonidoturno();  
        });
        //Funcion que Consulta los Turnos
            function consultarturno() 
            {
                //Obtenemos el valor del input
                tsonido = $("#turnosonido").val()
                $.ajax
                ({
                    url: '<?php echo base_url("index.php/Rturnero/ConsultarTurno") ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: {accion:'execute'},
                })
                .done(function(data) 
                {
                    if(data['estado1'] == "Disponible")
                    {
                        if((data['turno1'] > data['turno2']))
                        {
                            $("#at1").html("<span class='parpadea text'><strong>Turno "+""  + data['turno1']+"</strong>")
                            
                        }else{
                            $("#at1").html("<span class='text1'><strong>Turno "+""  + data['turno1']+"</strong>")
                        }
                    
                    }else{
                        $("#at1").html( data['estado1'])
                    }

                    if(data['estado2'] == "Disponible")
                    {
                        if((data['turno2'] > data['turno1']))
                        {
                            $("#at2").html('<span class="parpadea text"><strong>Turno '+' ' + data['turno2']+'</strong>')
                        }else{
                            $("#at2").html('<span class="text1"><strong>Turno '+' ' + data['turno2']+'</strong>')
                        }
                    }else{
                        $("#at2").html( data['estado2'])
                    }

                    if((data['turno1'] > data['turno2']) && (tsonido < data['turno1'] ))
                    {
                        $("#at11").html("<audio src='<?php echo base_url() ?>/mp3/doorbell.mp3' autoplay></audio>");
                        $("#turnosonido").val(data['turno1']);
                            
                    }else if((data['turno2'] > data['turno1']) && (tsonido < data['turno2'] ))
                    {
                        $("#at22").html("<audio src='<?php echo base_url() ?>/mp3/doorbell.mp3' autoplay></audio>")
                        $("#turnosonido").val(data['turno2']);
                            
                    }
                })
                setTimeout(consultarturno, 500);
                
            }  
        //Fin Funcion que Consulta los Turnos
        //Funcion que Consulta los Turnos
            function sonidoturno() 
            {
                //Guardamos el id de la caja de texto en una variable.
                var x = document.getElementById("turnosonido");
                $.ajax
                ({
                    url: '<?php echo base_url("index.php/Rturnero/SonidoTurno") ?>',
                    type: 'POST',
                    dataType: 'json',
                    data: {accion:'execute'},
                })
                .done(function(data) 
                {
                    if(data['estado'] == "Encontrado")
                    {
                        //Imprimimos el valor de una variable en un id de caja de texto.
                        x.value = x.value.innerHTML = data['estado1'];
                        console.log(data['estado1'])
                    }
                })
                
                
            }  
        //Fin Funcion que Consulta los Turnos
    </script>

    </body>
</html>

                 