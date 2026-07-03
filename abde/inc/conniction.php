<?php

$conn = mysqli_connect('localhost', 'root', '', 'abde');
if (!$conn) {
    die('Error ' . mysqli_connect_error());
    
}