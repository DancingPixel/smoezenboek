<?php session_start(); ?>
<?php include("config/config_db.php"); ?>

<!doctype html>
<html>
<head>
    <title>Smoezenboek</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link href='https://fonts.googleapis.com/css?family=Bagel Fat One' rel='stylesheet'>
    <link rel="stylesheet" href="css/smoezenboek_stijl.css">
</head>

<body> 

<div class="menubalk">
    <?php include("content/menubalk.php") ?>
</div>

<div class="container-index">
    <?php
       if(isset($_GET["pagina"])){
       $paginanaam = $_GET["pagina"];}
       else{$paginanaam="Home";}
    ?>

    <?php
    if($paginanaam == "smoezen") 
        {include("content/smoezen.php");}

    elseif($paginanaam == "suggesties")
        {include("content/suggesties.php");}

    elseif($paginanaam == "disclaimer")
        {include("content/disclaimer.php");}

    elseif($paginanaam == "verkeer_en_vervoer")
        {include("content/verkeer_en_vervoer.php");}
    
    elseif($paginanaam == "ziekte_en_ongemak")
        {include("content/ziekte_en_ongemak.php");}

    elseif($paginanaam == "familie_en_huisdieren")
        {include("content/familie_en_huisdieren.php");}

    elseif($paginanaam == "creatief_en_ongeloofwaardig")
        {include("content/creatief_en_ongeloofwaardig.php");}

    else
        {include("content/home.php");}
    ?>
</div>
</body>
</html>

