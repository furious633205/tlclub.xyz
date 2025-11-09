<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TLClub - Projets</title>
    <link rel="stylesheet" href="../../Css/Pages/Projects/projects.css">
    <link rel="icon" href="../../Assets/Icons/favicon.ico">
</head>
<body>
    <?php include '../../Widgets/Navbar/navbar.php'; ?>
    <header>
        <h1>Nos Projets</h1>
    </header>

    <div class="services">
        <div class="service1" id="service">
            <h1 class="service1-title" id="service-title">Serveur Minecraft!</h1>
            <div class="service1-content" id="service-content">
                <img src="../../Assets/Images/Projects/mcserver.png" alt="" class="service1-image" id="service-image">
                <p class="service1-description" id="service-description">Notre serveur minecraft est là pour plaire il y a des plugins, des datapacks et tout ce qu'il faut pour un serveur. <br> Nous mettons notre coeur dans ce projet, ce serveur contient un SMP (Survival MultiPlayer), un monde de simulation de vie réelle et une map PVP.</p>
            </div>
            <a class="service3-link" id="service-link" href="">Copier l'IP</a>
        </div>

        <div class="service2" id="service">
            <h1 class="service2-title" id="service-title">Little Game</h1>
            <div class="service2-content" id="service-content">
                <img src="../../Assets/Images/Projects/LittleGame.png" alt="" class="service2-image" id="service-image">
                <p class="service2-description" id="service-description">Little Game est un lanceur de jeu créé par TLClub. Ce launcher contient des jeux inclus et la possibilité de lancer des jeux autres que ceux créés par TLClub. <br> Nous mettons notre coeur dans ce projet car c'est notre première application mobile.</p>
            </div>
            <a class="service3-link" id="service-link" href="">Page google play</a>
        </div>

        <div class="service3" id="service">
            <h1 class="service3-title" id="service-title">LearnBox</h1>
            <div class="service3-content" id="service-content">
                <img src="../../Assets/Images/Projects/LearnBox.png" alt="" class="service3-image" id="service-image">
                <p class="service3-description" id="service-description">LearnBox vous permettent d'apprendre sur l'installation d'infrastructures de serveurs VPS, de sites web ou encore d'apps mobiles. Avec des descriptions enrichies, dans ces documents vous pourez retrouver des tutoriels écrits, vidéo ou même en images. <br> Ces documents sont faits pour être clairs et compréhensibles.</p>
            </div>
            <a class="service3-link" id="service-link" href="https://docs.tlclub.xyz">Ouvrir ↗</a>
        </div>
    </div>

    <?php include '../../Widgets/Footer/footer.php'; ?>

    <script src="../../Js/Navbar/navbar.js"></script>
</body>
</html>