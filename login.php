<?php
session_start();
include 'config.php';

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = md5($_POST['password']);
    $role = $_POST['role'];

    $cek = mysqli_query($conn,"
    SELECT * FROM users
    WHERE email='$email'
    AND password='$password'
    AND role='$role'
    ");

    if(mysqli_num_rows($cek)>0){

        $user = mysqli_fetch_assoc($cek);

        $_SESSION['id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];

        header("Location: dashboard.php");
        exit;

    }else{
        $error = "Email, Password atau Role salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login ClassTrack</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:linear-gradient(135deg,#2563eb,#4f46e5);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.card{
width:420px;
background:white;
padding:35px;
border-radius:25px;
box-shadow:0 15px 40px rgba(0,0,0,.15);
}

.logo{
text-align:center;
margin-bottom:25px;
}

.logo h1{
color:#2563eb;
font-size:30px;
}

.logo p{
color:#64748b;
font-size:14px;
}

input,
select{
width:100%;
padding:14px;
border:1px solid #d1d5db;
border-radius:12px;
margin-bottom:15px;
outline:none;
}

button{
width:100%;
padding:14px;
border:none;
border-radius:12px;
background:#2563eb;
color:white;
font-size:16px;
font-weight:600;
cursor:pointer;
}

button:hover{
background:#1d4ed8;
}

.error{
background:#fee2e2;
color:#dc2626;
padding:12px;
border-radius:10px;
margin-bottom:15px;
text-align:center;
}

.role-box{
display:flex;
gap:10px;
margin-bottom:15px;
}

.role-box div{
flex:1;
background:#f8fafc;
padding:10px;
border-radius:12px;
text-align:center;
font-size:13px;
}

</style>

</head>
<body>

<div class="card">

<div class="logo">
<h1>📚 ClassTrack</h1>
<p>Sistem Pembelajaran Digital</p>
</div>

<?php if(isset($error)){ ?>
<div class="error">
<?= $error ?>
</div>
<?php } ?>

<form method="POST">

<div class="role-box">
<div>👑 Admin</div>
<div>👨‍🏫 Guru</div>
<div>👨‍🎓 Siswa</div>
</div>

<select name="role" required>
<option value="">Pilih Role</option>
<option value="admin">👑 Admin</option>
<option value="guru">👨‍🏫 Guru</option>
<option value="siswa">👨‍🎓 Siswa</option>
</select>

<input
type="email"
name="email"
placeholder="Email"
required
>

<input
type="password"
name="password"
placeholder="Password"
required
>

<button name="login">
Masuk ke ClassTrack
</button>

</form>

</div>

</body>
</html>