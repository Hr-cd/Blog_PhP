<?php
require("db.php");
$db = mysqli_connect('localhost', 'root', '', 'blog_admin_db') or die("Database is not connected !");
require('includes/function.php');
$admin = getAdminInfo($db, $_SESSION['email']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Admin Panel">
    <meta name="author" content="Developer">
    <meta name="keyword" content="Admin, Panel, Dashboard, Blog">
    <link rel="shortcut icon" href="blogadmin/images/logo.png" type="image/x-icon">
    <title>Admin-Panel</title>
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap-theme.min.css"
        integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="bootstrap.min.css">
    <link href="admin.css" rel="stylesheet">
</head>

<body>
    <section id="container" class="container">
        <!-- Header -->
        <header class="header dark-bg">
            <div class="toggle-nav">
                <a href="admin_panel.php" class="logo"><span class="lite">Admin</span></a>
                <a href="index.php" class="logo"><span class="lite">Home</span></a>
                <a href="logout.php" class="logo"><span class="lite">Logout</span></a>
            </div>
        </header>

        <!-- Posts Management -->
        <div class="row" style="flex-wrap:nowrap;">

            <!-- Sidebar -->
            <div id="sidebar" class="sidebar col-lg-2 col-md-2">
                <ul class="sidebar-menu">
                    <li>
                        <a href="?addpost=true">
                            <i class="fa fa-plus"></i> Add Post
                        </a>
                    </li>
                    <li>
                        <a href="?managepost=true">
                            <i class="fa fa-pencil"></i> Manage Post
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-lg-10 col-md-10">
                <?php if (isset($_GET['managepost'])) { ?>
                    <div class="row">
                        <div class="col-lg-12">
                            <section class="panel">
                                <header class="panel-heading"> Posts </header>
                                <table class="table table-striped table-advance table-hover">
                                    <tbody>
                                        <tr>
                                            <th>No.</th>
                                            <th>Post Title</th>
                                            <th>Content</th>
                                            <th>Action</th>
                                        </tr>
                                        <?php 
                                            $Otpost= getAllPost($db);
                                            $count = 1;
                                            foreach ($Otpost as $post) {
                                        ?>
                                            <tr>
                                                <td><?= $count ?></td>
                                                <td><?= $post['title'] ?></td>
                                                <td><?= $post['content'] ?></td>
                                                <td>
                                                    <div class="btn-group">
                                                        <a class="btn btn-danger" href="includes/removepost.php?id=<?=$post['id'] ?>">Remove 
                                                            <i class="icon_close_alt2"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php
                                            $count++;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </section>
                        </div>
                    </div>
                <?php } else { ?>
                    <div class="col-lg-12">
                        <section class="panel">
                            <header class="panel-heading"> Add Post </header>
                            <div class="panel-body">
                                <div class="form">
                                    <form action="includes/addpost.php" method="post" enctype="multipart/form-data" class="form-horizontal">
                                        <div class="form-group">
                                            <div class="col-sm-12">
                                                <label>Post Title</label>
                                                <input type="text" class="form-control" name="post_title">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-sm-12">
                                                <label>Post Content</label>
                                                <textarea class="form-control ckeditor" name="post_Content"
                                                    rows="6"></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-sm-12">
                                                <label>Post Tags</label>
                                                <input type="text" class="form-control" name="post_tags">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-sm-12">
                                                <label>Post Cover</label>
                                                <input type="file" class="form-control" name="post_cover">
                                            </div>
                                        </div>
                                        <input type="submit" name="addpost" class="btn btn-primary" value="Add Post">
                                    </form>
                                </div>
                            </div>
                        </section>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <!-- Script Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.min.js"></script>
</body>

</html>