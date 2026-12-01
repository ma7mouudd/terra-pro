<?php /** @var bool $sansHero */ ?>
<?php if (!($sansHero ?? false)): ?></div></main><?php endif; ?>

<footer>
    <div class="conteneur pied">
        <div>
            <a class="logo" href="index.php"><img src="assets/img/logo.png" alt="" onerror="this.style.display='none'"><span>Terra<b>Connect</b></span></a>
            <p>La plateforme qui accompagne les agriculteurs : organiser les plantations, suivre chaque intervention et décider avec l'appui de TerraBot.</p>
        </div>
        <div>
            <h4>Navigation</h4>
            <ul>
                <li><a href="index.php"><i class="fa-solid fa-angle-right"></i>Accueil</a></li>
                <li><a href="plantations.php"><i class="fa-solid fa-angle-right"></i>Plantations</a></li>
                <li><a href="suivi.php"><i class="fa-solid fa-angle-right"></i>Suivi</a></li>
            </ul>
        </div>
        <div>
            <h4>Plateforme</h4>
            <ul>
                <li><i class="fa-solid fa-leaf"></i>Transition écologique</li>
                <li><i class="fa-solid fa-droplet"></i>Gestion durable de l'eau</li>
                <li><i class="fa-solid fa-robot"></i>Assistant TerraBot</li>
            </ul>
        </div>
    </div>
    <div class="pied-bas">
        <div class="conteneur">
            <span>&copy; <?= date('Y') ?> TerraConnect - Agriculture durable</span>
            <span>Les conseils sont indicatifs : consultez un technicien agricole.</span>
        </div>
    </div>
</footer>

<script src="assets/js/app.js"></script>
</body>
</html>
