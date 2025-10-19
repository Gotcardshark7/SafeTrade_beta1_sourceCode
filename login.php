<?php
	include 'includes/conf.php';
	include 'includes/function.php';
	include 'includes/phpForm.php';
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title></title>
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/stylesLogin.css">
	<link rel="stylesheet" type="text/css" href="css/styles.css">
</head>
<body class="bodyLogin">
	<nav class="container-fluid navLogin"> 
	<div class="d-flex justify-content-evenly align-items-center">
			<div class="">
				<a class="" href="index.php">
			<svg viewBox="0 0 24 24" height="30px" width="30px" fill="none" xmlns="http://www.w3.org/2000/svg">
				<g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
				<g id="SVGRepo_iconCarrier"> <path d="M22 22L2 22" stroke="#000" stroke-width="1.5" stroke-linecap="round"></path>
				<path d="M2 11L10.1259 4.49931C11.2216 3.62279 12.7784 3.62279 13.8741 4.49931L22 11" stroke="#000" stroke-width="1.5" stroke-linecap="round"></path>
				<path opacity="0.5" d="M15.5 5.5V3.5C15.5 3.22386 15.7239 3 16 3H18.5C18.7761 3 19 3.22386 19 3.5V8.5" stroke="#000" stroke-width="1.5" stroke-linecap="round"></path>
				<path d="M4 22V9.5" stroke="#000" stroke-width="1.5" stroke-linecap="round"></path> <path d="M20 22V9.5" stroke="#000" stroke-width="1.5" stroke-linecap="round"></path>
				<path opacity="0.5" d="M15 22V17C15 15.5858 15 14.8787 14.5607 14.4393C14.1213 14 13.4142 14 12 14C10.5858 14 9.87868 14 9.43934 14.4393C9 14.8787 9 15.5858 9 17V22" stroke="#000" stroke-width="1.5">

				</path> <path opacity="0.5" d="M14 9.5C14 10.6046 13.1046 11.5 12 11.5C10.8954 11.5 10 10.6046 10 9.5C10 8.39543 10.8954 7.5 12 7.5C13.1046 7.5 14 8.39543 14 9.5Z" stroke="#000" stroke-width="1.5"></path> </g></svg>
				</a>
			</div>
		</div>
		<div class="selectLanguajeAndSocial2 d-flex align-items-center">
			<div class="selectLenguange d-flex justify-content-center"><h6 style='color:#000;' id="buttonLenguaje">Select Language</h6></div>
			<div class="continerLenguajeFlex d-flex justify-content-center align-items-center backgroundSelect">
				<div class="lenguaje d-flex justify-content-evenly"> 
					<button class="selectLanguajeBtn2">Spanish</button>
					<button class="selectLanguajeBtn2">English</button>
					<button class="selectLanguajeBtn2">French</button>
					<button class="selectLanguajeBtn2">Chinese</button>
					<button class="selectLanguajeBtn2">German</button>
					<button class="selectLanguajeBtn2">Portuguese</button>
					<button class="selectLanguajeBtn2">Italian</button>
				</div>
			</div>
		</div>
</nav>			    	
	<div class="d-flex justify-content-center">
		<h6 class="text-center mt-5 mb-5" style="border-radius: 15px; font-size: 16px;">Login</h6>
	</div>
	<div class="divLogin container d-flex align-items-center justify-content-center">
		<form id="contactForm" class= "mb-5" method="POST">
			<div class="divInputLoginCss">
				<input class="form-control" id="email" name="email" type="email">
				<label for="email" style='font-size: 10px;'>Email</label>
			</div>	
			<div class="divInputLoginCss">
				<input class="form-control" id="phone" name="password" type="password">
				<label for="phone" style='font-size: 10px;'>Password</label>
			</div>
			<div class="d-flex justify-content-center">
			<a href="index.php?usuario=$_SESSION['user_name'];">
				<button class="loginBtn" name="login">Login</button>
			</a>
			</div>
		</form>
	</div>
<?php
if (isset($mensaje)) {
	echo $mensaje;
}
?>
<footer class="loginFooter mt-5"></footer>
<script src="js/login.js"></script>
</body>
</html>