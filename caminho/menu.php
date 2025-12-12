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


        <div class="header-inner-pages">
            <div class="top">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <ul class="flat-information">
                                <li class="phone">
                                    <a href="https://wa.me/13974026075" target="new" title="Telefones para contato"><i>Telefone:<?php echo $tel1_config_princ ?></i> | Whatsapp:<?php echo $tel2_config_princ ?></a>
                                </li>
                                <li class="email">
                                    <a href="#" title="Email address"><i>Email: <?php echo $email_config_princ ?></i></a>
                                </li>
                            </ul>
                            <div class="style-box text-right">
                                <ul class="flat-socials v1">
                                    <li class="facebook">
                                        <a href="https://www.facebook.com/biazottosolutions/" target="new"><i class="fa fa-facebook-f"></i></a>
                                    </li>
                                    <li class="instagram">
                                        <a href="https://www.instagram.com/biazottosolutions/"><i class="fa fa-instagram"></i></a>
                                    </li>
                                </ul>
                                <div class="question">
                                        <a href="contato.php">
                                            <i class="fa fa-question-circle-o"></i><p class="text">Conheça mais sobre</p>
                                        </a>
                                </div>
                                <div class="box-text text-right">
                                    <a href="saibamais.php"><p>Área do Cliente</p><a>
                                </div>   
                            </div>
                        </div><!-- col-md-12 -->
                    </div><!-- row -->
                </div><!-- container -->
            </div><!-- Top -->    
        </div><!-- header-inner-pages -->

        <!-- Wrap-slide -->
        <div class="wrap-slider">
            <!-- Header -->            
            <header id="header" class="header style-color clearfix">
                <div class="container">
                    <div class="header-wrap clearfix">
                        <div id="logo" class="logo">
                            <a href="index.php" rel="home">
                                <img src="images/logo.png" alt="image">
                            </a>
                        </div><!-- /.logo -->

                        <div class="nav-wrap">
                            <div class="btn-menu">
                                <span></span>
                            </div><!-- //mobile menu button -->

                            <nav id="mainnav" class="mainnav">
                                <ul class="menu"> 
                                    <li <?php if($pages=="home"){echo "class='home'";}?>><a href="index.php">Início</a></li>
                                    <li <?php if($pages=="quemsomos"){echo "class='home'";}?>><a href="quemsomos.php">Quem Somos</a></li>
                                    <li <?php if($pages=="servicos"){echo "class='home'";}?>><a href="#">Serviços</a>
                                        <ul class="submenu">
                                            <li><a href="servico.php?categoria=infra">Infraestrutura em TI</a></li>
                                            <li><a href="servico.php?categoria=redes">Redes e Servidores</a></li>
                                            <li><a href="servico.php?categoria=suporte">Consultoria e Suporte</a></li>
                                            <li><a href="servico.php?categoria=manutencao">Manutencão de Equipamentos</a></li>
                                            <li><a href="servico.php?categoria=seguranca">Seguranca Digital (CFTV)</a></li>
                                            <li><a href="servico.php?categoria=demais">Demais Serviços</a></li>
                                            <li><a href="saibamais.php">Produtos</a></li>
                                        </ul><!-- /.submenu -->
                                    </li>                               
                                    <li <?php if($pages=="projetos"){echo "class='home'";}?>><a href="projetos.php">Projetos</a></li>  
                                    <li <?php if($pages=="saibamais"){echo "class='home'";}?>><a href="saibamais.php">Saiba Mais</a></li>                                              
                                    <li <?php if($pages=="download"){echo "class='home'";}?>><a href="download.php">Ferramentas</a>
                                    <ul class="submenu">
                                            <li><a href="servico.php?categoria=infra">Downloads</a></li>
                                            <li><a href="linkwhatsapp.php">Link para WhatsApp</a></li>
                                            <li><a href="testesuavelocidade.php">Teste sua Velocidade da Internet</a></li>
                                        </ul><!-- /.submenu -->
                                    </li>
                                    <li <?php if($pages=="contato"){echo "class='home'";}?>><a href="contato.php">Contato</a></li>
                                </ul><!-- /.menu -->
                            </nav><!-- /.mainnav -->
                        </div><!-- /.nav-wrap -->
                    </div><!-- /.header-wrap --> 
                </div>
            </header><!-- /.header -->
        </div> <!-- /.wrap-slider -->