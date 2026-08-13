 
//Permite filtrar y cargar el select Lote de forma dinamica segun el tipo.
$('#tipo_estrategico').change(function(event){

        var valorId = $('#idfinca').val(); 

        $.get(`/home/sisga-admin/finca/`+valorId+`/ganaderia/asignar-series/tipo/${event.target.value}`, function(response,tipo){
        $("#nombrelote").empty();
            response.forEach(element => {   
            $("#nombrelote").append(`<option value='${element.nombre_lote}'> ${element.nombre_lote} </option>`);
        });
    });
}); 
$('#tipo_temporada').change(function(event){
        
        var Idvalor = $('#idfinca').val(); 
        $.get(`/home/sisga-admin/finca/`+Idvalor+`/ganaderia/asignar-series/tipo/${event.target.value}`, function(response,tipo){
        
        $("#nombrelote").empty();
            response.forEach(element => {   
            $("#nombrelote").append(`<option value='${element.nombre_lote}'> ${element.nombre_lote} </option>`);
        });
    });
}); 
$('#tipo_pastoreo').change(function(event){
        var valorId = $('#idfinca').val(); 
        $.get(`/home/sisga-admin/finca/`+valorId+`/ganaderia/asignar-series/tipo/${event.target.value}`, function(response,tipo){
        //console.log(response);
        $("#nombrelote").empty();
            response.forEach(element => {   
            $("#nombrelote").append(`<option value='${element.nombre_lote}'> ${element.nombre_lote} </option>`);
        });
    });
}); 

//Permite filtrar y cargar el select Sub-Lote de forma dinamica.
$('#nombrelote').change(function(event){
    $.get(`/home/sisga-admin/finca/${event.target.value}/ganaderia/asignar-series/${event.target.value}`, function(response,nombrelote){
        
        ///home/ganaderia/asignar-series/
       // console.log(response);

         if ($.trim(response) != '') {
         $("#sublote").empty();
            response.forEach(element => {   
            $("#sublote").append(`<option value='${element.sub_lote}'> ${element.sub_lote} </option>`);
        });
            } else {
            $("#sublote").empty();  
            $("#sublote").append(`<option value=''> No posee Sub lote </option>`);
         }
    }); 
});


//Permite filtrar y cargar el select tipologia de forma dinamica de forma dinamica.
$('#sexo').change(function(event){
    $.get(`/home/ganaderia/ficha-de-ganado/sexo/${event.target.value}`, function(resp,sexo){
        //console.log(resp);

         if ($.trim(resp) != '') {
         $("#tipologia").empty();
            resp.forEach(element => {   
            $("#tipologia").append(`<option value='${element.id_tipologia}'> ${element.nombre_tipologia} </option>`);
        });
            } else {
            $("#tipologia").empty();  
            $("#tipologia").append(`<option value=''> Seleccione una opción </option>`);
         }
    }); 
});

//Permite cargar el select si es de toro o es pajuela.
// Comprobacion usando .prop() (jQuery > 1.6)

// Comprobacion usando .prop() (jQuery > 1.6)

//Con esto llenaremos el campo campos. 
if ($('#espajuela').prop('checked') ) {
    //console.log("Checkbox seleccionado");
    $("#seriepadre").hide();
    $("#pajuela").show();
    } else {
    $("#seriepadre").show();
    $("#pajuela").hide();
}


//Con este los llenaremos si se hacen cambios en tiempo real
$('#espajuela').on('change', function() {
    if ($(this).is(':checked') ) {
        //console.log("Checkbox " + $(this).prop("id") +  " (" + $(this).val() + ") => Seleccionado");
          $("#seriepadre").hide();
          $("#pajuela").show(); 
    } else {
        //console.log("Checkbox " + $(this).prop("id") +  " (" + $(this).val() + ") => Deseleccionado");
        $("#seriepadre").show();
        $("#pajuela").hide();
    }
});

/*
*Función que permie calcular en tiempo real la diferencia de dia 
*para el calculo de peso.
*/
$('#fecha').on('change',function(){
       calculodia();
});

function calculodia()
{
    
    var fecr = new Date(document.getElementById('fecr').value);    
    var fulpes = new Date(document.getElementById('fulpes').value);
    var fecha = new Date(document.getElementById('fecha').value);

    if  ( isNaN(fulpes) ) {
        if (fulpes > fecha) {
        Swal.fire({
                text:'Fecha de último Pesaje no puede ser mayor a la Fecha de Pesaje',
                icon: 'error',
                title:'¡Registro de Peso!'
        }) 
        } else {
            var difdia =fecha.getTime() - fecr.getTime();
            var contdia = Math.round(difdia/(1000*60*60*24));
            $("#difdia").val(contdia);
        }
        
        } else {
        if (fulpes > fecha) {
                Swal.fire({
                text:'Fecha de último Pesaje no puede ser mayor a la Fecha de Pesaje',
                icon: 'error',
                title:'¡Registro de Peso!'
        })
            } else {
                var difdia =fecha.getTime() - fulpes.getTime();
                var contdia = Math.round(difdia/(1000*60*60*24));
                $("#difdia").val(contdia);
            }      
        }      
} 
/*
*Función que permie calcular en tiempo real GDP 
*y peso ganado.
*/
$('#peso').on('change',function(){
       calculogdp();
});

