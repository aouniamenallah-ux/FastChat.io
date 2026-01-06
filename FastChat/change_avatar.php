<?php
session_start();

if (!isset($_SESSION['pseudo'])) {
    header("Location: login.php");
    exit;
}

$pseudo = $_SESSION['pseudo'];

// Charger users.txt
$users = [];
if(file_exists("users.txt")){
    $lines = file("users.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        list($uPseudo, $uHash, $uAvatar, $uDate, $uCount) = explode(":", $line, 5);
        $users[$uPseudo] = [
            "hash" => $uHash,
            "avatar" => $uAvatar,
            "date" => $uDate,
            "count" => $uCount
        ];
    }
}

// Upload avatar
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["avatar"])) {

    $file = $_FILES["avatar"];
    $allowed = ["image/png", "image/jpeg", "image/jpg"];

    if (!in_array($file["type"], $allowed)) {
        die("Format non autorisé (PNG ou JPG uniquement)");
    }

    if ($file["size"] > 2 * 1024 * 1024) {
        die("Image trop grande (max 2 Mo)");
    }

    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $newName = $pseudo . "." . $ext;
    $path = "avatars/" . $newName;

    move_uploaded_file($file["tmp_name"], $path);

    // Mettre à jour users.txt
    $users[$pseudo]["avatar"] = $newName;
    $rewrite = "";
    foreach ($users as $name => $data) {
        $rewrite .= $name . ":" . $data["hash"] . ":" . $data["avatar"] . ":" . $data["date"] . ":" . $data["count"] . "\n";
    }
    file_put_contents("users.txt", $rewrite);

    header("Location: profil.php?user=" . $pseudo);
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Changer l'avatar - FastChat</title>
<style>
/* =================== BACKGROUND =================== */
body {
    margin:0;
    padding:0;
    font-family: 'Courier New', monospace;
    color:#00ffff;
    overflow:hidden;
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
    width:90%;
    max-width:500px;
    margin:20px auto;
    border-radius:20px;
    border:2px solid #00ffff;
    box-shadow:0 0 25px #00ffff;
    display:flex;
    flex-direction:column;
    padding:20px;
}

/* =================== TOPBAR =================== */
.topbar {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding-bottom:10px;
    border-bottom:2px solid #00ffff;
}
.topbar h2 { text-shadow:0 0 5px #00ffff; }
.topbar a.button {
    display:inline-block;
    padding:6px 12px;
    border-radius:10px;
    border:2px solid #00ffff;
    text-decoration:none;
    color:#00ffff;
    font-weight:bold;
    transition:0.3s;
}
.topbar a.button:hover { background:#00ffff; color:#0b1b35; }

/* =================== FORM =================== */
form {
    display:flex;
    flex-direction:column;
    margin-top:20px;
}
input[type=file] {
    padding:10px;
    border-radius:10px;
    background: rgba(0,255,255,0.05);
    border:none;
    color:#00ffff;
    margin-bottom:20px;
}
button {
    padding:10px;
    border-radius:20px;
    border:none;
    background:#00ffff;
    color:#0b1b35;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}
button:hover {
    background:#00bbbb;
}
</style>
</head>
<body>

<!-- Canvas animé -->
<canvas id="bgCanvas"></canvas>

<div class="container">
    <div class="topbar">
        <h2>Changer l'avatar</h2>
        <div>
            <a href="profil.php?user=<?= $pseudo ?>" class="button">Retour</a>
        </div>
    </div>

    <form method="post" enctype="multipart/form-data">
        <input type="file" name="avatar" required>
        <button type="submit">Mettre à jour</button>
    </form>
</div>

<script>
// =================== BACKGROUND ANIMÉ ===================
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
