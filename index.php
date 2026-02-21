<?php
// IS RECEIVED SHORTCUT
if(isset($_GET['q'])){

	// VARIABLE
	$lien_court = htmlspecialchars($_GET['q']);

	// IS A SHORTCUT ?
	$bdd = new PDO('mysql:host=localhost;dbname=links;charset=utf8', 'root', 'Mhd@Salif@1223');
	$req =$bdd->prepare('SELECT COUNT(*) AS x FROM raccourci WHERE lien_court = ?');
	$req->execute(array($lien_court));

	while($result = $req->fetch()){

		if($result['x'] != 1){
			header('Location: index.php?error=true&message=Adresse lien_long non connue');
			exit();
		}
	}

	// REDIRECTION
	$req = $bdd->prepare('SELECT * FROM raccourci WHERE lien_court = ?');
	$req->execute(array($lien_court));

	while($result = $req->fetch()){
		header('Location: '.$result['lien_long']);
		exit();
	}
}

// IS SENDING A FORM
if(isset($_POST['lien_long'])) {

	// VARIABLE
	$lien_long = $_POST['lien_long'];

	// VERIFICATION
	if(!filter_var($lien_long, FILTER_VALIDATE_URL)) {
		header('Location: index.php?error=true&message=Adresse lien_long non valide');
		exit();
	}

	// SHORTCUT (corrigé)
	$lien_court = substr(md5($lien_long.time()), 0, 6);

	// CONNEXION BDD
	$bdd = new PDO('mysql:host=localhost;dbname=links;charset=utf8', 'root', 'Mhd@Salif@1223');

	// HAS BEEN ALREADY SEND ?
	$req = $bdd->prepare('SELECT COUNT(*) AS x FROM raccourci WHERE lien_long = ?');
	$req->execute(array($lien_long));

	while($result = $req->fetch()){
		if($result['x'] !== 0){
			header('Location: index.php?error=true&message=Adresse déjà raccourcie');
			exit();
		}
	}

	// SENDING
	$req = $bdd->prepare('INSERT INTO raccourci(lien_long, lien_court) VALUES(?, ?)');
	$req->execute(array($lien_long, $lien_court));

	// REDIRECTION
	header('Location: index.php?lien_court='.$lien_court);
	exit();
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="widht=device-width, initial-scale=">
        <title>Document</title>
        <link rel="stylesheet" href="style.css" />
    </head>

    <body>
        <section id="hello">
            <div class="container">
                <header>
                    <img src="pictures/logo.png" alt="logo" id="logo">
                </header>
                <h1>Une url longue ? Raccourcissez-là</h1>
                <h2>Largement meilleur et plus court que les autres</h2>
                <form method="post" action="">
                    
                    <input type="url" name="lien_long" placeholder="Collez un lien à raccourcir" required/>
                    <input type="submit" value ="Raccourcir" />
                </form>
                
                <?php if(isset($_GET['error']) && isset($_GET['message'])) :?>
                        <div class="center">
                            <div class="center">
                                 <?php echo htmlspecialchars($_GET['message'], ENT_QUOTES, "utf-8");?>
                            </div>
                        </div>
                    

                    <?php elseif(isset($_GET['lien_court'])) :?>
                        <div class="center">
                            <div id="result">
                                <b>URL RACCOURCIE : </b><br>
                                <a href="http://localhost/ratse/?q=<?php echo htmlspecialchars($_GET['lien_court']); ?>">
                                    http://localhost/ratse/?q=<?php echo htmlspecialchars($_GET['lien_court']); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif;?>
            </div>
        </section>

        <section id="brands">
            <div class="container">
                <h3>Ces marques nous font confiance</h3>
                <img src="pictures/1.png" alt="1" class="picture">
                <img src="pictures/2.png" alt="2" class="picture">
                <img src="pictures/3.png" alt="3" class="picture">
                <img src="pictures/4.png" alt="4" class="picture">
            </div>
        </section>

    </body>

    <footer>
        <img src="pictures/logo2.png" alt="logo" id="logo"><br/>
        Copyright 2026 <br>
        <a href="#">Contact</a> - <a href="#">A propos</a>
    </footer>
</html>