function calculogdp(){
    var peso = document.getElementById('peso').value;
    var pesoactual = document.getElementById('pesoactual').value;
    var dias = document.getElementById('difdia').value;
    var gdp = (peso - pesoactual)/dias;
    var pesoganado = gdp * dias;
    
    if (pesoactual > peso) {
        var gdp = (peso - pesoactual)/dias;    
        $("#gdp").val(gdp);
        $("#pgan").val(pesoganado);
    } else {
        var gdp = (peso - pesoactual)/dias;
        $("#gdp").val(gdp);
        $("#pgan").val(pesoganado);    
    }

}

/*
* Con esto se permite que una serie pueda ser activada a través de un
* motivo de entrada, con su respectiva fecha de entrada. 
*/

if ($('#status').prop('checked') ) {
    console.log("Checkbox seleccionado");
    $("#motivo_e").hide();
    $("#label_motivo_e").hide();
    } else {
    $("#motivo_e").hide();
    $("#label_motivo_e").hide();
}
/*
* Con este Colocaremos que el campo motivo de entrada  
* si se hacen cambios en tiempo real
*/
$('#status').on('change', function() {
    
    //Si el swith está chequeado muestra el campo sino lo oculta
    if ($(this).is(':checked') ) {
          $("#motivo_e").show(); 
          $("#label_motivo_e").show();
    } else {
        $("#motivo_e").hide();
        $("#label_motivo_e").hide();
        // Muestra el modal 
        $('#inactiveModal').modal('show'); 
    }


});



/*
*Función que permie calcular la fecha final basado en 9 meses  
*/

$('#fecini').on('change',function(){
       //console.log('Hola Fecha');
       var day = 365; //Días que duraría la temporada reproductiva
       calculosumadias(day);
});

function calculosumadias(day)
{
    //var fecini = new Date(document.getElementById('fecini').value);
    var fecini = new Date($('#fecini').val());
    //console.log(fecini);    
    var dias = day; //Equivale a 9 meses de toda la temporada de reproducción 11 meses
    fecini.setDate(fecini.getDate() + dias);
    //console.log(fecini); 
    fecfin = fecini.toJSON().slice(0,10); // Se transforma para que lo tome. 
    $("#fecfin").val(fecfin);
} 

/*
*Función que permie calcular la fecha final basado en 3 meses  
*/
$('#fechainicialciclo').on('change',function(){
    //   console.log('Hola Fecha');
       var day = 90;
       caldate(90);
       duracion();
});

$('#fechafinalciclo').on('change',function(){
    //   console.log('Hola Fecha');
       duracion();
});

function caldate(day)
{
    
    var fecini = new Date($('#fechainicialciclo').val());
    //var fecfin = new Date(document.getElementById('fechafinalciclo').value);
    //console.log(fecini);    
    var dias = day; //Equivale a 9 meses de toda la temporada de reproducción 11 meses
    
    fecini.setDate(fecini.getDate() + dias);
    //console.log(fecini); 
    fecfin = fecini.toJSON().slice(0,10); // Se transforma para que lo tome. 
    $("#fechafinalciclo").val(fecfin);    
   
} 

function duracion(){
    //Fecha Inicial de Ciclo
    var fechaini = new Date(document.getElementById('fechainicialciclo').value);
    var fechafini = new Date(document.getElementById('fechafinalciclo').value);
    var year1 = fechaini.getFullYear();
    var year2 = fechafini.getFullYear();
    var month1 = fechaini.getMonth()+1; 
    var month2 = fechafini.getMonth();
    
    numberOfMonths=(year2-year1)*12+(month2-month1);

     if  ( isNaN(fechafini) ) {

         Swal.fire({
                text:'Fecha Final no posee valor - Seleccione una Fecha',
                icon: 'error',
                title:'¡Fechas con valores no validos!'
        })

     }

    if (fechaini > fechafini) {
        
        Swal.fire({
                text:'Fecha Inicial no puede ser mayor a la Fecha Final',
                icon: 'error',
                title:'¡Fechas con valores no validos!'
        })
        } else {
            if (numberOfMonths==0) {
               var difdia =fechafini.getTime() - fechaini.getTime();
               var contdia = Math.round(difdia/(1000*60*60*24));
               diadura = contdia;
            } else {
                var difdia =fechafini.getTime() - fechafini.getTime();
                var contdia = Math.floor(difdia/(1000*60*60*24));
                var daymes = fechafini.getDate();
                diadura = daymes;
            }    
        }
    if (diadura <0) {
        diadura = diadura*(-1);
    }

    dura = numberOfMonths +"-"+ diadura;

    $("#duracion").val(dura);  
}

/*
* Aqui el procedimiento o function que permite calcular los Intervalos entre Registro de Celos
*/
/*
*Función que permie calcular en tiempo real la diferencia de dia 
*para el calculo de peso.
*/


$('#fregistro').on('change',function(){

    var dec = document.getElementById('dec').value;
    
    calproxcelo(dec);    
    calculoier();
    calintdiaabi(); 
});


