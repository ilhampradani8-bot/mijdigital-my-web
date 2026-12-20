<?php
/**
 * Reusable Editorial Card Grid (Breweries CSS Grid style)
 * Expects $gridArticles (array) and optional $gridHeading (string).
 */
if (!empty($gridArticles)):
?>
<style>
.mij-editorial-cards {
    width: 100%;
    max-width: 1400px;
    margin: 2.5rem auto 0;
    padding: 2rem;
}
.mij-editorial-cards__heading {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 1.85rem;
    font-weight: 800;
    color: #1c1f33;
    margin-bottom: 1.25rem;
    text-align: left;
}
.mij-editorial-cards ul.mij-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    grid-gap: 1rem;
    list-style: none;
    padding: 0;
    margin: 0;
}
.mij-editorial-cards ul.mij-cards-grid > li {
    border: 1px solid #E2E2E2;
    border-radius: .5rem;
    background: #ffffff;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    overflow: hidden;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.mij-editorial-cards ul.mij-cards-grid > li:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.09);
}
.mij-editorial-cards ul.mij-cards-grid > li > figure {
    height: 220px;
    overflow: hidden;
    border-top-left-radius: .5rem;
    border-top-right-radius: .5rem;
    position: relative;
    margin: 0;
}
.mij-editorial-cards ul.mij-cards-grid > li > figure > img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    border: 0;
    filter: none;
    margin: 0;
    transition: transform 0.4s ease;
}
.mij-editorial-cards ul.mij-cards-grid > li:hover > figure > img {
    transform: scale(1.04);
}
.mij-editorial-cards ul.mij-cards-grid > li > figure > figcaption {
    position: absolute;
    bottom: 0;
    left: 0;
    background-color: rgba(0, 0, 0, .74);
    width: 100%;
    font-style: normal;
    margin: 0;
}
.mij-editorial-cards ul.mij-cards-grid > li > figure > figcaption > h3 {
    font-family: 'Playfair Display', Georgia, serif;
    color: #ffffff;
    padding: .75rem .9rem;
    font-size: 1.18rem;
    line-height: 1.3;
    font-weight: 700;
    margin: 0;
    text-align: left;
}
.mij-editorial-cards ul.mij-cards-grid > li > p {
    font-family: 'Source Sans Pro', 'Manrope', sans-serif;
    font-size: 0.98rem;
    line-height: 1.5;
    padding: 1rem .9rem 0.5rem;
    color: #666666;
    text-align: left;
    margin: 0;
    flex: 1;
}
.mij-editorial-cards ul.mij-cards-grid > li > .mij-card-actions {
    padding: 0.5rem .9rem 0.9rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
}
.mij-editorial-cards ul.mij-cards-grid > li > .mij-card-actions > a.mij-card-btn {
    background-color: goldenrod;
    text-decoration: none;
    color: #ffffff !important;
    border-radius: .25rem;
    text-align: center;
    display: inline-block;
    padding: .5rem 1rem;
    font-family: 'Source Sans Pro', 'Manrope', sans-serif;
    font-size: 0.85rem;
    font-weight: 700;
    transition: opacity .3s ease;
}
.mij-editorial-cards ul.mij-cards-grid > li > .mij-card-actions > a.mij-card-btn:hover {
    opacity: .78;
}
.mij-editorial-cards ul.mij-cards-grid > li > .mij-card-actions > span.mij-card-cat {
    font-family: 'Source Sans Pro', 'Manrope', sans-serif;
    font-size: 0.75rem;
    font-weight: 700;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}
</style>

<section class="mij-editorial-cards" aria-label="<?php echo htmlspecialchars($gridHeading ?? 'Recommended Articles'); ?>">
    <?php if (!empty($gridHeading)): ?>
    <h2 class="mij-editorial-cards__heading"><?php echo htmlspecialchars($gridHeading); ?></h2>
    <?php endif; ?>
    <ul class="mij-cards-grid">
        <?php foreach ($gridArticles as $ga):
            $gSlug = htmlspecialchars($ga['slug']);
            $gTitle = htmlspecialchars($ga['title']);
            $gDesc = htmlspecialchars($ga['meta_description'] ?? $ga['excerpt'] ?? '');
            $gCat = htmlspecialchars($ga['category'] ?? 'Insights');
            $gImg = htmlspecialchars(!empty($ga['cover_image']) ? $ga['cover_image'] : '/hero.webp');
        ?>
        <li>
            <figure>
                <img src="<?php echo $gImg; ?>" alt="<?php echo $gTitle; ?>" loading="lazy">
                <figcaption><h3><?php echo $gTitle; ?></h3></figcaption>
            </figure>
            <p><?php echo $gDesc; ?></p>
            <div class="mij-card-actions">
                <a href="/articles/<?php echo $gSlug; ?>" class="mij-card-btn">Read Article &rarr;</a>
                <span class="mij-card-cat"><?php echo $gCat; ?></span>
            </div>
        </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>
