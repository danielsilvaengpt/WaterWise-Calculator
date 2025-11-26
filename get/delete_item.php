<?php
    session_start();
    $index = $_GET['index'];
    echo $index;
    // Remover os valores correspondentes às posições $index da sessão
    unset($_SESSION['AllCategories'][$index]);
    unset($_SESSION["AllProducts"][$index]);
    unset($_SESSION["AllQuantities"][$index]);
    unset($_SESSION["AllMeasure"][$index]);
    unset($_SESSION["AllAmounts"][$index]);
    unset($_SESSION["AllQuantityMeasure"][$index]);

    $_SESSION['AllCategories'] = array_values($_SESSION['AllCategories']);
    $_SESSION['AllProducts'] = array_values($_SESSION['AllProducts']);
    $_SESSION['AllQuantities'] = array_values($_SESSION['AllQuantities']);
    $_SESSION['AllMeasure'] = array_values($_SESSION['AllMeasure']);
    $_SESSION['AllAmounts'] = array_values($_SESSION['AllAmounts']);
    $_SESSION['AllQuantityMeasure'] = array_values($_SESSION['AllQuantityMeasure']);

?>