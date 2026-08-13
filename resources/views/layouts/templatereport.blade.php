<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>@yield('title')</title>

  <!-- CSS only -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor" crossorigin="anonymous">  
	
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


    </style>	
</head>
<body> 
    <div class="my-4 mb-2">    
      @yield('header')
    </div>  
      @yield('content')
      @yield('recap')
</body>
<footer>
  <hr>
  <span>Todos los Derechos Reservados</span>  
</footer>
</html>