document.addEventListener('DOMContentLoaded', () => {
    // Modal Handling
    const modal = document.getElementById('welcome-modal');
    const enterBtn = document.getElementById('enter-btn');
    const body = document.body;

    // Initially prevent scrolling
    body.classList.add('modal-open');

    enterBtn.addEventListener('click', () => {
        modal.classList.add('door-open');
        body.classList.remove('modal-open');

        // Wait for door to open (1s) then remove modal from DOM availability
        setTimeout(() => {
            modal.classList.add('hidden');

            // Trigger Text Pop Animation (Lovely Bounce)
            const mainTitle = document.querySelector('.khmer-hero-title');
            if (mainTitle) {
                mainTitle.classList.add('pop-text-active');
            }

            // Launch Heart Loop (Continuous)
            startHeartLoop();
        }, 1100);
    });

    function startHeartLoop() {
        // Initial Burst
        spawnBatch(30);

        // Continuous Loop: Spawn a small batch every 800ms
        setInterval(() => {
            spawnBatch(5);
        }, 800);
    }

    function spawnBatch(count) {
        const container = document.body;

        // List of Photo Srcs for flying particles
        const photoSrcs = [
            'image/photo_2026-02-04_21-43-04.jpg',
            'image/photo_2026-02-04_21-48-42.jpg',
            'image/photo_2026-02-04_21-48-33.jpg',
            'image/photo_2026-02-04_21-48-37.jpg',
            'image/photo_2026-02-04_21-48-39.jpg',
            'image/photo_2026-02-04_21-48-41.jpg',
            'image/so.jpg'
        ];

        for (let i = 0; i < count; i++) {
            // Chance to spawn a flying photo instead of a heart color
            const isPhoto = Math.random() > 0.8; // 20% chance for photo in loop to avoid clutter

            let element;

            if (isPhoto) {
                element = document.createElement('img');
                element.classList.add('flying-photo');
                // Ensure src is valid
                element.src = photoSrcs[Math.floor(Math.random() * photoSrcs.length)];
            } else {
                element = document.createElement('div');
                element.classList.add('heart');
                const colors = ['#ff4d6d', '#d4af37', '#ff8fa3', '#fff0f3', '#e01e37'];
                const randomColor = colors[Math.floor(Math.random() * colors.length)];
                element.style.background = randomColor;
            }

            // Randomize
            const startLeft = Math.random() * 100;
            const size = isPhoto ? (Math.random() * 40 + 30) : (Math.random() * 15 + 10);
            const duration = Math.random() * 3 + 5; // 5s to 8s float time
            const delay = Math.random() * 2; // Short delay variance

            element.style.left = `${startLeft}vw`;
            element.style.width = `${size}px`;
            element.style.height = `${size}px`;

            element.style.animationDuration = `${duration}s`;
            element.style.animationDelay = `${delay}s`;

            container.appendChild(element);

            // Clean up after animation finishes to prevent DOM explosion
            setTimeout(() => {
                element.remove();
            }, (duration + delay) * 1000);
        }
    }

    // Scroll Animation Observer
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, {
        threshold: 0.1
    });

    document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

    // Parallax Effect
    window.addEventListener('scroll', () => {
        const scrolled = window.scrollY;
        const heroImg = document.querySelector('.hero-img');
        if (heroImg) {
            heroImg.style.transform = `scale(1.1) translateY(${scrolled * 0.5}px)`;
        }
    });

    // Floating Petals Generator
    function createPetals() {
        const container = document.getElementById('petals-container');
        const petalCount = 20;

        for (let i = 0; i < petalCount; i++) {
            const petal = document.createElement('div');
            petal.classList.add('petal');

            // Random positioning and sizes
            const startLeft = Math.random() * 100;
            const size = Math.random() * 10 + 10;
            const duration = Math.random() * 5 + 5;
            const delay = Math.random() * 5;

            petal.style.left = `${startLeft}vw`;
            petal.style.width = `${size}px`;
            petal.style.height = `${size}px`;
            petal.style.animationDuration = `${duration}s`;
            petal.style.animationDelay = `-${delay}s`; // Start immediately at random points
            petal.style.opacity = Math.random() * 0.5 + 0.3;
            petal.style.top = '-20px'; // Start above screen

            // Custom Keyframe for falling
            petal.animate([
                { transform: `translate(0, -10vh) rotate(0deg)` },
                { transform: `translate(${Math.random() * 100 - 50}px, 110vh) rotate(${Math.random() * 360}deg)` }
            ], {
                duration: duration * 1000,
                iterations: Infinity,
                delay: -delay * 1000,
                easing: 'linear'
            });

            container.appendChild(petal);
        }
    }

    createPetals();
});

