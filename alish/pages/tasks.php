<!DOCTYPE html>
<html lang="az">
<head>
    <meta charset="UTF-8">
    <title>To-Do List</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<h2>To-Do List</h2>

<form method="POST">
    <input type="text" name="task" placeholder="Yeni tapşırıq əlavə et…">
    <button name="add">Əlavə et</button>
    <a href="?clear">Hamısını sil</a>
</form>

<br>
<hr>
<br>

<?php foreach ($tasks as $t): ?>
    <div>
        <span class="<?= $t['verify'] ? 'verify' : '' ?>">
            <?= htmlspecialchars($t['name']); ?>
        </span>

        <?php if ($t['verify'] == 0): ?>
            <a href="?verify=<?= $t['id']; ?>">[Bitir]</a>
        <?php else: ?>
            <a href="?undo=<?= $t['id']; ?>">[Geri al]</a>
        <?php endif; ?>

        <a href="?delete=<?= $t['id']; ?>">[Sil]</a>
    </div>
<?php endforeach; ?>

</body>
</html>