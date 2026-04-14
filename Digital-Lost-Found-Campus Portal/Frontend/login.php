<?php
session_start();
include "database/db.php";

if(isset($_POST['login']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $row = mysqli_fetch_assoc($q);

    if($row && password_verify($password, $row['password'])){

        // ✅ Store full user data (IMPORTANT)
        $_SESSION['user'] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'email' => $row['email']
        ];

        // ✅ Redirect to homepage
        header("Location: index.php");
        exit();

    } else {
        echo "<script>alert('Invalid Login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;600&display=swap" rel="stylesheet">

<style>

body{
margin:0;
font-family:Poppins;
background:#050816;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
color:white;
overflow:hidden;
}

/* PARTICLE CANVAS */
canvas{
position:fixed;
top:0;
left:0;
z-index:-1;
}

/* CARD */
.card{
width:350px;
padding:40px;
border-radius:20px;
background:rgba(255,255,255,0.05);
backdrop-filter:blur(20px);
box-shadow:0 0 50px rgba(122,0,255,0.4);
text-align:center;
animation:fadeUp 1s ease;
}

/* INPUT */
.input-box{
position:relative;
margin:20px 0;
}

.input-box input{
width:100%;
padding:12px;
border:none;
border-radius:10px;
background:#11142a;
color:white;
outline:none;
}

.input-box label{
position:absolute;
top:12px;
left:12px;
color:#aaa;
transition:0.3s;
}

.input-box input:focus + label,
.input-box input:valid + label{
top:-10px;
font-size:12px;
color:#7a00ff;
}

/* BUTTON */
button{
width:100%;
padding:12px;
border:none;
border-radius:10px;
background:linear-gradient(45deg,#00e5ff,#7a00ff);
color:white;
cursor:pointer;
transition:0.3s;
}

button:hover{
transform:scale(1.05);
box-shadow:0 0 20px #7a00ff;
}

a{
color:#00e5ff;
display:block;
margin-top:15px;
text-decoration:none;
}

/* ANIMATION */
@keyframes fadeUp{
from{opacity:0; transform:translateY(40px);}
to{opacity:1; transform:translateY(0);}
}

</style>
</head>

<body>

<canvas id="bg"></canvas>

<form method="POST" class="card">

<h2>Login</h2>

<div class="input-box">
<input type="email" name="email" required>
<label>Email</label>
</div>

<div class="input-box">
<input type="password" name="password" required>
<label>Password</label>
</div>

<button name="login">Login</button>

<a href="register.php">Create Account</a>

</form>

<script>
// PARTICLE BACKGROUND
const canvas=document.getElementById("bg");
const ctx=canvas.getContext("2d");

canvas.width=window.innerWidth;
canvas.height=window.innerHeight;

let particles=[];

for(let i=0;i<100;i++){
particles.push({
x:Math.random()*canvas.width,
y:Math.random()*canvas.height,
r:Math.random()*2
});
}

function draw(){
ctx.clearRect(0,0,canvas.width,canvas.height);

particles.forEach(p=>{
ctx.beginPath();
ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
ctx.fillStyle="#7a00ff";
ctx.fill();
});

requestAnimationFrame(draw);
}

draw();
</script>

</body>
</html>