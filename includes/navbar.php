<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<header class="top-navbar">
    <div class="container nav-wrapper">
        <a href="index.php" class="brand-logo">
            <div class="logo-heart">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="#D32F2F"/>
                    <path d="M4 12h4l2-4 3 8 2-4h5" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="brand-text">
                <span class="brand-title">SwiftAid</span>
                <span class="brand-tagline">အကူအညီရှာဖွေပါ • အသက်ကယ်တင်ပါ</span>
            </div>
        </a>

        <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="မီနူးဖွင့်ရန်">☰</button>

        <nav class="nav-links" id="navLinks">
            <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">ပင်မစာမျက်နှာ</a>
            <a href="about.php" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">ကျွန်ုပ်တို့အကြောင်း</a>
            <a href="emergency-guide.php" class="<?= $currentPage === 'emergency-guide.php' ? 'active' : '' ?>">အရေးပေါ်လမ်းညွှန်</a>
            <a href="contact.php" class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>">ဆက်သွယ်ရန်</a>
            <span class="lang-badge">🌐 မြန်မာ</span>
        </nav>
    </div>
</header>