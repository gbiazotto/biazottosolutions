<!DOCTYPE html>
<!--[if IE 8 ]><html class="ie" xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="en-US"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en-US" lang="pt-br"><!--<![endif]-->
<head>
    <!-- Basic Page Needs -->
    <meta charset="utf-8">
    <!--[if IE]><meta http-equiv='X-UA-Compatible' content='IE=edge,chrome=1'><![endif]-->
    <title>Biazotto Solutions - Estrutura</title>

    <meta name="author" content="themesflat.com">

    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

    <!-- Bootstrap  -->
    <link rel="stylesheet" type="text/css" href="stylesheets/bootstrap.css" >

    <!-- Theme Style -->
    <link rel="stylesheet" type="text/css" href="stylesheets/style.css">

    <!-- Responsive -->
    <link rel="stylesheet" type="text/css" href="stylesheets/responsive.css">
    
    <!-- Colors -->
    <link rel="stylesheet" type="text/css" href="stylesheets/colors/color1.css" id="colors">
    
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
          <div class="boxed">
            <?php
            $pages = "quemsomos";
            include("caminho/menu.php");
            ?>
            <!-- Page title -->
            <div class="page-title">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12"> 
                            <div class="breadcrumbs">
                                <ul>
                                    <li class="home"><a href="#">Ínicio</a></li>
                                    <li><a href="#">Quem Somos</a></li>
                                </ul>                   
                            </div>        
                        </div><!-- /.col-md-12 -->  
                    </div><!-- /.row -->  
                </div><!-- /.container -->                      
            </div><!-- /page-title -->
        
        <!-- posts -->
        <section class="main-content bg-sidebar sidebar-left">
            <div class="container">
                <div class="flat-overview">
                    <div class="row">                        
                        <div class="wrap-main-post">
                            <div class="col-md-3">
                                <div class="sidebar">
                                <h3><b>Depoimentos</b></h3>
                                <br>

                                                <?php
                                                    try{
                                                        include('fzam/conexao.php');
                                                        
                                                        // Sets encoding UTF-8

                                                        // Define and perform the SQL SELECT query
                                                        $sql = "SELECT * FROM tb_depoimentos";
                                                        $resultado = $conn->query($sql);

                                                        // Vamos imprimir os nossos resultados
                                                        while($linhas = $resultado->fetch(PDO::FETCH_ASSOC)) 
                                                        { 
                                                            $id_depoimentos = $linhas['id_depoimentos'];
                                                                $nm_depoimentos = $linhas['nm_depoimentos'];
                                                                $ds_depoimentos = $linhas['ds_depoimentos'];
                                                                $empresa_depoimentos = $linhas['empresa_depoimentos'];
                                                                
                                                            echo "   
                                                            <div class='widget widget-testimonials'>
                                                                <div class='text'>
                                                                    <p>$ds_depoimentos</p>
                                                                    <span class='v1'></span>
                                                                    <span class='v2'></span>
                                                                    <span class='v3'></span>
                                                                </div>
                                                                <div class='avata'>
                                                                    <div class='post'>
                                                                        <h4 class='title'><a href='#'>$nm_depoimentos</a></h4>
                                                                        <p>$empresa_depoimentos</p>
                                                                    </div>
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

                                </div><!-- /sidebar -->
                            </div><!-- /col-md-3 -->

                            <div class="col-md-9">
                                <div class="post-overview">
                                                <?php
                                                    try{
                                                        include('fzam/conexao.php');
                                                        
                                                        // Sets encoding UTF-8

                                                        // Define and perform the SQL SELECT query
                                                        $sql = "SELECT * FROM tb_quemsomos";
                                                        $resultado = $conn->query($sql);

                                                        // Vamos imprimir os nossos resultados
                                                        while($linhas = $resultado->fetch(PDO::FETCH_ASSOC)) 
                                                        { 
                                                                $img_quemsomos = $linhas['img_quemsomos'];
                                                                $ds_quemsomos = $linhas['ds_quemsomos'];
                                                                $dt_quemsomos = (explode("-",$linhas['dt_quemsomos']));  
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
                                    <div class="thumb">
                                        <img src="fzam/img_upload/quemsomos/<?php echo $img_quemsomos ?>" alt="image">
                                    </div>
                                    <div class="content">
                                        <?php echo nl2br($ds_quemsomos) ?>
                                    </div>
                                 
                                </div>
                            </div><!-- /.col-md-9 --> 
                        </div><!-- /.wrap-main-post -->
                        </div>
                        <hr>
                            <section class="flat-row padding-big v1">
                                <div class="flat-news">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="company-news">
                                                    <div class="title-section style2">
                                                        <h3 class="title">Nossos Clientes</h3>
                                                        <p>Confira alguns dos nossos clientes. Faça parte também desta lista! </p>
                                                    </div>
                                                </div>
                                                <?php
                                                for ($i=1; $i <=28 ; $i++) { 
                                                    echo "<div class='col-md-2'><img src='images/clientes/$i.jpg'></div>";
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
                    </div><!-- /.row -->
                </div>            
            </div><!-- /.container -->   
        </section><!-- /.main-content -->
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
        <script type="text/javascript" src="javascript/jquery.fancybox.js"></script>   
        <script type="text/javascript" src="javascript/main.js"></script>
    </div> <!-- /.boxed -->
</body>
</html>