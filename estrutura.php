<!DOCTYPE html>
<!--[if IE 8 ]><html class="ie" xmlns="http://www.w3.org/1999/xhtml" xml:lang="pt-br" lang="pt-br"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html xmlns="http://www.w3.org/1999/xhtml" xml:lang="pt-br" lang="pt-br"><!--<![endif]-->
<head>
    <!-- Basic Page Needs -->
    <meta charset="utf-8">
    <!--[if IE]><meta http-equiv='X-UA-Compatible' content='IE=edge,chrome=1'><![endif]-->
    <title>Biazotto Solutions - Estrutura</title>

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
            $pages = "estrutura";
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
                                    <li><a href="estrutura.php">Nossa Estrutura</a></li>
                                </ul>                   
                            </div>         
                        </div><!-- /.col-md-12 -->  
                    </div><!-- /.row -->  
                </div><!-- /.container -->                      
            </div><!-- /page-title -->
        
        <!-- Blog posts -->
        <section class="main-content bg-sidebar sidebar-left">
            <div class="container">
                <div class="case-single v1">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="title-section style1">
                                <h3 class="title">Nossa Estrutura</h3>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="thumb-left">
                                <div class="img-style1">
                                    <img src="images/images/08.jpg" alt="image">
                                </div>
                                <div class="img-style2">
                                    <img src="images/images/01.jpg" alt="image">
                                    <img src="images/images/01.jpg" alt="image">
                                </div>
                            </div>
                        </div><!-- /.col-md-6 -->

                        <div class="col-md-6">
                            <div class="post-case-single v1">
                                <div class="content-post v1">
                                    <div class="title-post">
                                        <h4 class="title">Biazzoto</h4>
                                        <p>Lorem Ipsum é simplesmente uma simulação de texto da indústria tipográfica e de impressos, e vem sendo utilizado desde o século XVI, quando um impressor desconhecido pegou uma bandeja de tipos e os embaralhou para fazer um livro de modelos de tipos.</p>
                                    </div>
                                    <div class="list-post">
                                    <p>Lorem Ipsum é simplesmente uma simulação de texto da indústria tipográfica e de impressos, e vem sendo utilizado desde o século XVI, quando um impressor desconhecido pegou uma bandeja de tipos e os embaralhou para fazer um livro de modelos de tipos.</p></h4>
                                    </div>
                                    <div class="list-post v1">
                                        <p>Lorem Ipsum é simplesmente uma simulação de texto da indústria tipográfica e de impressos, e vem sendo utilizado desde o século XVI, quando um impressor desconhecido pegou uma bandeja de tipos e os embaralhou para fazer um livro de modelos de tipos.</p></h4>
                                    </div>
                                </div>

                                <div class="content-post v2">
                                    <div class="title-post">
                                        <h4 class="title">Por que a Biazzoto?</h4>
                                        <p>Lorem Ipsum é simplesmente uma simulação de texto da indústria tipográfica e de impressos, e vem sendo utilizado desde o século XVI, quando um impressor desconhecido pegou uma bandeja de tipos e os embaralhou para fazer um livro de modelos de tipos.</p>
                                    </div>
                                </div>

                                <div class="content-post v3">
                                    <div class="title-post">
                                        <h4 class="title">A Biazotto para sua casa</h4>
                                        <p>Lorem Ipsum é simplesmente uma simulação de texto da indústria tipográfica e de impressos, e vem sendo utilizado desde o século XVI, quando um impressor desconhecido pegou uma bandeja de tipos e os embaralhou para fazer um livro de modelos de tipos.</p>
                                    </div>
                                    <div class="list-post">
                                        <h4 class="title">Tempo de entrega reduzido em 43%</h4>
                                    </div>
                                    <div class="list-post">
                                        <h4 class="title">Diminuição da variabilidade em 50%</h4>
                                    </div>
                                    <div class="list-post">
                                        <h4 class="title">Reduziu o risco de atraso em 95%</h4>
                                    </div>
                                    <div class="img-table">
                                        <img src="images/images/08.jpg" alt="image">
                                    </div>
                                </div>
                            </div>
                        </div>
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