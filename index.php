<?php
// Include main.php to get pages array
include('pages/main.php');
include('pages/detail.php');

// Handle current page
$currentPage = strtolower($_GET['page'] ?? 'home');
$pageContent = $pages[$currentPage] ?? current($pages);

// Generate navigation
function generateNav($pages, $currentPage) {
    echo '<style>
    nav { background: #2c3e50; padding: 1rem; }
    nav ul { 
        list-style: none; 
        margin: 0; 
        padding: 0; 
        display: flex; 
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    nav li { 
        margin-right: 0; 
        flex: 1 0 auto;
    }
    nav a { 
        color: white; 
        text-decoration: none; 
        padding: 0.5rem 1rem;
        border-radius: 4px;
        transition: background 0.3s;
        display: block;
        text-align: center;
    }
    nav a:hover, nav .active a { 
        background: #3498db; 
    }
    
    /* Mobile styles */
    @media (max-width: 600px) {
        nav ul {
            flex-direction: column;
            gap: 0.25rem;
        }
        nav li {
            width: 100%;
        }
    }
    </style>';
    
    echo '<nav><ul>';
    
    // Always show home first
    if (isset($pages['home'])) {
        $active = ($currentPage === 'home') ? 'active' : '';
        echo "<li class='$active'><a href='?page=home'>Home</a></li>";
    }
    
    // Show other pages
    foreach (array_keys($pages) as $name) {
        if (strtolower($name) !== 'home') {
            $active = (strtolower($name) === $currentPage) ? 'active' : '';
            echo "<li class='$active'><a href='?page=$name'>$name</a></li>";
        }
    }
    echo '</ul></nav>';
}

?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($seoDetails['title']); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($seoDetails['description']); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($seoDetails['keywords']); ?>">
    <meta name="author" content="<?php echo htmlspecialchars($seoDetails['author']); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($seoDetails['og_image']); ?>">
</head>
<body>
    <?php generateNav($pages, $currentPage); ?>
    <div class="content" style="padding: 2rem;">
        <?php echo $pageContent; ?>
    </div>
</body>
</html>