function calculoier()
{
    
    var fregistro = new Date(document.getElementById('fregistro').value);    
    var fecu = new Date(document.getElementById('fecu').value);
 

    if  ( isNaN(fecu) ) {
        if (fecu > fregistro) {
        Swal.fire({
                text:'Fecha de Último Celo o Servicio no puede ser mayor a la Fecha de Registro Actual',
                icon: 'error',
                title:'¡Fechas con valores no validos!'
        })
        } else {
            var difdia = fregistro.getTime() - fregistro.getTime();
            var contdia = Math.round(difdia/(1000*60*60*24));
           
            $("#ier").val(contdia);
        }
        
        } else {
        if (fecu > fregistro) {
    
             Swal.fire({
                    text:'Fecha de Último Celo o Servicio no puede ser mayor a la Fecha de Registro Actual',
                    icon: 'error',
                    title:'¡Fechas con valores no validos!'
            })
            } else {
                var difdia =fregistro.getTime() - fecu.getTime();
                var contdia = Math.round(difdia/(1000*60*60*24));
                
                $("#ier").val(contdia);
            }      
        }        
}

  function calproxcelo(day)
{
    
    //var fechaini = new Date($('#fregistro').val());
    var fechaini = new Date(document.getElementById('fregistro').value);   
    var dias = parseInt(day);
    //console.log(dias);     //Equivale a 9 meses de toda la temporada de reproducción 11 meses
    fechaini.setDate(fechaini.getDate() + dias);
    //console.log(fecini); 
    fecfin = fechaini.toJSON().slice(0,10); // Se transforma para que lo tome. 
    $("#fproxcelo").val(fecfin);    
   
} 

function calintdiaabi()
{
    
    var fregistro = new Date(document.getElementById('fregistro').value);    
    var fecup = new Date(document.getElementById('fecup').value);
    

    if  ( isNaN(fecup) ) {
    
        if (fecup > fregistro) {

            Swal.fire({
                text:'Posee un Último Parto no puede ser mayor a la Fecha de Registro Actual',
                icon: 'error',
                title:'¡Rango de Fecha No valido!'
            })

        } else {
            var difdia = fregistro.getTime() - fregistro.getTime();
            var contdia = Math.round(difdia/(1000*60*60*24));
            $("#ida").val(contdia);
        }
        
        } else {
        if (fecup > fregistro) {
              Swal.fire({
                text:'Fecha de Último Parto no puede ser mayor a la Fecha de Registro Actual',
                icon: 'error',
                title:'¡Rango de Fecha No valido!'
            })

            } else {
                var difdia = fregistro.getTime() - fecup.getTime();
                 var contdia = Math.round(difdia/(1000*60*60*24));
                $("#ida").val(contdia);
            }      
        }        
}

$('#fecharegistro').on('change',function(){

    /*
    * Esto es por cada cambio en el campo Fecha de Registro limpie los campos.
    */
    $("#festipre").val("");
    $("#faprosecado").val(""); 
    $("#faproparto").val("");  
    
    diaprenez();
  
    var tsecado = document.getElementById('tsecado').value;
    fechaaproxsecado(tsecado);

    var tgesta = document.getElementById('tgesta').value; 
    fechaaproxparto(tgesta); 

    intdiaabi();

    calculoierparto();

});

$('#mesesprenez').on('change',function(){
    /*
    * Esto es por cada cambio en el campo Fecha de Registro limpie los campos.
    */

    $("#festipre").val("");
    $("#faprosecado").val(""); 
    $("#faproparto").val(""); 
    mesesprenez(); 
    var tsecado = document.getElementById('tsecado').value;
    fechaaproxsecado(tsecado);

    var tgesta = document.getElementById('tgesta').value; 
    fechaaproxparto(tgesta); 

    intdiaabi();

    calculoierparto();

});

