<?php
	include 'includes/conf.php';
	include 'includes/function.php';

	if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['signUp'])) {
		$name = $conn->real_escape_string($_POST['name']);
		$lastName = $conn->real_escape_string($_POST['lastName']);
		$userName = $conn->real_escape_string($_POST['userName']);
		$email = $conn->real_escape_string($_POST['email']);
		$password = $conn->real_escape_string($_POST['password']);
		$confirmPassword = $conn->real_escape_string($_POST['confirmPassword']);
		// $rol = $conn->real_escape_string($_POST['userRol']);
		$mensaje = "";

		$sqlCheck = "SELECT * FROM user WHERE (email = '$email' AND user_name = '$userName')";
		$resultCheck = $conn->query($sqlCheck);

		if ($resultCheck->num_rows == 1) {
			$mensaje = "<h4 class='text-center mt-5'>You have an account</h4>";
		} else {

			if (empty($name) or empty($email) or empty($password) or !$password == $confirmPassword) {
				$mensaje = "<h4 class='text-center mt-5'>Check if all fields are correct</h4>";
			}	else {
				$sql = "INSERT INTO user (name, last_name, user_name, email, password) VALUES ('$name', '$lastName', '$userName', '$email', '$password')";
					if ($conn->query($sql) === TRUE) {
						$mensaje = "<h4 class='text-center mt-5'>Successful registration<a href='login.php'> Login</a>.</h4>";
					} else {
						$mensaje = "<h4 class='text-center mt-5'>Error AEP: " . $conn->error . "</h4>";
					}
			}
		}
	}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="css/styles.css">
	<link rel="stylesheet" type="text/css" href="css/stylesSignup.css">

	<title></title>
</head>
<body class="bodyRegister">
	<nav class="container-fluid navSignUp"> 
	  <div class="d-flex justify-content-evenly align-items-center formHeader">
	<div class="d-flex justify-content-evenly align-items-center">
			<div class="">
				<a href="index.php">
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
	</div>
	<div class="selectLanguajeAndSocial2 d-flex align-items-center">
			<div class="selectLenguange d-flex justify-content-center"><h6 class="letterColor" id="buttonLenguaje">Select Language</h6></div>
			<div class="continerLenguajeFlex d-flex justify-content-center align-items-center">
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
	<div class="d-flex justify-content-center"></div>
	<div class="d-flex justify-content-center">
		<div class="backgroundTitle d-flex align-items-center justify-content-center">
			<h6 class="text-center registrationTitle">User registration</h6>
		</div>
	</div>
<div class="container divFormCss d-flex justify-content-center align-items-center mb-5">
	<form id="contactForm" method="POST">
	<div class="d-flex flex-column justify-content-evenly">
		<div class="form-floating divInputcss mt-2">
			<input class="form-control" type="text" name="name" id="name"   placeholder="Enter you " required>
			<label for="name" class="label">Name</label>
		</div>
		<div class="form-floating divInputcss mt-2">
			<input class="form-control" type="text" name="lastName"   id="lastName" placeholder="Enter you " required>
			<label for="lastName" class="label">Last name</label>
		</div>
		<div class="form-floating divInputcss mt-2">
			<input class="form-control" type="text" name="userName"   id="userName" placeholder="Enter you " required>
			<label for="userName" class="label">userName</label>
		</div>	
	</div>
	<div class="d-flex flex-column justify-content-evenly">
		<div class="form-floating divInputcss mt-2">
			<input class="form-control" type="email" name="email" id="email"   placeholder="Enter you " required>
			<label for="email" class="label">email</label>
		</div>	
		<div class="form-floating divInputcss mt-2">
			<input class="form-control" type="password" name="password"  id="password" placeholder="Confirm password" required>
			<label for="password" class="label">password</label>
		</div>
		<div class="form-floating divInputcss mt-2">
			<input class="form-control" type="password" name="confirmPassword" id="confirmPassword" placeholder="Enter you " required>
			<label for="confirmPassword" class="label">confirm password</label>
		</div>
	</div>
		<div class="d-flex justify-content-center mt-4 mb-4">
			<button class="signUpbtn" type="submit" name="signUp">Submit</button>
		</div>
	</form>
</div>
<?php
if (isset($mensaje)) {
	echo $mensaje;
}
?>
<footer class="footerSign"></footer>
<script src="js/signUp.js"></script>
</body>
</html>