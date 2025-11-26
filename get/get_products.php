<?php

$servidor = "localhost";
$username = "root";
$password = "";
$BD = 'waterwise';
        
$liga = mysqli_connect($servidor, $username, $password, $BD);
        
if(!$liga) {
    die("Connection Failed: " . mysqli_connect_error());          
}

if(isset($_POST['category'])) {
    $category = $_POST['category'];
    
    $sql = 'SELECT id_cat FROM categories WHERE category = "'.$category.'"';
            
    $resultado = mysqli_query($liga, $sql);
            
    if(mysqli_num_rows($resultado) > 0) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            $id_category = $linha["id_cat"];
        }
    }
    
    $sql = 'SELECT Product FROM id WHERE id_category = "'.$id_category.'"';
    echo '<option value="">Choose a product</option>';     
    $resultado = mysqli_query($liga, $sql);
    if(mysqli_num_rows($resultado) > 0) {
        while ($linha = mysqli_fetch_assoc($resultado)) {
            $product = $linha["Product"];
            echo '<option value="'.$product.'">'.$product.'</option>';
        }
    } else {
        echo '<option value=""></option>';
    } 
}


?>