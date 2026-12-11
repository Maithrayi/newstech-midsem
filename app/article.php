<article class="article-detail mx-auto">
    <p class="eyebrow"><a href="<?= e(url(['page'=>'category','slug'=>$article['category_slug']])) ?>"><?= e($article['category_name']) ?></a> · <?= e(date('d M Y', strtotime((string)$article['published_at']))) ?></p>
    <h1 class="display-4 fw-bold mb-3"><?= e($article['title']) ?></h1><p class="lead story-summary"><?= e($article['summary']) ?></p><p class="byline">By <?= e($article['author_name']) ?> · <?= e(date('d M Y', strtotime((string)$article['published_at']))) ?></p>
    <figure class="mb-4"><img class="img-fluid article-hero" src="uploads/<?= e($article['image']) ?>" alt="<?= e($article['image_alt']) ?>"><figcaption class="small text-secondary mt-2"><?= e($article['image_alt']) ?></figcaption></figure>
    <div class="article-body"><?php foreach (preg_split('/\R\s*\R/', trim((string)$article['body'])) as $paragraph): ?><p><?= nl2br(e($paragraph)) ?></p><?php endforeach; ?></div>
    <a class="read-link" href="<?= e(url(['page'=>'category','slug'=>$article['category_slug']])) ?>">More in <?= e($article['category_name']) ?> →</a>
</article>
