<?php
require 'db.php';

$searchParam = $_GET['category'] ?? null;      
$search      = trim((string)$searchParam);
$hasSearch   = ($searchParam !== null && $search !== '');

$msg = $_GET['msg'] ?? '';
$err = $_GET['err'] ?? '';

$result = null;

if ($hasSearch) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM books WHERE category LIKE ? ORDER BY book_id DESC");
    $like = "%{$search}%";
    mysqli_stmt_bind_param($stmt, "s", $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Library Management System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <header class="header">
      <div>
        <h1>Library Management System</h1>
        <p class="sub">Add, search, view, and delete books (PHP + MySQL)</p>
      </div>

      <div class="header-right">
        <button id="themeToggle" class="icon-btn" type="button" aria-label="Toggle dark mode" title="Toggle theme">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 18a6 6 0 1 1 0-12a6 6 0 0 1 0 12Z"></path>
            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"></path>
          </svg>
        </button>

        <div class="pill">Database: <strong>LB_DB</strong></div>
      </div>
    </header>

    <?php if ($msg): ?>
      <div class="alert success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <?php if ($err): ?>
      <div class="alert danger"><?= htmlspecialchars($err) ?></div>
    <?php endif; ?>

    <div class="grid">
     
      <section class="card">
        <h2>Add Book</h2>
        <form action="add_book.php" method="post" class="form">
          <label>
            Title
            <input type="text" name="title" placeholder="e.g., Database Systems" required maxlength="150">
          </label>

          <label>
            Author
            <input type="text" name="author" placeholder="e.g., Elmasri" required maxlength="100">
          </label>

          <label>
            Category
            <input type="text" name="category" placeholder="e.g., Education" required maxlength="50">
          </label>

          <label>
            Quantity
            <input type="number" name="quantity" min="0" value="1" required>
          </label>

          <button type="submit" class="btn primary">Add Book</button>
        </form>
      </section>

      <section class="card">
        <h2>Search by Category</h2>
        <form method="get" action="index.php" class="form">
          <label>
            Category
            <input type="text" name="category" value="<?= htmlspecialchars($search) ?>" placeholder="Type a category...">
          </label>

          <div class="row">
            <button type="submit" class="btn">Search</button>
            <a class="btn ghost" href="index.php">Clear</a>
          </div>

          <p class="hint">Books will appear only after you search.</p>
        </form>
      </section>
    </div>

    <?php if (!$hasSearch): ?>
      <section class="card table-card">
        <div class="table-head">
          <h2>Books</h2>
          <div class="count">Showing: <strong>0</strong></div>
        </div>
        <div class="empty">Search by category to display books.</div>
      </section>
    <?php else: ?>
      <section class="card table-card">
        <div class="table-head">
          <h2>Books</h2>
          <div class="count">
            Showing: <strong><?= mysqli_num_rows($result) ?></strong>
          </div>
        </div>

        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th class="num">Qty</th>
                <th class="actions">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (mysqli_num_rows($result) === 0): ?>
                <tr>
                  <td colspan="6" class="empty">No books found for “<?= htmlspecialchars($search) ?>”.</td>
                </tr>
              <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                  <tr>
                    <td><?= (int)$row['book_id'] ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['author']) ?></td>
                    <td><span class="tag"><?= htmlspecialchars($row['category']) ?></span></td>
                    <td class="num"><?= (int)$row['quantity'] ?></td>
                    <td class="actions">
                      <form action="delete_book.php" method="post"
                            onsubmit="return confirm('Delete this book?');">
                        <input type="hidden" name="book_id" value="<?= (int)$row['book_id'] ?>">
                        <input type="hidden" name="return_category" value="<?= htmlspecialchars($search) ?>">
                        <button class="btn danger" type="submit">Delete</button>
                      </form>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>
    <?php endif; ?>

    <footer class="footer">
      <span>Made By Sujal Mandal</span>
      <span class="muted">Built with HTML, PHP, MySQL</span>
    </footer>
  </div>

  <script>
    (function () {
      const key = "lms_theme";
      const body = document.body;
      const btn = document.getElementById("themeToggle");

      const saved = localStorage.getItem(key);
      if (saved === "dark" || (!saved)) body.classList.add("theme-dark");

      btn.addEventListener("click", function () {
        body.classList.toggle("theme-dark");
        localStorage.setItem(key, body.classList.contains("theme-dark") ? "dark" : "light");
      });
    })();
  </script>
</body>
</html>