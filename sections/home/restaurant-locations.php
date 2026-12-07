<section class="section locations" id="locations">
    <div class="section-heading">
        <div>
            <h2>Our Locations</h2>
        </div>
        <p>Find your restaurant.<br>Dine in, take out, or order online.</p>
    </div>
    <div class="restaurant-directory">
        <div class="restaurant-visual">
            <img id="restaurant-photo" src="/assets/images/jacksonville-bay-meadows.webp" alt="Baymeadows restaurant" loading="lazy">
            <div>
                <span>YOUR NEXT GATHERING STARTS HERE</span>
                <p id="restaurant-caption">Baymeadows · Jacksonville</p>
            </div>
            <span class="map-mark" aria-hidden="true"><svg class="icon"><use href="#icon-pin"/></svg></span>
        </div>
        <div class="restaurant-list">
        <?php foreach ([['JACKSONVILLE','Baymeadows','jacksonville.php','jacksonville-bay-meadows.webp'],['JACKSONVILLE','Towncenter','contact.php#locations','town-center.webp'],['FLORIDA','Daytona','contact.php#locations','daytona-menu.webp'],['FLORIDA','Palm Coast','contact.php#locations','palm-coast-fl.webp']] as [$region,$name,$url,$image]): ?>
            <a href="<?= h(sample2_url($url)) ?>" data-restaurant-image="/assets/images/<?= $image ?>" data-restaurant-name="<?= $name ?> · <?= $region ?>">
                <span><?= $region ?></span>
                <h3><?= $name ?></h3>
                <span class="restaurant-action">Visit & order <b>↗</b></span>
            </a>
        <?php endforeach; ?>
    </div>
</div>
</section>

