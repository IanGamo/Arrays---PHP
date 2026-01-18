<!DOCTYPE html>
<html>
<body>
 
<h1>Arrays</h1>
<h2>Ejercicio1</h2>
 
<?php
$datos = array("dato 1º"=>"Ian", "dato 2º"=>"Gamo", "dato 3º"=>18, "dato 4º"=>"Barcelona");
 
foreach ($datos as $x => $y) {
  echo "$x: $y <br>";
 
 
}

echo "<h2>Ejercicio2</h2>";
 $datos = array("Nombre"=>"Ian", "Apellido "=>"Gamo", "Edad "=>18, "Ciudad "=>"Barcelona");
 
foreach ($datos as $x => $y) {
  echo "$x: $y <br>";
 
 
}

echo "<h2>Ejercicio3</h2>";
$datos = array("Nombre"=>"Ian", "Apellido"=>"Gamo", "Edad"=>18, "Ciudad"=>"Barcelona");
 
$datos["Edad"] = 24;
foreach ($datos as $x => $y) {
  echo "$x: $y <br>";
}

echo "<h2>Ejercicio4</h2>";
$datos = array("Nombre"=>"Ian", "Apellido"=>"Gamo", "Edad"=>18);
 
 
var_dump($datos);
 
 
echo "<h2>Ejercicio5</h2>";

$letters = "a,b,c,d,e,f";
$array = explode(",", $letters);
$total = count($array);
for ($i = $total - 1; $i >= 0; $i--) {
    echo "letter " . ($i + 1) . ": " . $array[$i] . "<br>";
}


echo "<h2>Ejercicio6</h2>";

$notas = [
    "Miguel" => 5,
    "Luís"   => 7,
    "Marta"  => 10,
    "Isabel" => 8,
    "Aitor"  => 4,
    "Pepe"   => 1
];

arsort($notas);
echo "Notas de los alumnos: ";
foreach ($notas as $alumno => $nota) {
    echo  $alumno . ": " . $nota . "  ";
}


echo "<h2>Ejercicio7</h2>";

$media = array_sum($notas) / count($notas);

echo "Media de la clase: " . number_format($media, 2) . "<br>";

echo "Alumnos por encima de la media:<br>";

foreach ($notas as $alumno => $nota) {
    if ($nota > $media) {
        echo $alumno . " (" . $nota . ")<br>";
    }
}

echo "<h2>Ejercicio8</h2>";

$alumnos = [
    ["nombre" => "Ana", "nota" => 7],
    ["nombre" => "Luis", "nota" => 9],
    ["nombre" => "Marta", "nota" => 8],
    ["nombre" => "Jorge", "nota" => 6]
];

$mejorAlumno = $alumnos[0];

foreach ($alumnos as $alumno) {
    if ($alumno["nota"] > $mejorAlumno["nota"]) {
        $mejorAlumno = $alumno;
    }
}

echo "Mejor alumno: " . $mejorAlumno["nombre"] . "<br>";
echo "Nota más alta: " . $mejorAlumno["nota"];

echo "<h2>Ejercicio9</h2>";
$inventario = [
    'suspense_terror' => [
        ['titulo' => 'The Long Halloween', 'editorial' => 'DC', 'autor' => 'Tim Sale', 'idioma' => 'Inglés', 'precio' => 20, 'stock' => 10],
        ['titulo' => 'Uzumaki', 'editorial' => 'Planeta', 'autor' => 'Junji Ito', 'idioma' => 'Japonés', 'precio' => 25, 'stock' => 15],
        ['titulo' => 'Tomie', 'editorial' => 'Planeta', 'autor' => 'Junji Ito', 'idioma' => 'Japonés', 'precio' => 25, 'stock' => 20],
    ],
    'accion' => [
        ['titulo' => 'Berserk Deluxe Edition 1', 'editorial' => 'Dark Horse', 'autor' => 'Kentaro Miura', 'idioma' => 'Japonés', 'precio' => 30, 'stock' => 12],
    ],
];

echo "<h3>Antes del descuento:</h3>";
mostrarComicsEnTabla();
mostrarValorAlmacen();

aplicarDescuentoManga();

echo "<h3>Después del descuento:</h3>";
mostrarComicsEnTabla();
mostrarValorAlmacen();

function mostrarComicsEnTabla()
{
    global $inventario;
    echo '<br>';
    echo '<table border="1">';
    echo '<tr><th>Categoría</th><th>Título</th><th>Editorial</th><th>Autor</th><th>Idioma</th><th>Precio</th><th>Stock</th></tr>';

    foreach ($inventario as $categoria => $comics) {
        foreach ($comics as $comic) {
            echo '<tr>';
            echo "<td>$categoria</td>";
            echo "<td>{$comic['titulo']}</td>";
            echo "<td>{$comic['editorial']}</td>";
            echo "<td>{$comic['autor']}</td>";
            echo "<td>{$comic['idioma']}</td>";
            echo "<td>{$comic['precio']}</td>";
            echo "<td>{$comic['stock']}</td>";
            echo '</tr>';
        }
    }

    echo '</table>';
}

function mostrarValorAlmacen()
{
    global $inventario;
    $total = 0;

    foreach ($inventario as $comics) {
        foreach ($comics as $comic) {
            $total += $comic['precio'] * $comic['stock'];
        }
    }

    echo "<p><strong>Valor total almacén es: " . $total . "€</strong></p>";
}

function aplicarDescuentoManga()
{
    global $inventario;

    foreach ($inventario as &$comics) {
        foreach ($comics as &$comic) {
            if (strtolower($comic['idioma']) === 'japonés') {
                $comic['precio'] *= 0.7; 
            }
        }
    }
}


    


?>
 