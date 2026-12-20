
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password | TANISHQ</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:#faf6ef;color:#34251e;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:25px}
.container{max-width:950px;width:100%;display:grid;grid-template-columns:1fr 1fr;background:white;box-shadow:0 15px 55px #34251e15}
.visual{min-height:570px;background:linear-gradient(#24170a20,#24170a70),url('https://images.unsplash.com/photo-1721103418236-3e314539f849?auto=format&fit=crop&w=1200&q=85') center/cover;display:flex;align-items:flex-end;padding:40px;color:white}
.visual h1{font:42px 'Playfair Display',serif;line-height:1.2}
.visual p{font-size:13px;line-height:1.8;margin-top:15px}
.form-area{padding:50px;display:flex;flex-direction:column;justify-content:center}
.logo{text-align:center;font:29px 'Playfair Display',serif;letter-spacing:4px;margin-bottom:40px}
.logo span{color:#b58a50}
.icon{width:65px;height:65px;border:1px solid #dfc69c;color:#a77b43;border-radius:50%;display:grid;place-items:center;font-size:28px;margin:0 auto 20px}
h2{text-align:center;font:32px 'Playfair Display',serif}
.sub{text-align:center;color:#8b8075;font-size:12px;line-height:1.8;margin:13px 0 25px}
label{display:block;font-size:11px;margin-bottom:8px}
input{width:100%;padding:14px;border:1px solid #e5dbcf;outline:none;font-family:inherit}
input:focus{border-color:#b58a50}
button{width:100%;padding:15px;background:#a77b43;color:white;border:0;margin-top:22px;letter-spacing:2px;cursor:pointer}
button:hover{background:#78532d}
.links{text-align:center;font-size:12px;margin-top:25px;line-height:2.5}
a{color:#a77b43;text-decoration:none}
@media(max-width:700px){.container{grid-template-columns:1fr}.visual{min-height:230px}.form-area{padding:35px 25px}}
</style>
</head>
<body>

<div class="container">
    <div class="visual">
        <div>
            <h1>Every Moment Deserves To Shine.</h1>
            <p>Return to your account and discover beautiful jewellery collections.</p>
        </div>
    </div>

    <div class="form-area">
        <div class="logo">TANISHQ<span>.</span></div>

        <div class="icon">✉</div>
        <h2>Forgot Password?</h2>
        <p class="sub">
            Enter your registered email address.
            Password reset assistance will be available once email service is connected.
        </p>

        <form onsubmit="event.preventDefault();alert('Demo only: Email reset service is not connected yet.');">
            <label>REGISTERED EMAIL ADDRESS</label>
            <input type="email" placeholder="Enter your email address" required>
            <button type="submit">CONTINUE</button>
        </form>

        <div class="links">
            <a href="login.php">← Back to Login</a><br>
            <a href="index.php">Back to Homepage</a>
        </div>
    </div>
</div>

</body>
</html>
