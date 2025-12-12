<!DOCTYPE html>
<!--[if IE 8 ]><html class="ie" xmlns="http://www.w3.org/1999/xhtml" xml:lang="pt-br" lang="pt-br"> <![endif]-->
<!--[if (gte IE 9)|!(IE)]><!-->
<html xmlns="https://www.w3.org/1999/xhtml" xml:lang="pt-br" lang="pt-br"><!--<![endif]-->
<head>
    <!-- Basic Page Needs -->
    <meta charset="utf-8">
    <!--[if IE]><meta http-equiv='X-UA-Compatible' content='IE=edge,chrome=1'><![endif]-->
    <title>Biazotto Solutions - Link WhatsApp Web</title>

    <meta name="author" content="Biazotto Solutions">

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

    <div class="boxed">
        <div class="loader">
            <span class="loader1 block-loader"></span>
            <span class="loader2 block-loader"></span>
            <span class="loader3 block-loader"></span>
        </div>

        <?php
        $pages = "home";
        include("caminho/menu.php");
        include('caminho/functions_main.php');
        ?>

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

            <a class="whatsapp-link" href="https://wa.me/5513974026075" target="_blank">
            <i class="fa fa-whatsapp"></i></a>
            <!-- final Whatsapp flutuante -->
            </section>

        
        <section class="flat-row">
            <div class="flat-choose-us flat-news v1">
                <div class="flat-silder">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-5">
                                <div class="box">
                                    <div class="title-v1">
                                        <h4 class="title">Gerador de Link de WhatsApp Gratuito</h4>
                                        <p>Com o gerador de links, um potencial cliente pode entrar em contato com você ou sua empresa pelo WhatsApp sem precisar ter o contato salvo previamente na agenda do celular. Isso, porque a URL gerada leva a pessoa automaticamente para uma conversa no mensageiro em poucos cliques. </p>
                                    </div>
                                    <div class="form-box">

                                    
                                    <form action="" method="post" id="commentform-footer" class="comment-form" novalidate="">
                                        <fieldset class="style name-container">
                                            <input type="text" id="numero" placeholder="WhatsApp*" class="tb-my-input" name="numero" tabindex="1" value="" size="13" aria-required="true">
                                        </fieldset>
                                        <fieldset class="style name-container">
                                            <input type="text" id="mensagem" placeholder="Mensagem (opcional)" class="tb-my-input" name="mensagem" tabindex="2" value="" size="32" aria-required="true">
                                        </fieldset>
                                        <div class="submit-wrap">
                                            <button class="flat-button button-style" type="button" onclick="gerarLinkWhatsApp()">Gerar Link <i class="fa fa-chevron-right"></i></button>
                                        </div>

                                    </form>



                                    <script>
    function gerarLinkWhatsApp() {
        var numero = document.getElementById('numero').value;

        if (numero === '') {
            var mensagemFeedbackElement = document.getElementById('mensagemFeedback');
            mensagemFeedbackElement.innerText = 'Por favor, digite um número de telefone.';
            return false;
        }

        var link = "https://api.whatsapp.com/send?phone=" + encodeURIComponent(numero);
        var urlElement = document.getElementById('url');
        urlElement.innerHTML = "<a href='" + link + "' target='_blank'>" + link + "</a>";

        var mensagemFeedbackElement = document.getElementById('mensagemFeedback');
        if (link === "https://api.whatsapp.com/send?phone=") {
            mensagemFeedbackElement.innerText = 'Não foi possível gerar o link. Por favor, verifique o número de telefone.';
        } else {
            mensagemFeedbackElement.innerText = 'Link gerado com sucesso!';
        }

        var botaocopiaElement = document.getElementById('botaocopia');
botaocopiaElement.classList.remove('hidden');

        return false;
    }
</script>

                                    </div>
                                </div>
                            </div>

                            <div class="col-md-7">
                                <div class="company-news v1">
                                    <div class="title-section">
                                      <h4 class="title"><p>Crie grátis seu link de WhatsApp em instantes! Compartilhe no canais digitais para iniciar conversas em apenas um clique, sem a necessidade de adicionar nenhum novo contato antecipadamente </p>
</h4>
                                      <h4 class="title"><p id="mensagemFeedback"></p></h4>
                                      <h5> <p style="color: green;" id="url"></p> </h5>
                                        <p id="url"></p>                                      
                                    </div>
<style>
    .hidden {
        display: none;
    }
</style>
<br>                                    
<button id="botaocopia" class="flat-button button-style hidden" type="button" onclick="copiarParaAreaTransferencia()">Copiar Link</button>


    <script>
        function copiarParaAreaTransferencia() {
            var url = document.getElementById('url').textContent;

            var input = document.createElement('textarea');
            input.value = url;

            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            document.body.removeChild(input);

            // Exibe uma mensagem de confirmação
            alert('Link copiado para a área de transferência!');
        }
                                        </script>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    
        <?php 
        include("caminho/rodape.php");
        ?>

        <!-- Javascript -->
        <!-- Javascript -->
        <script type="text/javascript" src="javascript/jquery.min.js"></script>
        <script type="text/javascript" src="javascript/bootstrap.min.js"></script> 
        <script type="text/javascript" src="javascript/jquery.easing.js"></script> 
        <script type="text/javascript" src="javascript/jquery.isotope.min.js"></script>
        <script type="text/javascript" src="javascript/imagesloaded.min.js"></script>    
        <script type="text/javascript" src="javascript/jquery-waypoints.js"></script>   
        <script type="text/javascript" src="javascript/parallax.js"></script>
        <script type="text/javascript" src="javascript/smoothscroll.js"></script>

        <script type="text/javascript" src="javascript/jquery-countTo.js"></script>
        <script type="text/javascript" src="javascript/owl.carousel.js"></script>

        <script type="text/javascript" src="javascript/jquery.easypiechart.min.js"></script>
        <script type="text/javascript" src="javascript/jquery.bxslider.js"></script>

         
        <script type="text/javascript" src="javascript/jquery.cookie.js"></script>   
        <script type="text/javascript" src="javascript/main.js"></script>
        <script type="text/javascript" src="javascript/jquery.tweet.min.js"></script>

        <!-- Revolution Slider -->
        <script type="text/javascript" src="revolution/js/jquery.themepunch.tools.min.js"></script>
        <script type="text/javascript" src="revolution/js/jquery.themepunch.revolution.min.js"></script>
        <script type="text/javascript" src="revolution/js/slider.js"></script>

        <!-- SLIDER REVOLUTION 5.0 EXTENSIONS  (Load Extensions only on Local File Systems !  The following part can be removed on Server for On Demand Loading) -->    
        <script type="text/javascript" src="revolution/js/extensions/revolution.extension.actions.min.js"></script>
        <script type="text/javascript" src="revolution/js/extensions/revolution.extension.carousel.min.js"></script>
        <script type="text/javascript" src="revolution/js/extensions/revolution.extension.kenburn.min.js"></script>
        <script type="text/javascript" src="revolution/js/extensions/revolution.extension.layeranimation.min.js"></script>
        <script type="text/javascript" src="revolution/js/extensions/revolution.extension.migration.min.js"></script>
        <script type="text/javascript" src="revolution/js/extensions/revolution.extension.navigation.min.js"></script>
        <script type="text/javascript" src="revolution/js/extensions/revolution.extension.parallax.min.js"></script>
        <script type="text/javascript" src="revolution/js/extensions/revolution.extension.slideanims.min.js"></script>
        <script type="text/javascript" src="revolution/js/extensions/revolution.extension.video.min.js"></script>
    </div>
</body>
</html>