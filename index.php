<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exa3-php</title>
</head>
<body>
    <div>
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
    </div>
    <hr>
    <div>
        <h1>Lista de Clientes:</h1>
        <table>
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
                        echo "<td><a href='editar.php?id=" . $row['id'] . "'>Editar</a></td>";
                        echo "</tr>";
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>