// Responsive Navbar Toggle
const navToggle = document.getElementById('navToggle');
const navMenu = document.getElementById('navMenu');
navToggle.addEventListener('click', () => {
    navMenu.classList.toggle('open');
});
document.querySelectorAll('#navMenu a').forEach(link => {
    link.addEventListener('click', () => {
        navMenu.classList.remove('open');
    });
});
// Navbar active link highlight
function setActiveNav() {
    const links = document.querySelectorAll('#navMenu a');
    let fromTop = window.scrollY + 80;
    links.forEach(link => {
        let section = document.querySelector(link.hash);
        if (section && section.offsetTop <= fromTop && section.offsetTop + section.offsetHeight > fromTop) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
}
window.addEventListener('scroll', setActiveNav);
// Header background on scroll
window.addEventListener('scroll', function() {
    const header = document.getElementById('mainHeader');
    if(window.scrollY > 40) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});
// FAQ Accordion
document.querySelectorAll('.faq-question').forEach(q => {
    q.addEventListener('click', function() {
        const item = this.parentElement;
        item.classList.toggle('open');
        document.querySelectorAll('.faq-item').forEach(other => {
            if (other !== item) other.classList.remove('open');
        });
    });
});
// Newsletter form
document.getElementById('newsletterForm').addEventListener('submit', function(e) {
    e.preventDefault();
    document.getElementById('newsletterSuccess').style.display = 'block';
    setTimeout(() => {
        document.getElementById('newsletterSuccess').style.display = 'none';
        document.getElementById('newsletterEmail').value = '';
    }, 3000);
});
// Back to Top Button
const backToTop = document.getElementById('backToTop');
window.addEventListener('scroll', function() {
    if(window.scrollY > 300) {
        backToTop.style.display = 'flex';
    } else {
        backToTop.style.display = 'none';
    }
});
backToTop.addEventListener('click', function() {
    window.scrollTo({top: 0, behavior: 'smooth'});
});