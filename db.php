<?php 
$usuario = "webapp"; 
$host = "localhost"; 
$contr = "WebApp@123";  
$base = "exa3-php";  
$conexion = new mysqli($host, $usuario, $contr, $base); 
if ($conexion->connect_error) {  
    die("La conexión ha fallado: " . $conexion->connect_error);  
}

function mostarclientes() { 
    global $conexion; 
    $sql = "SELECT * FROM clientes";  
    $resultado = $conexion->query($sql);  
    return $resultado;   
}


function agregarclientes(){  
    global $conexion;  
    $rfc = trim($_POST['rfc']);  
    $nombre = trim($_POST['nombre']);  
    $direccion = trim($_POST['direccion']);  
    $clave = trim($_POST['clave']);  
    $institucion = trim($_POST['institucion']);  
    $saldo = trim($_POST['saldo']);  
    
    if (strlen($rfc) != 13) {  
        echo '<script>alert("RFC debe tener 13 caracteres"); window.location.href="index.php";</script>';  
        exit();  
    }
    
    if (strlen($clave) != 17) { 
        echo '<script>alert("Clave debe tener 17 caracteres"); window.location.href="index.php";</script>';  
        exit();  
    }
    
    $sql = "INSERT INTO clientes (rfc, nombre, direccion, clave, institucion, saldo) VALUES ('$rfc', '$nombre', '$direccion', '$clave', '$institucion', '$saldo')";  
    $conexion->query($sql);  
    header('Location: index.php');  
    exit();  
}


function eliminarcliente($id) {  
    global $conexion;  
    $sql = "DELETE FROM clientes WHERE id = $id";  
    $conexion->query($sql);  
    header('Location: index.php');  
    exit();  
}

if (isset($_GET['eliminar'])) {  
    eliminarcliente(intval($_GET['eliminar'])); 
}


function editarCliente() {
    global $conexion;
    $id = trim($_POST['id']);
    $rfc = trim($_POST['rfc']);
    $nombre = trim($_POST['nombre']);
    $direccion = trim($_POST['direccion']);
    $clave = trim($_POST['clave']);
    $institucion = trim($_POST['institucion']);
    $saldo = trim($_POST['saldo']);

    if (strlen($rfc) != 13) {
        echo '<script>alert("RFC debe tener 13 caracteres"); window.location.href="index.php";</script>';
        exit();
    }

    if (strlen($clave) != 17) {
        echo '<script>alert("Clave debe tener 17 caracteres"); window.location.href="index.php";</script>';
        exit();
    }

    $sql = "UPDATE clientes SET rfc='$rfc', nombre='$nombre', direccion='$direccion', clave='$clave', institucion='$institucion', saldo='$saldo' WHERE id=$id";
    $conexion->query($sql);
    header('Location: index.php');
    exit();
    
}

?>