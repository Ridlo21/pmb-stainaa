/**
 * PMB STAINAA Portal script
 * Main Javascript logic for sticky header, smooth animations, and scroll interactions
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Sticky Navbar Effect on Scroll
    const header = document.querySelector('#header');
    const handleScroll = () => {
        if (window.scrollY > 50) {
            header.classList.add('navbar-scrolled');
        } else {
            header.classList.remove('navbar-scrolled');
        }
    };
    window.addEventListener('scroll', handleScroll);
    handleScroll(); // Trigger once on load to set correct state

    // 2. Active Link Highlighter on Scroll
    const sections = document.querySelectorAll('section');
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    
    const highlightMenu = () => {
        let scrollPosition = window.scrollY + 100;
        
        sections.forEach(section => {
            const top = section.offsetTop;
            const height = section.offsetHeight;
            const id = section.getAttribute('id');
            
            if (scrollPosition >= top && scrollPosition < top + height) {
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${id}` || link.getAttribute('href') === `index.html#${id}`) {
                        link.classList.add('active');
                    }
                });
            }
        });
        
        // Reset home link if at the very top of page
        if (window.scrollY < 100) {
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' || link.getAttribute('href') === '#home') {
                    link.classList.add('active');
                }
            });
        }
    };
    window.addEventListener('scroll', highlightMenu);
    highlightMenu();

    // 3. Smooth Scrolling for Anchor Links
    document.querySelectorAll('.scrollto').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            
            // Only handle local anchor scroll
            if (href.startsWith('#')) {
                e.preventDefault();
                const targetId = href;
                if (targetId === '#') {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                    return;
                }
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    const navbarHeight = document.querySelector('.navbar').offsetHeight;
                    window.scrollTo({
                        top: targetElement.offsetTop - navbarHeight + 10,
                        behavior: 'smooth'
                    });
                    
                    // Close offcanvas menu on mobile if open
                    const offcanvas = document.querySelector('.offcanvas.show');
                    if (offcanvas) {
                        const bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvas);
                        if (bsOffcanvas) {
                            bsOffcanvas.hide();
                        }
                    }
                }
            }
        });
    });

    // 4. Back to Top Button
    const backToTop = document.querySelector('.back-to-top');
    if (backToTop) {
        const toggleBackToTop = () => {
            if (window.scrollY > 200) {
                backToTop.classList.add('active');
            } else {
                backToTop.classList.remove('active');
            }
        };
        window.addEventListener('scroll', toggleBackToTop);
        toggleBackToTop();
        
        backToTop.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // 5. Scroll Reveal Intersection Observer
    const revealElements = document.querySelectorAll('.reveal-on-scroll');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    observer.unobserve(entry.target); // Reveal only once
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });
        
        revealElements.forEach(el => observer.observe(el));
    } else {
        // Fallback for browsers that do not support IntersectionObserver
        revealElements.forEach(el => el.classList.add('revealed'));
    }
});
