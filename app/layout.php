<?php $flash = flashMessage(); try { $layoutCategories = categories(); } catch (PDOException) { $layoutCategories = []; } ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Newstech — a technology and science news app built for the mid-semester project.">
    <title><?= e($title ?? 'Newstech') ?> · Newstech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/newstech.css" rel="stylesheet">
</head>
<body>
<div class="paper container-xl px-3 px-lg-5">
    <header class="site-header">
        <div class="edition-line"><span>Independent technology &amp; science reporting</span><span>Digital edition · Midsem</span></div>
        <div class="masthead text-center py-3">
            <p class="masthead-side mb-2">Curious minds. Clear reporting. &nbsp;·&nbsp; Ideas, explained. Stories, considered.</p>
            <a class="brand" href="<?= e(url()) ?>">NEWSTECH</a>
            <p class="brand-deck mb-0">The journal of what comes next</p>
        </div>
        <div class="utility-row d-flex flex-wrap justify-content-between align-items-center gap-2 py-2">
            <form class="quick-search" action="index.php" method="get"><input type="hidden" name="page" value="search"><label class="visually-hidden" for="header-search">Search stories</label><input id="header-search" class="form-control form-control-sm" type="search" name="q" placeholder="Search this edition" value="<?= e($_GET['q'] ?? '') ?>"><button class="btn btn-sm btn-dark" type="submit">Search</button></form>
            <div class="d-flex gap-3 align-items-center small">
                <?php if (currentAdmin()): ?><span>Signed in as <?= e(currentAdmin()['name']) ?></span><form action="index.php?page=logout" method="post" class="m-0"><?= csrfField() ?><button class="link-button" type="submit">Log out</button></form><?php else: ?><a class="editor-link" href="<?= e(url(['page'=>'login'])) ?>">Editor login</a><?php endif; ?>
            </div>
        </div>
        <nav class="section-nav d-flex flex-wrap gap-3 py-2" aria-label="Main navigation">
            <a href="<?= e(url()) ?>">Front page</a><a href="<?= e(url(['page'=>'search'])) ?>">All stories</a>
            <?php foreach ($layoutCategories as $navCategory): ?><a href="<?= e(url(['page'=>'category','slug'=>$navCategory['slug']])) ?>"><?= e($navCategory['name']) ?></a><?php endforeach; ?>
            <?php if (currentAdmin()): ?><a class="ms-lg-auto" href="<?= e(url(['page'=>'admin'])) ?>">Editor desk</a><?php endif; ?>
        </nav>
    </header>
    <main class="py-4">
        <?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div><?php endif; ?>
        <?php require $viewFile; ?>
    </main>
    <footer class="site-footer py-4 mt-4"><strong class="footer-brand">NEWSTECH</strong><p class="mb-1">Thoughtful reporting on technology, science, and the ideas shaping tomorrow.</p><small>Mid-semester News App project · PHP · PDO · MySQL · Bootstrap</small></footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
