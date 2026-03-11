<form method="post">
Numero 1: <input type="number" name="a"><br><br>
Numero 2: <input type="number" name="b"><br><br>
Numero 3: <input type="number" name="c"><br><br>

<input type="submit" value="Calcular">

</form>

<?php

if($_POST){

$a = $_POST["a"];
$b = $_POST["b"];
$c = $_POST["c"];

$mayor = $a;

if($b > $mayor){
$mayor = $b;
}

if($c > $mayor){
$mayor = $c;
}

echo "El numero mayor es: ".$mayor;

}

?>
