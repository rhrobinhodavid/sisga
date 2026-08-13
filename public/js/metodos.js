/*
$('#additem').on('click', function() {
    var idt = document.getElementById("idtitulo").value;
	var idtitulo = parseInt(idt);
	//ahora se lo pasamos al modal
	$("#iddelanota").val(idtitulo);     
});
*/

//Con esta funcion obtenemos la informacion y la pasamos al modal
obtenerItem = function(id, contenido){
	$("#iditemnota").val(id);
	$("#itemcontent").val(contenido);
};

//Con esto mostramos los campos de reporte de celos 
if ($('#celos').prop('checked') ) {
    $(".celos").show();
    $(".servicios").hide();
    $(".palpaciones").hide();
    $(".prenez").hide();
    $(".parto").hide();
    $(".aborto").hide();
    $(".pnc").hide();
    } else {
    $(".celos").hide();
    $(".servicios").show();
    $(".palpaciones").show();
    $(".prenez").show(); 
    $(".parto").show();
    $(".aborto").show();
    $(".pnc").show();
}

//Con este los llenaremos si se hacen cambios en tiempo real
$('#celos').on('change', function() {
    if ($(this).is(':checked') ) {        
        $(".celos").show(); 
        $(".servicios").hide();
        $(".palpaciones").hide();
        $(".prenez").hide();
        $(".parto").hide();
        $(".aborto").hide();
        $(".pnc").hide();
    } else {
        $(".celos").hide();
        $(".servicios").show();
        $(".palpaciones").show(); 
        $(".prenez").show();
        $(".parto").show();
        $(".aborto").show();
        $(".pnc").show(); 
    }
});

$('#servicios').on('change', function() {
    if ($(this).is(':checked') ) {        
        $(".servicios").show(); 
        $(".celos").hide();
        $(".palpaciones").hide();
        $(".prenez").hide();
        $(".parto").hide();
        $(".aborto").hide();
        $(".pnc").hide();
    } else {
        $(".servicios").hide();
        $(".celos").show();
        $(".palpaciones").show();
        $(".prenez").show();
        $(".parto").show();
        $(".aborto").show();
        $(".pnc").show();
    }
});

$('#palpaciones').on('change', function() {
    if ($(this).is(':checked') ) {        
        $(".servicios").hide(); 
        $(".celos").hide();
        $(".palpaciones").show();
        $(".prenez").hide();
        $(".parto").hide();
        $(".aborto").hide();
        $(".pnc").hide();
    } else {
        $(".servicios").show();
        $(".celos").show();
        $(".palpaciones").hide();
        $(".parto").show();
        $(".aborto").show();
        $(".pnc").show();
    }
});

$('#prenez').on('change', function() {
    if ($(this).is(':checked') ) {        
        $(".servicios").hide(); 
        $(".celos").hide();
        $(".palpaciones").hide();
        $(".prenez").show();
        $(".parto").hide();
        $(".aborto").hide();
        $(".pnc").hide();
    } else {
        $(".servicios").show();
        $(".celos").show();
        $(".palpaciones").show();
        $(".prenez").hide();
        $(".parto").show();
        $(".aborto").show();
        $(".pnc").show();
    }
});

$('#partos').on('change', function() {
    if ($(this).is(':checked') ) {        
        $(".servicios").hide(); 
        $(".celos").hide();
        $(".palpaciones").hide();
        $(".prenez").hide();
        $(".parto").show();
        $(".aborto").hide();
        $(".pnc").hide();
    } else {
        $(".servicios").show();
        $(".celos").show();
        $(".palpaciones").show();
        $(".prenez").show();
        $(".parto").hide();
        $(".aborto").show();
        $(".pnc").show();
    }
});

