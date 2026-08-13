<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	
   <!-- CSS only -->
    <style >
        .title-membrete
        {
           font-size: 20px;
           font-weight: 500;
           text-align: left;
           margin-right: 470px; 
        }
        .title-system
        {
           font-size: 13px;
           font-style: 500;    
        }
         
        .title-report-name
        {
            font-size: 13px;
            font-weight: 500px;
            font-family: Arial, Helvetica, sans-serif;
            margin-right: 390px;
            line-height: 25px;
        }
         .table-body
         {
            margin-right: auto;
            margin-left: auto;
            width: 100%;
         }
    
        .page-break {
            page-break-after: always;
        }
        .line-th-td {
             border: 1px solid #d7d6d6;          
        }
        /**********************************/
        /*
        * Estilos De la tabla
        */
        th
        {
            text-align: center;
            vertical-align: middle;
            /*border: 1px solid #eaeaea;*/          
            color: #333;
            margin-top: 150px;
            font-size: 14px;
        }  
    </style>
</head>
<body>
	<div>
        <table class="table table-body">
            <thead>  
               <tr>
                   <th style="text-align:left !important; width: 20%; font-size: 20px;   padding-left: 0px;  padding-right: 0px; background-color: #fff;">
                      Finca: {{$nombrefinca}}
                   </th>
               </tr>
            </thead>
                <tbody>
                <tr>
                    <td style="text-align:left; width: 20%;"> 
                        SISGA - Reporte: Series Próximas a Palpar (Post - Parto)
                    </td>
                </tr>
                <tr>
                    <td style="text-align:left;"> 
                       Fecha de Reporte:
                       {{\Carbon\Carbon::parse($fechadereporte)->format('d-m-Y, h:m:s')}}
                   </td>
                </tr>  
            </tbody>
        </table>
    </div>
    <div>
        <table class="table table-bordered table-body">
            <thead>
                <tr>
                   <th>
                     
                   </th>
                   <th>
                      
                   </th>
                   <th>
                      
                   </th>
                   <th>
                      
                   </th>
                   <th>
                      
                   </th>
              
                   <th colspan="2">
                      Último Servicio
                   </th>
                   <th colspan="4">
                      Última Revisión
                   </th>
                   
               </tr>


                <tr>
                   <th style="width: 10%; text-align:center; ">
                      Serie 
                   </th>
                   <th style="width: 6%; text-align:center; ">
                      N° Servicio
                   </th>
                   <th style="width: 6%; text-align:center; ">
                      N° Partos
                   </th>
                   <th style="width: 6%; text-align:center; ">
                      N° Abortos
                   </th>
                   <th style="width: 9%; text-align:center; ">
                      Último Parto
                   </th>
                   <th style="width: 10%; text-align:center; ">
                      Fecha
                   </th>
                   <th style="width: 10%; text-align:center; ">
                      Toro/Pajuela
                   </th>
                   <th style="width: 10%; text-align:center; ">
                      Fecha Registro
                   </th>
                   <th style="width: 12%; text-align:center; ">
                      Evaluación
                   </th>
                   <th style="width: 12%; text-align:center; ">
                      Diagnóstico
                   </th>
                   <th style="width: 10%; text-align:center; ">
                      Próxima Cita
                   </th>
               </tr>
            </thead>
        </table>
    </div>
</body>
</html>    
            
