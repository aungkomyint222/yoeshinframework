<?php
// Include main.php to get pages array
include('pages/main.php');

// Handle current page
$currentPage = $_GET['page'] ?? 'Home';
$pageContent = $pages[$currentPage] ?? $pages['Home'];

// Generate navigation
function generateNav($pages, $currentPage) {
    echo '<style>
    nav { background: #2c3e50; padding: 1rem; }
    nav ul { list-style: none; margin: 0; padding: 0; display: flex; }
    nav li { margin-right: 1rem; }
    nav a { 
        color: white; 
        text-decoration: none; 
        padding: 0.5rem 1rem;
        border-radius: 4px;
        transition: background 0.3s;
    }
    nav a:hover, nav .active a { 
        background: #3498db; 
    }
    </style>';
    
    echo '<nav><ul>';
    foreach (array_keys($pages) as $name) {
        $active = ($name === $currentPage) ? 'active' : '';
        echo "<li class='$active'><a href='?page=$name'>$name</a></li>";
    }
    echo '</ul></nav>';
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>My Framework</title>
</head>
<body>
    <?php generateNav($pages, $currentPage); ?>
    <div class="content" style="padding: 2rem;">
        <?php echo $pageContent; ?>
    </div>
</body>
</html>