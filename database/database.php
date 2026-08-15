<?php
    function dbcon(){
    $cons=new mysqli("localhost", "root", "", "ecommerce");
    return $cons;
    }
?>