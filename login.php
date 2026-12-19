
<?php
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $category = $_POST["user_category"] ?? "";



    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email";
    }

    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }

    $allowedCategories = ["admin", "staff", "volunteer", "customer"];

    if (!in_array($category, $allowedCategories)) {
        $errors[] = "Please select a valid user category";
    }




}
?>








<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Animal Shelter Management System</title>
    <link rel="stylesheet" href="css/home-login-style.css">
</head>
<body id="top">

    <header class="site-header">
        <h1 id="logo">Animal Shelter Management System</h1>
        <p class="tagline">Saving Animals, Supporting Life</p>
    </header>

    <nav class="navbar">
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="index.html#register">Register</a></li>
            <li><a href="login.html" class="active">Login</a></li>
        </ul>
    </nav>

    <main class="container">
        <div class="form-container">
            <h2>Login to Your Account</h2>

<?php
if (!empty($errors)) {
    foreach ($errors as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
}
?>


<form id="loginForm" action="#" method="post" novalidate>

                 
                <div class="form-group">
                    <label for="userCategory">Select User Category</label>
                    <select id="userCategory" name="user_category">
                        <option value="">-- Select Your Role --</option>
                        <option value="admin">Admin</option>
                        <option value="staff">Staff / Shelter Manager</option>
                        <option value="volunteer">Volunteer / Vet / Rescuer</option>
                        <option value="customer">Donor / Adopter</option>
                    </select>
                    <div class="error" id="err-userCategory"></div>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" placeholder="e.g. abc@gmail.com">
                    <div class="error" id="err-email"></div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                    <div class="error" id="err-password"></div>
                </div>

                <div class="form-group">
                    <label>Security Verification (CAPTCHA)</label>
                    <div class="captcha-box">8 + 4 = ?</div>
                    <input type="text" id="captchaAnswer" name="captcha_answer" placeholder="Enter your answer">
                    <div class="error" id="err-captchaAnswer"></div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn">Login</button>
                </div>

                <div id="formResult" class="result-box"></div>
            </form>

            <p class="small-links">
                New here? <a href="index.html#register">Create an account</a><br>
                <a href="index.html">Back to Home</a>
            </p>
        </div>
    </main>

    <footer class="site-footer">
        <p>Animal Shelter Management System</p>
        <p>Caring for Animals, Building Hope</p>
    </footer>

    <script src="js/login-validation.js"></script>
</body>
</html>
