<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Habit Tracker - Login / Register</title>
<link rel="stylesheet" href="css/index.css">
</head>
<body>

<div class="container">

    <!-- LOGIN SECTION -->
    <h2>LOGIN</h2>
	<form class="form-section" id="loginForm" action="action_login.php" method="POST">
    	<input type="text" name="login_username" placeholder="Username" required>
    	<input type="password" name="login_password" placeholder="Password" required>
    	<button type="submit" class="btn login-btn">Login</button>
	</form>
	<script>
		document.getElementById("loginForm").addEventListener("submit", function(event){
    	const username = document.querySelector("input[name='login_username']").value.trim();
    	const password = document.querySelector("input[name='login_password']").value;

    	if(username === ""){
        	alert("Username cannot be empty");
        	event.preventDefault();
        	return;
    	}

    	if(password.length < 8 || password.length > 16){
        	alert("Password must be 8–16 characters long");
        	event.preventDefault();
        	return;
    	}
	});
	</script>



    <div class="divider">
        <span>OR</span>
    </div>

    <!-- REGISTER SECTION -->
	<h2>REGISTER</h2>

	<form class="form-section" id="registerForm" action="action_register.php" method="POST">
    	<input type="text" name="reg_name" placeholder="Full Name" required>

    	<input type="email" name="reg_email" placeholder="Email Address" required>

    	<input type="text" name="reg_username" placeholder="Username" required>

    	<input type="password" name="reg_password" placeholder="Password (8-16 characters)" required>

    	<button type="submit" class="btn register-btn">Register</button>
	</form>

	<script>
		document.getElementById("registerForm").addEventListener("submit", function(event){
    	const email = document.querySelector("input[name='reg_email']").value;
    	const password = document.querySelector("input[name='reg_password']").value;

    	// Email validation pattern
    	const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    	if(!emailPattern.test(email)){
        	alert("Please enter a valid email address");
        	event.preventDefault();
        	return;
    	}

    	// Password must be 8-16 characters
    	if(password.length < 8 || password.length > 16){
        	alert("Password must be 8 to 16 characters long");
        	event.preventDefault();
        	return;
    	}
	});
	</script>


</div>

</body>
</html>
