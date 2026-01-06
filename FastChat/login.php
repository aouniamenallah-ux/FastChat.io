<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

if (isset($_SESSION['pseudo'])) {
    header('Location: chat.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo']);
    $password = trim($_POST['password']);

    if ($pseudo === '' || $password === '') {
        $error = "Veuillez remplir tous les champs.";
    } else {
        if (file_exists('users.txt')) {
            $lines = file('users.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

            foreach ($lines as $line) {
                list($storedPseudo, $storedHash, $storedAvatar) = explode(':', $line);

                if ($storedPseudo === $pseudo && password_verify($password, $storedHash)) {
                    session_regenerate_id(true);
                    $_SESSION['pseudo'] = $pseudo;
                    $_SESSION['avatar'] = $storedAvatar;
                    header('Location: chat.php');
                    exit;
                }
            }

            $error = "Pseudo ou mot de passe incorrect.";
        } else {
            $error = "Aucun utilisateur enregistré.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion - FastChat</title>
<style>
/* =================== BACKGROUND =================== */
body {
    margin:0;
    padding:0;
    font-family: 'Courier New', monospace;
    color:#00ffff;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    overflow:hidden;
    background:#0b0f1b;
}

canvas#bgCanvas {
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    z-index:-1;
}

/* =================== BOX =================== */
.box {
    background: rgba(0,0,0,0.8);
    padding:40px 30px;
    border-radius:20px;
    width:350px;
    border:2px solid #00ffff;
    box-shadow:0 0 25px #00ffff;
    text-align:center;
}

/* =================== TITRE =================== */
h2 {
    font-size:28px;
    margin-bottom:20px;
    text-shadow:0 0 8px #00ffff;
}

/* =================== FORM INPUT =================== */
input {
    width:100%;
    padding:12px;
    margin:8px 0;
    border-radius:10px;
    border:none;
    outline:none;
    background: rgba(0,255,255,0.05);
    color:#00ffff;
    font-size:16px;
}
button {
    width:100%;
    padding:12px;
    margin-top:12px;
    border:none;
    border-radius:12px;
    background:#00ffff;
    color:#0b1b35;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}
button:hover { background:#00bbbb; }

/* =================== ERREUR =================== */
.error {
    color:#ff8080;
    margin-bottom:10px;
    text-shadow:0 0 5px #ff4040;
}

/* =================== LIENS =================== */
a {
    color:#00ffff;
    font-weight:bold;
    text-decoration:none;
    transition:0.3s;
}
a:hover { color:#00bbbb; text-shadow:0 0 5px #00ffff; }
</style>
</head>
<body>

<canvas id="bgCanvas"></canvas>

<div class="box">
    <h2>Connexion</h2>

    <?php if ($error) echo "<p class='error'>$error</p>"; ?>

    <form method="post" action="login.php">
        <input type="text" name="pseudo" placeholder="Pseudo" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit">Se connecter</button>
    </form>

    <p style="margin-top:15px;">
        <a href="register.php">Créer un compte</a>
    </p>
</div>

<script>
// =================== BACKGROUND MATRIX ===================
const canvas = document.getElementById("bgCanvas");
const ctx = canvas.getContext("2d");

canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

let cols = Math.floor(canvas.width / 20) + 1;
let ypos = Array(cols).fill(0);

function matrix() {
    ctx.fillStyle = "rgba(11,15,27,0.1)";
    ctx.fillRect(0,0,canvas.width,canvas.height);

    ctx.fillStyle = "#00ffff";
    ctx.font = "18px monospace";

    for(let i=0;i<ypos.length;i++){
        let text = String.fromCharCode(33 + Math.random()*94);
        ctx.fillText(text,i*20,ypos[i]);
        ypos[i] = (ypos[i] > canvas.height + Math.random()*10000) ? 0 : ypos[i]+20;
    }
}

setInterval(matrix,50);

window.addEventListener("resize", ()=>{
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    cols = Math.floor(canvas.width / 20) + 1;
    ypos = Array(cols).fill(0);
});
</script>

</body>
</html>
