<?php 
$host = "sql203.infinityfree.com";                                      
$user = "if0_39062092";                           
$pass = "Kz8OqMebgKp6Pm8";                                     
$banco = "if0_39062092_clientes";   
               
$conexao = mysqli_connect($host, $user, $pass, $banco);  

if (!$conexao) {                                          
 echo "Connection Error: " . mysqli_connect_error();
 exit;
}
?>
