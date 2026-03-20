<?php
require('db.php');
include('includes/function.php');
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM blogs WHERE id=$id";
    mysqli_query($db, $query);
    header('admin_panel.php?managepost');
    echo "
    <script>
        alert('Post deleted successfully!');
        window.location.href = '../admin_panel.php?managepost=true';
    </script>
    ";
} else {
    echo "
    <script>
        alert('Invalid post ID'); 
        window.location.href = '../admin_panel.php?managepost=true';
    </script>
    ";
}
?>