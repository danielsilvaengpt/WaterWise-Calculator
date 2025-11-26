<html>

<?php
    session_start();
    $servidor = "localhost";
    $username = "root";
    $password = "";
    $BD = 'waterwise';
    
    $liga = mysqli_connect($servidor, $username , $password , $BD);
    
    if(!$liga){
        die("Connection Failed: " . mysqli_connect_error());
        
    }

?>

<head>
    <title>WaterWise</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/StyleIndex.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        $(document).ready(function() {
            $('#categories').change(function() {
                var category = $(this).val();
                $.ajax({
                    url: "get/get_products.php",
                    method: "POST",
                    data: {category: category},
                    success: function(data) {
                        $('#products').html(data);
                    }
                });
            });
        });
    </script>

    <script>
        function deleteItem(index) {
            // Fazer uma requisição assíncrona usando Ajax
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    // Atualizar a página ou realizar outras ações necessárias após a remoção do item
                    location.reload(); // Recarregar a página
                }
            };
            //var timestamp = new Date().getTime(); // Obter o timestamp atual
            xhttp.open("GET", "get/delete_item.php?index=" + index , true);
            xhttp.send();
        }
    </script>
    
    
    <script>
        function showHint(str) {
            if (str.length == 0) {
                document.getElementById("txtHint").innerHTML ="";
                return;
            } else {
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("txtHint").innerHTML = this.responseText;
                }
                };
                xmlhttp.open("GET", "get/get_measures.php?q=" + str, true);
                xmlhttp.send();
            }
        }

        
    </script>

</head>

