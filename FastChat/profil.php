<?php
session_start();

if (!isset($_GET['user'])) {
    die("Utilisateur non spécifié.");
}

$requestedUser = $_GET['user'];

// Charger users.txt
$users = [];
if (file_exists("users.txt")) {
    $lines = file("users.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        list($pseudo, $hash, $avatar, $date, $count) = explode(":", $line, 5);
        $users[$pseudo] = [
            "avatar" => $avatar,
            "date" => $date,
            "count" => $count
        ];
    }
}

if (!isset($users[$requestedUser])) {
    die("Utilisateur introuvable.");
}

$avatar = "avatars/" . $users[$requestedUser]["avatar"];
$date = $users[$requestedUser]["date"];
$count = $users[$requestedUser]["count"];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Profil de <?= htmlspecialchars($requestedUser) ?> - FastChat</title>
<style>
/* =================== ANIMATED CYBER BACKGROUND =================== */
body {
    margin:0;
    padding:0;
    font-family: 'Courier New', monospace;
    color: #00ffff;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
    overflow:hidden;
    background: #0b0f1b;
}

canvas#bgCanvas {
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    z-index:-1;
}

/* =================== CONTAINER =================== */
.container {
    background: rgba(0,0,0,0.8);
    padding:40px 30px;
    border-radius:20px;
    text-align:center;
    width:400px;
    border:2px solid #00ffff;
    box-shadow: 0 0 25px #00ffff;
}

/* =================== AVATAR =================== */
.avatar {
    width:150px;
    height:150px;
    border-radius:50%;
    border:3px solid #00ffff;
    object-fit:cover;
    margin-bottom:20px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.avatar:hover {
    transform: scale(1.1);
    box-shadow: 0 0 30px #00ffff;
}

/* =================== USER INFO =================== */
h2 {
    font-size:28px;
    margin-bottom:15px;
    text-shadow: 0 0 8px #00ffff;
}
p {
    font-size:16px;
    margin:5px 0;
}

/* =================== BUTTONS =================== */
a.button {
    display:inline-block;
    margin:10px 5px;
    padding:10px 20px;
    border-radius:12px;
    border:2px solid #00ffff;
    text-decoration:none;
    color:#00ffff;
    font-weight:bold;
    transition:0.3s;
    text-shadow: 0 0 3px #00ffff;
}
a.button:hover {
    background:#00ffff;
    color:#0b1b35;
    box-shadow: 0 0 20px #00ffff, 0 0 40px #00ffff inset;
}

/* =================== CHANGE AVATAR =================== */
a.change-btn {
    display:block;
    margin:20px auto 0;
    padding:12px 25px;
    border-radius:15px;
    background: linear-gradient(90deg,#0ff,#00f);
    border:none;
    color:white;
    font-weight:bold;
    text-decoration:none;
    transition:0.3s;
    box-shadow: 0 0 15px #00ffff;
}
a.change-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 0 30px #00ffff, 0 0 40px #00ffff inset;
}
</style>
</head>
<body>

<!-- Canvas pour le fond animé -->
<canvas id="bgCanvas"></canvas>

<div class="container">
    <!-- AVATAR -->
    <img src="<?= $avatar ?>" alt="Avatar" class="avatar">

    <!-- NOM UTILISATEUR -->
    <h2><?= htmlspecialchars($requestedUser) ?></h2>

    <!-- INFOS -->
    <p>📅 Membre depuis : <?= htmlspecialchars($date) ?></p>
    <p>💬 Messages envoyés : <?= htmlspecialchars($count) ?></p>

    <!-- BOUTONS -->
    <div>
        <a href="chat.php" class="button">⟵ Retour au chat</a>
        <a href="logout.php" class="button">Se déconnecter</a>
    </div>

    <!-- BOUTON CHANGER AVATAR SI PROPRE PROFIL -->
    <?php if (isset($_SESSION['pseudo']) && $_SESSION['pseudo'] == $requestedUser): ?>
        <a href="change_avatar.php" class="change-btn">Changer ma photo de profil</a>
    <?php endif; ?>
</div>

<script>
// =================== CYBER BACKGROUND ===================
const canvas = document.getElementById("bgCanvas");
const ctx = canvas.getContext("2d");

canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

let cols = Math.floor(canvas.width / 20) + 1;
let ypos = Array(cols).fill(0);

function matrix() {
    ctx.fillStyle = "rgba(0, 15, 27, 0.1)";
    ctx.fillRect(0,0,canvas.width,canvas.height);

    ctx.fillStyle = "#00ffff";
    ctx.font = "18px monospace";

    for(let i=0;i<ypos.length;i++){
        let text = String.fromCharCode(33 + Math.random()*94);
        ctx.fillText(text,i*20,ypos[i]);
        if(ypos[i] > canvas.height + Math.random()*10000){
            ypos[i] = 0;
        } else {
            ypos[i] += 20;
        }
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
