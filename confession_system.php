<?php
date_default_timezone_set("Asia/Manila");
session_start();

/* CREATE FILE IF NOT EXISTS */
if(!file_exists("confessions.txt")){
    file_put_contents("confessions.txt","");
}

if(!isset($_SESSION['last_post'])) $_SESSION['last_post']=0;

/* POST CONFESSION */
if(isset($_POST['post'])){
    if(time() - $_SESSION['last_post'] > 5){

        $confession = trim($_POST['confession']);

        if($confession != ""){
            $name = "Secret Lover 💌";
            $date = date("M d, Y - h:i A");

            $data = $name."|".$date."|".$confession."|0|0|0\n";
            file_put_contents("confessions.txt", $data, FILE_APPEND);

            $_SESSION['last_post']=time();
        }
    }
}

/* REACTIONS */
if(isset($_GET['react']) && isset($_GET['id'])){

    $id = intval($_GET['id']);
    $type = $_GET['react'];

    $lines = file("confessions.txt", FILE_IGNORE_NEW_LINES);

    if(isset($lines[$id])){

        $parts = explode("|", $lines[$id]);
        $parts = array_pad($parts, 6, 0);

        if($type=="love")  $parts[3]++;
        if($type=="hug")   $parts[4]++;
        if($type=="kilig") $parts[5]++;

        $lines[$id] = implode("|",$parts);

        file_put_contents("confessions.txt", implode("\n",$lines)."\n");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Super Cute Love Wall</title>

<style>
body{
    font-family: 'Comic Sans MS', cursive;
    background: linear-gradient(135deg,#ffd6e7,#ffe6f0,#fff0f5);
    overflow-x:hidden;
}

/* FLOATING HEARTS */
.heart{
    position:fixed;
    bottom:-50px;
    font-size:20px;
    animation: floatUp 6s linear infinite;
}
@keyframes floatUp{
    0%{transform:translateY(0);}
    100%{transform:translateY(-100vh);}
}

/* HEADER */
.header{
    text-align:center;
    font-size:35px;
    padding:20px;
    color:#ff4d88;
    text-shadow:0 0 10px pink;
}

/* CONTAINER */
.container{
    width:60%;
    margin:auto;
    background:white;
    padding:20px;
    border-radius:25px;
    box-shadow:0 0 25px pink;
}

/* FORM */
textarea{
    width:100%;
    height:100px;
    border:2px solid pink;
    border-radius:15px;
    padding:10px;
}

button{
    background:#ff99cc;
    border:none;
    padding:10px 20px;
    border-radius:15px;
    cursor:pointer;
    color:white;
}

/* CARD */
.card{
    background:#fff0f5;
    padding:15px;
    margin:15px 0;
    border-radius:20px;
    box-shadow:0 0 15px pink;
    position:relative;
}

/* LOVE STICKERS */
.sticker{
    position:absolute;
    right:10px;
    top:-10px;
    font-size:25px;
}

/* ACTIONS */
.actions a{
    color:#ff4d88;
    margin-right:10px;
    text-decoration:none;
}
</style>

</head>

<body>

<div class="header">
🐻💖 Love Confession Wall 💖🐻
</div>

<div class="container">

<form method="POST">
<textarea name="confession" placeholder="Write your love confession... 💌"></textarea><br><br>
<button name="post">Send Love 💕</button>
</form>

<hr>

<?php
$confessions = file("confessions.txt", FILE_IGNORE_NEW_LINES);

foreach(array_reverse($confessions,true) as $id=>$c){

$parts = explode("|",$c);
$parts = array_pad($parts,6,0);

list($name,$date,$text,$love,$hug,$kilig) = $parts;

$stickers=["💖","🐻","🌸","🎀","💕"];
$sticker=$stickers[array_rand($stickers)];
?>

<div class="card">
<div class="sticker"><?php echo $sticker; ?></div>

<b><?php echo $name; ?></b><br>
<small><?php echo $date; ?></small>

<p>💗 <?php echo htmlspecialchars($text); ?></p>

<div class="actions">
<a href="?react=love&id=<?php echo $id; ?>">❤️ Love (<?php echo $love; ?>)</a>
<a href="?react=hug&id=<?php echo $id; ?>">🤗 Hug (<?php echo $hug; ?>)</a>
<a href="?react=kilig&id=<?php echo $id; ?>">😍 Kilig (<?php echo $kilig; ?>)</a>
</div>

</div>

<?php } ?>

</div>

<!-- FLOATING HEARTS SCRIPT -->
<script>
setInterval(()=>{
    let heart=document.createElement("div");
    heart.className="heart";
    heart.innerHTML="💖";
    heart.style.left=Math.random()*100+"vw";
    document.body.appendChild(heart);

    setTimeout(()=>{heart.remove();},6000);
},500);
</script>

</body>
</html>
