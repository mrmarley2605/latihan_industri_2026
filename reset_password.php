<?php
session_start();
include "config/database.php";

$error = "";

/* ================= AMBIL EMAIL DARI LINK ================= */
if(isset($_GET['email']) && !empty($_GET['email'])){
    $email = mysqli_real_escape_string($conn, $_GET['email']);

    // Check email wujud
    $check = mysqli_query($conn, "SELECT * FROM customer WHERE email='$email'");
    if(mysqli_num_rows($check) == 0){
        echo "<script>alert('Email tidak sah!'); window.location='login.php';</script>";
        exit();
    }

} else {
    echo "<script>alert('Akses tidak sah!'); window.location='login.php';</script>";
    exit();
}


/* ================= UPDATE PASSWORD ================= */
if(isset($_POST['update'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // CHECK PASSWORD MATCH
    if($pass !== $confirm){
        $error = "Password tidak sama!";
    }

    // MINIMUM SECURITY
    else if(strlen($pass) < 6){
        $error = "Password mesti sekurang-kurangnya 6 aksara!";
    }

    else{

        // HASH PASSWORD
        $password = password_hash($pass, PASSWORD_DEFAULT);

        $sql = "UPDATE customer SET password='$password' WHERE email='$email'";
        $result = mysqli_query($conn,$sql);

        if(mysqli_affected_rows($conn) > 0){
            echo "<script>
                alert('Password berjaya ditukar!');
                window.location='login.php';
            </script>";
            exit();
        } else {
            $error = "Gagal update password!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body class="reset-page">

<div class="form-container">

<h2>Reset Password</h2>

<p style="text-align:center; font-size:13px; color:#94a3b8;">
Sila masukkan password baru anda
</p>

<?php if($error != ""){ ?>
<p style="color:red; text-align:center;"><?= $error; ?></p>
<?php } ?>

<form method="POST" onsubmit="return checkPassword()">

<input type="hidden" name="email" value="<?php echo $email; ?>">

<!-- PASSWORD -->
<label>Password Baru</label>
<div style="position:relative;">
    <input type="password" name="password" id="password" required>
    <span onclick="togglePassword('password')" 
    style="position:absolute; right:10px; top:10px; cursor:pointer;">👁</span>
</div>

<!-- CONFIRM PASSWORD -->
<label>Confirm Password</label>
<div style="position:relative;">
    <input type="password" name="confirm_password" id="confirm_password" required>
    <span onclick="togglePassword('confirm_password')" 
    style="position:absolute; right:10px; top:10px; cursor:pointer;">👁</span>
</div>

<br>

<button type="submit" name="update">Update Password</button>

</form>

<div style="margin-top:15px; text-align:center;">
    <a href="login.php">← Kembali ke Login</a>
</div>

</div>

<!-- SCRIPT -->
<script>
function togglePassword(id){
    var pass = document.getElementById(id);

    if(pass.type === "password"){
        pass.type = "text";
    } else {
        pass.type = "password";
    }
}

function checkPassword(){
    var pass = document.getElementById("password").value;
    var confirm = document.getElementById("confirm_password").value;

    if(pass !== confirm){
        alert("Password tidak sama!");
        return false;
    }
    return true;
}
</script>

</body>
</html>