$('#abortos').on('change', function() {
    if ($(this).is(':checked') ) {        
        $(".servicios").hide(); 
        $(".celos").hide();
        $(".palpaciones").hide();
        $(".prenez").hide();
        $(".parto").hide();
         $(".aborto").show();
         $(".pnc").hide();
    } else {
        $(".servicios").show();
        $(".celos").show();
        $(".palpaciones").show();
        $(".prenez").show();
        $(".parto").show();
        $(".aborto").hide();
        $(".pnc").show();

    }
});

$('#partopnc').on('change', function() {
    if ($(this).is(':checked') ) {        
        $(".servicios").hide(); 
        $(".celos").hide();
        $(".palpaciones").hide();
        $(".prenez").hide();
        $(".parto").hide();
         $(".aborto").hide();
         $(".pnc").show();
    } else {
        $(".servicios").show();
        $(".celos").show();
        $(".palpaciones").show();
        $(".prenez").show();
        $(".parto").show();
        $(".aborto").show();
        $(".pnc").hide();

    }
});

//Activa el check de la tabla
$('#idselectall').on('click', function(){
    $('.idserie').prop('checked', this.checked); 
});

$('.idserie').on('click', function(){
    if($('.idserie').length == $('.idserie:checked').length){
        $('#idselectall').prop('checked', true);
    }else{
        $('#idselectall').prop('checked', false); 
    }    
});


//Activa el check de la tabla
$('#idselectalldestete').on('click', function(){
    $('.idserie').prop('checked', this.checked); 
});

$('.idserie').on('click', function(){
    if($('.idserie').length == $('.idserie:checked').length){
        $('#idselectalldestete').prop('checked', true);
    }else{
        $('#idselectalldestete').prop('checked', false); 
    }    
});


//Activa el check de la tabla
$('#idselectallgeneral').on('click', function(){
    $('.idserie').prop('checked', this.checked); 
});

$('.idserie').on('click', function(){
    if($('.idserie').length == $('.idserie:checked').length){
        $('#idselectallgeneral').prop('checked', true);
    }else{
        $('#idselectallgeneral').prop('checked', false); 
    }    
});



//Permite filtrar y cargar el select tipologia de forma dinamica de forma dinamica.
$('#tipo_actual').change(function(event){
    $.get(`/home/ganaderia/cambio-tipologia/tipologia/${event.target.value}`, function(resp,tipo_actual){
        console.log(resp);

         if ($.trim(resp) != '') {
         $("#tipopropuesta").empty();
            resp.forEach(element => {   
            $("#tipopropuesta").append(`<option value='${element.nombre_tipologia}'> ${element.nombre_tipologia} </option>`);
        });
            } else {
            $("#tipopropuesta").empty();  
            $("#tipopropuesta").append(`<option value=''> Seleccione una opción </option>`);
         }
    }); 
});


//Permite filtrar y cargar el select tipologia de forma dinamica de forma dinamica.
$('#destino').change(function(event){
    $.get(`/home/ganaderia/lote-finca/finca/${event.target.value}`, function(resp,destino){
        console.log(resp);

         if ($.trim(resp) != '') {
         $("#lotefincadestino").empty();
            resp.forEach(element => {   
            $("#lotefincadestino").append(`<option value='${element.nombre_lote}'> ${element.nombre_lote} </option>`);
        });
            } else {
            $("#lotefincadestino").empty();  
            $("#lotefincadestino").append(`<option value=''> Seleccione una opción </option>`);
         }
    }); 
});


//--> Funcion que permite activar el check box al dale click al campo peso destete.
function checkbox(id){
    $('#pesodestete_'+ id + '').change(function(event){
        $('#'+ id + '').prop('checked', true);    
    });

    $('#cant_'+ id + '').change(function(event){
        
        $('#'+ id + '').prop('checked', true);    
        /*
        var cantexistente    = $(this).attr('data-item-cant');
        var cantaregistrar   = $('#cant_'+ id + '').val();

        if (cantaregistrar>cantexistente) {
            Swal.fire({
                text:'Está intentando registrar una cantidad mayor a la disponible',
                icon: 'info',
                title:'¡Cantidad a registrar es mayor a la existente!'
            })        
        }
        */
    });
    
}


