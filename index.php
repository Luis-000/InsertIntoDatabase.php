<?php

include("database.php");

$username = "Sandy";
$password = "Milk3";
$hash = password_hash($password, PASSWORD_DEFAULT);

$sql = "insert into users (user, password)
            values ('$username', '$hash')";

try {
    mysqli_query($conn, $sql);
    echo "User registered successfully!";
} catch (mysqli_sql_exception) {
    echo "Couldn't register user!";
}

mysqli_close($conn);
