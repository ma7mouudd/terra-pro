<?php
/** @var string $titre */
/** @var string $actif       'accueil' | 'plantations' | 'suivi' */
/** @var string $sousTitre   (facultatif) phrase d'introduction affichée dans l'en-tête de la page */
/** @var bool   $sansHero    (facultatif) true = pas de bandeau de titre (page d'accueil) */
require_once __DIR__ . '/functions.php';
$sousTitre = $sousTitre ?? '';
$sansHero  = $sansHero ?? false;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf" content="<?= h(csrf_token()) ?>">
    <meta name="description" content="TerraConnect : gérez vos plantations, suivez chaque intervention et recevez les conseils de TerraBot, votre assistant agricole.">
    <meta name="theme-color" content="#1d5a3b">
    <title><?= $actif === 'accueil' ? 'TerraConnect - Agriculture durable et connectée' : 'TerraConnect - ' . h($titre) ?></title>
    <link rel="icon" type="image/png" href="assets/img/logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>

<header class="navbar" id="navbar">
    <div class="conteneur">
        <a class="logo" href="index.php" aria-label="TerraConnect - accueil">
            <img src="assets/img/logo.png" alt="" onerror="this.style.display='none'">
            <span>Terra<b>Connect</b></span>
        </a>
        <button type="button" class="burger" id="burger" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="menu"><i class="fa-solid fa-bars"></i></button>
        <nav class="menu" id="menu" aria-label="Navigation principale">
            <a class="lien<?= $actif === 'accueil' ? ' actif' : '' ?>" href="index.php"><i class="fa-solid fa-house"></i> Accueil</a>
            <a class="lien<?= $actif === 'plantations' ? ' actif' : '' ?>" href="plantations.php"><i class="fa-solid fa-seedling"></i> Plantations</a>
            <a class="lien<?= $actif === 'suivi' ? ' actif' : '' ?>" href="suivi.php"><i class="fa-solid fa-clipboard-list"></i> Suivi</a>
            <a class="btn petit" href="plantations.php#formulaire"><i class="fa-solid fa-plus"></i> Nouvelle plantation</a>
        </nav>
    </div>
</header>

<?php if (!$sansHero): ?>
<section class="page-hero">
    <div class="conteneur">
        <div class="fil"><a href="index.php">Accueil</a> <i class="fa-solid fa-chevron-right" style="font-size:10px"></i> <span><?= h($titre) ?></span></div>
        <h1><?= h($titreH1 ?? $titre) ?></h1>
        <?php if ($sousTitre !== ''): ?><p><?= h($sousTitre) ?></p><?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php if (!$sansHero): ?><main class="avec-hero"><div class="conteneur"><?php endif; ?>
