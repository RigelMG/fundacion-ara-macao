<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <style>
    .contenedor {
      background-color: #1F3A73;  
      width: 960px;               
      height: 70px;  
      text-align: left;   
      padding: 10px;         
    }
    .body{
    background-color: white; 
    }
    
  </style>
</head>
<body>
    <div class="contenedor">
    <h1>Ara Macao</h1>
    </div>
    <br>
    <br>
    <div  class="btn-group btn-group-lg ms-5 mt-4 w-50" role="group" aria-label="Basic radio toggle button group ">
    <label class="btn-check btn-outline theme-primary">
    <input type="radio" name="btnradio" autocomplete="off" checked>
    Iniciar Sesion
    </label>
    <label class="btn-check btn-outline theme-primary">
    <input type="radio" name="btnradio" autocomplete="off">
    Regristrate
    </div>
    <br>
    <br>
    <div class="ms-5">
        <h3>Nombre</h3>
        <input type="text" class="form-control w-50" id="text" placeholder="">
        <br>
        <h3>Correo</h3>
        <input type="text" class="form-control w-50" id="text" placeholder="">
        <br>
        <h3>Contraseña</h3>
        <input type="text" class="form-control w-50" id="text" placeholder="">
        <br>
        <br>
        <button class="btn-solid btn-styled theme-primary mt-4 w-25"  >Acceder</button>
    </div>




<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</body>
</html>