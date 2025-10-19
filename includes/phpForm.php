<?php
	if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
		$email = $conn->real_escape_string($_POST['email']);
		$password = $conn->real_escape_string($_POST['password']);
		$mensaje = '';

		$sql = "SELECT id, name, password FROM user WHERE email = '$email'";
			$result = $conn->query($sql);

			if (empty($email) or empty($password)) {
			 	$mensaje = "<h4 class='text-center mt-5'>Error, algunos campos estan vacios </h4>";
			 } else {
			 	if ($result->num_rows == 1) {
			 		$user = $result->fetch_assoc();
			 			if ($password == $user['password']) {
			 				$_SESSION['user_id'] = $user['id'];
			 				$_SESSION['user_name'] = $user['name'];
			 				redirect('index.php');
			 			} else {
			 				$mensaje ='<h4 class="text-center mt-5">Password Error</h4>';
			 			}

			 	} else {
			 		$mensaje='<h4 class="text-center mt-5">user Error</h4>';
			 	}

			 }
	}
?>