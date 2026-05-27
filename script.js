document.addEventListener('DOMContentLoaded', () => {
    const observerOptions = {
        root: null, // relative to the viewport
        rootMargin: '0px',
        threshold: 0.1 // 10% of the element must be visible
    };

    const observerCallback = (entries, observer) => {
        entries.forEach(entry => {
            // If the element is intersecting (visible)
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                // Stop observing the element once it's visible
                observer.unobserve(entry.target);
            }
        });
    };

    const observer = new IntersectionObserver(observerCallback, observerOptions);

    const hiddenElements = document.querySelectorAll('.hidden');
    hiddenElements.forEach(el => observer.observe(el));

    // Formos išsiuntimo pranešimo (Toast) logika
    const urlParams = new URLSearchParams(window.location.search);
    const status = urlParams.get('status');
    
    if (status) {
        const toast = document.getElementById('toast');
        if (status === 'success') {
            toast.textContent = 'Ačiū! Jūsų žinutė sėkmingai išsiųsta.';
        } else if (status === 'error') {
            toast.textContent = 'Atsiprašome, įvyko klaida. Bandykite dar kartą.';
            toast.style.borderLeft = '4px solid #e74c3c';
        }
        
        toast.classList.add('show-toast');
        
        // Išvalome URL adresą, kad neliktų ?status=success
        window.history.replaceState({}, document.title, window.location.pathname);
        
        // Paslepiame pranešimą po 5 sekundžių
        setTimeout(() => toast.classList.remove('show-toast'), 5000);
    }
});