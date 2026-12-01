<?php
require_once __DIR__ . '/includes/functions.php';

$pdo  = db();
$cats = categories();

$nbPlantations = (int)$pdo->query('SELECT COUNT(*) FROM plantations')->fetchColumn();
$totalHa       = (float)$pdo->query('SELECT COALESCE(SUM(superficie_ha),0) FROM plantations')->fetchColumn();
$nbSuivis      = (int)$pdo->query('SELECT COUNT(*) FROM suivis')->fetchColumn();
$nbCultures    = count($cats);

$titre     = 'Accueil';
$actif     = 'accueil';
$sansHero  = true;
require __DIR__ . '/includes/header.php';
?>
<main>

    <!-- ===== Héros ===== -->
    <section class="hero">
        <div class="conteneur">
            <div>
                <span class="badge"><i class="fa-solid fa-leaf"></i> Transition écologique &bull; Agriculture &amp; gestion durable</span>
                <h1>Cultivez mieux, <em>décidez</em> avec confiance.</h1>
                <p class="lead">TerraConnect rassemble vos plantations, l'historique de chaque intervention et un assistant agricole, TerraBot, pour anticiper arrosage, entretien et récolte.</p>
                <div class="cta">
                    <a class="btn clair grand" href="plantations.php#formulaire"><i class="fa-solid fa-plus"></i> Ajouter une plantation</a>
                    <a class="btn fantome grand" href="suivi.php"><i class="fa-solid fa-chart-line"></i> Voir le suivi</a>
                </div>
            </div>
            <div class="hero-visuel" aria-hidden="true">
                <div class="disque"><img src="assets/img/logo.png" alt=""></div>
                <div class="puce p1"><span class="pi"><i class="fa-solid fa-heart-pulse"></i></span><div>Santé des cultures<small>Suivi en temps réel</small></div></div>
                <div class="puce p2"><span class="pi"><i class="fa-solid fa-droplet"></i></span><div>Irrigation<small>Rappels intelligents</small></div></div>
                <div class="puce p3"><span class="pi"><i class="fa-solid fa-robot"></i></span><div>TerraBot<small>Conseils agricoles</small></div></div>
            </div>
        </div>
    </section>
    <svg class="vague" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true"><path fill="currentColor" d="M0 60V24c120 22 260 34 420 28C640 44 760 4 960 4c200 0 320 20 480 36v20z"/></svg>

    <!-- ===== Chiffres ===== -->
    <section class="chiffres reveal" aria-label="Chiffres clés">
        <div class="conteneur">
            <div class="grille">
                <div class="item"><strong><?= $nbPlantations ?></strong><span>Plantations gérées</span></div>
                <div class="item"><strong><?= h(fmt_num($totalHa)) ?> ha</strong><span>Superficie cultivée</span></div>
                <div class="item"><strong><?= $nbSuivis ?></strong><span>Interventions suivies</span></div>
                <div class="item"><strong><?= $nbCultures ?></strong><span>Cultures prises en charge</span></div>
            </div>
        </div>
    </section>

    <!-- ===== Fonctionnalités ===== -->
    <section class="section">
        <div class="conteneur">
            <div class="section-tete reveal">
                <span class="eyebrow">Fonctionnalités</span>
                <h2>Tout ce qu'il faut pour piloter vos parcelles</h2>
                <p>Une plateforme simple, pensée pour le terrain, qui centralise vos données et vous aide à agir au bon moment.</p>
            </div>
            <div class="fonctions">
                <article class="fonction reveal">
                    <div class="fi"><i class="fa-solid fa-seedling"></i></div>
                    <h3>Gestion des plantations</h3>
                    <p>Ajoutez, modifiez et retrouvez vos cultures avec leur superficie, leur localisation, leurs dates et leur avancement.</p>
                    <a class="plus" href="plantations.php">Gérer mes plantations <i class="fa-solid fa-arrow-right"></i></a>
                </article>
                <article class="fonction reveal">
                    <div class="fi"><i class="fa-solid fa-chart-column"></i></div>
                    <h3>Suivi et tableau de bord</h3>
                    <p>Enregistrez arrosages, traitements et récoltes avec photo, et visualisez la santé de chaque plantation en un coup d'œil.</p>
                    <a class="plus" href="suivi.php">Ouvrir le suivi <i class="fa-solid fa-arrow-right"></i></a>
                </article>
                <article class="fonction reveal">
                    <div class="fi"><i class="fa-solid fa-robot"></i></div>
                    <h3>TerraBot, assistant agricole</h3>
                    <p>Diagnostic, irrigation, entretien, croissance : recevez des conseils adaptés à la culture et à son état actuel.</p>
                    <a class="plus" href="suivi.php#terrabot">Demander conseil <i class="fa-solid fa-arrow-right"></i></a>
                </article>
            </div>
        </div>
    </section>

    <!-- ===== Cultures ===== -->
    <?php if ($cats): ?>
    <section class="section">
        <div class="conteneur">
            <div class="section-tete reveal">
                <span class="eyebrow">Cultures</span>
                <h2>Des fiches adaptées à chaque culture</h2>
                <p>Cycle, fréquence d'arrosage et saisons conseillés : TerraConnect s'appuie sur ces repères pour calculer vos échéances.</p>
            </div>
            <div class="cultures">
                <?php foreach ($cats as $c): ?>
                <article class="culture reveal">
                    <div class="ci"><i class="fa-solid <?= h($c['icone']) ?>"></i></div>
                    <span class="type"><?= h($c['type_culture']) ?></span>
                    <h3><?= h($c['nom']) ?></h3>
                    <p><?= h($c['description']) ?></p>
                    <ul>
                        <li><i class="fa-solid fa-droplet"></i> Arrosage tous les <?= (int)$c['frequence_arrosage_jours'] ?> jours</li>
                        <li><i class="fa-solid fa-hourglass-half"></i> Cycle d'environ <?= (int)$c['duree_cycle_jours'] ?> jours</li>
                        <li><i class="fa-solid fa-calendar-days"></i> Récolte : <?= h($c['saison_recolte']) ?></li>
                    </ul>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ===== Étapes ===== -->
    <section class="section">
        <div class="conteneur">
            <div class="section-tete reveal">
                <span class="eyebrow">Comment ça marche</span>
                <h2>Trois étapes pour démarrer</h2>
            </div>
            <div class="etapes">
                <div class="etape reveal"><h3>Déclarez vos plantations</h3><p>Choisissez la culture, la superficie et la localisation. La date de récolte est proposée automatiquement.</p></div>
                <div class="etape reveal"><h3>Suivez les interventions</h3><p>Notez chaque opération et l'état constaté. Le tableau de bord se met à jour tout seul.</p></div>
                <div class="etape reveal"><h3>Appuyez-vous sur TerraBot</h3><p>Obtenez des alertes et des conseils concrets : arrosage en retard, suivi manquant, récolte proche.</p></div>
            </div>
        </div>
    </section>

    <!-- ===== Appel à l'action ===== -->
    <div class="conteneur">
        <section class="cta-final reveal">
            <h2>Prêt à simplifier le suivi de vos cultures ?</h2>
            <p>Créez votre première plantation en moins d'une minute et laissez TerraConnect s'occuper du reste.</p>
            <div class="cta">
                <a class="btn clair grand" href="plantations.php#formulaire"><i class="fa-solid fa-plus"></i> Commencer maintenant</a>
                <a class="btn fantome grand" href="suivi.php"><i class="fa-solid fa-clipboard-list"></i> Consulter le suivi</a>
            </div>
        </section>
    </div>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
