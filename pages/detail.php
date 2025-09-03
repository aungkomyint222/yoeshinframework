<?php
$seoDetails = [
    'title' => 'Yoeshin Framework',
    'description' => 'Lightweight PHP framework for rapid web development',
    'keywords' => 'php, framework, yoeshin, web development',
    'author' => 'Aung Ko Myint',
    'og_image' => '/images/og-default.jpg'
];

// Page-specific overrides
$page = strtolower($_GET['page'] ?? 'home');
switch($page) {
    case 'home':
        $seoDetails['title'] = 'Home | Yoeshin Framework';
        break;
    case 'about':
        $seoDetails['title'] = 'About | Yoeshin Framework';
        $seoDetails['description'] = 'About Aung Ko Myint, full stack vibe coder';
        break;
    case 'project':
        $seoDetails['title'] = 'Project | Yoeshin Framework';
        $seoDetails['description'] = 'About Aung Ko Myint, full stack vibe coder';
        break;
    // Add more page-specific SEO as needed
}
?>