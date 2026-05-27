    <button id="back-to-top" class="back-to-top" title="Back to Top">
        <i class="fas fa-rocket"></i>
    </button>
    <footer class="main-footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>-Adeesha Your Software Developer. All rights reserved.</p>
        </div>
    </footer>
    
    <script>
        // Dark Mode Toggle
        const themeToggle = document.getElementById('theme-toggle');
        const body = document.body;
        
        // Check for saved theme preference or default to light mode
        const currentTheme = localStorage.getItem('theme') || 'light';
        body.classList.add(currentTheme + '-mode');
        
        // Update toggle button
        updateToggleIcon();

        const bgToggle = document.getElementById('background-toggle');
        const currentBackground = localStorage.getItem('backgroundStyle') || 'default';
        if (currentBackground === 'neon') {
            body.classList.add('alt-background');
        }

        updateBackgroundIcon();
        createBackgroundEffects();
        
        bgToggle.addEventListener('click', () => {
            const isNeon = body.classList.contains('alt-background');
            const newStyle = isNeon ? 'default' : 'neon';
            body.classList.toggle('alt-background', !isNeon);
            localStorage.setItem('backgroundStyle', newStyle);
            updateBackgroundIcon();
            createBackgroundEffects();
        });

        themeToggle.addEventListener('click', () => {
            const newTheme = body.classList.contains('light-mode') ? 'dark' : 'light';
            body.classList.remove('light-mode', 'dark-mode');
            body.classList.add(newTheme + '-mode');
            localStorage.setItem('theme', newTheme);
            updateToggleIcon();
            createBackgroundEffects();
        });
        
        function updateToggleIcon() {
            const isDark = body.classList.contains('dark-mode');
            themeToggle.querySelector('.fa-moon').style.display = isDark ? 'none' : 'inline';
            themeToggle.querySelector('.fa-sun').style.display = isDark ? 'inline' : 'none';
        }

        function updateBackgroundIcon() {
            const isNeon = body.classList.contains('alt-background');
            bgToggle.innerHTML = isNeon ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-layer-group"></i>';
        }

        function createBackgroundEffects() {
            const existing = document.querySelector('.background-effects');
            if (existing) {
                existing.remove();
            }
            const effectsContainer = document.createElement('div');
            effectsContainer.className = 'background-effects';
            document.body.appendChild(effectsContainer);

            if (body.classList.contains('dark-mode')) {
                for (let i = 0; i < 24; i++) {
                    const bubble = document.createElement('div');
                    bubble.className = 'bubble';
                    bubble.style.left = Math.random() * 100 + '%';
                    bubble.style.width = 8 + Math.random() * 20 + 'px';
                    bubble.style.height = 8 + Math.random() * 20 + 'px';
                    bubble.style.animationDuration = 10 + Math.random() * 12 + 's';
                    bubble.style.animationDelay = Math.random() * 6 + 's';
                    bubble.style.opacity = 0.3 + Math.random() * 0.4;
                    effectsContainer.appendChild(bubble);
                }
            } else {
                for (let i = 0; i < 12; i++) {
                    const line = document.createElement('div');
                    line.className = 'glow-line';
                    line.style.left = Math.random() * 100 + '%';
                    line.style.width = 2 + Math.random() * 4 + 'px';
                    line.style.height = 80 + Math.random() * 140 + 'px';
                    line.style.animationDuration = 10 + Math.random() * 8 + 's';
                    line.style.animationDelay = Math.random() * 6 + 's';
                    effectsContainer.appendChild(line);
                }
            }
        }
        
        // Futuristic particle effect
        function createParticles() {
            const particlesContainer = document.createElement('div');
            particlesContainer.className = 'particles';
            document.body.appendChild(particlesContainer);
            
            for (let i = 0; i < 50; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 10 + 's';
                particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
                particlesContainer.appendChild(particle);
            }
        }
        
        // Back to Top Button
        const backToTopBtn = document.getElementById('back-to-top');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopBtn.classList.add('show');
            } else {
                backToTopBtn.classList.remove('show');
            }
        });
        
        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Typing effect for headings (optional)
        function typeWriter(element, text, speed = 100) {
            let i = 0;
            element.textContent = '';
            function type() {
                if (i < text.length) {
                    element.textContent += text.charAt(i);
                    i++;
                    setTimeout(type, speed);
                }
            }
            type();
        }
        
        // Initialize futuristic features
        document.addEventListener('DOMContentLoaded', () => {
            createParticles();
            
            // Add typing effect to main headings
            const mainHeading = document.querySelector('h1');
            if (mainHeading) {
                const originalText = mainHeading.textContent;
                typeWriter(mainHeading, originalText);
            }
        });
    </script>
</body>
</html>