<!DOCTYPE html>
<!--[if IE 8 ]><html class="ie" xmlns="http://www.w3.org/1999/xhtml" xml:lang="pt-br" lang="pt-br"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html xmlns="http://www.w3.org/1999/xhtml" xml:lang="pt-br" lang="pt-br"><!--<![endif]-->
<head>
    <!-- Basic Page Needs -->
    <meta charset="utf-8">
    <!--[if IE]><meta http-equiv='X-UA-Compatible' content='IE=edge,chrome=1'><![endif]-->
    <title>Biazotto Solutions - Projetos</title>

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
        $pages = "projetos";
        include("caminho/menu.php");
        include('caminho/functions_main.php');
        ?>
            <!-- Page title -->
            <div class="page-title">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12"> 
                            <div class="breadcrumbs">
                                <ul>
                                    <li class="home"><a href="index.php">Início</a></li>
                                    <li><a href="projetos.php">Projetos</a></li>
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
                                <h3 class="title">Projetos</h3>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="flat-portfolio v1">                         
                            <br>

                                <div class="portfolio-wrap case-v1 clearfix">

                                                <?php
                                                    try{
                                                        include('fzam/conexao.php');
                                                        
                                                        // Sets encoding UTF-8

                                                        // Define and perform the SQL SELECT query
                                                        $sql = "SELECT * FROM tb_projetos ORDER BY id_projetos DESC";
                                                        $resultado = $conn->query($sql);

                                                        // Vamos imprimir os nossos resultados
                                                        while($linhas = $resultado->fetch(PDO::FETCH_ASSOC)) 
                                                        { 
                                                                $id_projetos = $linhas['id_projetos'];
                                                                $tt_projetos = $linhas['tt_projetos'];
                                                                $ds_projetos = $linhas['ds_projetos'];
                                                                $cat_projetos = $linhas['cat_projetos'];
                                                                $img_principal_projetos = $linhas['img_principal_projetos'];
                                                                $dt_projetos = (explode("-",$linhas['dt_projetos']));
                                                                $hr_projetos = $linhas['hr_projetos'];
                                                                $amigavel = NormalizaURL($tt_projetos);
                                                                $prev = limita_caracteres("$ds_projetos",80,false);
                                                                
                                                            echo "
                                                            <a href='verProjeto.php?id=$id_projetos&tt_projetos=$amigavel'>
                                                                <div class='item v1 travel business consumer'>
                                                                    <div class='item-content'>
                                                                        <div class='thumb'>
                                                                            <img src='fzam/img_upload/projetos/$img_principal_projetos' alt='image'>
                                                                        </div>
                                                                        <div class='link-v1'>
                                                                            <h5 class='title'>$tt_projetos</h5>
                                                                            <p>$prev</p>
                                                                            <br>
                                                                            <p><a href='verProjeto.php?id=$id_projetos&tt_projetos=$amigavel' class='btn_link_azul'>Veja o Projeto <i class='fa fa-chevron-right'></i></a></p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </a>";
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
        <script type="text/javascript" src="javascript/jquery.flexslider-min.js"></script>
        <script type="text/javascript" src="javascript/jquery.isotope.min.js"></script>
        <script type="text/javascript" src="javascript/imagesloaded.min.js"></script>    
        <script type="text/javascript" src="javascript/jquery-waypoints.js"></script>    
        <script type="text/javascript" src="javascript/jquery.tweet.min.js"></script>   
        <script type="text/javascript" src="javascript/jquery.cookie.js"></script>    
        <script type="text/javascript" src="javascript/jquery.fitvids.js"></script>    
        <script type="text/javascript" src="javascript/parallax.js"></script>   
        <script type="text/javascript" src="javascript/owl.carousel.js"></script>
        
        <script type="text/javascript" src="javascript/jquery.cookie.js"></script>    
        <script type="text/javascript" src="javascript/main.js"></script>
        <script type="text/javascript" src="javascript/smoothscroll.js"></script>
        
    </div><!-- /.boxed -->
</body>
</html>