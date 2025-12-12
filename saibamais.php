<!DOCTYPE html>
<!--[if IE 8 ]><html class="ie" xmlns="http://www.w3.org/1999/xhtml" xml:lang="pt-br" lang="pt-br"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html xmlns="http://www.w3.org/1999/xhtml" xml:lang="pt-br" lang="pt-br"><!--<![endif]-->
<head>
    <!-- Basic Page Needs -->
    <meta charset="utf-8">
    <!--[if IE]><meta http-equiv='X-UA-Compatible' content='IE=edge,chrome=1'><![endif]-->
    <title>Biazotto Solutions - Saiba Mais</title>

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
        $pages = "saibamais";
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
                                    <li class="home"><a href="index.php">Iníco</a></li>
                                    <li><a href="dicas.php">Saiba Mais</a></li>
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
                                <h3 class="title">Saiba Mais</h3>
                                <p>Nesta sessão, você encontra artigos, publicações e curiosidades sobre informática, tecnologia e negócios em geral para que possamos esclarecer e detalhar um pouco melhor alguns assuntos para você..</p>
                            </div>
                             <div class="services-post">
                                                    <?php
                                                    try{
                                                        include('fzam/conexao.php');
                                                        
                                                        // Sets encoding UTF-8

                                                        // Define and perform the SQL SELECT query
                                                        $sql = "SELECT * FROM tb_saibamais ORDER BY id_saibamais DESC";
                                                        $resultado = $conn->query($sql);
                                                        $i=1;
                                                        // Vamos imprimir os nossos resultados
                                                        while($linhas = $resultado->fetch(PDO::FETCH_ASSOC)) 
                                                        { 
                                                                $id_saibamais = $linhas['id_saibamais'];
                                                                $tt_saibamais = $linhas['tt_saibamais'];
                                                                $ds_saibamais = $linhas['ds_saibamais'];
                                                                $img_saibamais = $linhas['img_saibamais'];
                                                                $tags_saibamais = $linhas['tags_saibamais'];
                                                                $amigavel = NormalizaURL($tt_saibamais);
                                                                $prev = limita_caracteres("$ds_saibamais",80,false);

                                                                if ($i == 1) {
                                                                    echo "<div class='row'>";
                                                                }

                                                                 if ($i == 4) {
                                                                    echo "</div>";
                                                                }

                                                                $i++;

                                                                
                                                            echo "
                                                                  <div class='item'>
                                                                    <div class='thumb-item'>
                                                                        <img src='fzam/img_upload/saibamais/$img_saibamais' alt='image'>
                                                                        <div class='overlay'></div>
                                                                    </div>
                                                                    <div class='post'>
                                                                        <h4 class='title'>$tt_saibamais</h4>
                                                                        <p>$prev</p>
                                                                        <a href='verSaibamais.php?id=$id_saibamais&tt_saibamais=$amigavel' class='btn_link_azul'>Saiba Mais <i class='fa fa-chevron-right'></i></a>
                                                                    </div>
                                                                  </div>
                                                               
                                                            ";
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