//--> Funcion que permite agregar un valor al input si el check es marcado y no se le agrega valor al input.
function inputnumber(id){   
    $('#pesodestete_'+ id + '').val(0); 
    $('#cant_'+ id + '').val(0); 
}


function checkbox_1(id){
    $('#pesogeneral_'+ id + '').change(function(event){
        $('#'+ id + '').prop('checked', true);    
    });

    $('#cant_'+ id + '').change(function(event){
        
        $('#'+ id + '').prop('checked', true);    
        /*
        var cantexistente    = $(this).attr('data-item-cant');
        var cantaregistrar   = $('#cant_'+ id + '').val();

        if (cantaregistrar>cantexistente) {
            Swal.fire({
                text:'Está intentando registrar una cantidad mayor a la disponible',
                icon: 'info',
                title:'¡Cantidad a registrar es mayor a la existente!'
            })        
        }
        */
    });
    
}

//--> Funcion que permite agregar un valor al input si el check es marcado y no se le agrega valor al input.
function inputnumber_1(id){   
    $('#pesogeneral_'+ id + '').val(0); 
    $('#cant_'+ id + '').val(0); 
}


    
$(document).ready(function(){
    if (document.getElementById('tipo1').checked) {
        $("#fieldset_1").show();
        $(".serie").show();
        $(".servicio").hide();
    } else {
        $("#fieldset_1").hide();
        $(".servicio").show();
        $(".serie").hide();
    }
});

$('#tipo2').on('click', function(){
    //$('.idserie').prop('checked', this.checked);
    $("#fieldset_1").hide();
    $(".servicio").show();
    $(".serie").hide(); 
});

$('#tipo1').on('click', function(){
    //$('.idserie').prop('checked', this.checked);
    $("#fieldset_1").show(); 
    $(".serie").show();
    $(".servicio").hide();
});



if ($('#flexRadiotipo2').prop('checked', this.checked) ) {
        $("#fieldset_2").show();
        $("#fieldset_1").hide(); 
    } else {
        $("#fieldset_1").show();
        $("#fieldset_2").hide();  
      
}


/*
if ($('#flexRadiotipo1').prop('checked', this.checked) ) {
       // $("#fieldset_2").hide();
       // $("#fieldset_1").show(); 
        //$("#lotedestino").hide();
        //$("#lotedestinolabel").hide();
        $("#lotedestino").show();
        $("#lotedestinolabel").show();

    } else {
     
       // $("#fieldset_1").hide();
       // $("#fieldset_2").show();
        $("#lotedestino").hide();
        $("#lotedestinolabel").hide();  
}
*/

$('#flexRadiotipo2').on('click', function(){
    //$('.idserie').prop('checked', this.checked);
    $("#fieldset_1").hide(); 
    $("#fieldset_2").show();
    

});

$('#flexRadiotipo1').on('click', function(){
    //$('.idserie').prop('checked', this.checked);
    $("#fieldset_1").show();
    $("#fieldset_2").hide(); 

});

/*Aqui ocultaremos si es Peso General y Peso de Destete*/

let activoFijo = $('input[name="tipo_peso"]:checked').val();

if (activoFijo=="PG"){
    $("#lotedestino").hide();
    $("#lotedestinolabel").hide();
} else if(activoFijo=="PD"){
    $("#lotedestino").show();
    $("#lotedestinolabel").show();
}

/*
if ($('#tipo_peso2').prop('checked', this.checked) ) {              
        $("#lotedestino").hide();
        $("#lotedestinolabel").hide();
    } else if ($('#tipo_peso1').prop('checked', this.checked) ) {
        $("#lotedestino").show();
        $("#lotedestinolabel").show();  
}

*/

$('#tipo_peso2').on('click', function(){
   
    $("#lotedestino").hide();
    $("#lotedestinolabel").hide();

});

$('#tipo_peso1').on('click', function(){
   
    $("#lotedestino").show();
    $("#lotedestinolabel").show();

});

