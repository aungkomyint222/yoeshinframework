<h1>Welcome to Yoeshin Framework</h1>

<div class="framework-intro">
    <p>Yoeshin is a lightweight PHP framework designed for rapid web development with minimal setup.</p>
    
    <h2>Key Features:</h2>
    <ul>
        <li>Simple file-based routing system</li>
        <li>Automatic page scanning from /sheets directory</li>
        <li>Responsive, mobile-friendly navigation</li>
        <li>Easy content management through PHP files</li>
    </ul>
    
    <h2>Performance Test Images:</h2>
    <div class="demo-images">
        <img data-src="https://picsum.photos/id/1/400/300.webp?quality=80" alt="Demo 1" width="400" height="300">
        <img data-src="https://picsum.photos/id/2/400/300.webp?quality=80" alt="Demo 2" width="400" height="300">
        <img data-src="https://picsum.photos/id/3/400/300.webp?quality=80" alt="Demo 3" width="400" height="300">
    </div>
</div>

<style>
.framework-intro {
    max-width: 800px;
    margin: 0 auto;
    padding: 2rem;
}
.framework-intro ul {
    padding-left: 1.5rem;
}
.demo-images {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1rem;
    margin: 2rem 0;
}
.demo-images img {
    width: 100%;
    height: auto;
    border-radius: 8px;
    background: #f5f5f5;
    aspect-ratio: 4/3;
}
</style>

<p>Explore my work and get to know me better through this website.</p>
<p>Use the navigation above to browse projects or learn more about me.</p>

<script>
// Register service worker for image caching
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/yoeshinframework/sw.js')
            .then(reg => console.log('ServiceWorker registered'))
            .catch(err => console.log('ServiceWorker registration failed: ', err));
    });
}

// Lazy load images with IntersectionObserver
const lazyImages = document.querySelectorAll('img[data-src]');

if ('IntersectionObserver' in window) {
    const imgObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                imgObserver.unobserve(img);
            }
        });
    });

    lazyImages.forEach(img => imgObserver.observe(img));
} else {
    // Fallback for older browsers
    lazyImages.forEach(img => img.src = img.dataset.src);
}
</script>
