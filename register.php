<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $password2 = trim($_POST['password2'] ?? '');

    if ($pseudo === '' || $password === '' || $password2 === '') {
        $error = "Veuillez remplir tous les champs.";
    } elseif ($password !== $password2) {
        $error = "Les mots de passe ne correspondent pas.";
    } else {
        if (!file_exists('users.txt')) touch('users.txt');

        $lines = file('users.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $exists = false;
        foreach ($lines as $line) {
            $parts = explode(':', $line, 5);
            if ($parts[0] === $pseudo) { $exists = true; break; }
        }

        if ($exists) {
            $error = "Ce pseudo est déjà utilisé.";
        } else {
            $avatarName = "default.png"; 
            if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === 0) {
                $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                    $avatarName = $pseudo . "." . $ext;
                    $uploadPath = "avatars/" . $avatarName;
                    if (!is_dir("avatars")) mkdir("avatars");
                    move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadPath);
                }
            }
            $creationDate = date("Y-m-d");
            $messageCount = 0;
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $line = "$pseudo:$hash:$avatarName:$creationDate:$messageCount\n";
            file_put_contents('users.txt', $line, FILE_APPEND | LOCK_EX);

            $success = "Compte créé avec succès ! Vous pouvez maintenant vous connecter.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Créer un compte - FastChat</title>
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
    width:360px;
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
input[type="text"], input[type="password"], input[type="file"] {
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

/* =================== ERREUR/SUCCESS =================== */
.error { color:#ff8080; margin-bottom:10px; text-shadow:0 0 5px #ff4040; }
.success { color:#80ff80; margin-bottom:10px; text-shadow:0 0 5px #00ff80; }

/* =================== LIENS =================== */
a { color:#00ffff; font-weight:bold; text-decoration:none; transition:0.3s; }
a:hover { color:#00bbbb; text-shadow:0 0 5px #00ffff; }
</style>
</head>
<body>

<canvas id="bgCanvas"></canvas>

<div class="box">
    <h2>Créer un compte</h2>

    <?php if ($error) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>
    <?php if ($success) echo '<p class="success">'.htmlspecialchars($success).'</p>'; ?>

    <form method="post" action="register.php" enctype="multipart/form-data">
        <input type="text" name="pseudo" placeholder="Pseudo" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <input type="password" name="password2" placeholder="Confirmer le mot de passe" required>
        <input type="file" name="avatar" accept="image/*"><br>
        <button type="submit">Créer le compte</button>
    </form>

    <p style="margin-top:15px;">
        <a href="login.php">Retour à la connexion</a>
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
