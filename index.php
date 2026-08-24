<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Covid Systems - COVID-19 Information & Portal Hub</title>
    <!-- Remix Icon CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Custom Scrollbar Styles */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #fafafc;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--wiras-orange);
            border-radius: 8px;
            border: 2px solid #fafafc;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--wiras-orange-hover);
        }

        * {
            scrollbar-width: thin;
            scrollbar-color: var(--wiras-orange) #fafafc;
        }

        /* ==========================================================================
           PREMIUM RESETS & VARIABLES (WIRAS THEME)
           ========================================================================== */
        :root {
            --wiras-orange: #ff4a11;
            --wiras-orange-hover: #e03e0a;
            --wiras-orange-light: #fff0eb;
            --wiras-yellow: #ffb600;
            --wiras-yellow-light: #fffcf0;
            --wiras-dark: #121824;
            --wiras-dark-light: #1f2736;
            --wiras-blue: #0c5adb;
            --wiras-blue-light: #e8f0fe;
            --wiras-green: #10b981;
            --wiras-green-light: #d1fae5;
            --wiras-danger: #ef4444;
            --wiras-danger-light: #fee2e2;

            --bg-main: #fafafc;
            --border-color: #ededf2;
            --text-main: #1f2736;
            --text-muted: #6b7280;

            --transition-smooth: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            --transition-fast: all 0.2s ease;
            --radius-lg: 24px;
            --radius-md: 16px;
            --radius-sm: 8px;

            --shadow-subtle: 0 4px 30px rgba(0, 0, 0, 0.02);
            --shadow-hover: 0 20px 40px rgba(255, 74, 17, 0.08);
            --shadow-card: 0 10px 40px rgba(0, 0, 0, 0.03);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: var(--text-main);
            overflow-x: hidden;
            line-height: 1.6;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            color: var(--wiras-dark);
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: var(--transition-fast);
        }

        /* ==========================================================================
           KEYFRAME ANIMATIONS
           ========================================================================== */
        @keyframes float-slow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(15deg); }
        }

        @keyframes float-medium {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-12px) rotate(-10deg); }
        }

        @keyframes rotate-infinite {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes pulse-soft {
            0%, 100% { transform: scale(1); opacity: 0.9; }
            50% { transform: scale(1.08); opacity: 1; }
        }

        @keyframes pulse-virus {
            0%, 100% { filter: drop-shadow(0 0 2px rgba(255, 74, 17, 0.4)); }
            50% { filter: drop-shadow(0 0 15px rgba(255, 74, 17, 0.8)); }
        }

        /* Floating background elements */
        .bg-virus {
            position: absolute;
            z-index: 1;
            pointer-events: none;
            animation: float-slow 8s ease-in-out infinite;
            opacity: 0.25;
            filter: drop-shadow(0 4px 10px rgba(0,0,0,0.05));
        }

        .bg-virus-1 { top: 12%; left: 3%; width: 100px; animation-duration: 9s; }
        .bg-virus-2 { top: 22%; right: 5%; width: 80px; animation-duration: 7s; }
        .bg-virus-3 { top: 50%; left: 2%; width: 90px; animation-duration: 11s; }
        .bg-virus-4 { top: 75%; right: 3%; width: 75px; animation-duration: 8s; }
        .bg-virus-5 { top: 92%; left: 4%; width: 85px; animation-duration: 10s; }

        /* ==========================================================================
           NAVIGATION BAR
           ========================================================================== */
        .landing-nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            z-index: 1000;
            padding: 20px 40px;
            transition: var(--transition-fast);
        }

        .nav-container {
            max-width: 1300px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 26px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--wiras-dark);
        }

        .nav-brand-dot {
            color: var(--wiras-orange);
            font-size: 32px;
            line-height: 0;
        }

        .nav-brand i {
            color: var(--wiras-orange);
            font-size: 32px;
            animation: rotate-infinite 25s linear infinite;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 30px;
            align-items: center;
        }

        .nav-menu a {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-main);
            position: relative;
            padding: 6px 0;
        }

        .nav-menu a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background-color: var(--wiras-orange);
            transition: var(--transition-fast);
            border-radius: 4px;
        }

        .nav-menu a:hover {
            color: var(--wiras-orange);
        }

        .nav-menu a:hover::after {
            width: 100%;
        }

        .btn-nav-portal {
            background-color: var(--wiras-orange);
            color: #ffffff !important;
            padding: 12px 26px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 800;
            box-shadow: 0 4px 15px rgba(255, 74, 17, 0.2);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-nav-portal:hover {
            background-color: var(--wiras-orange-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 74, 17, 0.3);
        }

        /* Navigation Toggle Button (Mobile Hamburger) */
        .nav-toggle {
            display: none;
            flex-direction: column;
            justify-content: space-between;
            width: 26px;
            height: 19px;
            background: transparent;
            border: none;
            cursor: pointer;
            z-index: 1100;
            padding: 0;
            outline: none;
        }

        .nav-toggle .hamburger-line {
            width: 100%;
            height: 2.5px;
            background-color: var(--wiras-dark);
            border-radius: 4px;
            transition: var(--transition-smooth);
        }

        .mobile-only-portal {
            display: none;
        }

        /* Mobile menu backdrop overlay */
        .nav-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background-color: rgba(0, 0, 0, 0.4);
            opacity: 0;
            pointer-events: none;
            z-index: 998;
            transition: var(--transition-fast);
            backdrop-filter: blur(4px);
        }

        .nav-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        /* ==========================================================================
           HERO SECTION
           ========================================================================== */
        .hero-section {
            padding: 160px 40px 100px 40px;
            position: relative;
            background-color: #fafafc;
            overflow: hidden;
        }

        .hero-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 40px;
            align-items: center;
            position: relative;
            z-index: 10;
        }

        .hero-badge {
            background-color: var(--wiras-orange-light);
            color: var(--wiras-orange);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 24px;
        }

        .hero-badge span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--wiras-orange);
            display: inline-block;
        }

        .hero-title {
            font-size: 58px;
            line-height: 1.1;
            margin-bottom: 24px;
            letter-spacing: -1.5px;
        }

        .hero-desc {
            font-size: 16px;
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 40px;
            max-width: 540px;
        }

        .hero-actions {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .btn-hero {
            padding: 16px 32px;
            border-radius: 30px;
            font-size: 15px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-hero-orange {
            background-color: var(--wiras-orange);
            color: #ffffff;
            box-shadow: 0 6px 20px rgba(255, 74, 17, 0.25);
        }

        .btn-hero-orange:hover {
            background-color: var(--wiras-orange-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 74, 17, 0.35);
        }

        .btn-hero-yellow {
            background-color: var(--wiras-yellow);
            color: #ffffff;
            box-shadow: 0 6px 20px rgba(255, 182, 0, 0.25);
        }

        .btn-hero-yellow:hover {
            background-color: #e0a100;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 182, 0, 0.35);
        }

        .hero-media {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .hero-shape-bg {
            position: absolute;
            bottom: -50px;
            right: -50px;
            width: 110%;
            height: 110%;
            z-index: 1;
            pointer-events: none;
        }

        .hero-svg {
            width: 100%;
            max-width: 500px;
            height: auto;
            position: relative;
            z-index: 5;
            filter: drop-shadow(0 20px 40px rgba(0,0,0,0.06));
            animation: float-slow 7s ease-in-out infinite;
        }

        /* ==========================================================================
           ABOUT SECTION (STAY SAFE)
           ========================================================================== */
        .section-padding {
            padding: 120px 40px;
            position: relative;
            background-color: #ffffff;
        }

        .about-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 0.95fr 1.05fr;
            gap: 60px;
            align-items: center;
        }

        .about-media {
            display: flex;
            justify-content: center;
            position: relative;
        }

        .about-svg {
            width: 100%;
            max-width: 440px;
            height: auto;
            animation: float-medium 6s ease-in-out infinite;
            filter: drop-shadow(0 15px 35px rgba(0,0,0,0.05));
        }

        .section-subtitle {
            color: var(--wiras-orange);
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
            display: inline-block;
        }

        .section-title {
            font-size: 42px;
            line-height: 1.15;
            margin-bottom: 24px;
            letter-spacing: -1px;
        }

        .about-text {
            font-size: 15px;
            color: var(--text-muted);
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .about-features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 40px;
        }

        .about-feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 700;
            color: var(--wiras-dark);
        }

        .about-feature-item i {
            color: var(--wiras-green);
            font-size: 20px;
            background-color: var(--wiras-green-light);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ==========================================================================
           TRANSMISSION SECTION
           ========================================================================== */
        .section-centered {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 60px auto;
        }

        .transmission-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        .transmission-card {
            background-color: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 40px 30px;
            text-align: center;
            transition: var(--transition-smooth);
            box-shadow: var(--shadow-subtle);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .transmission-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
            border-color: rgba(255, 74, 17, 0.15);
        }

        .transmission-icon-box {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background-color: var(--wiras-orange-light);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 28px;
            transition: var(--transition-smooth);
        }

        .transmission-card:hover .transmission-icon-box {
            background-color: var(--wiras-orange);
            transform: rotateY(180deg);
        }

        .transmission-icon-box svg {
            width: 50px;
            height: 50px;
            fill: var(--wiras-orange);
            transition: var(--transition-smooth);
        }

        .transmission-card:hover .transmission-icon-box svg {
            fill: #ffffff;
        }

        .transmission-card h3 {
            font-size: 20px;
            margin-bottom: 16px;
        }

        .transmission-card p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* ==========================================================================
           PROTECTION SECTION
           ========================================================================== */
        .protection-section {
            background-color: #fafafc;
        }

        .protection-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 60px;
            align-items: center;
        }

        .protection-content h2 {
            margin-bottom: 35px;
        }

        .protection-list {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .protection-item {
            background-color: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 24px;
            display: flex;
            gap: 20px;
            align-items: flex-start;
            transition: var(--transition-smooth);
            box-shadow: var(--shadow-subtle);
        }

        .protection-item:hover {
            transform: translateX(10px);
            border-color: rgba(255, 74, 17, 0.15);
            box-shadow: var(--shadow-card);
        }

        .protection-num {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background-color: var(--wiras-orange-light);
            color: var(--wiras-orange);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .protection-info h4 {
            font-size: 18px;
            margin-bottom: 6px;
        }

        .protection-info p {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        .protection-media {
            display: flex;
            justify-content: center;
        }

        .protection-svg {
            width: 100%;
            max-width: 460px;
            height: auto;
            animation: float-slow 8s ease-in-out infinite;
        }

        /* ==========================================================================
           OUTBREAK STATISTICS (COUNTERS)
           ========================================================================== */
        .outbreak-section {
            background: linear-gradient(135deg, var(--wiras-dark) 0%, #171d2b 100%);
            color: #ffffff;
            padding: 80px 40px;
        }

        .outbreak-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .outbreak-title {
            color: #ffffff !important;
            text-align: center;
            font-size: 38px;
            margin-bottom: 50px;
        }

        .outbreak-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 24px;
        }

        .outbreak-card {
            background-color: var(--wiras-dark-light);
            border-radius: var(--radius-md);
            padding: 30px;
            text-align: center;
            transition: var(--transition-smooth);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .outbreak-card:hover {
            transform: translateY(-8px);
        }

        .outbreak-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background-color: var(--border-color);
        }

        .outbreak-card.countries::after { background-color: var(--wiras-orange); }
        .outbreak-card.cases::after { background-color: var(--wiras-yellow); }
        .outbreak-card.deaths::after { background-color: var(--wiras-danger); }
        .outbreak-card.recovered::after { background-color: var(--wiras-green); }

        .outbreak-card i {
            font-size: 36px;
            margin-bottom: 18px;
        }
        .outbreak-card.countries i { color: var(--wiras-orange); }
        .outbreak-card.cases i { color: var(--wiras-yellow); }
        .outbreak-card.deaths i { color: var(--wiras-danger); }
        .outbreak-card.recovered i { color: var(--wiras-green); }

        .outbreak-card h3 {
            font-size: 36px;
            color: #ffffff;
            margin-bottom: 6px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 800;
        }

        .outbreak-card p {
            font-size: 13px;
            color: #94a3b8;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ==========================================================================
           SYMPTOMS SECTION
           ========================================================================== */
        .symptoms-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 60px;
            align-items: center;
        }

        .symptoms-content h2 {
            margin-bottom: 20px;
        }

        .symptoms-intro {
            font-size: 15px;
            color: var(--text-muted);
            margin-bottom: 35px;
            line-height: 1.7;
        }

        .symptoms-list-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .symptom-item {
            background-color: #fafafc;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: var(--transition-smooth);
        }

        .symptom-item:hover {
            background-color: #ffffff;
            border-color: rgba(255, 74, 17, 0.15);
            box-shadow: var(--shadow-card);
            transform: scale(1.03);
        }

        .symptom-item-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background-color: var(--wiras-orange-light);
            color: var(--wiras-orange);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .symptom-item-text h4 {
            font-size: 15px;
            font-weight: 800;
        }

        .symptoms-media {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .symptoms-svg {
            width: 100%;
            max-width: 380px;
            height: auto;
            animation: float-medium 6s ease-in-out infinite;
        }

        .lungs-pulse-node {
            animation: pulse-soft 3s ease-in-out infinite;
            transform-origin: center;
        }

        /* ==========================================================================
           PREVENTION WHEEL SECTION (CIRCULAR DISPLAY)
           ========================================================================== */
        .prevention-section {
            background-color: #f8dac3;
        }

        .prevention-wheel-container {
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .wheel-layout {
            position: relative;
            width: 100%;
            max-width: 1000px;
            height: 650px;
            margin: 40px auto 0 auto;
        }

        .wheel-bg-blob {
            position: absolute;
            width: 360px;
            height: 420px;
            background-color: #ffdcd0;
            left: 50%;
            top: 52%;
            transform: translate(-50%, -50%);
            z-index: 1;
            pointer-events: none;
        }

        .wheel-center-img {
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            height: 520px;
            width: auto;
            z-index: 2;
            pointer-events: none;
            clip-path: inset(5px round 38px);
        }

        .wheel-node {
            position: absolute;
            z-index: 5;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            width: 160px;
            transition: var(--transition-smooth);
        }

        .wheel-node-badge {
            width: 86px;
            height: 86px;
            border-radius: 50%;
            background-color: var(--wiras-orange);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            box-shadow: 0 8px 24px rgba(255, 74, 17, 0.32);
            transition: var(--transition-smooth);
            border: 2px solid #ffffff;
        }

        .wheel-node:hover .wheel-node-badge {
            transform: scale(1.12);
            box-shadow: 0 12px 30px rgba(255, 74, 17, 0.5);
        }

        .wheel-node-label {
            font-size: 11px;
            font-weight: 800;
            color: var(--wiras-dark);
            text-transform: uppercase;
            margin-top: 12px;
            letter-spacing: 0.5px;
            line-height: 1.3;
        }

        /* Circular coordinates around center girl */
        .node-top-left-pos { top: 8%; left: 16%; }
        .node-top-right-pos { top: 8%; right: 16%; }
        .node-mid-left-pos { top: 40%; left: 6%; }
        .node-mid-right-pos { top: 40%; right: 6%; }
        .node-bot-left-pos { bottom: 8%; left: 16%; }
        .node-bot-right-pos { bottom: 8%; right: 16%; }

        /* ==========================================================================
           CTA HOTLINE FOOTER SECTION
           ========================================================================== */
        /* ==========================================================================
           CTA ORANGE BANNER
           ========================================================================== */
        .cta-banner-section {
            padding: 50px 20px;
            background-color: #ffffff;
        }

        .cta-banner-container {
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
        }

        .cta-orange-box {
            background: linear-gradient(135deg, var(--wiras-orange) 0%, #ff8c00 100%);
            border-radius: 40px;
            padding: 60px 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #ffffff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(255, 74, 17, 0.15);
        }

        .cta-orange-box h2 {
            font-size: 36px;
            color: #ffffff;
            font-weight: 800;
            line-height: 1.25;
            position: relative;
            z-index: 10;
        }

        .btn-cta-banner {
            background-color: #ffffff;
            color: var(--wiras-orange);
            padding: 18px 36px;
            border-radius: 50px;
            font-weight: 800;
            font-size: 15px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            transition: var(--transition-smooth);
            border: none;
            cursor: pointer;
            z-index: 10;
            white-space: nowrap;
        }

        .btn-cta-banner:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
            background-color: #f8fafc;
        }

        .cta-banner-deco {
            position: absolute;
            right: 0px;
            top: 0px;
            height: 100%;
            opacity: 0.15;
            pointer-events: none;
            z-index: 1;
        }

        /* ==========================================================================
           4-COLUMN FOOTER
           ========================================================================== */
        .wiras-footer {
            background-color: #ffffff;
            padding: 85px 40px 40px 40px;
            border-top: 1px solid var(--border-color);
        }

        .footer-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.2fr 0.8fr 0.8fr 1.2fr;
            gap: 40px;
            padding-bottom: 50px;
        }

        .footer-col h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--wiras-dark);
            margin-bottom: 24px;
            position: relative;
        }

        .footer-col h3::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 30px;
            height: 3px;
            background-color: var(--wiras-orange);
            border-radius: 2px;
        }

        .footer-col p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .footer-socials {
            display: flex;
            gap: 10px;
        }

        .social-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            font-size: 16px;
            transition: var(--transition-fast);
        }

        .social-icon-btn:hover {
            background-color: var(--wiras-orange);
            color: #ffffff;
            border-color: var(--wiras-orange);
            transform: translateY(-2px);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            font-size: 14px;
            color: var(--text-muted);
            transition: var(--transition-fast);
        }

        .footer-links a:hover {
            color: var(--wiras-orange);
            padding-left: 4px;
        }

        .footer-contact-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            margin-bottom: 16px;
            font-size: 14px;
            color: var(--text-muted);
        }

        .footer-contact-item i {
            color: var(--wiras-orange);
            font-size: 18px;
            margin-top: 2px;
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 0 auto;
            border-top: 1px solid var(--border-color);
            padding-top: 30px;
            text-align: center;
        }

        .footer-bottom p {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* ==========================================================================
           RESPONSIVE STYLING RULES
           ========================================================================== */
        @media (max-width: 992px) {
            .landing-nav {
                padding: 15px 20px;
            }
            
            .landing-nav .btn-nav-portal {
                display: none;
            }

            .nav-toggle {
                display: flex;
            }

            .nav-menu {
                position: fixed;
                top: 0;
                right: -100%;
                width: 300px;
                height: 100vh;
                background-color: #ffffff;
                box-shadow: -10px 0 30px rgba(0, 0, 0, 0.08);
                flex-direction: column;
                justify-content: flex-start;
                align-items: stretch;
                padding: 90px 30px 45px 30px;
                gap: 15px;
                transition: var(--transition-smooth);
                z-index: 1000;
                overflow-y: auto;
            }

            .nav-menu.active {
                right: 0;
            }

            .nav-menu li {
                width: 100%;
            }

            .nav-menu a {
                font-size: 16px;
                display: block;
                padding: 12px 16px;
                width: 100%;
                border-radius: var(--radius-sm);
                transition: var(--transition-fast);
            }
            
            .nav-menu a:hover {
                background-color: var(--wiras-orange-light);
                color: var(--wiras-orange);
            }

            .mobile-only-portal {
                display: block;
                margin-top: 15px;
                width: 100%;
            }

            .btn-mobile-portal {
                background-color: var(--wiras-orange) !important;
                color: #ffffff !important;
                text-align: center;
                font-weight: 800;
                border-radius: 30px !important;
                padding: 12px 20px !important;
                display: flex !important;
                align-items: center;
                justify-content: center;
                gap: 8px;
            }

            .btn-mobile-portal:hover {
                background-color: var(--wiras-orange-hover) !important;
            }

            /* Hamburger Active Animation */
            .nav-toggle.active .hamburger-line:nth-child(1) {
                transform: translateY(8.5px) rotate(45deg);
            }
            
            .nav-toggle.active .hamburger-line:nth-child(2) {
                opacity: 0;
            }
            
            .nav-toggle.active .hamburger-line:nth-child(3) {
                transform: translateY(-8px) rotate(-45deg);
            }
            .hero-container {
                grid-template-columns: 1fr;
                text-align: center;
                padding-top: 40px;
            }
            .hero-title {
                font-size: 40px;
            }
            .hero-desc {
                margin: 0 auto 30px auto;
            }
            .hero-actions {
                justify-content: center;
            }
            .about-container, .protection-container, .symptoms-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .about-media, .protection-media, .symptoms-media {
                order: -1;
            }
            .wheel-layout {
                height: auto;
                min-height: auto;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 30px;
                padding-bottom: 40px;
            }
            .wheel-bg-blob {
                display: none;
            }
            .wheel-center-img {
                position: relative;
                bottom: auto;
                left: auto;
                transform: none;
                height: 380px;
                order: -1;
                clip-path: inset(5px round 38px);
            }
            .wheel-node {
                position: static;
                width: 100%;
                max-width: 280px;
                flex-direction: row;
                gap: 16px;
                text-align: left;
                background-color: #ffffff;
                padding: 16px 20px;
                border-radius: var(--radius-md);
                border: 1px solid var(--border-color);
                box-shadow: var(--shadow-subtle);
            }
            .wheel-node-badge {
                width: 54px;
                height: 54px;
                font-size: 22px;
                flex-shrink: 0;
                box-shadow: none;
            }
            .wheel-node-label {
                margin-top: 0;
                font-size: 12px;
            }
            .section-title {
                font-size: 32px;
            }
            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 30px;
            }
            .cta-orange-box {
                flex-direction: column;
                text-align: center;
                gap: 30px;
                padding: 40px 30px;
            }
            .cta-orange-box h2 {
                font-size: 26px;
            }
        }
        @media (max-width: 600px) {
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            .about-features, .symptoms-list-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- Rotating background virus assets for premium depth -->
    <svg class="bg-virus bg-virus-1" viewBox="0 0 100 100">
        <circle cx="50" cy="50" r="22" fill="#ff4a11" class="lungs-pulse-node" opacity="0.6"/>
        <path d="M50 15v13M50 72v13M15 50h13M72 50h13M25 25l9 9M66 66l9 9M75 25l-9 9M25 75l9-9" stroke="#ff4a11" stroke-width="4" stroke-linecap="round"/>
        <circle cx="50" cy="15" r="4" fill="#ff4a11"/>
        <circle cx="50" cy="85" r="4" fill="#ff4a11"/>
        <circle cx="15" cy="50" r="4" fill="#ff4a11"/>
        <circle cx="85" cy="50" r="4" fill="#ff4a11"/>
        <circle cx="25" cy="25" r="4" fill="#ff4a11"/>
        <circle cx="75" cy="75" r="4" fill="#ff4a11"/>
        <circle cx="75" cy="25" r="4" fill="#ff4a11"/>
        <circle cx="25" cy="75" r="4" fill="#ff4a11"/>
    </svg>

    <svg class="bg-virus bg-virus-2" viewBox="0 0 100 100">
        <circle cx="50" cy="50" r="22" fill="#ffb600" class="lungs-pulse-node" opacity="0.6"/>
        <path d="M50 15v13M50 72v13M15 50h13M72 50h13M25 25l9 9M66 66l9 9M75 25l-9 9M25 75l9-9" stroke="#ffb600" stroke-width="4" stroke-linecap="round"/>
        <circle cx="50" cy="15" r="4" fill="#ffb600"/>
        <circle cx="50" cy="85" r="4" fill="#ffb600"/>
        <circle cx="15" cy="50" r="4" fill="#ffb600"/>
        <circle cx="85" cy="50" r="4" fill="#ffb600"/>
    </svg>

    <svg class="bg-virus bg-virus-3" viewBox="0 0 100 100">
        <circle cx="50" cy="50" r="22" fill="#ff4a11" class="lungs-pulse-node" opacity="0.5"/>
        <path d="M50 15v13M50 72v13M15 50h13M72 50h13M25 25l9 9M66 66l9 9" stroke="#ff4a11" stroke-width="4" stroke-linecap="round"/>
        <circle cx="50" cy="15" r="4" fill="#ff4a11"/>
        <circle cx="50" cy="85" r="4" fill="#ff4a11"/>
    </svg>

    <!-- Sticky Navigation -->
    <nav class="landing-nav">
        <div class="nav-container">
            <a href="index.php" class="nav-brand">
                <i class="ri-virus-line"></i>
                <span>Covid Systems<span class="nav-brand-dot">.</span></span>
            </a>

            <ul class="nav-menu" id="nav-menu">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#transmission">Transmission</a></li>
                <li><a href="#protection">Protection</a></li>
                <li><a href="#symptoms">Symptoms</a></li>
                <li><a href="#prevention">Prevention</a></li>
                <li class="mobile-only-portal"><a href="portals.php" class="btn-mobile-portal"><i class="ri-dashboard-fill"></i> Access Portal Hub</a></li>
            </ul>

            <a href="portals.php" class="btn-nav-portal">
                <i class="ri-dashboard-fill"></i> Access Portal Hub
            </a>

            <button class="nav-toggle" id="nav-toggle" aria-label="Toggle Menu">
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </button>
        </div>
    </nav>
    <div class="nav-overlay" id="nav-overlay"></div>

    <!-- Hero Section -->
    <header id="home" class="hero-section">
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-badge">
                    <span></span> Covid-19 Information Center
                </div>
                <h1 class="hero-title">Unified Portal for COVID-19 Health Services</h1>
                <p class="hero-desc">
                    Access up-to-date guidelines on symptoms, prevention techniques, and recovery support. Connect securely with accredited healthcare providers to schedule testing or record vaccination dosages.
                </p>
                <div class="hero-actions">
                    <a href="portals.php" class="btn-hero btn-hero-orange">
                        <i class="ri-calendar-check-fill"></i> Access Portal Hub
                    </a>
                    <a href="#about" class="btn-hero btn-hero-yellow">
                        <i class="ri-heart-pulse-fill"></i> Read Guidelines
                    </a>
                </div>
            </div>

            <div class="hero-media">
                <!-- Custom Isometric Hospital & Medicine Vector Graphic (exceeds static screenshots) -->
                <svg class="hero-svg" viewBox="0 0 500 500" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Isometric Grid Base shadow -->
                    <ellipse cx="250" cy="380" rx="200" ry="60" fill="rgba(0,0,0,0.04)" />
                    
                    <!-- Isometric hospital block building -->
                    <!-- Left Wall Shaded -->
                    <polygon points="140,240 240,290 240,380 140,330" fill="#0c5adb" />
                    <!-- Right Wall -->
                    <polygon points="240,290 340,240 340,330 240,380" fill="#2563eb" />
                    <!-- Top Roof -->
                    <polygon points="140,240 240,190 340,240 240,290" fill="#3b82f6" />
                    
                    <!-- Windows Left Wall -->
                    <polygon points="160,265 180,275 180,295 160,285" fill="#fef08a" opacity="0.95" />
                    <polygon points="200,285 220,295 220,315 200,305" fill="#ffffff" opacity="0.8" />
                    <polygon points="160,300 180,310 180,330 160,320" fill="#ffffff" opacity="0.8" />
                    
                    <!-- Windows Right Wall -->
                    <polygon points="260,295 280,285 280,305 260,315" fill="#fef08a" opacity="0.95" />
                    <polygon points="300,275 320,265 320,285 300,295" fill="#ffffff" opacity="0.8" />
                    <polygon points="260,330 280,320 280,340 260,350" fill="#fef08a" opacity="0.95" />
                    
                    <!-- Cross on Hospital Roof -->
                    <!-- Vert Block -->
                    <polygon points="230,170 250,160 250,210 230,220" fill="#ffb600" />
                    <polygon points="250,160 270,170 270,220 250,210" fill="#ffd15c" />
                    <!-- Horiz Block -->
                    <polygon points="210,180 290,140 290,160 210,200" fill="#ff9e00" opacity="0.9"/>
                    
                    <!-- Floating Laboratory Beaker -->
                    <g transform="translate(80, 290)">
                        <ellipse cx="40" cy="70" rx="35" ry="15" fill="rgba(0,0,0,0.06)" />
                        <!-- Flask structure -->
                        <polygon points="25,20 55,20 70,60 10,60" fill="rgba(14,165,233,0.15)" stroke="#0ea5e9" stroke-width="3" />
                        <rect x="25" y="5" width="30" height="15" fill="rgba(14,165,233,0.15)" stroke="#0ea5e9" stroke-width="3" />
                        <!-- Fluid inside -->
                        <polygon points="17,45 63,45 70,60 10,60" fill="var(--wiras-orange)" opacity="0.75" />
                        <ellipse cx="40" cy="45" rx="23" ry="5" fill="#ff7447" />
                        <circle cx="30" cy="30" r="3" fill="#ffffff" opacity="0.7" />
                    </g>
                    
                    <!-- Floating Syringe and Vaccine vial -->
                    <g transform="translate(320, 270) rotate(-15)">
                        <!-- Vial -->
                        <rect x="5" y="40" width="30" height="50" rx="5" fill="#f1f5f9" stroke="#94a3b8" stroke-width="3" />
                        <rect x="10" y="30" width="20" height="10" fill="#cbd5e1" stroke="#94a3b8" stroke-width="3" />
                        <rect x="5" y="55" width="30" height="20" fill="var(--wiras-orange)" opacity="0.8" />
                        
                        <!-- Syringe -->
                        <line x1="-50" y1="20" x2="30" y2="20" stroke="#64748b" stroke-width="5" stroke-linecap="round" />
                        <rect x="-35" y="10" width="55" height="20" rx="2" fill="rgba(14, 165, 233, 0.15)" stroke="#0ea5e9" stroke-width="3" />
                        <line x1="-50" y1="20" x2="-70" y2="20" stroke="#e2e8f0" stroke-width="6" />
                        <polygon points="30,20 45,17 45,23" fill="#94a3b8" />
                    </g>

                    <!-- Virus Core with pulsing drop-shadow -->
                    <g class="lungs-pulse-node" transform="translate(240, 100)">
                        <circle cx="30" cy="30" r="16" fill="var(--wiras-orange)"/>
                        <path d="M30 4v10M30 46v10M4 30h10M46 30h10" stroke="var(--wiras-orange)" stroke-width="4" stroke-linecap="round"/>
                        <circle cx="30" cy="4" r="3" fill="var(--wiras-orange)"/>
                        <circle cx="30" cy="56" r="3" fill="var(--wiras-orange)"/>
                        <circle cx="4" cy="30" r="3" fill="var(--wiras-orange)"/>
                        <circle cx="56" cy="30" r="3" fill="var(--wiras-orange)"/>
                    </g>
                </svg>
            </div>
        </div>
    </header>

    <!-- About Section -->
    <section id="about" class="section-padding">
        <div class="about-container">
            <div class="about-media">
                <!-- Person wearing mask graphic with leaf elements -->
                <svg class="about-svg" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="200" cy="200" r="150" fill="var(--wiras-orange-light)"/>
                    <!-- Leaf graphics -->
                    <path d="M70 280c40-30 80 10 90 40-30 20-80-10-90-40z" fill="#f87171" opacity="0.6"/>
                    <path d="M310 250c30-40-10-80-40-90-20 30 10 80 40 90z" fill="#f87171" opacity="0.5"/>
                    
                    <!-- Head & Body outline of character -->
                    <path d="M140 320c0-60 40-70 60-70s60 10 60 70" fill="var(--wiras-dark)" />
                    <circle cx="200" cy="200" r="50" fill="#fca5a5" />
                    <!-- Hair -->
                    <path d="M150 200c0-30 15-55 50-55s50 25 50 55" fill="#b91c1c" />
                    
                    <!-- Face Mask blue -->
                    <path d="M170 205c0 0 15 25 30 25s30-25 30-25l-5-15h-50z" fill="#0ea5e9" />
                    <line x1="170" y1="205" x2="152" y2="195" stroke="#e2e8f0" stroke-width="2" />
                    <line x1="230" y1="205" x2="248" y2="195" stroke="#e2e8f0" stroke-width="2" />
                    
                    <!-- Closed Eyes -->
                    <path d="M180 185c5 5 10 0 10 0" stroke="var(--wiras-dark)" stroke-width="3" stroke-linecap="round"/>
                    <path d="M210 185c5 5 10 0 10 0" stroke="var(--wiras-dark)" stroke-width="3" stroke-linecap="round"/>

                    <!-- Floating floating virus nodes -->
                    <circle cx="90" cy="140" r="10" fill="var(--wiras-orange)"/>
                    <circle cx="300" cy="110" r="8" fill="var(--wiras-yellow)"/>
                </svg>
            </div>

            <div class="about-content">
                <span class="section-subtitle">Stay Safe</span>
                <h2 class="section-title">What You Should Know About COVID-19</h2>
                <p class="about-text">
                    COVID-19 is a highly contagious infectious disease caused by the SARS-CoV-2 virus. Most people who fall sick experience mild to moderate respiratory symptoms and recover without requiring special hospitalization treatments. However, older individuals and those with underlying medical conditions are at higher risk of developing severe illness.
                </p>
                
                <div class="about-features">
                    <div class="about-feature-item">
                        <i class="ri-check-line"></i> Scientific Guidelines
                    </div>
                    <div class="about-feature-item">
                        <i class="ri-check-line"></i> Verified Immunizations
                    </div>
                    <div class="about-feature-item">
                        <i class="ri-check-line"></i> Real-time PCR testing
                    </div>
                    <div class="about-feature-item">
                        <i class="ri-check-line"></i> Accredited Hospitals
                    </div>
                </div>

                <a href="#transmission" class="btn-hero btn-hero-orange">
                    Read Guidelines
                </a>
            </div>
        </div>
    </section>

    <!-- Transmission Section -->
    <section id="transmission" class="section-padding" style="background-color: #fafafc; border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color);">
        <div class="section-centered">
            <span class="section-subtitle">Transmission</span>
            <h2 class="section-title">How COVID-19 Spreads</h2>
            <p style="color: var(--text-muted);">Understanding the primary channels of viral transmission helps you adopt safe protective habits.</p>
        </div>

        <div class="transmission-grid">
            <!-- Card 1 -->
            <div class="transmission-card">
                <div class="transmission-icon-box">
                    <!-- Coughing Person Vector -->
                    <svg viewBox="0 0 64 64">
                        <circle cx="32" cy="22" r="12"/>
                        <path d="M12 52c0-10 10-14 20-14s20 4 20 14" />
                        <path d="M42 22h10M46 16l8 4M46 28l8-4" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                </div>
                <h3>Air Droplets</h3>
                <p>Released when an infected person coughs, sneezes, talks, or breathes. These droplets can be inhaled by people nearby.</p>
            </div>

            <!-- Card 2 -->
            <div class="transmission-card">
                <div class="transmission-icon-box">
                    <!-- Close Contact Vector -->
                    <svg viewBox="0 0 64 64">
                        <circle cx="20" cy="22" r="9"/>
                        <path d="M6 46c0-8 8-10 14-10s14 2 14 10" />
                        <circle cx="44" cy="22" r="9"/>
                        <path d="M30 46c0-8 8-10 14-10s14 2 14 10" />
                    </g>
                    </svg>
                </div>
                <h3>Close Contact</h3>
                <p>Interacting closely with infected individuals, such as shaking hands, hugging, or sharing close indoor spaces for long durations.</p>
            </div>

            <!-- Card 3 -->
            <div class="transmission-card">
                <div class="transmission-icon-box">
                    <!-- Contaminated surface Vector -->
                    <svg viewBox="0 0 64 64">
                        <rect x="12" y="38" width="40" height="18" rx="2" />
                        <ellipse cx="32" cy="22" rx="14" ry="6" />
                        <line x1="32" y1="28" x2="32" y2="38" stroke-width="4"/>
                    </svg>
                </div>
                <h3>Contaminated Objects</h3>
                <p>Touching contaminated surfaces or objects, then touching your own mouth, nose, or eyes before washing your hands.</p>
            </div>
        </div>
    </section>

    <!-- Protection Section -->
    <section id="protection" class="section-padding">
        <div class="protection-container">
            <div class="protection-content">
                <span class="section-subtitle">Protection</span>
                <h2 class="section-title">Protect Yourself From COVID-19</h2>
                
                <div class="protection-list">
                    <!-- Item 1 -->
                    <div class="protection-item">
                        <div class="protection-num">01</div>
                        <div class="protection-info">
                            <h4>Wash Your Hands Frequently</h4>
                            <p>Clean hands regularly with soap and water for at least 20 seconds or apply alcohol-based sanitizing gels.</p>
                        </div>
                    </div>

                    <!-- Item 2 -->
                    <div class="protection-item">
                        <div class="protection-num">02</div>
                        <div class="protection-info">
                            <h4>Wear a Protective Mask</h4>
                            <p>Cover your nose and mouth with clinical-grade masks to restrict droplet inhalation and transmission.</p>
                        </div>
                    </div>

                    <!-- Item 3 -->
                    <div class="protection-item">
                        <div class="protection-num">03</div>
                        <div class="protection-info">
                            <h4>Avoid Direct Contact</h4>
                            <p>Maintain safe distances (6 feet) and limit physical greetings such as handshakes or hugs.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="protection-media">
                <!-- Shield Vector illustration blocking virus particles -->
                <svg class="protection-svg" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="200" cy="200" r="140" fill="var(--wiras-blue-light)" />
                    <!-- Shield -->
                    <path d="M150 120c40-10 80-10 100 0v80c0 50-40 80-100 100c-60-20-100-50-100-100v-80z" fill="var(--wiras-blue)" />
                    <path d="M150 120c40-10 80-10 100 0v80c0 50-40 80-100 100z" fill="#2563eb" opacity="0.8"/>
                    
                    <!-- Lock Icon on Shield -->
                    <rect x="180" y="190" width="40" height="30" rx="5" fill="#ffffff" />
                    <path d="M190 190v-12c0-6 4-10 10-10s10 4 10 10v12" stroke="#ffffff" stroke-width="4" fill="none" />
                    
                    <!-- Doctor behind shield -->
                    <circle cx="200" cy="80" r="24" fill="#fca5a5" />
                    <path d="M200 80c0-10-10-10-12-10" stroke="var(--wiras-dark)" stroke-width="2" />
                    <rect x="190" y="74" width="20" height="10" fill="#0ea5e9" />
                    
                    <!-- Bouncing Virus cores getting blocked -->
                    <g transform="translate(60, 160)" class="lungs-pulse-node">
                        <circle cx="15" cy="15" r="12" fill="var(--wiras-orange)"/>
                        <line x1="15" y1="0" x2="15" y2="30" stroke="var(--wiras-orange)" stroke-width="3"/>
                        <line x1="0" y1="15" x2="30" y2="15" stroke="var(--wiras-orange)" stroke-width="3"/>
                    </g>
                    <g transform="translate(300, 200)">
                        <circle cx="15" cy="15" r="10" fill="var(--wiras-orange)"/>
                    </g>
                </svg>
            </div>
        </div>
    </section>

    <!-- Outbreak Statistics -->
    <section class="outbreak-section">
        <div class="outbreak-container">
            <h2 class="outbreak-title">COVID-19 Outbreak Global Statistics</h2>
            
            <div class="outbreak-grid">
                <!-- Pill 1 -->
                <div class="outbreak-card countries">
                    <i class="ri-global-line"></i>
                    <h3>187+</h3>
                    <p>Total Countries Affected</p>
                </div>

                <!-- Pill 2 -->
                <div class="outbreak-card cases">
                    <i class="ri-virus-fill"></i>
                    <h3>680,240,119</h3>
                    <p>Confirmed Cases</p>
                </div>

                <!-- Pill 3 -->
                <div class="outbreak-card deaths">
                    <i class="ri-heart-pulse-fill"></i>
                    <h3>6,881,104</h3>
                    <p>Global Deaths</p>
                </div>

                <!-- Pill 4 -->
                <div class="outbreak-card recovered">
                    <i class="ri-checkbox-circle-fill"></i>
                    <h3>653,101,482</h3>
                    <p>Recovered Patients</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Symptoms Section -->
    <section id="symptoms" class="section-padding">
        <div class="symptoms-container">
            <div class="symptoms-content">
                <span class="section-subtitle">Symptoms</span>
                <h2 class="section-title">Common COVID-19 Symptoms</h2>
                <p class="symptoms-intro">
                    Symptoms can vary from mild reactions to serious respiratory problems. If you experience indicators, isolate immediately and schedule diagnostics.
                </p>

                <div class="symptoms-list-grid">
                    <div class="symptom-item">
                        <div class="symptom-item-icon"><i class="ri-alert-fill"></i></div>
                        <div class="symptom-item-text">
                            <h4>Dry Cough</h4>
                            <p style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Persistent tickling cough</p>
                        </div>
                    </div>

                    <div class="symptom-item">
                        <div class="symptom-item-icon"><i class="ri-temp-hot-fill"></i></div>
                        <div class="symptom-item-text">
                            <h4>Hot Fever</h4>
                            <p style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">High temperature spikes</p>
                        </div>
                    </div>

                    <div class="symptom-item">
                        <div class="symptom-item-icon"><i class="ri-heart-pulse-fill"></i></div>
                        <div class="symptom-item-text">
                            <h4>Shortness of Breath</h4>
                            <p style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Difficulty in breathing</p>
                        </div>
                    </div>

                    <div class="symptom-item">
                        <div class="symptom-item-icon"><i class="ri-body-scan-fill"></i></div>
                        <div class="symptom-item-text">
                            <h4>Tiredness & Fatigue</h4>
                            <p style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Physical energy depletion</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="symptoms-media">
                <!-- Human Lungs Graphic with overlaid active virus nodes -->
                <svg class="symptoms-svg" viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Trachea -->
                    <path d="M200 60v60m-10-60h20m-20 20h20m-20 20h20" stroke="var(--wiras-dark)" stroke-width="6" stroke-linecap="round" />
                    <!-- Left Bronchus -->
                    <path d="M197 120c-20 20-40 20-50 40" stroke="var(--wiras-dark)" stroke-width="5" stroke-linecap="round" />
                    <!-- Right Bronchus -->
                    <path d="M203 120c20 20 40 20 50 40" stroke="var(--wiras-dark)" stroke-width="5" stroke-linecap="round" />
                    
                    <!-- Left Lung outline -->
                    <path d="M190 130c-50-20-110 20-110 90c0 60 40 90 90 90c20 0 30-20 30-40v-100z" fill="#fda4af" opacity="0.8" />
                    <!-- Right Lung outline -->
                    <path d="M210 130c50-20 110 20 110 90c0 60-40 90-90 90c-20 0-30-20-30-40v-100z" fill="#fda4af" opacity="0.8" />

                    <!-- Active pulsing virus cells on Lungs -->
                    <g transform="translate(100, 200)" class="lungs-pulse-node">
                        <circle cx="15" cy="15" r="10" fill="var(--wiras-orange)"/>
                        <line x1="15" y1="0" x2="15" y2="30" stroke="var(--wiras-orange)" stroke-width="2"/>
                        <line x1="0" y1="15" x2="30" y2="15" stroke="var(--wiras-orange)" stroke-width="2"/>
                    </g>
                    
                    <g transform="translate(250, 230)" class="lungs-pulse-node" style="animation-delay: 1.5s;">
                        <circle cx="15" cy="15" r="12" fill="var(--wiras-orange)"/>
                        <line x1="15" y1="0" x2="15" y2="30" stroke="var(--wiras-orange)" stroke-width="2"/>
                        <line x1="0" y1="15" x2="30" y2="15" stroke="var(--wiras-orange)" stroke-width="2"/>
                    </g>
                </svg>
            </div>
        </div>
    </section>

    <!-- Prevention Circular Section -->
    <section id="prevention" class="section-padding prevention-section">
        <div class="section-centered">
            <span class="section-subtitle">Prevention</span>
            <h2 class="section-title">Stay Safe From COVID-19</h2>
            <p style="color: var(--text-muted);">Strictly follow these safety standards defined by healthcare organizations to block the virus chain.</p>
        </div>

        <div class="prevention-wheel-container">
            <div class="wheel-layout">
                <!-- Peach abstract background blob -->
                <div class="wheel-bg-blob"></div>

                <!-- Central sick girl image -->
                <img src="assets/images/sick.png" alt="Stay Safe from Covid-19" class="wheel-center-img">

                <!-- 6 Circular Positioning nodes -->
                <div class="wheel-node node-top-left-pos">
                    <div class="wheel-node-badge"><i class="ri-user-smile-line"></i></div>
                    <div class="wheel-node-label">Wear a Face Mask</div>
                </div>

                <div class="wheel-node node-top-right-pos">
                    <div class="wheel-node-badge"><i class="ri-group-line"></i></div>
                    <div class="wheel-node-label">Social Distancing</div>
                </div>

                <div class="wheel-node node-mid-left-pos">
                    <div class="wheel-node-badge"><i class="ri-home-4-line"></i></div>
                    <div class="wheel-node-label">Stay at Home</div>
                </div>

                <div class="wheel-node node-mid-right-pos">
                    <div class="wheel-node-badge"><i class="ri-close-circle-line"></i></div>
                    <div class="wheel-node-label">Avoid Contacts</div>
                </div>

                <div class="wheel-node node-bot-left-pos">
                    <div class="wheel-node-badge"><i class="ri-hand-sanitize-line"></i></div>
                    <div class="wheel-node-label">Wash Hands</div>
                </div>

                <div class="wheel-node node-bot-right-pos">
                    <div class="wheel-node-badge"><i class="ri-stethoscope-line"></i></div>
                    <div class="wheel-node-label">Sick, Call Doctor</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Orange Banner Section -->
    <section class="cta-banner-section">
        <div class="cta-banner-container">
            <div class="cta-orange-box">
                <h2>ARE YOU AFFECTED BY COVID-19?</h2>
                <a href="portals.php" class="btn-cta-banner">APPOINTMENT FOR TEST</a>
                
                <!-- Custom SVG Lungs/Virus background graphics inside the banner -->
                <svg class="cta-banner-deco" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M120 40c-25-10-55 10-55 45c0 30 20 45 45 45c10 0 15-10 15-20v-50z" fill="#ffffff" opacity="0.15"/>
                    <path d="M130 40c25-10 55 10 55 45c0 30-20 45-45 45c-10 0-15-10-15-20v-50z" fill="#ffffff" opacity="0.15"/>
                    <circle cx="50" cy="130" r="14" fill="#ffffff" opacity="0.15"/>
                    <circle cx="160" cy="140" r="10" fill="#ffffff" opacity="0.15"/>
                </svg>
            </div>
        </div>
    </section>

    <!-- 4-Column Footer -->
    <footer class="wiras-footer">
        <div class="footer-grid">
            <!-- Col 1 -->
            <div class="footer-col">
                <a href="index.php" class="nav-brand" style="margin-bottom: 20px;">
                    <i class="ri-virus-line"></i>
                    <span>Covid Systems<span class="nav-brand-dot">.</span></span>
                </a>
                <p>Connecting patients, clinics, and health administrators to make medical appointments and diagnostics quick, seamless, and fully transparent.</p>
                <div class="footer-socials">
                    <a href="#" class="social-icon-btn"><i class="ri-twitter-fill"></i></a>
                    <a href="#" class="social-icon-btn"><i class="ri-facebook-fill"></i></a>
                    <a href="#" class="social-icon-btn"><i class="ri-google-fill"></i></a>
                    <a href="#" class="social-icon-btn"><i class="ri-linkedin-fill"></i></a>
                    <a href="#" class="social-icon-btn"><i class="ri-instagram-fill"></i></a>
                </div>
            </div>

            <!-- Col 2 -->
            <div class="footer-col">
                <h3>Useful Links</h3>
                <ul class="footer-links">
                    <li><a href="#">Situation Reports</a></li>
                    <li><a href="#">Advice For Public</a></li>
                    <li><a href="#prevention">Prevention</a></li>
                    <li><a href="#">Donor & Partners</a></li>
                </ul>
            </div>

            <!-- Col 3 -->
            <div class="footer-col">
                <h3>Resources</h3>
                <ul class="footer-links">
                    <li><a href="#protection">How to Protect</a></li>
                    <li><a href="#transmission">How are Spreading</a></li>
                    <li><a href="#">Acceptable Use Policy</a></li>
                    <li><a href="#">Terms and Conditions</a></li>
                </ul>
            </div>

            <!-- Col 4 -->
            <div class="footer-col">
                <h3>Quick Contact</h3>
                <div class="footer-contact-item">
                    <i class="ri-map-pin-line"></i>
                    <div>75/23 Folsom Ave, Suite 600<br>San Francisco, CA 94107</div>
                </div>
                <div class="footer-contact-item">
                    <i class="ri-mail-line"></i>
                    <div>info@example.com</div>
                </div>
                <div class="footer-contact-item">
                    <i class="ri-phone-line"></i>
                    <div>888-123-4587</div>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>Copyright &copy; <?= date('Y') ?> Covid Systems. All rights reserved.</p>
            <p style="font-size: 11px; color: var(--text-light); margin-top: 10px; max-width: 900px; margin-left: auto; margin-right: auto;">
                Disclaimer: Please note that the information provided as preview content is for demonstration purposes only. Refer to your local government and/or health organizations for the most accurate and up-to-date information.
            </p>
        </div>
    </footer>

    <!-- Mobile Navigation Toggle Script -->
    <script>
        const navToggle = document.getElementById('nav-toggle');
        const navMenu = document.getElementById('nav-menu');
        const navOverlay = document.getElementById('nav-overlay');

        if (navToggle && navMenu && navOverlay) {
            function toggleMenu() {
                navToggle.classList.toggle('active');
                navMenu.classList.toggle('active');
                navOverlay.classList.toggle('active');
                
                // Prevent body scroll when menu is active
                if (navMenu.classList.contains('active')) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = '';
                }
            }

            navToggle.addEventListener('click', toggleMenu);
            navOverlay.addEventListener('click', toggleMenu);

            // Close menu when any link inside nav-menu is clicked
            navMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    if (navMenu.classList.contains('active')) {
                        toggleMenu();
                    }
                });
            });
        }
    </script>

</body>
</html>
