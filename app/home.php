<div class="edition-meta d-flex flex-wrap justify-content-between gap-2"><span>Today’s edition</span><span><?= date('d · m · Y') ?></span></div>
<div class="section-strip d-flex flex-wrap gap-2 align-items-center py-2 mb-3"><span class="eyebrow">Sections</span><?php foreach ($categories as $category): ?><a href="<?= e(url(['page'=>'category','slug'=>$category['slug']])) ?>"><?= e($category['name']) ?></a><?php endforeach; ?></div>
<?php if ($headline): ?>
<section class="row g-0 cover-grid mb-4" aria-labelledby="cover-title">
    <article class="col-lg-8 cover-story pe-lg-4">
        <div class="story-kicker"><span>Cover story · <?= e($headline['category_name']) ?></span><span><?= e(date('d M Y', strtotime((string) $headline['published_at']))) ?></span></div>
        <a href="<?= e(url(['page'=>'article','id'=>$headline['id']])) ?>"><img class="img-fluid cover-image" src="uploads/<?= e($headline['image']) ?>" alt="<?= e($headline['image_alt']) ?>"></a>
        <p class="eyebrow mt-3 mb-2"><?= e($headline['category_name']) ?></p><h1 id="cover-title" class="display-4 fw-bold"><a class="headline-link" href="<?= e(url(['page'=>'article','id'=>$headline['id']])) ?>"><?= e($headline['title']) ?></a></h1>
        <p class="lead story-summary"><?= e($headline['summary']) ?></p><p class="byline">By <?= e($headline['author_name']) ?> · <?= e(date('d M Y', strtotime((string) $headline['published_at']))) ?></p>
        <a class="read-link" href="<?= e(url(['page'=>'article','id'=>$headline['id']])) ?>">Read the full story →</a>
    </article>
    <aside class="col-lg-4 ps-lg-4 pt-4 pt-lg-0" aria-label="Latest stories"><h2 class="section-heading">Latest developments</h2><?php foreach ($articles as $article): ?>
        <article class="brief-card py-3"><p class="eyebrow mb-1"><?= e($article['category_name']) ?> · <?= e(date('d M', strtotime((string)$article['published_at']))) ?></p><h3 class="h5 fw-bold"><a class="headline-link" href="<?= e(url(['page'=>'article','id'=>$article['id']])) ?>"><?= e($article['title']) ?></a></h3><p class="small text-secondary mb-0"><?= e(excerpt($article['summary'], 105)) ?></p></article>
    <?php endforeach; ?></aside>
</section>
<?php else: ?><div class="alert alert-light border">No published stories yet. Sign in as an editor to add the first story.</div><?php endif; ?>
<section aria-labelledby="sections-title"><h2 id="sections-title" class="section-heading">Stories across the edition</h2><div class="row g-3"><?php foreach ($categories as $category): ?><div class="col-12 col-md-6 col-xl-4"><a class="section-card h-100 d-block" href="<?= e(url(['page'=>'category','slug'=>$category['slug']])) ?>"><span class="eyebrow">Explore section</span><h3 class="h4 mt-2 mb-0"><?= e($category['name']) ?> <span aria-hidden="true">→</span></h3></a></div><?php endforeach; ?></div></section>
