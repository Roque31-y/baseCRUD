
<?php
// Incluir el archivo de conexión y funciones CRUD
require_once 'db.php';
?>
<?php
// ============================================
// MANEJO DE FORMULARIO (POST)
// ============================================
// Detecta si se envió el formulario y decide si es para agregar o editar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Si viene el campo 'id', es una actualización (editar)
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        editarCliente(); // CAMBIAR: usa el nombre de tu función de editar
        // La función hace header('Location: index.php') y exit
    } else {
        // Si no viene 'id', es un nuevo registro (agregar)
        agregarclientes(); // CAMBIAR: usa el nombre de tu función de agregar
        // La función hace header('Location: index.php') y exit
    }
}

// ============================================
// MODO EDICIÓN (GET)
// ============================================
// Si viene el parámetro 'id' en la URL, carga los datos para editar
$editingCliente = null; // Variable que almacenará el registro a editar
if (isset($_GET['id'])) {
    $editingCliente = obtenerCliente(intval($_GET['id'])); // CAMBIAR: usa el nombre de tu función
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CAMBIAR: Título de tu aplicación -->
    <title>exa3-php</title>
    <link rel="stylesheet" href="style.css">
    <!-- CAMBIAR: Título visible en la página -->
    <center><h3>exa3-php</h3></center>
</head>
<body>
    <div class="container">
        <!-- ============================================ -->
        <!-- FORMULARIO DE EDICIÓN -->
        <!-- ============================================ -->
        <!-- ELIMINAR ESTE BLOQUE COMPLETO si no necesitas la función de editar -->
        <?php if ($editingCliente): ?>
            <h1>Editar cliente</h1> <!-- CAMBIAR: nombre de tu entidad -->
            <form action="index.php" method="post">
                <!-- Campo oculto para enviar el ID del registro a editar -->
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($editingCliente['id']); ?>">
                
                <!-- CAMBIAR: Ajusta estos campos según los atributos de tu tabla -->
                <!-- Cada input debe tener: name (nombre del campo), placeholder, value con los datos actuales -->
                
                <input type="text" id="rfc" name="rfc" placeholder="RFC (13)" required maxlength="13" minlength="13" value="<?php echo htmlspecialchars($editingCliente['rfc']); ?>"><br><br>
                
                <input type="text" id="nombre" name="nombre" placeholder="Nombre" required value="<?php echo htmlspecialchars($editingCliente['nombre']); ?>"><br><br>
                
                <input type="text" id="direccion" name="direccion" placeholder="Dirección" required value="<?php echo htmlspecialchars($editingCliente['direccion']); ?>"><br><br>
                
                <input type="text" id="clave" name="clave" placeholder="Clave Interbancaria (17)" required maxlength="17" minlength="17" value="<?php echo htmlspecialchars($editingCliente['clave']); ?>"><br> <br>
                
                <input type="text" id="institucion" name="institucion" placeholder="Institucion Bancaria" value="<?php echo htmlspecialchars($editingCliente['institucion']); ?>"><br><br>
                
                <input type="number" id="saldo" name="saldo" placeholder="Saldo $" value="<?php echo htmlspecialchars($editingCliente['saldo']); ?>"><br><br>
                
                <input type="submit" class="submit-btn" value="Guardar cambios"><br>
            </form>
            <p><a href="index.php">Cancelar</a></p>
            
        <!-- ============================================ -->
        <!-- FORMULARIO DE AGREGAR NUEVO REGISTRO -->
        <!-- ============================================ -->
        <?php else: ?>
            <h1>Agregar cliente</h1> <!-- CAMBIAR: nombre de tu entidad -->
            <form action="index.php" method="post" id="formCliente">
                <!-- CAMBIAR: Ajusta estos campos según los atributos de tu tabla -->
                <!-- Cada input debe tener: type, id, name (nombre del campo), placeholder -->
                <!-- NO incluir el campo 'id' porque es AUTO_INCREMENT -->
                
                <input type="text" id="rfc" name="rfc" placeholder="RFC (13)" required maxlength="13" minlength="13" ><br><br>
                
                <input type="text" id="nombre" name="nombre" placeholder="Nombre" required><br><br>
                
                <input type="text" id="direccion" name="direccion" placeholder="Dirección" required><br><br>
                
                <input type="text" id="clave" name="clave" placeholder="Clave Interbancaria (17)" required maxlength="17" minlength="17"><br> <br>
                
                <input type="text" id="institucion" name="institucion" placeholder="Institucion Bancaria"><br><br>
                
                <input type="number" id="saldo" name="saldo" placeholder="Saldo $"><br><br>
                
                <input type="submit" value="Agregar Cliente" ><br> <!-- CAMBIAR: texto del botón -->
            </form>
        <?php endif; ?>
    </div>
    <br>
    <br>
    <div class="container">
        <!-- ============================================ -->
        <!-- TABLA PARA MOSTRAR TODOS LOS REGISTROS -->
        <!-- ============================================ -->
        <h1>Lista de Clientes:</h1> <!-- CAMBIAR: nombre de tu entidad en plural -->
        <table border="0">
            <thead>
                <tr>
                    <!-- CAMBIAR: Ajusta los encabezados según los atributos de tu tabla -->
                    <th>Id</th>
                    <th>RFC</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>CLABE</th>
                    <th>Institución Bancaria</th>
                    <th>Saldo</th>
                    <th>Acción</th>
                    <th></th> <!-- ELIMINAR esta columna si no usas la función editar -->
                </tr>
            </thead>
            <tbody>
                <?php
                // CAMBIAR: Llama a tu función para obtener todos los registros
                $clientes = mostarclientes(); // Reemplaza con el nombre de tu función
                
                // Verificar si hay registros
                if ($clientes && $clientes->num_rows > 0) {
                    // Recorrer cada registro y mostrar una fila en la tabla
                    while($row = $clientes->fetch_assoc()) {
                        echo "<tr>";
                        
                        // CAMBIAR: Muestra cada campo de tu tabla
                        // Usa $row['nombre_del_campo'] para cada atributo
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['rfc'] . "</td>";
                        echo "<td>" . $row['nombre'] . "</td>";
                        echo "<td>" . $row['direccion'] . "</td>";
                        echo "<td>" . $row['clave'] . "</td>";
                        echo "<td>" . $row['institucion'] . "</td>";
                        echo "<td>$" . $row['saldo'] . "</td>";
                        
                        // Botón para eliminar (envía el id por URL)
                        echo "<td><a href='?eliminar=" . $row['id'] . "'>Eliminar</a></td>";
                        
                        // ELIMINAR esta línea si no usas la función editar
                        // Botón para editar (envía el id por URL)
                        echo "<td><a href='?id=" . $row['id'] . "'>Editar</a></td>";
                        
                        echo "</tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>