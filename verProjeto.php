<?php
        if(empty($_GET['id']))
        {

            echo "<script>alert('ERRO AO CONSULTAR');
            location.href='projetos.php';
            </script>";
        }
        $id = $_GET['id'];
        include('fzam/conexao.php');
        
        // Sets encoding UTF-8
        // Define and perform the SQL SELECT query
        $sql = "SELECT * FROM tb_projetos WHERE id_projetos = '$id'";
        $resultado = $conn->query($sql);
        $linha = $resultado->rowCount();
        //echo $linha;
        if($linha==0)
        {
            echo "<script>alert('ERRO AO CONSULTAR');
            location.href='projetos.php';
            </script>";
        }
        else
        {
            
            while($linhas = $resultado->fetch(PDO::FETCH_ASSOC)) 
            { 
                 $id_projetos = $linhas['id_projetos'];
                 $tt_projetos = $linhas['tt_projetos'];
                 $ds_projetos = $linhas['ds_projetos'];
                 $cat_projetos = $linhas['cat_projetos'];
                 $img_principal_projetos = $linhas['img_principal_projetos'];
                 $dt_projetos = (explode("-",$linhas['dt_projetos']));
                 $hr_projetos = $linhas['hr_projetos'];  
                 $img1_projetos = $linhas['img1_projetos'];
                 $img2_projetos = $linhas['img2_projetos'];
                 $img3_projetos = $linhas['img3_projetos'];
                 $img4_projetos = $linhas['img4_projetos'];                                                                                                                   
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
    <title>Biazotto Solutions - <?php echo $tt_projetos ?></title>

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
            <div class="page-title v1">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12"> 
                            <div class="breadcrumbs">
                                <ul>
                                    <li class="home"><a href="index.php">Início</a></li>
                                    <li class="home"><a href="projetos.php">Projeto</a></li>
                                    <li><a href="#"><?php echo $tt_projetos ?></a></li>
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
                        <div class="flat-services-control">
                            <div class="col-md-3">
                                <div class="sidebar-services">
                                    <div class="list-services">
                                        <ul class="services">
                                             <?php
                                                try{
                                                    include('fzam/conexao.php');
                                                    
                                                    // Sets encoding UTF-8

                                                    // Define and perform the SQL SELECT query
                                                    $sql = "SELECT * FROM tb_projetos WHERE id_projetos <> '$id' ORDER BY id_projetos ASC LIMIT 8";
                                                    $resultado = $conn->query($sql);
                                                    $linha = $resultado->rowCount();

                                                    if($linha==0)
                                                    {
                                                        echo "
                                                        <a href='projetos.php' class='btn_link_azul'>Voltar para projetos <i class='fa fa-chevron-right'></i></a>
                                                        ";
                                                    }
                                                    else
                                                    {
                                                        // Vamos imprimir os nossos resultados
                                                        while($linhas = $resultado->fetch(PDO::FETCH_ASSOC)) 
                                                        { 
                                                                $id_projetos_2 = $linhas['id_projetos'];
                                                                $tt_projetos_2 = $linhas['tt_projetos'];
                                                                $ds_projetos_2 = $linhas['ds_projetos'];
                                                                $cat_projetos_2 = $linhas['cat_projetos'];
                                                                $img_principal_projetos_2 = $linhas['img_principal_projetos'];
                                                                $dt_projetos_2 = (explode("-",$linhas['dt_projetos']));
                                                                $hr_projetos_2 = $linhas['hr_projetos'];
                                                                $amigavel_2 = NormalizaURL($tt_projetos_2);
                                                                $prev_2 = limita_caracteres("$ds_projetos",80,false);

                                                                echo "<li>
                                                                        <a href='verProjeto.php?id=$id_projetos_2&tt_projetos=$amigavel_2'>$tt_projetos_2</a>
                                                                      </li>";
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
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-9">
                                <div class="content-services">
                                    <div class="thumb">
                                        <img src="fzam/img_upload/projetos/<?php echo $img_principal_projetos ?>" alt="image">
                                    </div>
                                    <div class="post v1">
                                        <h4 class="title"><?php echo $tt_projetos ?></h4>
                                        <p><?php echo nl2br($ds_projetos) ?></p>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6"><img src="fzam/img_upload/projetos/<?php echo $img1_projetos ?>" alt="image"></div>
                                        <div class="col-md-6"><img src="fzam/img_upload/projetos/<?php echo $img2_projetos ?>" alt="image"></div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-md-6"><img src="fzam/img_upload/projetos/<?php echo $img3_projetos ?>" alt="image"></div>
                                        <div class="col-md-6"><img src="fzam/img_upload/projetos/<?php echo $img4_projetos ?>" alt="image"></div>
                                    </div>
                                    <br>
                                    <div class="post v1">
                                        <b>Compartilhe:</b>
                                        <p>FACEBOOK</p>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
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
        <script type="text/javascript" src="javascript/smoothscroll.js"></script>
        <script type="text/javascript" src="javascript/jquery.fancybox.js"></script>

        <script type="text/javascript" src="javascript/jquery.tweet.min.js"></script>   
        <script type="text/javascript" src="javascript/jquery.cookie.js"></script>    
        <script type="text/javascript" src="javascript/jquery.fitvids.js"></script>    
        <script type="text/javascript" src="javascript/parallax.js"></script>   
        <script type="text/javascript" src="javascript/owl.carousel.js"></script>
        
        <script type="text/javascript" src="javascript/jquery.cookie.js"></script> 
        <script type="text/javascript" src="javascript/main.js"></script>
        
    </div><!-- /.boxed -->
</body>
</html>