<?php require('db.php');
if (isset($_POST['addpost'])) {
    $ptitle = mysqli_real_escape_string($db, $_POST['post_title']);
    $pContent = mysqli_real_escape_string($db, $_POST['post_Content']);
    $ptags = mysqli_real_escape_string($db, $_POST['post_tags']);
    $pcover = mysqli_real_escape_string($db, $_POST['post_cover']);

    $query = "INSERT INTO blogs (title,content,tags,photo) VALUES('$ptitle','$pContent','$ptags','$pcover')";
    if (mysqli_query($db, $query)) {
        header("admin_panel.php?managepost");
        echo"
        <script>
        alert('Post Added Successfully!');
        window.location.href = '../admin_panel.php?managepost=true';
    </script>";
    } else {
        echo "
        <script>
        alert('post is not added !');
        window.location.href = '../admin_panel.php?managepost=true';
    </script>";
    }
}


?>