function diaprenez()
{
    
    var fregistro = new Date(document.getElementById('fecharegistro').value + "T00:00:00");
    var fecus = new Date(document.getElementById('fecus').value + "T00:00:00");
    var fechaMaxi = new Date(document.getElementById('fechaMaxi').value + "T00:00:00");    

    if ($('#nral').prop('checked') ) {
        
        if  ( isNaN(fecus) ) {

            if (fecus > fregistro) {
                Swal.fire({
                    text:'Error en Rango de Fecha: Fecha del último servicio no puede ser mayor a la Fecha de Registro Actual',
                    icon: 'error',
                    title:'¡Rango de Fecha No valido!'
                })

                return false; 
            } else {
                /*
                if(fechaMaxi > fregistro){
                    Swal.fire({
                        text:'Error en tiempo de Registro: Toro (s) activos para ésta fecha de registro ',
                        icon: 'error',
                        title:'¡Tiempo de Registro No valido!'
                    })
                 return false;
                }
                */ 

                var difdia = fechaMaxi.getTime() - fregistro.getTime();
                var contadordia = Math.round(difdia/(1000*60*60*24));
                var mesesp = Math.round( (parseInt(contadordia))/30,1);

            
                $('#mesesprenez').val(mesesp);

                if(mesesp<0){
                    Swal.fire({
                        text:'Error en tiempo de preñez: el tiempo probable de preñez no puede ser menora cero (0)',
                        icon: 'error',
                        title:'¡Tiempo de Preñez No valido!'
                    })
                }
                
                var contdia = (parseInt(mesesp))*30; 
                //Con esto calculamos en este mismo procedimiento la fecha aproximada de preñez
                fregistro.setDate(fregistro.getDate() - contdia);
                var fecprenez = fregistro.toJSON().slice(0,10); 
                
                $("#festipre").val(fecprenez);
            }
        } else {
            
       
            if (fecus > fregistro) {
            
                Swal.fire({
                    text:'Error en Rango de Fecha: Fecha del último servicio no puede ser mayor a la Fecha de Registro Actual',
                    icon: 'error',
                    title:'¡Rango de Fecha No valido!'
                })
            
            } else {
                
                /*
                if(fechaMaxi > fregistro){
                    Swal.fire({
                        text:'Error en tiempo de Registro: Toro (s) activos para ésta fecha de registro ',
                        icon: 'error',
                        title:'¡Tiempo de Registro No valido!'
                    })
                 return false;
                }
                */

                var difdia = fechaMaxi.getTime() - fregistro.getTime();   
                var contadordia = Math.round(difdia/(1000*60*60*24));
                var mesesp = Math.round( (parseInt(contadordia))/30,1);


                $('#mesesprenez').val(mesesp);

                if(mesesp<0){
                    Swal.fire({
                        text:'Error en tiempo de preñez: el tiempo probable de preñez no puede ser menora cero (0)',
                        icon: 'error',
                        title:'¡Tiempo de Preñez No valido!'
                    })
                 return false;   
                }

                var contdia = (parseInt(mesesp))*30; 

                //Con esto calculamos en este mismo procedimiento la fecha aproximada de preñez
                fregistro.setDate(fregistro.getDate() - contdia);
                var fecprenez = fregistro.toJSON().slice(0,10);

                $("#festipre").val(fecprenez);
            }      
        }
   
    }else{
    
        
        if  ( isNaN(fecus) ) {
            
            if (fecus > fregistro) {
                Swal.fire({
                        text:'Error en Rango de Fecha: Fecha del último servicio no puede ser mayor a la Fecha de Registro Actual',
                        icon: 'error',
                        title:'¡Rango de Fecha No valido!'
                    })
            } else {
        
                var difdia = fregistro.getTime() - fregistro.getTime();
                var contdia = Math.round(difdia/(1000*60*60*24));
            
                $("#diaprenez").val(contdia);

                //Con esto calculamos en este mismo procedimiento la fecha aproximada de preñez
                fregistro.setDate(fregistro.getDate() - contdia);
                var fecprenez = fregistro.toJSON().slice(0,10);
                $("#festipre").val(fecprenez);
            }
        
        } else {

            if (fecus > fregistro) {
            
                Swal.fire({
                    text:'Error en Rango de Fecha: Fecha del último servicio no puede ser mayor a la Fecha de Registro Actual',
                    icon: 'error',
                    title:'¡Rango de Fecha No valido!'
                })

            } else {
                
                var difdia =fregistro.getTime() - fecus.getTime();
                var contdia = Math.round(difdia/(1000*60*60*24));
                
                $("#diaprenez").val(contdia);
                
                //Con esto calculamos en este mismo procedimiento la fecha aproximada de preñez
                fregistro.setDate(fregistro.getDate() - contdia);
                var fecprenez = fregistro.toJSON().slice(0,10);
                
                $("#festipre").val(fecprenez);
            }      
        }
    }          
}  

