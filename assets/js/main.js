/**
 * Custom Blog Theme - main.js
 * Basic interactivity for header, navigation, and posts
 */

document.addEventListener('DOMContentLoaded', function() {

    // ==============================
    // Mobile menu toggle
    // ==============================
    const nav = document.querySelector('.main-navigation');
    if (nav) {
        const menuToggle = document.createElement('button');
        menuToggle.className = 'menu-toggle';
        menuToggle.innerText = 'Menu';
        nav.parentNode.insertBefore(menuToggle, nav);

        menuToggle.addEventListener('click', function() {
            nav.classList.toggle('active');
        });
    }

    // ==============================
    // Smooth scroll for anchor links
    // ==============================
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // ==============================
    // Add hover effect to posts (optional)
    // ==============================
    const posts = document.querySelectorAll('.posts-list article');
    posts.forEach(function(post) {
        post.addEventListener('mouseenter', function() {
            post.style.boxShadow = '0 6px 16px rgba(0,0,0,0.15)';
        });
        post.addEventListener('mouseleave', function() {
            post.style.boxShadow = '0 4px 12px rgba(0,0,0,0.1)';
        });
    });

    // ==============================
    // Sidebar widget toggle (optional)
    // ==============================
    const widgets = document.querySelectorAll('.widget');
    widgets.forEach(function(widget) {
        const title = widget.querySelector('.widget-title');
        if (title) {
            title.style.cursor = 'pointer';
            title.addEventListener('click', function() {
                widget.classList.toggle('collapsed');
                const content = widget.querySelector('ul, p');
                if (content) {
                    content.style.display = (content.style.display === 'none') ? 'block' : 'none';
                }
            });
        }
    });

});
