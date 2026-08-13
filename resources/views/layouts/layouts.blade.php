<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>@yield('title')</title>

    
	<style>
        /*
        * Estilos del membrete del reporte.
        */
        /**********************************/
        *
         {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
         }
         .title-membrete
         {
            font-size: 20px;
            font-weight: 500;
            text-align: left;
            margin-right: 470px; 
         }
         .title-system
         {
            font-size: 12px;
            font-style: 500;    
         }
          
         .title-report-name
         {
             font-size: 12px;
             font-weight: 500px;
             font-family: Arial, Helvetica, sans-serif;
             margin-right: 390px;
             line-height: 25px;
         }
         /*Estilos del Pedigree**/
        .title-nodo
        {
          text-align: left;
          font-size: 13px;
        }
         .nodo-serie
        {
          height: 25px;
          margin-top: 10px
          margin-bottom:10px;
          border: 1px solid #eaeaea;
          border-radius: 3px;
          padding: 5px;
          text-align: center;
        }

        .nodo-padres
        {
          height: 25px;
          margin-top: 10px
          margin-bottom:10px;
          border: 1px solid #eaeaea;
          border-radius: 3px;
          padding: 5px;
          text-align: center;
        }
        .nodo-abuelos
        {
          height: 25px;
          margin-top: 10px
          margin-bottom:10px;
          border: 1px solid #eaeaea;
          border-radius: 3px;
          padding: 5px;
          text-align: center;
        }
        .nodo-bisabuelos
        {
          height: 25px;
          margin-top: 10px
          padding: 5px;
          text-align: center;
          margin-bottom: 10px;
          border: solid 1px #eaeaea;
          border-radius: 3px;
        }
        .family-tree {
          width: 750px;
          display:block;
          margin: 30px auto;
        }

        .family-tree .tree-nodo {
          float:left;
          width: 25%;
          height: 260px;
          position:relative;
          /*margin-top: 20px;*/
        }

        .family-tree .tree-nodo-padres {
          float:left;
          width: 25%;
          height: 260px;
          position:relative;
          /*margin-top: 20px;*/
        }

        .family-tree .tree-nodo-abuelos {
          float:left;
          width: 25%;
          height: 260px;
          position:relative;
          /*margin-top: 20px;*/
        }

        .family-tree .tree-nodo-bisabuelos {
          float:left;
          width: 25%;
          height: 260px;
          position:relative;
          /*margin-top: 20px;*/

        }

        .family-tree .tree-ejemplar {
          width: 100%;
          height:50px;
          display: block;
          position:relative;
          border-right:1px solid gray;
          margin:20px 0;
        }

        .family-tree .tree-padres {
          width: 100%;
          height:50px;
          display: block;
          position:relative;
          margin:10px 0;
          border-right:1px solid gray;
        }
        .family-tree .tree-abuelos {
          width: 100%;
          height:50px;
          display: block;
          position:relative;
          margin:5px 0;
        }

        .family-tree p {
          line-height: normal;
          padding: 0 15px;
          width: 100%;
          position: absolute;
          /*top: 50%;*/
          transform: translateY(-50%);
          /*
          para asignar recuadro a cada nombre
          border:1px solid silver;
          eliminar los demás bordes
          */ 
        }

        .family-tree .tree-bisabuelos {
          width: 100%;
          height:45px;
          display: block;
          position:relative;
          /*margin:5px 0;*/
          border-left: 1px solid #808080;
        }

         /**********************************/
         /*
         * Estilos De la tabla
         */
         .table-body
         {
            margin-right: auto;
            margin-left: auto;
            width: 100%;
         }

         .medical::before{
            content:"\e18c"; 
          }

         th
         {
             text-align: center;
             vertical-align: middle;
             border: 1px solid #eaeaea;
             background-color: #eaeaea; 
             color: #333;
             margin-top: 160px;
             font-size: 13px;
         } 
         
        td
         {
            text-align: center;
            padding-left: 0px;
            padding-right: 10px;
            margin: auto; 
            font-size: 13px;
            line-height: 27px;
           /* border: 1px solid #000;*/
         }



         .resumen-data 
         {
             margin-top: 40px;
             /*background-color: #eaeaea;*/
             border:1px solid #aeaeae;
             border-radius: 3px; 
             width: 100%;
         }
         .content-resumen-data 
         {
           font-size: 15px;
           line-height: 2;
           margin-left: 10px;   
           font-weight: 600;          
        }     
    </style>	
</head>
<body> 
        @yield('content')
</body>
</html>