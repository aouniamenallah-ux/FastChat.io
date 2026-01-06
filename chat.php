<?php
session_start();

// Redirection si non connecté
if (!isset($_SESSION['pseudo'])) {
    header("Location: login.php");
    exit;
}

$pseudo = $_SESSION['pseudo'];

// Charger les utilisateurs
$users = [];
if (file_exists("users.txt")) {
    $lines = file("users.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        list($uPseudo, $uHash, $uAvatar, $uDate, $uCount) = explode(":", $line, 5);
        $users[$uPseudo] = [
            "avatar" => $uAvatar,
            "date" => $uDate,
            "count" => intval($uCount)
        ];
    }
}

// Avatar du user connecté
$myAvatar = "avatars/" . ($users[$pseudo]["avatar"] ?? "default.png");

// Fichier des messages
if (!file_exists("messages.txt")) {
    file_put_contents("messages.txt", "");
}

// Nouveau message
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["message"])) {
    $message = trim($_POST["message"]);
    if ($message !== "") {

        $avatar = $users[$pseudo]["avatar"] ?? "default.png";
        $entry = $pseudo . "|" . $avatar . "|" . $message . "|" . time() . "\n";

        file_put_contents("messages.txt", $entry, FILE_APPEND | LOCK_EX);

        // Mise à jour compteur
        $users[$pseudo]["count"]++;
        $rewrite = "";
        foreach ($users as $name => $data) {
            $rewrite .= $name . ":X:" . $data["avatar"] . ":" . $data["date"] . ":" . $data["count"] . "\n";
        }
        $originalLines = file("users.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $i = 0;
        foreach ($originalLines as $line) {
            $parts = explode(":", $line);
            $hash = $parts[1];
            $new = explode("\n", $rewrite)[$i];
            $rewrite = str_replace("X", $hash, $rewrite);
            $i++;
        }
        file_put_contents("users.txt", $rewrite);

        header("Location: chat.php");
        exit;
    }
}

// Charger les messages
$msgs = file("messages.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>FastChat</title>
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
.chat-container {
    background: rgba(0,0,0,0.8);
    width:90%;
    max-width:900px;
    margin:20px auto;
    border-radius:20px;
    border:2px solid #00ffff;
    box-shadow:0 0 25px #00ffff;
    display:flex;
    flex-direction:column;
    height:80vh;
}

/* =================== TOPBAR =================== */
.topbar {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 20px;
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

/* =================== CHAT =================== */
.chat {
    flex:1;
    overflow-y:auto;
    padding:15px;
    display:flex;
    flex-direction:column;
    gap:12px;
}

.message {
    display:flex;
    gap:10px;
    padding:10px;
    border-radius:12px;
    max-width:70%;
    background: rgba(0,255,255,0.05);
    align-items:flex-start;
    transition:0.3s;
}
.message.self {
    background: rgba(0,255,255,0.2);
    align-self:flex-end;
}
.message img {
    width:45px;
    height:45px;
    border-radius:50%;
    border:2px solid #00ffff;
    cursor:pointer;
    object-fit:cover;
    transition:0.3s;
}
.message img:hover { transform:scale(1.1); box-shadow:0 0 15px #00ffff; }

.msg-content { max-width:80%; }
.author { font-weight:bold; margin-bottom:4px; text-shadow:0 0 5px #00ffff; }
.time { font-size:12px; opacity:0.7; margin-top:4px; }

/* =================== INPUT AREA =================== */
.input-area {
    display:flex;
    gap:10px;
    padding:10px;
    border-top:2px solid #00ffff;
}
.input-area input {
    flex:1;
    padding:10px;
    border-radius:20px;
    border:none;
    outline:none;
    background: rgba(0,255,255,0.05);
    color:#00ffff;
}
.input-area button {
    padding:10px 18px;
    border:none;
    border-radius:20px;
    background:#00ffff;
    color:#0b1b35;
    cursor:pointer;
    font-weight:bold;
    transition:0.3s;
}
.input-area button:hover { background:#00bbbb; }
</style>
</head>
<body>

<!-- Canvas animé -->
<canvas id="bgCanvas"></canvas>

<div class="chat-container">
    <!-- Topbar -->
    <div class="topbar">
        <h2>FastChat</h2>
        <div>
            <a href="profil.php?user=<?= $pseudo ?>" class="button">Profil</a>
            <a href="logout.php" class="button">Se déconnecter</a>
        </div>
    </div>

    <!-- Chat -->
    <div class="chat" id="chat">
        <?php foreach ($msgs as $m):
            list($author, $avatar, $text, $ts) = explode("|", $m, 4);
            $self = ($author === $pseudo) ? "self" : "";
        ?>
        <div class="message <?= $self ?>">
            <img src="avatars/<?= htmlspecialchars($avatar) ?>" 
                 onclick="window.location='profil.php?user=<?= $author ?>'">
            <div class="msg-content">
                <div class="author"><?= htmlspecialchars($author) ?></div>
                <div><?= nl2br(htmlspecialchars($text)) ?></div>
                <div class="time"><?= date("H:i", $ts) ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Input -->
    <form class="input-area" method="post">
        <input type="text" name="message" placeholder="Écrire un message..." autocomplete="off" required>
        <button type="submit">Envoyer</button>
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

// Scroll auto vers le bas
const chat = document.getElementById("chat");
chat.scrollTop = chat.scrollHeight;
</script>

</body>
</html>
