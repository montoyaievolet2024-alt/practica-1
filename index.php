<?php
//Este archivo es el primero que lee
//Todo navegador/página web la tiene
//El nombre es con index.php, no se cambia, no se altera, no nada 
include("Menu.php");

//Aquí se leen las variables GET

//RECOMENDACIÓN: crear las variables PHP con el mismo nombre de las variables GET o POST
//isset es un if que indica "si existes, entonces"
//El ? es el lado positivo del if
//El : es el lado negativo del if, asigna valor nullo
$accion = isset($_GET['accion'])? $_GET['accion']: null;

echo "El valor de mi variable accion es: ".$accion; //El . indica concatenar, sin espacios

//Agregar un switch para mostrar información dinámica
//En cada case se lee el valor de la variable accion
switch ($accion) //accion indica el archivo PHP a leer
       {
	    case 'VerListaAlumnos': //x
	        //Aquí se agrega el archivo PHP a desplegar
    	    include("Alumnos/ListaAlumnos.php");
	    break;
	
      	case 'VerFormAlumno': //x
	        //Aquí se agrega el archivo PHP a desplegar
	        include("Alumnos/formRegistrarAlumno.php");
	    break;
		
      	case 'EliminarAlumno': //x
	        //Aquí se agrega el archivo PHP a desplegar
	        include("Alumnos/eliminarAlumno.php");
	    break;
		
		case 'VerFormModificarAlumno': //
		 //Aqui se agrega el archivo PHP a desplegar 
		 include ("Alumnos/formModificarAlumno.php");
		 break;
	
	
	
	    case 'VerListaGanancias': //x
	        //Aquí se agrega el archivo PHP a desplegar
    	    include("Ganancias/ListaGanancias.php");
	    break;
	
      	case 'VerFormGanancia': //x
	        //Aquí se agrega el archivo PHP a desplegar
	        include("Ganancias/formRegistrarGanancia.php");
	    break;
		
      	case 'EliminarGanancia': //x
	        //Aquí se agrega el archivo PHP a desplegar
	        include("Ganancias/eliminarGanancia.php");
	    break;
		
		case 'VerFormModificarGanancia': //
		 //Aqui se agrega el archivo PHP a desplegar 
		 include ("Ganancias/formModificarGanancia.php");
		 break;
	
	
	
	    case 'VerListaGastos': //x
	        //Aquí se agrega el archivo PHP a desplegar
    	    include("Gastos/ListaGastos.php");
	    break;
	
      	case 'VerFormGasto': //x
	        //Aquí se agrega el archivo PHP a desplegar
	        include("Gastos/formRegistrarGasto.php");
	    break;
		
      	case 'EliminarGasto': //x
	        //Aquí se agrega el archivo PHP a desplegar
	        include("Gastos/eliminarGasto.php");
	    break;
		
		case 'VerFormModificarGasto': //
		 //Aqui se agrega el archivo PHP a desplegar 
		 include ("Gastos/formModificarGasto.php");
		 break;
	
	
	
	
	
	
	
	
	
	    case 'VerListaInventarios': //x
	        //Aquí se agrega el archivo PHP a desplegar
    	    include("Inventarios/ListaInventarios.php");
	    break;
	
      	case 'VerFormInventario': //x
	        //Aquí se agrega el archivo PHP a desplegar
	        include("Alumnos/formRegistrarInventario.php");
	    break;
		
      	case 'EliminarInventario': //x
	        //Aquí se agrega el archivo PHP a desplegar
	        include("Alumnos/eliminarInventario.php");
	    break;
		
		case 'VerFormModificarInventario': //
		 //Aqui se agrega el archivo PHP a desplegar 
		 include ("Alumnos/formModificarinventario.php");
		 break;
	
	    case 'VerListaInventarios': //x
	        //Aquí se agrega el archivo PHP a desplegar
    	    include("Alumnos/ListaInventarios.php");
	    break;
	
      	case 'VerFormInventario': //x
	        //Aquí se agrega el archivo PHP a desplegar
	        include("Alumnos/formRegistrarInventario.php");
	    break;
		
      	case 'EliminarInventario': //x
	        //Aquí se agrega el archivo PHP a desplegar
	        include("Alumnos/eliminarInventario.php");
	    break;
		
		case 'VerFormModificarInventario': //
		 //Aqui se agrega el archivo PHP a desplegar 
		 include ("Alumnos/formModificarInventario.php");
		 break;
	
    	default:
    	    //Aquí se agrega el archivo PHP a desplegar
    	    include("Default/Home.php");
    	break;
    }
?>

 
<?php
include("PiePagina.php");
?>