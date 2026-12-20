<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | TANISHQ</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box}

body{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#2b080d,#641923,#310b11);
}

.login-card{
    width:100%;
    max-width:460px;
    background:#fffaf2;
    padding:45px 40px;
    border-radius:18px;
    box-shadow:0 20px 60px rgba(0,0,0,.3);
    border:1px solid #d6b16d;
}

.logo{
    text-align:center;
    color:#5b1420;
    font-family:'Playfair Display',serif;
    font-size:36px;
    letter-spacing:5px;
    font-weight:700;
}

.line{
    width:65px;
    height:3px;
    background:#c69b4b;
    margin:15px auto 25px;
}

h2{
    text-align:center;
    color:#451019;
    font-family:'Playfair Display',serif;
    font-size:27px;
    margin-bottom:8px;
}

.subtitle{
    text-align:center;
    color:#8b7770;
    font-size:13px;
    margin-bottom:30px;
}

label{
    display:block;
    color:#4b2529;
    font-size:13px;
    margin-bottom:8px;
    font-weight:500;
}

.input-group{margin-bottom:21px}

input{
    width:100%;
    padding:14px;
    border:1px solid #dfd2c0;
    border-radius:7px;
    background:white;
    outline:none;
    font-family:inherit;
    font-size:14px;
}

input:focus{border-color:#a87932}

.password-box{position:relative}

.password-box input{padding-right:65px}

.show-btn{
    position:absolute;
    right:12px;
    top:50%;
    transform:translateY(-50%);
    border:0;
    background:none;
    color:#8a5a25;
    cursor:pointer;
    font-size:12px;
}

button.login-btn{
    width:100%;
    padding:15px;
    background:#5b1420;
    color:white;
    border:none;
    border-radius:7px;
    font-family:inherit;
    font-size:14px;
    letter-spacing:1px;
    cursor:pointer;
    transition:.3s;
}

button.login-btn:hover{
    background:#8a2735;
    transform:translateY(-2px);
}

.back{
    display:block;
    text-align:center;
    margin-top:23px;
    color:#8a5a25;
    text-decoration:none;
    font-size:13px;
}

.back:hover{text-decoration:underline}

.note{
    margin-top:22px;
    padding:12px;
    background:#f4ead9;
    border-radius:7px;
    color:#735b43;
    font-size:11px;
    line-height:1.6;
    text-align:center;
}
</style>
</head>

<body>

<div class="login-card">

    <div class="logo">TANISHQ</div>
    <div class="line"></div>

    <h2>Admin Portal</h2>
    <p class="subtitle">Sign in to manage your jewellery store</p>

    <form id="adminForm">

        <div class="input-group">
            <label>Admin Email / Username</label>
            <input type="text" id="adminEmail"
                   placeholder="Enter admin email or username" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <div class="password-box">
                <input type="password" id="adminPassword"
                       placeholder="Enter your password" required>
                <button type="button" class="show-btn"
                        onclick="togglePassword()">SHOW</button>
            </div>
        </div>

        <button type="submit" class="login-btn">
            ADMIN LOGIN
        </button>

    </form>

    <a href="index.php" class="back">← Back to Website</a>

    <div class="note">
        Demo Admin Login Page. Secure authentication and admin access
        will be connected with the database in the backend stage.
    </div>

</div>

<script>
function togglePassword(){
    const password = document.getElementById("adminPassword");
    const btn = document.querySelector(".show-btn");

    if(password.type === "password"){
        password.type = "text";
        btn.innerText = "HIDE";
    }else{
        password.type = "password";
        btn.innerText = "SHOW";
    }
}

document.getElementById("adminForm").addEventListener("submit",function(e){
    e.preventDefault();
    alert("Admin Login Demo! Backend authentication will be connected later.");
});
</script>

</body>
</html>
