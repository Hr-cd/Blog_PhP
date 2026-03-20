<?php
function getAllPost($db)
{
    $query = "SELECT * FROM blogs";
    $run = mysqli_query($db, $query);


    $data = array();
    while ($d = mysqli_fetch_assoc($run)) {
        $data[] = $d;
    }
    return $data;
}
function getAdminInfo($db, $email)
{
    $query = "SELECT * FROM user WHERE email='$email'";
    $run = mysqli_query($db, $query);
    $result = mysqli_query($db, $query);
    $user = null;
    if ($result->num_rows > 0) {
        $row = mysqli_fetch_assoc($result);
        $user = $row;
    }
    return $user;
}