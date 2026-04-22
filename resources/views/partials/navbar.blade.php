{{-- Navbar --}}
<nav class="navbar" id="navbar">
    <div class="container navbar__inner">
        {{-- Logo --}}
        <a href="#hero" class="navbar__logo">
            <svg class="navbar__logo-icon" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="20" cy="20" r="18" stroke="url(#logoGrad)" stroke-width="2.5" fill="none"/>
                <path d="M12 26 L20 12 L28 26 Z" fill="url(#logoGrad)" opacity="0.9"/>
                <path d="M10 22 C14 18, 26 18, 30 22" stroke="#F97316" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                <defs>
                    <linearGradient id="logoGrad" x1="0" y1="0" x2="40" y2="40">
                        <stop offset="0%" stop-color="#14B8A6"/>
                        <stop offset="100%" stop-color="#0F2A52"/>
                    </linearGradient>
                </defs>
            </svg>
            <span class="navbar__logo-text">Travine<span class="navbar__logo-dot">.id</span></span>
        </a>

        {{-- Desktop Navigation --}}
        <ul class="navbar__menu" id="navMenu">
            <li><a href="#hero" class="navbar__link active">Home</a></li>
            <li><a href="#about" class="navbar__link">About</a></li>
            <li><a href="#services" class="navbar__link">Services</a></li>
            <li><a href="#portfolio" class="navbar__link">Portfolio</a></li>
            <li>
                <button class="theme-toggle" id="themeToggle" aria-label="Toggle Theme">
                    <svg class="theme-toggle__icon theme-toggle__icon--moon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg class="theme-toggle__icon theme-toggle__icon--sun" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                </button>
            </li>
            <li><a href="#contact" class="navbar__link navbar__link--cta">Contact Us</a></li>
        </ul>

        {{-- Hamburger --}}
        <button class="navbar__hamburger" id="navHamburger" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</nav>
