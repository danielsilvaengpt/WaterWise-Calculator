
<html>

<body>
<?php

    $servidor = "localhost";
    $username = "root";
    $password = "";
    $BD = 'waterwise';
            
    $liga = mysqli_connect($servidor, $username, $password, $BD);
            
    if(!$liga) {
        die("Connection Failed: " . mysqli_connect_error());          
    }

    $q = $_GET['q'];

    if( $q != "") {

        $sql = 'Select id_measure from  id  where  Product = "'.$q.'"';

        $resultado = mysqli_query($liga, $sql);

        if(mysqli_num_rows($resultado) > 0) {
            while ($linha = mysqli_fetch_assoc($resultado)) {
                $id_measure = $linha["id_measure"];
            }
        }
        // ---------------- Find the Meausure and Quantity with id _measure-----------------------//
        $sql = 'Select measure from  measures  where  id_ms = '.$id_measure;

        $resultado = mysqli_query($liga, $sql);

        if(mysqli_num_rows($resultado) > 0) {
            while ($linha = mysqli_fetch_assoc($resultado)) {
                $measure = $linha["measure"];
                echo $measure;
            
            }
        }
    }
?>

</body>
</html>