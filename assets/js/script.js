// Navbar Toggle Mobile
const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('nav-menu');

hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
});

// Close mobile menu when clicking on a link
document.querySelectorAll('.nav-link').forEach(n => n.addEventListener('click', () => {
    hamburger.classList.remove('active');
    navMenu.classList.remove('active');
}));

// Smooth Scrolling
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Navbar Background on Scroll
window.addEventListener('scroll', () => {
    const navbar = document.getElementById('navbar');
    if (window.scrollY > 100) {
        navbar.style.background = 'rgba(255, 255, 255, 0.98)';
        navbar.style.boxShadow = '0 5px 30px rgba(0,0,0,0.15)';
    } else {
        navbar.style.background = 'rgba(255, 255, 255, 0.95)';
        navbar.style.boxShadow = '0 2px 20px rgba(0,0,0,0.1)';
    }
});

// Fade In Animation on Scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
        }
    });
}, observerOptions);

// Observe elements
document.querySelectorAll('.keunggulan-item, .produk-card, .galeri-item, .tentang-content, .kontak-content').forEach(el => {
    el.classList.add('fade-in');
    observer.observe(el);
});

// Kontak Form
document.getElementById('kontakForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const nama = this.querySelector('input[type="text"]').value;
    const wa = this.querySelector('input[type="tel"]').value;
    const pesan = this.querySelector('textarea').value;
    
    const whatsappUrl = `https://wa.me/6281234567890?text=Halo%20Aluminium%20Jaya%2C%0A*Nama*%3A%20${encodeURIComponent(nama)}%0A*WA*%3A%20${encodeURIComponent(wa)}%0A*Pesan*%3A%20${encodeURIComponent(pesan)}`;
    
    window.open(whatsappUrl, '_blank');
    
    this.reset();
});

// Galeri Lightbox Effect (Simple)
document.querySelectorAll('.galeri-item').forEach(item => {
    item.addEventListener('click', function() {
        const imgSrc = this.querySelector('img').src;
        const modal = document.createElement('div');
        modal.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            cursor: pointer;
        `;
        modal.innerHTML = `
            <img src="${imgSrc}" style="max-width: 90%; max-height: 90%; border-radius: 10px;">
        `;
        document.body.appendChild(modal);
        
        modal.addEventListener('click', () => {
            document.body.removeChild(modal);
        });
    });
});