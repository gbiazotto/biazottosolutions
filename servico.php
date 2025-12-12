<?php
        if(empty($_GET['categoria']))
        {

            echo "<script>alert('ERRO AO CONSULTAR');
            location.href='index.php';
            </script>";
        }
        $categoria = $_GET['categoria'];
        include('fzam/conexao.php');
        
        // Sets encoding UTF-8
        // Define and perform the SQL SELECT query
        $sql = "SELECT * FROM tb_servicos WHERE cat_servicos = '$categoria'";
        $resultado = $conn->query($sql);
        $linha = $resultado->rowCount();
        //echo $linha;
        if($linha==0)
        {
            echo "<script>alert('ERRO AO CONSULTAR');
            location.href='index.php';
            </script>";
        }
        else
        {
            
            while($linhas = $resultado->fetch(PDO::FETCH_ASSOC)) 
            { 
                  $id_servicos = $linhas['id_servicos'];
                  $nm_servicos = $linhas['nm_servicos'];
                  $ds_servicos = $linhas['ds_servicos'];
                  $cat_servicos = $linhas['cat_servicos'];
                                                                                                                             
            }
        }
?>



<!DOCTYPE html>
<!--[if IE 8 ]><html class="ie" xmlns="http://www.w3.org/1999/xhtml" xml:lang="pt-br" lang="pt-br"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html xmlns="http://www.w3.org/1999/xhtml" xml:lang="pt-br" lang="pt-br"><!--<![endif]-->
<head>
    <!-- Basic Page Needs -->
    <meta charset="utf-8">
    <!--[if IE]><meta http-equiv='X-UA-Compatible' content='IE=edge,chrome=1'><![endif]-->
    <title>Biazotto Solutions - Serviços <?php echo $nm_servicos ?></title>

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
        $pages = "servicos";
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
                                    <li><a href="#"><?php echo $nm_servicos ?></a></li>
                                </ul>                   
                            </div>         
                        </div><!-- /.col-md-12 -->  
                    </div><!-- /.row -->  
                </div><!-- /.container -->                      
            </div><!-- /page-title -->
        
        <!-- Blog posts -->
        <section class="main-content padding-small">
            <div class="container">
                <div class="flat-services">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="title-section style2">
                                <h3 class="title"><?php echo $nm_servicos ?></h3>
                                <p><?php echo $ds_servicos ?></p>
                            </div>

                            <div class="services-post">
                                <?php
                                    try{
                                        include('fzam/conexao.php');
                                        
                                        // Sets encoding UTF-8

                                        // Define and perform the SQL SELECT query
                                        $sql = "SELECT * FROM tb_servicos_esp WHERE cat_servicos_esp = '$cat_servicos' ORDER BY id_servicos_esp ASC";
                                        $resultado = $conn->query($sql);
                                        $linha = $resultado->rowCount();

                                        if($linha==0)
                                        {
                                            echo "<b>Desculpe estamos sem Serviços cadastrados nessa categoria !</b><br><br><a href='index.php' class='btn_link_azul'>Voltar para Home <i class='fa fa-chevron-right'></i></a>";
                                        }
                                        else
                                        {
                                            // Vamos imprimir os nossos resultados
                                            while($linhas = $resultado->fetch(PDO::FETCH_ASSOC)) 
                                            { 
                                                $id_servicos_esp = $linhas['id_servicos_esp'];
                                                    $cat_servicos_esp = $linhas['cat_servicos_esp'];
                                                    $nm_servicos_esp = $linhas['nm_servicos_esp'];
                                                    $ds_servicos_esp = $linhas['ds_servicos_esp'];
                                                    $img_principal_servicos_esp = $linhas['img_principal_servicos_esp'];
                                                    $img1_servicos_esp = $linhas['img1_servicos_esp'];
                                                    $img2_servicos_esp = $linhas['img2_servicos_esp'];
                                                    $img3_servicos_esp = $linhas['img3_servicos_esp'];
                                                    $img4_servicos_esp = $linhas['img4_servicos_esp'];
                                                    $tags_servicos_esp = $linhas['tags_servicos_esp'];
                                                    $amigavel = NormalizaURL($nm_servicos_esp);
                                                    $prev = limita_caracteres("$ds_servicos_esp",150,false);
                                                                        
                                                echo "
                                                    <div class='item'>
                                                        <div class='thumb-item'><a href='verServico.php'>
                                                            <img src='fzam/img_upload/servicos//$img_principal_servicos_esp' alt='image'>
                                                            <div class='overlay'></div>
                                                        </div>
                                                        <div class='post'>
                                                            <h4 class='title'>$nm_servicos_esp</a></h4>
                                                            <p>$prev</p>
                                                            <a href='verServico.php?id=$id_servicos_esp&tt=$amigavel' class='btn_link_azul'>Conheça esse serviço <i class='fa fa-chevron-right'></i></a>
                                                        </div>
                                                    </div>";
                                            }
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
                            </div>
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