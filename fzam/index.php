<script type="text/javascript">
	location.href="http://baseclientesfzam.sitepessoal.com/biazotto/";
</script>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="pt-br">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
		<link rel="stylesheet" href="assets/css/bootstrap.min.css"> 
		<script src="https://use.fontawesome.com/2aff38ab5e.js"></script>
		<style type="text/css">
			.wrapper {    
				margin-top: 80px;
				margin-bottom: 20px;
			}

			.form-signin {
				max-width: 420px;
				padding: 30px 38px 66px;
				margin: 0 auto;
				background-color: #FFFFFF;
				border-radius: 5px;
				border: 3px dotted rgba(0,0,0,0.1);
			  }

			.form-signin-heading {
			  text-align:center;
			  margin-bottom: 30px;
			}

			.form-control {
			  position: relative;
			  font-size: 16px;
			  height: auto;
			  padding: 10px;
			}

			input[type="text"] {
			  margin-bottom: 0px;
			  border-bottom-left-radius: 0;
			  border-bottom-right-radius: 0;
			}

			input[type="password"] {
			  margin-bottom: 20px;
			  border-top-left-radius: 0;
			  border-top-right-radius: 0;
			}

			.colorgraph {
			  height: 7px;
			  border-top: 0;
			  background: #c4e17f;
			  border-radius: 5px;
			  background-image: -webkit-linear-gradient();
			  background-image: -moz-linear-gradient(left, #000000, #000000 12.5%, #555556 12.5%, #555556 25%, #a3a3a3 25%, #a3a3a3 37.5%, #e9e9e9 37.5%, #e9e9e9 50%, #2DBEBE 50%, #2DBEBE 62.5%, #ffcc85 62.5%, #ffcc85 75%, #ffdeaf 75%, #ffdeaf 87.5%, #fff3e2 87.5%, #fff3e2);
			  background-image: -o-linear-gradient(left, #000000, #000000 12.5%, #555556 12.5%, #555556 25%, #a3a3a3 25%, #a3a3a3 37.5%, #e9e9e9 37.5%, #e9e9e9 50%, #2DBEBE 50%, #2DBEBE 62.5%, #ffcc85 62.5%, #ffcc85 75%, #ffdeaf 75%, #ffdeaf 87.5%, #fff3e2 87.5%, #fff3e2);
			  background-image: linear-gradient(to right, #000000, #000000 12.5%, #555556 12.5%, #555556 25%, #a3a3a3 25%, #a3a3a3 37.5%, #e9e9e9 37.5%, #e9e9e9 50%, #2DBEBE 50%, #2DBEBE 62.5%, #ffcc85 62.5%, #ffcc85 75%, #ffdeaf 75%, #ffdeaf 87.5%, #fff3e2 87.5%, #fff3e2);
			}
		</style>
		
		<title>FZAM | Login</title>
	</head>

	<body bgcolor="#FFFFFF">
		<div class = "container">
			<div class="wrapper">
				<form action="validar.php" method="post" name="Login_Form" class="form-signin">       
					<h3 class="form-signin-heading"><img src="assets/img/logo-criativus-novo.png" width="244" height="62" /></h3>
					<hr><br>
					<input type="text" class="form-control" name="login" placeholder="Digite seu Login" required="" autofocus="" maxlength="15" /><br>
					<input type="password" class="form-control" name="senha" placeholder="Digite sua Senha" required="" maxlength="15"/>     		  
					<button class="btn btn-lg btn-primary btn-block"  name="Submit" value="Login" type="Submit" style="background-color:#2DBEBE;"><i class="fa fa-unlock-alt"></i> Entrar</button>  			
				</form>			
			</div>
		</div>		
	</body>
</html>

	<script type="text/javascript" src="assets/js/jquery-1.10.2.js"></script>
	<script type="text/javascript" src="assets/js/jquery.backstretch.min.js"></script>
    <script>
        $.backstretch("assets/img/login.jpg", {speed: 500});
    </script>