<?php
session_start();
$file = isset($_GET['f']) && $_GET['f'] != '' ? basename($_GET['f']) : 'list_campaign';
if($file == 'logout'){
 $_SESSION['access']=array();
 unset($_SESSION['access']);
 $file = 'login';
}
$file = file_exists('parts/'.$file.'.php') ? $file : 'list_campaign';
if($file != 'login' && $file != 'logout' && isset($_SESSION['access']) && isset($_SESSION['access']['access_id'])){

}
else {
 $file = 'login';

}
require('cfg.database.php');
require('DataObjects.php');
require('functions.php');
require('DOMDatabase.php');
require('tags.php');
$DOMDB = new DOMDatabase($cfg_db['host'], $cfg_db['database'], $cfg_db['user'], $cfg_db['password']);
$DOMDB->connect();
dbConnect($cfg_db);
require('controller.php');


?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>FMT SMS Sender</title>

        <meta name="description" content="Creation de campagnes SMS">
        <meta name="author" content="Alex Béliveau, Bruno Anghene, Mohamed Ilyes Rahim, Moaine Saidi">

        <link rel="icon" href="media/logo.png">

        <link href="css/glyphicons.css" rel="stylesheet">
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css"
              integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf"
              crossorigin="anonymous">
        <link rel="stylesheet" type="text/css" href="css/jquery.datetimepicker.css">
       
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.9/dist/css/bootstrap-select.min.css">

        <link rel="stylesheet" href="css/jquery.dataTables.min.css">
        <link rel="stylesheet" href="css/responsive.dataTables.min.css">

        <!-- 
        <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.css" rel="stylesheet">
        <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" rel="stylesheet">
        <link href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap4.min.css" rel="stylesheet">
        -->

        <style>

        </style>

    </head>
    <body>
    <div class="wrap">
        <!-- header -->
        <div class="container-fluid header">
            <header>
                <h1>SMS Sender</h1>
                <img src="media/logo.png"><br clear="all">
            </header>
        </div>
        <!-- end header -->
<?php
if(isset($_SESSION['access']) && isset($_SESSION['access']['access_id'])){
    ?>
        <!-- menu navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark">
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarColor01"
                    aria-controls="navbarColor01" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarColor01">
                <ul class="navbar-nav mr-auto col-sm-3 col-md-3">
                    <li class="nav-item active">
                        <a class="nav-link" href="?f=list_campaign">Liste des campagnes<span
                                    class="sr-only">(current)</span></a>
                    </li>
                    <li class="nav-item">
                        <div class="dropdown show">
                            <a class="nav-link" href="?f=new_campaign">Nouvelle campagne<span
                                        class="sr-only">(current)</span></a>
                        </div>
                    </li>
                </ul>
                <a class="btn btn-secondary my-2 my-sm-0" href="?f=logout">Déconnexion</a>
                <!-- <form class="form-inline my-2 my-lg-0">
                    <button class="btn btn-secondary my-2 my-sm-0" type="button" data-toggle="modal"
                            data-target="#loginModal">Login
                    </button>
                </form> -->
            </div>
        </nav>
  <!-- end navbar -->        
 <?php      
}
?>
        <!-- content -->

        <div class="container-fluid">
            <div class="content row">
                <div class="col-md-1"></div>
                <div id="innerContainer" class="col-md-10" id="c_<?php echo $file; ?>">
                    <div class="col-md-1"></div>

                    <div id="_alert" class="alert alert-dismissible"></div>

                    <?php include('parts/' . $file . '.php'); ?>

                </div>
            </div>
        </div>
    </div>

    <footer class="page-footer pt-4">

    <!-- Footer Links -->
    <div class="container-fluid text-md-left">

        <!-- Grid row -->
        <div class="row">

            <!-- Grid column -->
            <div class="col-md-5 mt-md-0 mt-3">
                <div class="row">
                <!-- Content -->
                <h5 class="text-uppercase pl-3">Adresse</h5>
                    <i class="fas fa-map-marker-alt pl-2"></i>
                </div>
                <p>4255 Boulevard Lapinière #100, Brossard, QC J4Z 0C7</p>


            </div>
            <!-- Grid column -->
            <div class="col-md-5 mt-md-0 mt-3">

                <!-- Content -->
                <div class="row">
                <h5 class="text-uppercase pl-3">Téléphone</h5>
                <i class="fas fa-phone pl-2"></i>
                </div>
                <p>(450) 465-3575</p>

            </div>

            <hr class="clearfix w-100 d-md-none pb-3">

            <!-- Grid column -->
        </div>
        <!-- Grid row -->

    </div>
    <!-- Footer Links -->

    <!-- Copyright -->
    <div class="footer-copyright py-3 text-center">© 2019 Copyright:
         FMT Stratégie et Performance
    </div>
    <!-- Copyright -->

    </footer>


    <script src="js/jquery-3.3.1.js"></script>

    <script src="js/jquery.datetimepicker.full.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/scripts.js"></script>

    <!--
    <script src="js/datatables.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.3.1.js"></script>
    
    <script src="https://cdn.datatables.net/responsive/2.2.3/js/responsive.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>
-->
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/dataTables.responsive.min.js"></script>

    <script src="js/bootstrap-select.min.js"></script>

    






    </body>
    </html>

<?php

dbClose();
?>