<body>
    <?php
         

    ?>
    <!------------------------- Formulary layout------------------------------>
    <div class = "BoxForm">
            <form method = "post" action ="<?php echo $_SERVER['PHP_SELF'];?>" >
                    <select id="categories" name="categories" >
                        <option value="">Choose a Category</option>

                        <?php
                
                            $sql = 'Select * from categories';
                            
                            $resultado = mysqli_query($liga,$sql);
                            
                            if(mysqli_num_rows($resultado)>0){
                                while ($linha =mysqli_fetch_assoc($resultado)){
                                    $option = $linha["category"];
                                    ?>
                                        <option value="<?php echo $option ?>"><?php echo $option ?></option>
                                    <?php

                                }
                            }
                            
                        ?>
                        
                    </select>

                    <select id="products" name="Products" onchange="showHint(this.value)">
                        <option value=""></option>;
                    </select>
                    <input class = "inputNumberQuantity"  type = "number" name = "quantity" id = "quantity" ></input>
                    <span id="txtHint" class = "measure" ></span>
                    <button  class = "button"  name = "ADD"><span>Add</span><i></i></button>
                    <button  class = "button_reset"  name = "reset"><span>Reset</span><i></i></button>
            </form>
    </div>

    <!--------------------------------------------------------------------------->      
    <div class = "BoxFormList">
        <div class="loader">
            <h1>WaterWise</h1>
        </div>
        <!--<div class = "BoxFormDelete">
            <form method = "post" action ="<?php echo $_SERVER['PHP_SELF'];?>" >
                <div style="display: flex; justify-content: center;">
                        <button class = "btnDelete " name="buttonDelete"><<img src="trash.png" class = "ImgDelete"></button>
                        <input  class = " inputNumberDelete" type = "number" name = "delete" id = "delete" ></input>
                </div>
            </form>
        </div>-->
            <?php     
                

                /*---------------------Add a product in list----------------------------------*/
                if(isset($_POST["ADD"])){
                    $Product = $_POST["Products"];
                    $Category = $_POST["categories"];
                    $Quantity = $_POST["quantity"];
                    $size = 0;
                    $TotalAmountOfWater = 0;
                    if(!empty($Category) && !empty($Product) && !empty($Quantity)){
                        if($Quantity >= 1){
                            $_SESSION['AllCategories'][] = $Category;
                            $_SESSION['AllProducts'][] = $Product;
                            $_SESSION['AllQuantities'][] = $Quantity;

                            //-------------- Find ID  from Amount of Water-----------------------------------//
                            $sql = 'Select id_amountwater from id where Product = "'.$Product.'"';

                            $resultado = mysqli_query($liga, $sql);
                    
                            if(mysqli_num_rows($resultado) > 0) {
                                while ($linha = mysqli_fetch_assoc($resultado)) {
                                    $id_amount = $linha["id_amountwater"];
                                }
                            }

                            //--------------Find amount of water by id and put this amount in a session---------//
                            $sql = 'Select Amount from amoutwater  where  id_aw = '.$id_amount;

                            $resultado = mysqli_query($liga, $sql);
                    
                            if(mysqli_num_rows($resultado) > 0) {
                                while ($linha = mysqli_fetch_assoc($resultado)) {
                                    $_SESSION['AllAmounts'][] = $linha["Amount"];
                                }
                            }
                            //-----------------Find ID of measure in product----------------------------------------// 
                            $sql = 'Select id_measure from  id  where  Product = "'.$Product.'"';

                            $resultado = mysqli_query($liga, $sql);
                    
                            if(mysqli_num_rows($resultado) > 0) {
                                while ($linha = mysqli_fetch_assoc($resultado)) {
                                    $id_measure = $linha["id_measure"];
                                }
                            }



                            // ---------------- Find the Meausure and Quantity with id _measure-----------------------//
                            $sql = 'Select measure , QuantityPerMeasure from  measures  where  id_ms = '.$id_measure;

                            $resultado = mysqli_query($liga, $sql);
                    
                            if(mysqli_num_rows($resultado) > 0) {
                                while ($linha = mysqli_fetch_assoc($resultado)) {
                                    $_SESSION['AllMeasure'][] = $linha["measure"];
                                    $_SESSION['AllQuantityMeasure'][] = $linha["QuantityPerMeasure"];
                                }
                            }
                            
                        }else{
                            echo "<div class = 'popup'><p class = 'p2'>Please target an amount greater than 0 </p></div>";
                        }
                    }else{
                        echo "<div class = 'popup'><p class = 'p2'> Fill in all fields</p></div>";
                    }

                    echo("<meta http-equiv='refresh' content='1'>");
                    
                }

                //--------------------------reset the list---------------------------//
                if(isset($_POST["reset"])){
                    $size = count($_SESSION['AllCategories']);
                    if($size > 0){
                        for($i = 0; $i < $size; $i++){
                            unset($_SESSION['AllCategories'][$i]);
                            unset($_SESSION["AllProducts"][$i]);
                            unset($_SESSION["AllQuantities"][$i]);
                            unset($_SESSION["AllMeasure"][$i]);
                            unset($_SESSION["AllAmounts"][$i]);
                            unset($_SESSION["AllQuantityMeasure"][$i]);
                                
                        }
                    }
                    $TotalAmountOfWater = 0;
                    echo("<meta http-equiv='refresh' content='1'>");
                }

                //-------------------Delete with the number of  product - we change for the buttons in each product--------//
                /*if(isset($_POST["delete"])){
                        $TotalAmountOfWater = 0;
                        $numberDelete = $_POST["delete"];
                        if($numberDelete >= 0 && $numberDelete <= sizeof($_SESSION['AllCategories']) - 1 && sizeof($_SESSION['AllCategories']) > 0){
                            unset($_SESSION['AllCategories'][$numberDelete]);
                            unset($_SESSION["AllProducts"][$numberDelete]);
                            unset($_SESSION["AllQuantities"][$numberDelete]);
                            unset($_SESSION["AllMeasure"][$numberDelete]);
                            unset($_SESSION["AllAmounts"][$numberDelete]);
                            unset($_SESSION["AllQuantityMeasure"][$numberDelete]);

                            $_SESSION['AllCategories'] = array_values($_SESSION['AllCategories']);
                            $_SESSION['AllProducts'] = array_values($_SESSION['AllProducts']);
                            $_SESSION['AllQuantities'] = array_values($_SESSION['AllQuantities']);
                            $_SESSION['AllMeasure'] = array_values($_SESSION['AllMeasure']);
                            $_SESSION['AllAmounts'] = array_values($_SESSION['AllAmounts']);
                            $_SESSION['AllQuantityMeasure'] = array_values($_SESSION['AllQuantityMeasure']);

                        }else{
                            echo "<div class = 'popup'><p class = 'p2'> Enter a product number from your existing list</p></div>";
                        }
                    }*/

                    /*---------Write products in list----------------*/
                    $size = 0;
                    $TotalAmountOfWater = 0;
                    $size = sizeof($_SESSION['AllCategories']);
                    if($size > 0){
                        for($i = 0; $i < $size; $i++){
                            echo "<div class  = 'BoxP'>";
                                echo "<p class = 'pStyle'>";
                                echo "<br> NºProduct: ".$i;
                                echo "<br> Category: ".$_SESSION['AllCategories'][$i];
                                echo "<br>Product: ".$_SESSION['AllProducts'][$i];
                                echo "<br>Quantity: ".$_SESSION['AllQuantities'][$i].$_SESSION['AllMeasure'][$i];
                                echo "<br>Amount of Water: ".$_SESSION['AllAmounts'][$i]." Litres / ".$_SESSION['AllQuantityMeasure'][$i].$_SESSION['AllMeasure'][$i];
                                echo "</p>";
                                echo "<br><br>";

                            //------------------Button Delete-----------------------//
                            
                                echo "<button class='buttonDelete' value='$i' onclick = 'deleteItem($i)'></button>";
                            echo "</div>"; 
    
                           $TotalAmountOfWater = $TotalAmountOfWater + (($_SESSION['AllQuantities'][$i] * $_SESSION['AllAmounts'][$i])/$_SESSION['AllQuantityMeasure'][$i]);
                        }
                    }else{
                        echo "<div class = 'popup'><p class = 'p2'>Your list is empty!</p></div>";
                    }


                    
                    

                mysqli_close($liga);
            ?>
        </div>

    <!--Output with the total account -->
        <div class = "BoxFormOutput"> 
            <div class="drop-container">
                <div class="drop"></div>
            </div>
            <?php
                if(!empty($_SESSION["AllCategories"])){
                    echo "<h1 class = 'h1style'>".$TotalAmountOfWater." Litres</h1>";  
                } else{
                    echo "<h1 class = 'h1style'> 0 Litres </h1>";
                }   
                
                if($TotalAmountOfWater > 0 && $TotalAmountOfWater >= 6){
            ?>

            <!-- THE 3 Phrases about the output-->
                <div class = "Phrasal">
                    <?php
                            $AmountPerPersonOfWeek = $TotalAmountOfWater / 3300;
                            if($AmountPerPersonOfWeek >= 1){
                                if($AmountPerPersonOfWeek/12 >= 1){
                                    echo  " <p class = 'pPhrasal'> - ". $TotalAmountOfWater." Litres of water correspond to the water consumption and hygiene costs of 1 person in ".ceil($AmountPerPersonOfWeek/12)." year/s. </p>";
                                }else{
                                    echo  " <p class = 'pPhrasal'> - ". $TotalAmountOfWater." Litres of water correspond to the water consumption and hygiene costs of 1 person in ".ceil($AmountPerPersonOfWeek)." month/s. </p>";
                                }
                
                            }else{
                                echo  " <p class = 'pPhrasal'> - ". $TotalAmountOfWater." Litres of water correspond to the water consumption and hygiene costs of 1 person in ".($AmountPerPersonOfWeek*100)."% of water you use in 1  month/s. </p>";

                            }
                            
                            $SwimmingAmount = $TotalAmountOfWater / 1000;
                            if($SwimmingAmount >= 1){
                                echo  " <p class = 'pPhrasal'> - ". $TotalAmountOfWater." Litres of water can fill a swimming pool of ".ceil($SwimmingAmount)." cubic meters.</p>";

                            }else{
                                echo  " <p class = 'pPhrasal'> - ". $TotalAmountOfWater." Litres of water can fill ".($SwimmingAmount/100)."% of a 1 cubic meters.</p>";

                            }

                            $totalWaterOfWorld = ($TotalAmountOfWater * 100)/1260000000000000000000;
                            $formatted_num = number_format($totalWaterOfWorld, 15, '.', '');
                            if($totalWaterOfWorld >= 0){
                                echo  " <p class = 'pPhrasal'> - ". $TotalAmountOfWater." Litres correspond a ".$formatted_num." % of total water of the world.</p>";

                            }
                            

                        }
                        
                    ?>
                </div>
        </div>

</body>

</html>