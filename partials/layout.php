<?php
declare(strict_types=1);

function render_header(string $title, string $activePage): void
{
    $pages = [
        'home' => ['label' => 'Home', 'href' => 'index.php'],
        'auth' => ['label' => 'Authentication', 'href' => 'auth.php'],
        'search' => ['label' => 'Search & Book', 'href' => 'search.php'],
        'bookings' => ['label' => 'Manage Bookings', 'href' => 'bookings.php'],
        'analytics' => ['label' => 'Analytics', 'href' => 'analytics.php'],
    ];
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></title>
        <link rel="stylesheet" href="style.css?v=20260509-roompics">
    </head>
    <body>
        <header class="topbar">
            <div class="brand-wrap">
                <h1>Hotel Booking Web System</h1>
                <p>Database Systems + Internet-Based Programming Project</p>
            </div>
            <div id="sessionArea" class="session-chip"></div>
        </header>

        <nav class="main-nav">
            <ul>
                <?php foreach ($pages as $key => $page): ?>
                    <li>
                        <a href="<?php echo $page['href']; ?>" class="<?php echo $activePage === $key ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($page['label'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <main class="container">
    <?php
}

function render_footer(): void
{
    ?>
        </main>
        <footer class="site-footer">
            <p>2026 Hotel Booking Project - Department of Computer Engineering</p>
        </footer>
        <div id="toast"></div>
        <script src="script.js?v=20260509-roompics"></script>
    </body>
    </html>
    <?php
}