function mesesprenez()
{
    
    var fregistro = new Date(document.getElementById('fecharegistro').value);
    var fecus = new Date(document.getElementById('fecus').value);
    var fechaMaxi = new Date(document.getElementById('fechaMaxi').value);    


    if ($('#nral').prop('checked') ) {
        
        if  ( isNaN(fecus) ) {
       
            if (fecus > fregistro) {
                Swal.fire({
                    text:'Error en Rango de Fecha: Fecha del último servicio no puede ser mayor a la Fecha de Registro Actual',
                    icon: 'error',
                    title:'¡Rango de Fecha No valido!'
                })

            } else {
            
                var mpz = (document.getElementById('mesesprenez').value)*30;
                var contdia = (parseInt(mpz)); 
               
                fregistro.setDate(fregistro.getDate() - contdia);
                var fecprenez = fregistro.toJSON().slice(0,10); 
                
                $("#festipre").val(fecprenez);
            }
        } else {
            
            if (fecus > fregistro) {
            
             Swal.fire({
                    text:'Error en Rango de Fecha: Fecha del último servicio no puede ser mayor a la Fecha de Registro Actual',
                    icon: 'error',
                    title:'¡Rango de Fecha No valido!'
                })
            } else {
                
                /*
                if(fechaMaxi > fregistro){
                    Swal.fire({
                        text:'Error en tiempo de Registro: Toro (s) activos para ésta fecha de registro ',
                        icon: 'error',
                        title:'¡Tiempo de Registro No valido!'
                    })
                 return false;
                }
                */

                var difdia =fregistro.getTime() - fechaMaxi.getTime();
                var mpz = (document.getElementById('mesesprenez').value)*30; 
                var contdia = parseInt(mpz); 
                //Con esto calculamos en este mismo procedimiento la fecha aproximada de preñez
                fregistro.setDate(fregistro.getDate() - contdia);
                var fecprenez = fregistro.toJSON().slice(0,10);

                $("#festipre").val(fecprenez);
            }      
        }
   
    }else{

        if  ( isNaN(fecus) ) {
        if (fecus > fregistro) {
            Swal.fire({
                    text:'Error en Rango de Fecha: Fecha del último servicio no puede ser mayor a la Fecha de Registro Actual',
                    icon: 'error',
                    title:'¡Rango de Fecha No valido!'
                })
        } else {
            var difdia = fregistro.getTime() - fregistro.getTime();
            var contdia = Math.round(difdia/(1000*60*60*24));
            $("#diaprenez").val(contdia);

            //Con esto calculamos en este mismo procedimiento la fecha aproximada de preñez
            fregistro.setDate(fregistro.getDate() - contdia);
            var fecprenez = fregistro.toJSON().slice(0,10);
            $("#festipre").val(fecprenez);
        }
        
        } else {
        if (fecus > fregistro) {
            
            Swal.fire({
                text:'Error en Rango de Fecha: Fecha del último servicio no puede ser mayor a la Fecha de Registro Actual',
                icon: 'error',
                title:'¡Rango de Fecha No valido!'
            })
            } else {
                var difdia =fregistro.getTime() - fecus.getTime();
                var contdia = Math.round(difdia/(1000*60*60*24));
                $("#diaprenez").val(contdia);
                
                //Con esto calculamos en este mismo procedimiento la fecha aproximada de preñez
                fregistro.setDate(fregistro.getDate() - contdia);
                var fecprenez = fregistro.toJSON().slice(0,10);
                $("#festipre").val(fecprenez);
            }      
        }
    }          
} 

function fechaaproxsecado(dias)
{
   //var fechaaproxparto = new Date(document.getElementById('faproparto').value);    

    var fprenez = new Date(document.getElementById('festipre').value);    
    var days = parseInt(dias);

    fprenez.setDate(fprenez.getDate() + days);
    var fechasecado = fprenez.toJSON().slice(0,10);
            $("#faprosecado").val(fechasecado);
           
}

function fechaaproxparto(dias)
{
    var fprenez = new Date(document.getElementById('festipre').value);    
    
    var days = parseInt(dias);

    fprenez.setDate(fprenez.getDate() + days);
    var fechaaproxparto = fprenez.toJSON().slice(0,10);
            $("#faproparto").val(fechaaproxparto);
           
}

function intdiaabi()
{
    
    var fregistro = new Date(document.getElementById('festipre').value);    
    var fecup = new Date(document.getElementById('fecup').value);
    
    if  ( isNaN(fecup) ) {
        if (fecup > fregistro) {
       
        Swal.fire({
                text:'Error en Rango de Fecha: Fecha de Último Parto no puede ser mayor a la Fecha Estimada de Preñez',
                icon: 'error',
                title:'¡Rango de Fecha No valido!'
            })
        } else {
            var difdia = fregistro.getTime() - fregistro.getTime();
            var contdia = Math.round(difdia/(1000*60*60*24));
            $("#ida").val(contdia);
        }
        
        } else {
        if (fecup > fregistro) {
        
            Swal.fire({
                text:'Error en Rango de Fecha: Fecha de Último Parto no puede ser mayor a la Fecha Estimada de Preñez',
                icon: 'error',
                title:'¡Rango de Fecha No valido!'
            })
            } else {
                var difdia =fregistro.getTime() - fecup.getTime();
                var contdia = Math.round(difdia/(1000*60*60*24));
                $("#ida").val(contdia);
            }      
        }        
}

function calculoierparto()
{
    
    var fecup = new Date(document.getElementById('fecup').value);    
    var faproxparto = new Date(document.getElementById('faproparto').value);
 

    if  ( isNaN(fecup) ) {
        if (fecup > faproxparto) {
    
        Swal.fire({
                text:'Error en Rango de Fecha: Fecha de Último Parto no puede ser mayor a la Fecha Aproximada Parto',
                icon: 'error',
                title:'¡Rango de Fecha No valido!'
        })
        } else {
            var difdia = faproxparto.getTime() - faproxparto.getTime();
            var contdia = Math.round(difdia/(1000*60*60*24));
            $("#ier").val(contdia);
        }
        
        } else {
        if (fecup > faproxparto) {
         
            Swal.fire({
                text:'Error en Rango de Fecha: Fecha de Último Parto no puede ser mayor a la Fecha Aproximada Parto',
                icon: 'error',
                title:'¡Rango de Fecha No valido!'
            })
            } else {
                var difdia =faproxparto.getTime() - fecup.getTime();
                var contdia = Math.round(difdia/(1000*60*60*24));
                $("#ier").val(contdia);
            }      
        }        
}

