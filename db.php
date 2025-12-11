<?php
// CAMBIAR: Coloca aquí tus credenciales de MySQL
$usuario = "webapp";           // CAMBIAR: Tu usuario de MySQL
$host = "localhost";           // CAMBIAR: Normalmente es "localhost"
$contr = "WebApp@123";         // CAMBIAR: Tu contraseña de MySQL
$base = "exa3php";             // CAMBIAR: El nombre de tu base de datos

// Crear la conexión usando mysqli
$conexion = new mysqli($host, $usuario, $contr, $base); 

// Verificar si la conexión fue exitosa
if ($conexion->connect_error) {  
    die("La conexión ha fallado: " . $conexion->connect_error);  
}

// ============================================
// FUNCIÓN: MOSTRAR TODOS LOS REGISTROS
// ============================================
// CAMBIAR: Renombra esta función según tu tabla (ej: mostarproductos, mostarusuarios)
function mostarclientes() { 
    global $conexion; 
    
    // CAMBIAR: Reemplaza "clientes" con el nombre de tu tabla
    $sql = "SELECT * FROM clientes";  
    
    $resultado = $conexion->query($sql);  
    return $resultado;   
}


// ============================================
// FUNCIÓN: AGREGAR NUEVO REGISTRO
// ============================================
// CAMBIAR: Renombra esta función según tu tabla (ej: agregarproductos, agregarusuarios)
function agregarclientes(){  
    global $conexion;  
    
    // CAMBIAR: Obtén los valores de los campos del formulario
    // Reemplaza estos campos con los atributos de tu tabla
    $rfc = trim($_POST['rfc']);           // CAMBIAR: nombre del campo 1
    $nombre = trim($_POST['nombre']);     // CAMBIAR: nombre del campo 2
    $direccion = trim($_POST['direccion']); // CAMBIAR: nombre del campo 3
    $clave = trim($_POST['clave']);       // CAMBIAR: nombre del campo 4
    $institucion = trim($_POST['institucion']); // CAMBIAR: nombre del campo 5
    $saldo = trim($_POST['saldo']);       // CAMBIAR: nombre del campo 6
    
    // CAMBIAR O ELIMINAR: Validaciones personalizadas según tus necesidades
    // Ejemplo: validar longitud de RFC
    if (strlen($rfc) != 13) {  
        echo '<script>alert("RFC debe tener 13 caracteres"); window.location.href="index.php";</script>';  
        exit();  
    }
    
    // CAMBIAR O ELIMINAR: Validación de clave
    if (strlen($clave) != 17) { 
        echo '<script>alert("Clave debe tener 17 caracteres"); window.location.href="index.php";</script>';  
        exit();  
    }
    
    // CAMBIAR: Construye la sentencia INSERT con tus campos y valores
    // Asegúrate de que coincidan los nombres de las columnas y las variables
    $sql = "INSERT INTO clientes (rfc, nombre, direccion, clave, institucion, saldo) VALUES ('$rfc', '$nombre', '$direccion', '$clave', '$institucion', '$saldo')";  
    
    $conexion->query($sql);  
    header('Location: index.php');  
    exit();  
}


// ============================================
// FUNCIÓN: ELIMINAR UN REGISTRO
// ============================================
// CAMBIAR: Renombra esta función según tu tabla (ej: eliminarproducto, eliminarusuario)
function eliminarcliente($id) {  
    global $conexion;  
    
    // CAMBIAR: Reemplaza "clientes" con el nombre de tu tabla
    $sql = "DELETE FROM clientes WHERE id = $id";  
    
    $conexion->query($sql);  
    header('Location: index.php');  
    exit();  
}

// Verificar si se solicita eliminar un registro
// NO CAMBIAR: Este código captura el parámetro 'eliminar' de la URL
if (isset($_GET['eliminar'])) {  
    eliminarcliente(intval($_GET['eliminar'])); 
}


// ============================================
// FUNCIÓN: OBTENER UN REGISTRO POR ID
// ============================================
// Esta función se usa para cargar los datos de un registro al editar
// CAMBIAR: Renombra esta función según tu tabla (ej: obtenerProducto, obtenerUsuario)
function obtenerCliente($id) {
    global $conexion;
    $id = intval($id); // Convertir a entero por seguridad
    
    // CAMBIAR: Reemplaza "clientes" con el nombre de tu tabla
    $sql = "SELECT * FROM clientes WHERE id = $id LIMIT 1";
    
    $resultado = $conexion->query($sql);
    if ($resultado && $resultado->num_rows > 0) {
        return $resultado->fetch_assoc(); // Retorna el registro como array asociativo
    }
    return null; // Retorna null si no se encuentra
}


// ============================================
// FUNCIÓN: EDITAR/ACTUALIZAR UN REGISTRO
// ============================================
// ELIMINAR ESTA FUNCIÓN COMPLETA si solo necesitas Mostrar, Ver y Eliminar
// CAMBIAR: Renombra esta función según tu tabla (ej: editarProducto, editarUsuario)
function editarCliente() {
    global $conexion;
    
    // Verificar que venga el id del registro a editar
    if (!isset($_POST['id']) || $_POST['id'] === '') {
        header('Location: index.php');
        exit();
    }

    $id = intval($_POST['id']);
    
    // CAMBIAR: Obtén los valores actualizados del formulario
    // Reemplaza estos campos con los atributos de tu tabla
    // real_escape_string previene errores básicos con caracteres especiales
    $rfc = $conexion->real_escape_string(trim($_POST['rfc'] ?? ''));
    $nombre = $conexion->real_escape_string(trim($_POST['nombre'] ?? ''));
    $direccion = $conexion->real_escape_string(trim($_POST['direccion'] ?? ''));
    $clave = $conexion->real_escape_string(trim($_POST['clave'] ?? ''));
    $institucion = $conexion->real_escape_string(trim($_POST['institucion'] ?? ''));
    $saldo = $conexion->real_escape_string(trim($_POST['saldo'] ?? '0'));

    // CAMBIAR O ELIMINAR: Validaciones personalizadas
    if (strlen($rfc) != 13) {
        echo '<script>alert("RFC debe tener 13 caracteres"); window.location.href="index.php";</script>';
        exit();
    }

    if (strlen($clave) != 17) {
        echo '<script>alert("Clave debe tener 17 caracteres"); window.location.href="index.php";</script>';
        exit();
    }

    // CAMBIAR: Construye la sentencia UPDATE con tus campos
    // Asegúrate de que coincidan los nombres de las columnas y las variables
    $sql = "UPDATE clientes SET rfc='$rfc', nombre='$nombre', direccion='$direccion', clave='$clave', institucion='$institucion', saldo='$saldo' WHERE id=$id";
    
    if ($conexion->query($sql) === FALSE) {
        // Mensaje de error para depuración
        echo 'Error al actualizar cliente: ' . htmlspecialchars($conexion->error);
        exit();
    }

    header('Location: index.php');
    exit();

}

?>