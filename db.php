<?php
$conn = new mysqli('localhost', 'root','','m1_php');
if(!$conn){
    echo'Database Not Connected';
}
?>