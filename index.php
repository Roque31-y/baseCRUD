<?php
require_once 'db.php';
?>
<?php
// Manejo simple de POST: si viene 'id' actualiza, si no agrega
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        editarCliente();
        // editarCliente hace header('Location: index.php') y exit
    } else {
        agregarclientes();
        // agregarclientes hace header('Location: index.php') y exit
    }
}

// Si se solicita editar por GET, cargar cliente
$editingCliente = null;
if (isset($_GET['id'])) {
    $editingCliente = obtenerCliente(intval($_GET['id']));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exa3-php</title>
    <link rel="stylesheet" href="style.css">
    <center><h3>exa3-php</h3></center>
</head>
<body>
    <div class="container">
        <?php if ($editingCliente): ?>
            <h1>Editar cliente</h1>
            <form action="index.php" method="post">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($editingCliente['id']); ?>">
                <input type="text" id="rfc" name="rfc" placeholder="RFC (13)" required maxlength="13" minlength="13" value="<?php echo htmlspecialchars($editingCliente['rfc']); ?>"><br><br>
                <input type="text" id="nombre" name="nombre" placeholder="Nombre" required value="<?php echo htmlspecialchars($editingCliente['nombre']); ?>"><br><br>
                <input type="text" id="direccion" name="direccion" placeholder="Dirección" required value="<?php echo htmlspecialchars($editingCliente['direccion']); ?>"><br><br>
                <input type="text" id="clave" name="clave" placeholder="Clave Interbancaria (17)" required maxlength="17" minlength="17" value="<?php echo htmlspecialchars($editingCliente['clave']); ?>"><br> <br>
                <input type="text" id="institucion" name="institucion" placeholder="Institucion Bancaria" value="<?php echo htmlspecialchars($editingCliente['institucion']); ?>"><br><br>
                <input type="number" id="saldo" name="saldo" placeholder="Saldo $" value="<?php echo htmlspecialchars($editingCliente['saldo']); ?>"><br><br>
                <input type="submit" class="submit-btn" value="Guardar cambios"><br>
            </form>
            <p><a href="index.php">Cancelar</a></p>
        <?php else: ?>
            <h1>Agregar cliente</h1>
            <form action="index.php" method="post" id="formCliente">
                <input type="text" id="rfc" name="rfc" placeholder="RFC (13)" required maxlength="13" minlength="13" ><br><br>
                <input type="text" id="nombre" name="nombre" placeholder="Nombre" required><br><br>
                <input type="text" id="direccion" name="direccion" placeholder="Dirección" required><br><br>
                <input type="text" id="clave" name="clave" placeholder="Clave Interbancaria (17)" required maxlength="17" minlength="17"><br> <br>
                <input type="text" id="institucion" name="institucion" placeholder="Institucion Bancaria"><br><br>
                <input type="number" id="saldo" name="saldo" placeholder="Saldo $"><br><br>
                <input type="submit" value="Agregar Cliente" ><br>
            </form>
        <?php endif; ?>
    </div>
    <br>
    <br>
    <div class="container">
        <h1>Lista de Clientes:</h1>
        <table border="0">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>RFC</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>CLABE</th>
                    <th>Institución Bancaria</th>
                    <th>Saldo</th>
                    <th>Acción</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $clientes = mostarclientes();
                if ($clientes && $clientes->num_rows > 0) {
                    while($row = $clientes->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['rfc'] . "</td>";
                        echo "<td>" . $row['nombre'] . "</td>";
                        echo "<td>" . $row['direccion'] . "</td>";
                        echo "<td>" . $row['clave'] . "</td>";
                        echo "<td>" . $row['institucion'] . "</td>";
                        echo "<td>$" . $row['saldo'] . "</td>";
                        echo "<td><a href='?eliminar=" . $row['id'] . "'>Eliminar</a></td>";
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