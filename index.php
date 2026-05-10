<?php
$name = "Toqeer Asghar";
$skills = ["PHP", "Docker", "Linux", "MySQL"];
echo '<html>
<body style="background:#1b1b2f;color:white;font-family:Georgia;text-align:center">
<h1 style="color:#f5a623;margin-top:80px">'. $name .'</h1>
<h3>My Skills:</h3><ul style="list-style:none">';
foreach($skills as $skill){
    echo '<li style="font-size:18px;color:#f5a623">✔ '.$skill.'</li>';
}
echo '</ul>
<p>Containerized with Docker!</p>
</body></html>';
?>
