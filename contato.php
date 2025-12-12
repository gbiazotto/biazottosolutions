<!DOCTYPE html>
<!--[if IE 8 ]><html class="ie" xmlns="http://www.w3.org/1999/xhtml" xml:lang="pt-br" lang="pt-br"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!--><html xmlns="http://www.w3.org/1999/xhtml" xml:lang="pt-br" lang="pt-br"><!--<![endif]-->
<head>
    <!-- Basic Page Needs -->
    <meta charset="utf-8">
    <!--[if IE]><meta http-equiv='X-UA-Compatible' content='IE=edge,chrome=1'><![endif]-->
    <title>Biazotto Solutions - Contato</title>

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

                <section>   
                <!-- Whatsapp flutuante -->
                <style>
                    .whatsapp-link {
                    position: fixed;
                    width: 60px;
                    height: 60px;
                    bottom: 40px;
                    right: 40px;
                    background-color: #25d366;
                    color: #fff;
                    border-radius: 50px;
                    text-align: center;
                    font-size: 30px;
                    box-shadow: 1px 1px 2px #888;
                    z-index:50;
                    }
                    .fa-whatsapp{
                    margin-top: 16px;
                    }
                </style>

            <a class="whatsapp-link" href="https://wa.me/55139974026075" target="_blank">
            <i class="fa fa-whatsapp"></i></a>
            <!-- final Whatsapp flutuante -->
            </section>

        <div class="loader">
            <span class="loader1 block-loader"></span>
            <span class="loader2 block-loader"></span>
            <span class="loader3 block-loader"></span>
        </div>
    
        <div class="boxed">
        <?php
        $pages = "contato";
        include("caminho/menu.php");
        ?>

        <?php
            try{
                include('fzam/conexao.php');
                
                // Sets encoding UTF-8

                // Define and perform the SQL SELECT query
                $sql = "SELECT * FROM tb_config_princ";
                $resultado = $conn->query($sql);

                // Vamos imprimir os nossos resultados
                while($linhas = $resultado->fetch(PDO::FETCH_ASSOC)) 
                { 
                    $id_config_princ = $linhas['id_config_princ'];
                        $end1_config_princ = $linhas['end1_config_princ'];
                        $tel1_config_princ = $linhas['tel1_config_princ'];
                        $tel2_config_princ = $linhas['tel2_config_princ'];
                        $tel3_config_princ = $linhas['tel3_config_princ'];
                        $email_config_princ = $linhas['email_config_princ'];
                        $maps_config_princ = $linhas['maps_config_princ'];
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

            <!-- Page title -->
            <div class="page-title">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12"> 
                            <div class="breadcrumbs">
                                <ul>
                                    <li class="home"><a href="index.php">Home</a></li>
                                    <li><a href="contato.php">Contato</a></li>
                                </ul>                   
                            </div>        
                        </div><!-- /.col-md-12 -->  
                    </div><!-- /.row -->  
                </div><!-- /.container -->                      
            </div><!-- /page-title -->
        
        <section class="flat-row contact-page pad-top-134">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="contact-content">
                            <div class="contact-address">                                
                                <div class="details">
                                    <h5><i class="fa fa-map-marker"></i></h5>
                                    <h5>Nossa Localização</h5>
                                    <p><?php echo $end1_config_princ ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="contact-content">
                            <div class="contact-address">                                
                                <div class="details">
                                     <h5><i class="fa fa-phone"></i></h5>
                                    <h5>Contacte-nos a qualquer momento</h5>
                                    <p>Telefone:<?php echo $tel1_config_princ ?></p>
                                    <p>Whatsapp:<?php echo $tel2_config_princ ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="contact-content">
                            <div class="contact-address">                                
                                <div class="details">
                                    <h5><i class="fa fa-comment"></i></h5>
                                    <h5>Escreva algumas palavras</h5>
                                    <p>Email:<?php echo $email_config_princ ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- /.row -->

                <div class="row">
                    <div class="flat-spacer d74px"></div>
                </div>

                <div id="respond" class="comment-respond contact style2">
                   <div class="title-section style1">
                     <h3 class="title">Deixe um recado</h3>
                    </div>
                    <form id="contactform" class="flat-contact-form style2 bg-dark height-small" method="post" action="./contact/contact-process.php">
                        <div class="field clearfix">      
                            <div class="wrap-type-input">                    
                                <div class="input-wrap name">
                                    <input type="text" value="" tabindex="1" placeholder="Nome" name="name" id="name" required>
                                </div>
                                <div class="input-wrap email">
                                    <input type="email" value="" tabindex="2" placeholder="Email" name="email" id="email" required>
                                </div>
                                <div class="input-wrap last Subject">
                                    <input type="text" value="" placeholder="Assunto" name="subject" id="subject" >
                                </div>  
                            </div>
                            <div class="textarea-wrap">
                                <textarea class="type-input" tabindex="3" placeholder="Mensagem" name="message" id="message-contact" required></textarea>
                            </div>
                        </div>
                        <div class="submit-wrap">
                            <button class="flat-button bg-orange">Enviar</button>
                        </div>
                    </form><!-- /.comment-form -->                     
                </div><!-- /#respond -->
            </div><!-- /.container -->   
        </section>

        <!-- Map -->
        <section class="row-map">
            <div class="container-fluid">
                <div class="row">
                    <div id="flat-map" style="width: 100%; height: 450px; "><?php echo $maps_config_princ ?></div> 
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
        <script type="text/javascript" src="javascript/jquery-waypoints.js"></script>    
        <script type="text/javascript" src="javascript/jquery.cookie.js"></script>    
        <script type="text/javascript" src="javascript/jquery-validate.js"></script>  
        <script type="text/javascript" src="javascript/smoothscroll.js"></script>
        <script type="text/javascript" src="javascript/jquery.bxslider.js"></script> 
        <script type="text/javascript" src="javascript/main.js"></script>
    </div> <!-- /.boxed -->
</body>
</html>