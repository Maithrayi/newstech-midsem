<?php
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

$page = (string) ($_GET['page'] ?? 'home');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    switch ($page) {
        case 'home':
            $headline = db()->query('SELECT a.*, c.name AS category_name, c.slug AS category_slug FROM articles a JOIN categories c ON c.id=a.category_id WHERE a.status="published" ORDER BY a.is_featured DESC, a.published_at DESC LIMIT 1')->fetch();
            $statement = db()->prepare('SELECT a.*, c.name AS category_name, c.slug AS category_slug FROM articles a JOIN categories c ON c.id=a.category_id WHERE a.status=? AND (? IS NULL OR a.id<>?) ORDER BY a.published_at DESC LIMIT 8');
            $featuredId = $headline['id'] ?? null;
            $statement->execute(['published', $featuredId, $featuredId]);
            render('home', ['title' => 'Front page', 'headline' => $headline, 'articles' => $statement->fetchAll(), 'categories' => categories()]);
            break;

        case 'category':
            $slug = trim((string) ($_GET['slug'] ?? ''));
            $statement = db()->prepare('SELECT id, name, slug FROM categories WHERE slug=?');
            $statement->execute([$slug]);
            $category = $statement->fetch();
            if (!$category) { http_response_code(404); render('not-found', ['title' => 'Section not found']); break; }
            $statement = db()->prepare('SELECT a.*, c.name AS category_name FROM articles a JOIN categories c ON c.id=a.category_id WHERE a.category_id=? AND a.status=? ORDER BY a.published_at DESC');
            $statement->execute([$category['id'], 'published']);
            render('category', ['title' => $category['name'], 'category' => $category, 'articles' => $statement->fetchAll()]);
            break;

        case 'article':
            $statement = db()->prepare('SELECT a.*, c.name AS category_name, c.slug AS category_slug FROM articles a JOIN categories c ON c.id=a.category_id WHERE a.id=? AND a.status=?');
            $statement->execute([(int) ($_GET['id'] ?? 0), 'published']);
            $article = $statement->fetch();
            if (!$article) { http_response_code(404); render('not-found', ['title' => 'Story not found']); break; }
            render('article', ['title' => $article['title'], 'article' => $article]);
            break;

        case 'search':
            $query = trim((string) ($_GET['q'] ?? ''));
            $statement = db()->prepare('SELECT a.*, c.name AS category_name FROM articles a JOIN categories c ON c.id=a.category_id WHERE a.status=? AND (a.title LIKE ? OR a.summary LIKE ? OR a.body LIKE ?) ORDER BY a.published_at DESC');
            $term = '%' . $query . '%';
            $statement->execute(['published', $term, $term, $term]);
            render('search', ['title' => 'Search stories', 'query' => $query, 'articles' => $statement->fetchAll()]);
            break;

        case 'login':
            $error = '';
            if ($method === 'POST') {
                verifyCsrf();
                $statement = db()->prepare('SELECT id, name, email, password_hash FROM admins WHERE email=? LIMIT 1');
                $statement->execute([strtolower(trim((string) ($_POST['email'] ?? '')))]);
                $admin = $statement->fetch();
                if ($admin && password_verify((string) ($_POST['password'] ?? ''), $admin['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['admin'] = ['id' => $admin['id'], 'name' => $admin['name'], 'email' => $admin['email']];
                    redirectTo(['page' => 'admin']);
                }
                $error = 'Email or password was not recognized.';
            }
            render('login', ['title' => 'Editor login', 'error' => $error]);
            break;

        case 'logout':
            if ($method !== 'POST') { http_response_code(405); exit('Method not allowed'); }
            verifyCsrf();
            unset($_SESSION['admin']);
            session_regenerate_id(true);
            redirectTo();

        case 'admin':
            requireAdmin();
            if ($method === 'POST' && ($_POST['action'] ?? '') === 'delete') {
                verifyCsrf();
                $statement = db()->prepare('DELETE FROM articles WHERE id=?');
                $statement->execute([(int) ($_POST['id'] ?? 0)]);
                $_SESSION['flash'] = ['type' => 'success', 'message' => 'Story deleted.'];
                redirectTo(['page' => 'admin']);
            }
            $articles = db()->query('SELECT a.id,a.title,a.status,a.published_at,c.name AS category_name FROM articles a JOIN categories c ON c.id=a.category_id ORDER BY a.updated_at DESC')->fetchAll();
            render('admin-list', ['title' => 'Editor desk', 'articles' => $articles]);
            break;

        case 'form':
            requireAdmin();
            $id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
            $statement = db()->prepare('SELECT * FROM articles WHERE id=?');
            $statement->execute([$id]);
            $article = $id ? $statement->fetch() : null;
            if ($id && !$article) { http_response_code(404); render('not-found', ['title' => 'Story not found']); break; }
            $errors = [];
            if ($method === 'POST') {
                verifyCsrf();
                $title = trim((string) ($_POST['title'] ?? ''));
                $categoryId = (int) ($_POST['category_id'] ?? 0);
                $summary = trim((string) ($_POST['summary'] ?? ''));
                $body = trim((string) ($_POST['body'] ?? ''));
                $author = trim((string) ($_POST['author_name'] ?? '')) ?: currentAdmin()['name'];
                $status = in_array($_POST['status'] ?? '', ['draft', 'published'], true) ? $_POST['status'] : 'draft';
                $featured = isset($_POST['is_featured']) ? 1 : 0;
                if (mb_strlen($title) < 8 || mb_strlen($title) > 180) $errors[] = 'Title must be 8–180 characters.';
                if ($categoryId < 1) $errors[] = 'Choose a section.';
                if (mb_strlen($summary) < 20 || mb_strlen($summary) > 500) $errors[] = 'Summary must be 20–500 characters.';
                if (mb_strlen($body) < 50) $errors[] = 'Story body must contain at least 50 characters.';
                if (mb_strlen($author) > 100) $errors[] = 'Author name must be at most 100 characters.';
                try { $newImage = storeUploadedImage($_FILES['image'] ?? []); }
                catch (RuntimeException $exception) { $newImage = null; $errors[] = $exception->getMessage(); }
                $image = $newImage ?: ($article['image'] ?? '');
                $imageAlt = trim((string) ($_POST['image_alt'] ?? ''));
                if ($newImage && $imageAlt === '') $errors[] = 'Add a short description for the uploaded image.';
                if ($image === '') $errors[] = 'Choose an article image.';
                if (!$errors) {
                    if ($id) {
                        $statement = db()->prepare('UPDATE articles SET category_id=?,title=?,summary=?,body=?,author_name=?,image=?,image_alt=?,status=?,is_featured=?,updated_at=NOW(),published_at=IF(?="published",COALESCE(published_at,NOW()),published_at) WHERE id=?');
                        $statement->execute([$categoryId,$title,$summary,$body,$author,$image,$imageAlt,$status,$featured,$status,$id]);
                        $savedId = $id;
                    } else {
                        $statement = db()->prepare('INSERT INTO articles (category_id,title,summary,body,author_name,image,image_alt,status,is_featured,published_at,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,IF(?="published",NOW(),NULL),NOW(),NOW())');
                        $statement->execute([$categoryId,$title,$summary,$body,$author,$image,$imageAlt,$status,$featured,$status]);
                        $savedId = (int) db()->lastInsertId();
                    }
                    $_SESSION['flash'] = ['type' => 'success', 'message' => $id ? 'Story updated.' : 'Story created.'];
                    redirectTo(['page' => 'admin']);
                }
                $article = array_merge($article ?? [], $_POST, ['image' => $image, 'image_alt' => $imageAlt]);
            }
            render('admin-form', ['title' => $id ? 'Edit story' : 'Add story', 'article' => $article, 'categories' => categories(), 'errors' => $errors]);
            break;

        default:
            http_response_code(404);
            render('not-found', ['title' => 'Page not found']);
    }
} catch (PDOException $exception) {
    http_response_code(503);
    render('database-error', ['title' => 'Database setup needed']);
}
