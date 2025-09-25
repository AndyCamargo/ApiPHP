<?php

// datos de conexion a base de datos 

$host="localhost";
$usuario="root";
$pasworrd="";
$database="Api";

// conexion a base de datos 
$conexion= new mysqli($host,$usuario,$pasworrd,$database);

if($conexion->connect_error){

    die("conexion no establecida: " . $conexion->connect_error);
}

// Establecemos la cabecera para indicar que la respuesta es JSON.
header("Content-type: application/json");
$metodo=$_SERVER['REQUEST_METHOD'];


$path= isset($_SERVER['PATH_INFO'])?$_SERVER['PATH_INFO']:'/';

$buscarId=explode('/',$path);

$id=($path !=='/') ? end($buscarId):null;


//print($metodo);
//echo "   ";
switch($metodo){

// consulta a base de datos    
case 'GET':
  echo "Consulta de registros ";
  consultaselect($conexion, $id);
  break;

// insercion de registros de base de datos 
case 'POST':
    echo "introducir parametros ";
    consultainsert($conexion);
  break;
  //modificacion de registros de base de datos
case 'PUT':
    actualizar($conexion, $id);
    echo "Modificacion de registros ";
  break;
  //eliminacion de registros de base de datos
case 'DELETE':
    borrar($conexion, $id);
    echo "Eliminacion de registros  ";
break;
default: 
echo"metodo no permitido ";
break;

}    


//funcion consultar en base de datos 
function consultaselect($conexion, $id){

    $sql= ($id===null  ) ?"Select * from usuarios" :"Select * from usuarios where id=$id"  ;
    $resultado= $conexion->query($sql);

    if($resultado){
  $datos=array();
while($fila=$resultado->fetch_assoc()){
$datos[]=$fila;
}
echo json_encode($datos);
}
}

///funcon de insertar en base de datos 

function consultainsert($conexion){

$dato=json_decode(file_get_contents('php://input'),true);
$nombre= $dato['nombre'];
//print_r($nombre);
$sql="INSERT INTO usuarios (nombre)VALUES('$nombre')";
$resultado= $conexion->query($sql);
if($resultado){
$dato['id']= $conexion->insert_id;
echo json_encode($dato);
}else {
    echo json_encode(array('error'=>'Error al crear el registro'));
}

}

function borrar($conexion, $id){
$sql="DELETE FROM usuarios WHERE id=$id";
$resultado= $conexion->query($sql);

if($resultado){
echo json_encode(array('mensaje'=>'usuario elmininado'));
}else {
    echo json_encode(array('error'=>'Error al eleminar el registro'));
}

}


function actualizar($conexion, $id){
$dato=json_decode(file_get_contents('php://input'),true);
$nombre= $dato['nombre'];

echo "el id a editar es " .$id. " con el dato ".$nombre;

$sql="UPDATE usuarios SET nombre='$nombre' WHERE id=$id";
$resultado= $conexion->query($sql);

if($resultado){
echo json_encode(array('mensaje'=>'usuario actualizado'));
}else {
    echo json_encode(array('error'=>'Error al actualizar el registro'));
}

}


?>