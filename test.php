<?php

echo "PHP Version: ".phpversion();

echo "<br><br>";

if(function_exists('mysqli_connect')){
    echo "mysqli AKTIF";
}else{
    echo "mysqli TIDAK AKTIF";
}