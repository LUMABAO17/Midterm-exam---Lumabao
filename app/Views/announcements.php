<!DOCTYPE html>
<html>
<head>
    <title>Announcements</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="mb-4 text-center">Latest Announcements</h2>

        <?php if (!empty($announcements) && is_array($announcements)): ?>
            <?php foreach ($announcements as $announce): ?>
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?= esc($announce['title']) ?></h5>
                        <p class="card-text"><?= esc($announce['content']) ?></p>
                        <p class="text-muted small">Posted on: <?= esc($announce['created_at']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-muted">No announcements available.</p>
        <?php endif; ?>
    </div>
</body>
</html>
