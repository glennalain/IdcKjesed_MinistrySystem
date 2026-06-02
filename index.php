<!DOCTYPE html>
<html5 lang="es">
<head>
    <meta content="text/html;" http-equiv="content-type" charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Datos Personales</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css">
</head>
<body>
    <div id='container'>
        <br>
        <h1>REGISTRO DE PADRÓN DE SOCIOS</h1><br>
        <h2>Iglesia de Cristo Kjésed</h2><br>
        <div class="underline">
        </div><br><br>
        <form action="pdfkjesed.php" method="post" accept-charset="UTF-8">
            <div class="formulario" id="nombres">
                <label for="nombre">Nombres:</label>
                <input type="text" name="nombre" class="campo" id="nombre" required><br><br>
                <label for="apellido_paterno">Apellido Paterno:</label>
                <input type="text" name="apellido_paterno" class="campo" id="apellido_paterno" required><br><br>
                <label for="apellido_materno">Apellido Materno:</label>
                <input type="text" name="apellido_materno" class="campo" id="apellido_materno" required><br><br>
            </div>
            <div class="formulario" id="fechas">
                <label for="fechaing">Fecha de Ingreso:</label>
                <input type="date" name="fechaing" class="campo" id="fechaing"><br><br>
                <label for="fechanac">Fecha de Nacimiento:</label>
                <input type="date" name="fechanac" class="campo" id="fechanac" required><br><br>
            </div>
            <div class="formulario">
                <label class="campo">Natural De:</label>
            </div>
                <!-- <input type="text" name="naturalde" class="campo" id="naturalde" required><br><br> -->
            <div class="formulario" id="natural">
                <label for="departamento">Departamento:</label>
                <input type="text" name="departamento" class="campo" id="departamento" required><br><br>
                
                <label for="provincia">Provincia:</label>
                <input type="text" name="provincia" class="campo" id="provincia" required><br><br>
                <label for="distrito">Distrito:</label>
                <input type="text" name="distrito" class="campo" id="distrito" required><br><br>
                
            </div>
            <div class="formulario">
                <label for="ocupacion">Ocupación:</label>
                <input type="text" name="ocupacion" class="campo" id="ocupacion" required><br><br>
                <label for="grado">Grado de Instrucción:</label>
                <input type="text" name="grado" class="campo" id="grado" required><br><br>
                <label for="civil">Estado Civil:</label>
                <select name="civil" id="civil" class="campo" require>
                    <option value="select1" disabled selected>Seleccione Estado Civil</option>
                    <option name="soltero" id="soltero" value="Soltero">SOLTERO</option>
                    <option name="casado" id="casado" value="Casado">CASADO</option>
                    <option name="divorciado" id="Divorciado" value="divorciado">DIVORCIADO</option>
                    <option name="viudo" id="Viudo" value="viudo">VIUDO</option>
                </select><br><br>
                <label for="tipo_documento">Tipo de Documento:</label>
                <select id="tipo_documento" name="tipo_documento" class="campo" required>
                    <option value="select1" disabled selected>Seleccione el Tipo de Documento</option>
                    <option value="DNI">DNI</option>
                    <option value="Libreta Militar">Libreta Militar</option>
                    <option value="RUC">RUC</option>
                    <option value="Carnet de Extranjería">Carnet de Extranjería</option>
                    <option value="PartidaNacimiento">Partida de Nacimiento</option>
                </select><br><br>
                <label for="nrodoc">Número de Documento</label>
                <input type="text" name="nrodoc" class="campo" id="nrodoc"><br><br>
            </div>
            <div class="formulario">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" class="campo"><br><br>
            </div>
            
            <div class="formulario">
                <input type="submit" value="Generar PDF">
            </div><br>
        </form>
    </div>
</body>
</html>