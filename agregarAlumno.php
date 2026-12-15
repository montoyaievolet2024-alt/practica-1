<?php
//$_REQUEST, es una variable global/supervariable es un arreglo
//print_r, es para mostrar datos y/o arreglos
//print_r($_REQUEST);

//var_dump, es para mostrar datos(variable o arreglo), el tipo de dato y cuántos caracteres tiene
var_dump($_REQUEST);

//Lectura de las variables donde tiene la información capturada en el formulario
$APaterno = $_REQUEST['txtAPaterno'];
$AMaterno = $_REQUEST['txtAMaterno'];
$Nombre = $_REQUEST['txtNombre'];
$Grupo = $_REQUEST['txtGrupo'];
$NombreUsuario = $_REQUEST['txtNombreUsuario'];
$Contrasena = $_REQUEST['txtContrasena'];

//variable conexion a la base de datos
$conexion = new mysqli ('localhost','root','','fruteria');
print_r ($conexion);

//Sentencia de insertar datos
//El ID o llave primaria no se escribe en la sentencia 
//Sintaxis : INSERT INTO nombreTabla (campos) VALUES (datos a insertar/variables)
//La cantidad de campos son la misma que la cantidad de datos/variables
//El orden de los campos es el mismo que el orden de las variables o los datos
$query = "INSERT INTO alumnos (	APaterno, AMaterno, Nombre, Grupo, NombreUsuario, Contrasena) 
					   values ('$APaterno', '$AMaterno', '$Nombre', '$Grupo', '$NombreUsuario', '$Contrasena')";
					   
//Verificar si hubo algún error
if ( $Resultado = mysqli_query($conexion, $query) )
	{
		//Si todo salió bien, se ejecuta la sentencia y se guardan los datos
		//echo"Alumno registrado con exito ~○~";
		
?>

	<h2> Alumno registrado con exito ~○~ </h2>	
	<a href = "http://localhost/FruteriaEvolet/?accion=VerListaAlumnos"> Lista alumnos </a>
	
<?php	
	}
else 
	{
		//Si no, mostrar mensaje de error
		//echo "Error al registrar el alumno";
		//echo exit(mysqli_error($conexion)); //Muestra el tipo de error
?>
		<h2> Error al registrar el alumno T.T </h2>	
		<h2> <?=exit(mysqli_error($conexion)) ?> </h2>	
<?php
	}	
?>