/*
*--> Aquí ocultamos los campos si es pajuela o Toro
*/
//Con esto llenaremos el campo campos. 
if ($('#serie_paju').prop('checked') ) {
    console.log("Checkbox seleccionado");
        $(".col-toro").hide();
        $(".col-paju").show();
        //$("#cantpaju").show();
        //$("#resp").show();
    } else {
        $(".col-toro").show();
        $(".col-paju").hide();
        //$("#cantpaju").hide();
        //$("#resp").hide();
}

//Con este los llenaremos si se hacen cambios en tiempo real
$('#serie_toro').on('change', function() {
    if ($(this).is(':checked') ) {
        //console.log("Checkbox " + $(this).prop("id") +  " (" + $(this).val() + ") => Seleccionado");
          $(".col-paju").hide();
          $(".col-toro").show(); 
    } else {
        //console.log("Checkbox " + $(this).prop("id") +  " (" + $(this).val() + ") => Deseleccionado");
        $(".col-paju").show();
        $(".col-toro").hide();
    }
});
//Con este los llenaremos si se hacen cambios en tiempo real
$('#serie_paju').on('change', function() {
    if ($(this).is(':checked') ) {
        //console.log("Checkbox " + $(this).prop("id") +  " (" + $(this).val() + ") => Seleccionado");
          $(".col-paju").show();
          $(".col-toro").hide(); 
    } else {
        //console.log("Checkbox " + $(this).prop("id") +  " (" + $(this).val() + ") => Deseleccionado");
        $(".col-paju").hide();
        $(".col-toro").show();
    }
});

//Nos permitirá mostrar el campo Días de preñez si es de tipo inseminación. 
if ($('#mia').prop('checked') ) {
//    console.log("Checkbox seleccionado");
    $("#mesesprenez").hide();
    $("#labelmeses").hide();
    $("#diaprenez").show();
    $("#labeldias").show();

   // $("#mesesprenez").val('');
    
} else {
    $("#mesesprenez").show();
    $("#labelmeses").show();
    $("#diaprenez").hide();
    $("#labeldias").hide();
   // $("#diaprenez").val('');
}

//Si hay cambios en el input nos mostrará ya sea el campo díasde preñez o meses de preñez.
$('#mia').on('change', function() {
    if ($(this).is(':checked') ) {
        //console.log("Checkbox " + $(this).prop("id") +  " (" + $(this).val() + ") => Seleccionado");
          $("#mesesprenez").hide();
          $("#labelmeses").hide();
          $("#diaprenez").show(); 
          $("#labeldias").show();
        //  $("#mesesprenez").val('');
    } else {
        //console.log("Checkbox " + $(this).prop("id") +  " (" + $(this).val() + ") => Deseleccionado");
        $("#mesesprenez").show();
        $("#labelmeses").show();
        $("#diaprenez").hide();
        $("#labeldias").hide();
       //  $("#diaprenez").val('');
    }
});

//Si hay cambios en el input nos mostrará ya sea el campo díasde preñez o meses de preñez.
$('#monta_mixta').on('change', function() {
    if ($(this).is(':checked') ) {
        
        $("#mesesprenez").show();
        $("#labelmeses").show();
        $("#diaprenez").hide();
        $("#labeldias").hide();  
      //  $("#mesesprenez").val('');
    } else {        
        $("#mesesprenez").hide();
        $("#labelmeses").hide();
        $("#diaprenez").show(); 
        $("#labeldias").show();
      //  $("#diaprenez").val('');
    }
});

//Si hay cambios en el input nos mostrará ya sea el campo díasde preñez o meses de preñez.
$('#nral').on('change', function() {
    if ($(this).is(':checked') ) {
        
        $("#mesesprenez").show();
        $("#labelmeses").show();
        $("#diaprenez").hide();
        $("#labeldias").hide();  
        
        $("#diaprenez").val('');
    } else {        
        $("#mesesprenez").hide();
        $("#labelmeses").hide();
        $("#diaprenez").show(); 
        $("#labeldias").show();
        $("#mesesprenez").val('');
    }
});

if ($('#customCheckbox1').prop('checked') ) {
        $( '.tab-cri a[data-toggle=tab]' ).removeClass( 'disabled' );
    } else {
        $( '.tab-cri a[data-toggle=tab]' ).addClass( 'disabled' ); 
}

//Con este los llenaremos si se hacen cambios en tiempo real
$('#customCheckbox1').on('change', function() {
    if ($(this).is(':checked') ) {
        //quitamos la clase disable
        $( '.tab-cri a[data-toggle=tab]' ).removeClass( 'disabled' );
    } else {
        $( '.tab-cri a[data-toggle=tab]' ).addClass( 'disabled' ); 
    }
});
/*
* Esto es para ocultar o mostrar el form de nacimiento muerto
*/

$('#cria1').on('click', function() {

    if ($('#vivo').prop('checked') ) {
        $(".becerrovivo").show();
        $(".becerromuerto").hide();
        } else {
        $(".becerrovivo").hide();
        $(".becerromuerto").show();
    }    
});

$('#cria2').on('click', function() {
    
    if ($('#vivo2').prop('checked') ) {
        $(".becerrovivo").show();
        $(".becerromuerto").hide();
        } else {
        $(".becerrovivo").hide();
        $(".becerromuerto").show();
    }    
}); 

