<!DOCTYPE html>
<!--[if IE 8 ]><html class="ie" xmlns="http://www.w3.org/1999/xhtml" xml:lang="pt-br" lang="pt-br"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html xmlns="http://www.w3.org/1999/xhtml" xml:lang="pt-br" lang="pt-br"><!--<![endif]-->
<head>
    <!-- Basic Page Needs -->
    <meta charset="utf-8">
    <!--[if IE]><meta http-equiv='X-UA-Compatible' content='IE=edge,chrome=1'><![endif]-->
    <title>Biazotto Solutions - Home</title>

    <meta name="author" content="Agência FZAM">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- Bootstrap  -->
    <link rel="stylesheet" type="text/css" href="stylesheets/bootstrap.css" >

    <!-- Theme Style -->
    <link rel="stylesheet" type="text/css" href="stylesheets/style.css">

    <!-- Responsive -->
    <link rel="stylesheet" type="text/css" href="stylesheets/responsive.css">

    <!-- REVOLUTION LAYERS STYLES -->
    <link rel="stylesheet" type="text/css" href="revolution/css/layers.css">
    <link rel="stylesheet" type="text/css" href="revolution/css/settings.css">

    <!-- Colors -->
    <link rel="stylesheet" type="text/css" href="stylesheets/colors/color5.css" id="colors">
    
    <!-- Animation Style -->
    <link rel="stylesheet" type="text/css" href="stylesheets/animate.css">

    <!-- Favicon and touch icons  -->
    <link href="images/icon/favicon.png" rel="shortcut icon">

    <!--[if lt IE 9]>
        <script src="javascript/html5shiv.js"></script>
        <script src="javascript/respond.min.js"></script>
    <![endif]-->
</head>  

<body class="header-sticky">

        <div class="loader">
            <span class="loader1 block-loader"></span>
            <span class="loader2 block-loader"></span>
            <span class="loader3 block-loader"></span>
        </div>
    
        <div class="boxed">
        <?php
        $pages = "download";
        include("caminho/menu.php");
        ?>
            <!-- Page title -->
            <div class="page-title">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12"> 
                            <div class="breadcrumbs">
                                <ul>
                                    <li class="home"><a href="index.php">Início</a></li>
                                    <li><a href="download.php">Downloads</a></li>
                                </ul>                   
                            </div>        
                        </div><!-- /.col-md-12 -->  
                    </div><!-- /.row -->  
                </div><!-- /.container -->                      
            </div><!-- /page-title -->
        
        <!-- Blog posts -->
        <section class="main-content bg-sidebar sidebar-left">
            <div class="container">
                <div class="case">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="title-section style1">
                                <h3 class="title">Downloads</h3>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="flat-portfolio"> 
                            <br>
                                <div class="portfolio-wrap case-v1 clearfix">
                                    
                                                <?php
                                                    try{
                                                        include('fzam/conexao.php');
                                                        
                                                        // Sets encoding UTF-8

                                                        // Define and perform the SQL SELECT query
                                                        $sql = "SELECT * FROM tb_download ORDER BY id_download DESC";
                                                        $resultado = $conn->query($sql);

                                                        // Vamos imprimir os nossos resultados
                                                        while($linhas = $resultado->fetch(PDO::FETCH_ASSOC)) 
                                                        { 
                                                            $id_download = $linhas['id_download'];
                                                                $nm_download = $linhas['nm_download'];
                                                                $ds_download = $linhas['ds_download'];
                                                                $link1_download = $linhas['link1_download'];
                                                                $link2_download = $linhas['link2_download'];

                                                                
                                                                
                                                            echo " <div class='item v1 travel business consumer'>
                                                                        <div class='item-content'>
                                                                            <div class='thumb'>
                                                                                <img src='images/images/08.jpg' alt='image'>
                                                                            </div>
                                                                            <div class='link-v1'>
                                                                                <h5 class='title'>$nm_download</h5>
                                                                                <p>$ds_download</p>
                                                                                <br>
                                                                            </div>
                                                                            <div class='widget widget-brochures'>
                                                                                <ul class='dowload'>";
                                                                                    if(!empty($link1_download))
                                                                                    echo"<a href='$link1_download' target='new'><li class='dl-word'>$nm_download</li></a><br>";
                                                                                    if(!empty($link2_download))
                                                                                    echo"<a href='$link2_download' target='new'><li class='dl-word'>Link Alternativo</li></a><br>";
                                                                            echo "
                                                                                </ul>
                                                                            </div><!-- /widget-archives -->
                                                                        </div>
                                                                    </div>";
                                                        }
                                                    }
                                                    catch(PDOException $e) 
                                                    {
                                                        // imprimimos a nossa excecao
                                                        echo $e->getMessage();
                                                    }
                                                    
                                                    // Desconecta
                                                    $conn = null;
                                                ?>

                                </div><!-- /.portfolio-wrap --> 
                            </div><!-- /.flat-portfolio --> 
                        </div><!-- /.col-md-12 -->
                    </div><!-- /.row -->
                </div>
            </div><!-- /.container -->   
        </section>
           
        <?php 
        include("caminho/rodape.php");
        ?>
        
       <!-- Javascript -->
        <script type="text/javascript" src="javascript/jquery.min.js"></script>
        <script type="text/javascript" src="javascript/bootstrap.min.js"></script> 
        <script type="text/javascript" src="javascript/jquery.easing.js"></script> 
        <script type="text/javascript" src="javascript/jquery.isotope.min.js"></script>
        <script type="text/javascript" src="javascript/imagesloaded.min.js"></script>    
        <script type="text/javascript" src="javascript/jquery.flexslider-min.js"></script>
        <script type="text/javascript" src="javascript/jquery-waypoints.js"></script>    
        <script type="text/javascript" src="javascript/jquery.tweet.min.js"></script>   
        <script type="text/javascript" src="javascript/jquery.cookie.js"></script>    
        <script type="text/javascript" src="javascript/jquery.fitvids.js"></script>    
        <script type="text/javascript" src="javascript/parallax.js"></script>
         
        <script type="text/javascript" src="javascript/jquery.cookie.js"></script> 
        <script type="text/javascript" src="javascript/smoothscroll.js"></script> 
        <script type="text/javascript" src="javascript/main.js"></script>
    </div> <!-- /.boxed -->
</body>
</html>