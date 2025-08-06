<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EasyPiece</title>
    <link rel="stylesheet" href="CSS/styles.css">    
    <link href="https://fonts.googleapis.com/css2?family=Chau+Philomene+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
</head>

<body>
    <header>
        <div class="header-box-pp"> 
            <div class="header-izquierda">
                <img src="img/EasyPieceLogo.png" alt="Logo" class="header-logo-pp">
                <img src="img/IconoUsuario.png" alt="Usuario" class="header-usuario">
            </div>
            
            <h1 class="header-title-pagina-principal">Página Principal</h1>

            <div class="items-derecha">
                <img src="img/Buscar.png" alt="Buscar" class="header-buscar">
                <img src="img/Notificaciones.png" alt="Notificaciones" class="header-notificaciones">
                <img src="img/CarroCompras.png" alt="Carrito" class="header-carrito">
                <img src="img/IconoContactanos.png" alt="Icono" class="header-contactanos">
            </div>    
        </div> 
    </header>
    <div class="Contenedor-matriz">
        @for ($fila=0;$fila < 2; $fila++)
            <div class="Fila">
                @for ($columna=0; $columna < 3; $columna++)
                    <div class="card">
                        <div class="card-body">
                            <img src="img/Acetaminofen.png" class="imagen-fondo" alt="imagen-acetaminofen">
                            <div class="Texto-sobrepuesto">
                            <h5 class="card-title">Acetaminofén</h5>
                            <p class="carta-texto-sub">Nombre</p>
                            <p class="carta-texto">Acetaminofen</p>
                            <p class="carta-texto-sub">Cantidad</p>
                            <p class="carta-texto">160mg/5mg-Jarabe</p>
                            <p class="carta-texto-sub">Laboratorio</p>
                            <p class="carta-texto">MK</p>
                            <p class="carta-texto-sub">Precio</p>
                            <p class="carta-texto">$7000</p>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
         @endfor   
    </div>
        
</body>
</html>