if ($('#vivo').prop('checked') ) {
    $(".becerrovivo").show();
    $(".becerromuerto").hide();
    } else {
    $(".becerrovivo").hide();
    $(".becerromuerto").show();
}

//Con este los llenaremos si se hacen cambios en tiempo real
$('#vivo').on('change', function() {
    if ($(this).is(':checked') ) {
        $(".becerrovivo").show();
        $(".becerromuerto").hide(); 
    } else {
        $(".becerrovivo").hide();
        $(".becerromuerto").show();
    }
});

if ($('#muerto').prop('checked') ) {
    $(".becerrovivo").hide();
    $(".becerromuerto").show();
    } else {
    $(".becerrovivo").show();
    $(".becerromuerto").hide();
}

$('#muerto').on('change', function() {
    if ($(this).is(':checked') ) {
        $(".becerrovivo").hide();
        $(".becerromuerto").show(); 
    } else {
        $(".becerrovivo").show();
        $(".becerromuerto").hide();
    }
}); 

if ($('#vivo2').prop('checked') ) {
    $(".becerrovivo").show();
    $(".becerromuerto").hide();
    } else {
    $(".becerrovivo").hide();
    $(".becerromuerto").show();
}

//Con este los llenaremos si se hacen cambios en tiempo real
$('#vivo2').on('change', function() {
    if ($(this).is(':checked') ) {
        $(".becerrovivo").show();
        $(".becerromuerto").hide(); 
    } else {
        $(".becerrovivo").hide();
        $(".becerromuerto").show();
    }
}); 

if ($('#muerto2').prop('checked') ) {
    $(".becerrovivo").hide();
    $(".becerromuerto").show();
    } else {
    $(".becerrovivo").show();
    $(".becerromuerto").hide();
}

$('#muerto2').on('change', function() {
    if ($(this).is(':checked') ) {
        $(".becerrovivo").hide();
        $(".becerromuerto").show(); 
    } else {
        $(".becerrovivo").show();
        $(".becerromuerto").hide();
    }
});     

/*
*-->>>>>>>>
*/        

if ($('#peso').prop('checked') ) {
 
    $("#porpeso").removeAttr("readonly");
    $("#poredad").attr("readonly","readonly");
    //$("#pajuela").show();
    } else {
    $("#porpeso").attr("readonly","readonly");
    $("#poredad").removeAttr("readonly");
}


//Con este los llenaremos si se hacen cambios en tiempo real
$('#peso').on('click', function() {
    if ($(this).is(':checked') ) {
        $("#porpeso").removeAttr("readonly");
        $("#poredad").attr("readonly","readonly");
    } else {
        $("#porpeso").attr("readonly","readonly");
        $("#poredad").removeAttr("readonly");
    }
});


//Con este los llenaremos si se hacen cambios en tiempo real
$('#edad').on('change', function() {
    if ($(this).is(':checked') ) {
        $("#poredad").removeAttr("readonly");
        $("#porpeso").attr("readonly","readonly");
    } else {
        $("#poredad").attr("readonly","readonly");
        $("#porpeso").removeAttr("readonly");
    }
});

//Con este los llenaremos si se hacen cambios en tiempo real
$('#edad_peso').on('click', function() {
    if ($(this).is(':checked') ) {
       $("#porpeso").removeAttr("readonly");
       $("#poredad").removeAttr("readonly");
    } else {
        $("#porpeso").attr("readonly","readonly");
        $("#poredad").attr("readonly","readonly");
    }
});


/* Función que suma o resta días a una fecha, si el parámetro
   días es negativo restará los días*/
function sumarDias(fecha, dias){
  fecha.setDate(fecha.getDate() + dias);
  return fecha;
}



// Construimos el procedimiento para ver si propiene de una monta de inseminacion o monta natural
// Cuando hay cambios en los meses
$('#mesesprenez').on('change', function() {
   
    // 1.- Obtenos las variables
    var fus         = new Date(document.getElementById('fecus').value);
    var fusprima    = new Date(document.getElementById('fecus').value);
    var festipre    = new Date (document.getElementById('festipre').value);
    var fecharegistro   = new Date(document.getElementById('fecharegistro').value);
    var diaprenez       = document.getElementById('diaprenez').value;
    var mesesprenez     = document.getElementById('mesesprenez').value;
    var dias = 10; 

    var fus         = sumarDias(fus, 1);
    var festipre    = sumarDias(festipre, 1);
    var fecharegistro = sumarDias(fecharegistro, 1);
    
    var fechadia = sumarDias(fusprima, 11);

    if (Boolean(fus)) {
        //Si hay valor en fecha de gistro se valida el método
        if ( (festipre >= fus ) & (festipre <=fechadia) ) {
            $("#mia").prop('checked', true);
            var difdia =fecharegistro.getTime() - fus.getTime();
            var contdia = Math.round(difdia/(1000*60*60*24));
            
            $('#diaprenez').val(contdia);

            if ($('#mia').prop('checked') ) {
                $("#diaprenez").show();
                $("#labeldias").show();
                //Ocultamos el campo meses preñez
                $("#mesesprenez").hide();
                $('#labelmeses').hide();
            } else {
                $("#diaprenez").hide();
                $("#labeldias").hide();

                $("#mesesprenez").show();
                $('#labelmeses').show();
            }            
        } 
        
    } else {
        //Si la fecha de servicio viene vacia se trata de un metodo natural
        $("#nral").prop('checked', true);
    }

});


$('#lotecria1').on('change', function() {

    //0.- Obtenemos el valor del campo Lote de Madre y Lote Cria 1
    var lotemadre       = $("#lotemadre").val(); 
    var lotecria1       = $("#lotecria1").val(); 

    //1.- Se comprueba que el lote de la cria no sea igual al de la madre

    if ( lotecria1 != lotemadre ) {
        //1.1.- Si no es igual se envía el mensaje de notificación 
        //alert('no es igual');
        Swal.fire({
            title: '¡Reasignación de Lote!',
            text:  'El Lote de la Cría es diferente al de Lote de la Madre. ¿Desea reasignarlos a este último Lote?',
            icon:  'info',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Reasignar',
            cancelButtonText: 'No Reasignar',
            allowOutsideClick: false
            }).then((result)=>{
                if (result.value){
                    //Si el resultado fue reasignar    
                    //se cambia el valor del checked del campo cambio lote
                    $("#cambiolotetrue").prop('checked', true);
                } else {
                    //Si no se confirma la preñez por inseminacion
                    //1.- Se decuelve el cambio al check
                    $("#cambiolotefalse").prop('checked', true);
                    $("#lotecria1").val(lotemadre);

                }  
            })
    } else {
        //1.2 Si se confirma se pasa el valor a 1 si no a 0 del campo input cambio  
        //alert('es igual');
        $("#cambiolotefalse").prop('checked', true); 
        $("#lotecria1").val(lotemadre);
    }
  
}); 


$('#lotecria2').on('change', function() {

    //0.- Obtenemos el valor del campo Lote de Madre y Lote Cria 1
    var lotemadre       = $("#lotemadre").val(); 
    var lotecria2       = $("#lotecria2").val(); 

    //1.- Se comprueba que el lote de la cria no sea igual al de la madre

    if ( lotecria2 != lotemadre ) {
        //1.1.- Si no es igual se envía el mensaje de notificación 
        //alert('no es igual');
        Swal.fire({
            title: '¡Reasignación de Lote!',
            text:  'El Lote de la Cría es diferente al de Lote de la Madre. ¿Desea reasignarlos a este último Lote?',
            icon:  'info',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Reasignar',
            cancelButtonText: 'No Reasignar',
            allowOutsideClick: false
            }).then((result)=>{
                if (result.value){
                    //Si el resultado fue reasignar    
                    //se cambia el valor del checked del campo cambio lote
                    $("#cambiolotetrue2").prop('checked', true);
                } else {
                    //Si no se confirma la preñez por inseminacion
                    //1.- Se decuelve el cambio al check
                    $("#cambiolotefalse2").prop('checked', true);
                    $("#lotecria2").val(lotemadre);
                }  
            })
    } else {
        //1.2 Si se confirma se pasa el valor a 1 si no a 0 del campo input cambio  
        //alert('es igual');
        $("#cambiolotefalse2").prop('checked', true); 
        $("#lotecria2").val(lotemadre);
    }

}); 



//Permite filtrar y cargar el select tipologia de forma dinamica de forma dinamica.
$('#sexo2').change(function(event){
    $.get(`/home/ganaderia/vista-report-peso-ajustado/sexo/${event.target.value}`, function(resp,sexo){
        
        //console.log(resp);

         if ($.trim(resp) != '') {
         $("#tipo").empty();
            resp.forEach(element => {   
            $("#tipo").append(`<option value='${element.id_tipologia}'> ${element.nombre_tipologia} </option>`);
        });
            } else {
            $("#tipo").empty();  
            $("#tipo").append(`<option value=''> Seleccione una opción </option>`);
         }
    }); 
});

//Permite filtrar y cargar el select tipologia de forma dinamica de forma dinamica.
$('#sexo1').change(function(event){
    $.get(`/home/ganaderia/vista-report-peso-ajustado/sexo/${event.target.value}`, function(resp,sexo){
        
        //console.log(resp);

         if ($.trim(resp) != '') {
         $("#tipo").empty();
            resp.forEach(element => {   
            $("#tipo").append(`<option value='${element.id_tipologia}'> ${element.nombre_tipologia} </option>`);
        });
            } else {
            $("#tipo").empty();  
            $("#tipo").append(`<option value=''> Seleccione una opción </option>`);
         }
    }); 
});


$(document).ready(function() {

let elementoActivo = document.querySelector('input[name="sexo"]:checked');
    if(elementoActivo.value=="0") {
    
    let sexo = elementoActivo.value;
    
        $.get(`/home/ganaderia/vista-report-peso-ajustado/sexo/`+sexo, function(resp,sexo){
            
            if ($.trim(resp) != '') {
            $("#tipo").empty();
                resp.forEach(element => {   
                $("#tipo").append(`<option value='${element.id_tipologia}'> ${element.nombre_tipologia} </option>`);
            });
                } else {
                $("#tipo").empty();  
                $("#tipo").append(`<option value=''> Seleccione una opción </option>`);
             }
        });
    } 
});

