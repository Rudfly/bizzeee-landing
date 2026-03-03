<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0A0A0F">
    <meta name="description" content="bizzeee - Aktive Touchpoints, die verbinden. NFC &amp; QR-Technologie f&uuml;r physische Produkte mit digitaler Kraft.">
    <title>bizzeee - Aktive Touchpoints, die verbinden</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        /* ═══════════════════════════════════════════
           DESIGN SYSTEM
           ═══════════════════════════════════════════ */
        :root {
            --cyan: #00d4ff;
            --cyan-rgb: 0, 212, 255;
            --gold: #D4AF37;
            --gold-rgb: 212, 175, 55;

            --bg: #0A0A0F;
            --bg-card: #12121A;
            --bg-card-hover: #1A1A28;
            --bg-elevated: #16161F;

            --text: #FFFFFF;
            --text-secondary: #9494A8;
            --text-muted: #5A5A72;

            --border: rgba(255, 255, 255, 0.06);
            --border-hover: rgba(255, 255, 255, 0.12);

            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;

            --transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ═══════════════════════════════════════════
           RESET & BASE
           ═══════════════════════════════════════════ */
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            -webkit-text-size-adjust: 100%;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        /* ═══════════════════════════════════════════
           LAYOUT
           ═══════════════════════════════════════════ */
        .bzl-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .bzl-section {
            padding: 100px 0;
            position: relative;
        }

        .bzl-section-title {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 12px;
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .bzl-section-title span {
            background: linear-gradient(135deg, var(--cyan), #0090cc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .bzl-section-title .bzl-gold span {
            background: linear-gradient(135deg, var(--gold), #e5c76b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .bzl-section-subtitle {
            font-size: 17px;
            color: var(--text-secondary);
            max-width: 560px;
            line-height: 1.6;
        }

        .bzl-section-header {
            text-align: center;
            margin-bottom: 56px;
        }

        .bzl-section-header .bzl-section-subtitle {
            margin: 0 auto;
        }

        .bzl-accent-bar {
            width: 48px;
            height: 3px;
            background: linear-gradient(90deg, var(--cyan), transparent);
            border-radius: 2px;
            margin-bottom: 20px;
        }

        .bzl-accent-bar--gold {
            background: linear-gradient(90deg, var(--gold), transparent);
        }

        .bzl-accent-bar--center {
            margin-left: auto;
            margin-right: auto;
        }

        /* ═══════════════════════════════════════════
           SCROLL REVEAL
           ═══════════════════════════════════════════ */
        .bzl-reveal {
            opacity: 0;
            transform: translateY(32px);
            transition: opacity 0.7s ease-out, transform 0.7s ease-out;
        }

        .bzl-reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .bzl-reveal-delay-1 { transition-delay: 0.1s; }
        .bzl-reveal-delay-2 { transition-delay: 0.2s; }
        .bzl-reveal-delay-3 { transition-delay: 0.3s; }
        .bzl-reveal-delay-4 { transition-delay: 0.4s; }

        /* ═══════════════════════════════════════════
           1. NAVIGATION
           ═══════════════════════════════════════════ */
        .bzl-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 16px 0;
            transition: background var(--transition), box-shadow var(--transition), padding var(--transition);
        }

        .bzl-nav.is-scrolled {
            background: rgba(10, 10, 15, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 1px 0 var(--border);
            padding: 10px 0;
        }

        .bzl-nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .bzl-logo {
            font-size: 22px;
            font-weight: 900;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, var(--cyan), #0090cc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .bzl-nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }

        .bzl-nav-links a {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-secondary);
            transition: color var(--transition);
        }

        .bzl-nav-links a:hover {
            color: var(--text);
        }

        .bzl-nav-cta {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 20px;
            background: var(--cyan);
            color: #000 !important;
            border-radius: 100px;
            font-size: 13px;
            font-weight: 700;
            transition: transform var(--transition), box-shadow var(--transition);
        }

        .bzl-nav-cta:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 20px rgba(var(--cyan-rgb), 0.35);
        }

        /* Mobile Hamburger */
        .bzl-hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 4px;
            background: none;
            border: none;
        }

        .bzl-hamburger span {
            display: block;
            width: 22px;
            height: 2px;
            background: var(--text);
            border-radius: 2px;
            transition: transform var(--transition), opacity var(--transition);
        }

        .bzl-hamburger.is-open span:nth-child(1) {
            transform: translateY(7px) rotate(45deg);
        }
        .bzl-hamburger.is-open span:nth-child(2) {
            opacity: 0;
        }
        .bzl-hamburger.is-open span:nth-child(3) {
            transform: translateY(-7px) rotate(-45deg);
        }

        .bzl-mobile-menu {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(10, 10, 15, 0.97);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            z-index: 999;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 32px;
        }

        .bzl-mobile-menu.is-open {
            display: flex;
        }

        .bzl-mobile-menu a {
            font-size: 24px;
            font-weight: 600;
            color: var(--text);
        }

        /* ═══════════════════════════════════════════
           2. HERO
           ═══════════════════════════════════════════ */
        .bzl-hero {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            overflow: hidden;
            padding: 120px 0 80px;
        }

        /* Dot Grid Background */
        .bzl-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(var(--cyan-rgb), 0.12) 1px, transparent 1px);
            background-size: 32px 32px;
            mask-image: radial-gradient(ellipse at center, black 20%, transparent 70%);
            -webkit-mask-image: radial-gradient(ellipse at center, black 20%, transparent 70%);
        }

        /* Gradient Glow */
        .bzl-hero::after {
            content: '';
            position: absolute;
            top: 30%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(var(--cyan-rgb), 0.08) 0%, transparent 70%);
            pointer-events: none;
        }

        .bzl-hero-content {
            position: relative;
            z-index: 1;
            max-width: 720px;
        }

        .bzl-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            background: rgba(var(--cyan-rgb), 0.1);
            border: 1px solid rgba(var(--cyan-rgb), 0.2);
            border-radius: 100px;
            font-size: 13px;
            font-weight: 600;
            color: var(--cyan);
            margin-bottom: 28px;
        }

        .bzl-hero h1 {
            font-size: clamp(40px, 6vw, 64px);
            font-weight: 900;
            letter-spacing: -0.03em;
            line-height: 1.08;
            margin-bottom: 20px;
        }

        .bzl-hero h1 .bzl-highlight {
            background: linear-gradient(135deg, var(--cyan), #0090cc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .bzl-hero-sub {
            font-size: 18px;
            color: var(--text-secondary);
            max-width: 520px;
            margin: 0 auto 40px;
            line-height: 1.7;
        }

        .bzl-hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 36px;
            background: var(--cyan);
            color: #000;
            border-radius: 100px;
            font-size: 16px;
            font-weight: 700;
            transition: transform var(--transition), box-shadow var(--transition);
            border: none;
            cursor: pointer;
        }

        .bzl-hero-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(var(--cyan-rgb), 0.4);
        }

        .bzl-hero-cta svg {
            transition: transform var(--transition);
        }

        .bzl-hero-cta:hover svg {
            transform: translateX(3px);
        }

        /* Hero Video */
        .bzl-hero-video {
            margin-top: 48px;
            width: 100%;
            max-width: 560px;
        }

        .bzl-hero-video-inner {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%; /* 16:9 */
            border-radius: var(--radius-lg);
            overflow: hidden;
            border: 1px solid rgba(var(--cyan-rgb), 0.15);
            box-shadow: 0 8px 40px rgba(var(--cyan-rgb), 0.1), 0 0 0 1px rgba(var(--cyan-rgb), 0.05);
        }

        .bzl-hero-video-inner iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }

        /* NFC Ripple */
        .bzl-ripple {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 400px;
            height: 400px;
            pointer-events: none;
            z-index: 0;
        }

        .bzl-ripple-ring {
            position: absolute;
            inset: 0;
            border: 1px solid rgba(var(--cyan-rgb), 0.1);
            border-radius: 50%;
            animation: bzl-ripple 4s ease-out infinite;
        }

        .bzl-ripple-ring:nth-child(2) { animation-delay: 1s; }
        .bzl-ripple-ring:nth-child(3) { animation-delay: 2s; }

        @keyframes bzl-ripple {
            0% { transform: scale(0.6); opacity: 0.5; }
            100% { transform: scale(1.5); opacity: 0; }
        }

        /* Scroll Indicator */
        .bzl-scroll-hint {
            position: absolute;
            bottom: 32px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: var(--text-muted);
            font-size: 11px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 2px;
            animation: bzl-bounce 2s ease-in-out infinite;
        }

        @keyframes bzl-bounce {
            0%, 100% { transform: translateX(-50%) translateY(0); }
            50% { transform: translateX(-50%) translateY(6px); }
        }

        /* ═══════════════════════════════════════════
           3. TRUST BAR
           ═══════════════════════════════════════════ */
        .bzl-trust {
            padding: 32px 0;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .bzl-trust-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .bzl-trust-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .bzl-trust-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: rgba(var(--cyan-rgb), 0.06);
            border: 1px solid rgba(var(--cyan-rgb), 0.1);
            color: var(--cyan);
            position: relative;
            overflow: hidden;
        }

        .bzl-trust-icon::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                115deg,
                transparent 40%,
                rgba(var(--cyan-rgb), 0.15) 50%,
                transparent 60%
            );
            animation: bzl-shimmer 3s ease-in-out infinite;
        }

        @keyframes bzl-shimmer {
            0% { transform: translateX(-100%) rotate(15deg); }
            100% { transform: translateX(100%) rotate(15deg); }
        }

        /* ═══════════════════════════════════════════
           TOUCHPOINT MARQUEE
           ═══════════════════════════════════════════ */
        .bzl-marquee-section {
            padding: 48px 0 40px;
        }

        .bzl-marquee-label {
            text-align: center;
            font-size: 15px;
            font-weight: 600;
            color: var(--text-secondary);
            letter-spacing: 0.5px;
            margin-bottom: 20px;
        }

        .bzl-marquee-hl {
            font-weight: 800;
            background: linear-gradient(135deg, var(--cyan), #0090cc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .bzl-marquee-hl--gold {
            background: linear-gradient(135deg, var(--gold), #e5c76b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .bzl-marquee {
            overflow: hidden;
            mask-image: linear-gradient(90deg, transparent, black 10%, black 90%, transparent);
            -webkit-mask-image: linear-gradient(90deg, transparent, black 10%, black 90%, transparent);
        }

        .bzl-marquee-track {
            display: flex;
            align-items: center;
            gap: 0;
            width: max-content;
            animation: bzl-marquee 30s linear infinite;
        }

        .bzl-marquee-item {
            white-space: nowrap;
            font-size: 15px;
            font-weight: 600;
            color: var(--text-secondary);
            padding: 0 16px;
        }

        .bzl-marquee-dot {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: rgba(var(--cyan-rgb), 0.4);
            flex-shrink: 0;
        }

        @keyframes bzl-marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        @media (max-width: 768px) {
            .bzl-marquee-label {
                font-size: 12px;
            }
            .bzl-marquee-item {
                font-size: 13px;
                padding: 0 12px;
            }
        }

        /* ═══════════════════════════════════════════
           4. HOW IT WORKS
           ═══════════════════════════════════════════ */
        .bzl-steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            position: relative;
        }

        /* Connecting Line */
        .bzl-steps::before {
            content: '';
            position: absolute;
            top: 44px;
            left: calc(16.66% + 24px);
            right: calc(16.66% + 24px);
            height: 2px;
            background: linear-gradient(90deg, var(--cyan), rgba(var(--cyan-rgb), 0.3), var(--cyan));
            z-index: 0;
        }

        .bzl-step {
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .bzl-step-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 88px;
            height: 88px;
            border-radius: 50%;
            background: var(--bg-card);
            border: 2px solid rgba(var(--cyan-rgb), 0.2);
            font-size: 36px;
            margin-bottom: 20px;
            position: relative;
        }

        .bzl-step-num {
            position: absolute;
            top: -4px;
            right: -4px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--cyan);
            color: #000;
            font-size: 12px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .bzl-step h3 {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .bzl-step p {
            font-size: 14px;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        /* ═══════════════════════════════════════════
           5 + 6. PRODUCT CARDS
           ═══════════════════════════════════════════ */
        .bzl-products-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .bzl-product-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 28px 24px;
            transition: transform var(--transition), border-color var(--transition), box-shadow var(--transition);
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        .bzl-product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--cyan), transparent);
            opacity: 0;
            transition: opacity var(--transition);
        }

        .bzl-product-card:hover {
            transform: translateY(-4px);
            border-color: rgba(var(--cyan-rgb), 0.25);
            box-shadow: 0 8px 32px rgba(var(--cyan-rgb), 0.08);
        }

        .bzl-product-card:hover::before {
            opacity: 1;
        }

        /* Gold variant for digital products */
        .bzl-product-card--gold::before {
            background: linear-gradient(90deg, var(--gold), transparent);
        }

        .bzl-product-card--gold:hover {
            border-color: rgba(var(--gold-rgb), 0.25);
            box-shadow: 0 8px 32px rgba(var(--gold-rgb), 0.08);
        }

        .bzl-product-emoji {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            border-radius: 14px;
            background: rgba(var(--cyan-rgb), 0.06);
            border: 1px solid rgba(var(--cyan-rgb), 0.1);
            font-size: 28px;
            margin-bottom: 16px;
            line-height: 1;
            position: relative;
            overflow: hidden;
        }

        .bzl-product-emoji::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                115deg,
                transparent 40%,
                rgba(var(--cyan-rgb), 0.15) 50%,
                transparent 60%
            );
            animation: bzl-shimmer 3s ease-in-out infinite;
        }

        .bzl-product-card--gold .bzl-product-emoji {
            background: rgba(var(--gold-rgb), 0.06);
            border-color: rgba(var(--gold-rgb), 0.1);
        }

        .bzl-product-card--gold .bzl-product-emoji::after {
            background: linear-gradient(
                115deg,
                transparent 40%,
                rgba(var(--gold-rgb), 0.15) 50%,
                transparent 60%
            );
        }

        .bzl-product-name {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.01em;
        }

        .bzl-product-desc {
            font-size: 14px;
            color: var(--text-secondary);
            line-height: 1.6;
            flex: 1;
            margin-bottom: 16px;
        }

        .bzl-product-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: var(--cyan);
            transition: gap var(--transition);
        }

        .bzl-product-link:hover {
            gap: 10px;
        }

        .bzl-product-card--gold .bzl-product-link {
            color: var(--gold);
        }

        .bzl-digital-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        /* ═══════════════════════════════════════════
           7. BENEFITS
           ═══════════════════════════════════════════ */
        .bzl-benefits-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .bzl-benefit {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 28px 24px;
            transition: border-color var(--transition);
        }

        .bzl-benefit:hover {
            border-color: var(--border-hover);
        }

        .bzl-benefit-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            background: rgba(var(--cyan-rgb), 0.08);
            color: var(--cyan);
            margin-bottom: 16px;
        }

        .bzl-benefit h3 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .bzl-benefit p {
            font-size: 14px;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        /* ═══════════════════════════════════════════
           8. CONTACT
           ═══════════════════════════════════════════ */
        .bzl-contact {
            background: var(--bg-elevated);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .bzl-contact-inner {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 64px;
            align-items: center;
        }

        .bzl-contact-info {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .bzl-contact-item {
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 16px;
        }

        .bzl-contact-item a {
            color: var(--text);
            transition: color var(--transition);
        }

        .bzl-contact-item a:hover {
            color: var(--cyan);
        }

        .bzl-contact-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: var(--radius-md);
            background: rgba(var(--cyan-rgb), 0.08);
            color: var(--cyan);
            flex-shrink: 0;
        }

        .bzl-contact-cta-box {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            padding: 40px;
            text-align: center;
        }

        .bzl-contact-cta-box h3 {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .bzl-contact-cta-box p {
            font-size: 15px;
            color: var(--text-secondary);
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .bzl-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 14px 32px;
            background: var(--cyan);
            color: #000;
            border-radius: 100px;
            font-size: 15px;
            font-weight: 700;
            transition: transform var(--transition), box-shadow var(--transition);
            border: none;
            cursor: pointer;
        }

        .bzl-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(var(--cyan-rgb), 0.35);
            color: #000;
        }

        .bzl-btn-whatsapp {
            background: #25D366;
            margin-left: 12px;
        }

        .bzl-btn-whatsapp:hover {
            box-shadow: 0 8px 32px rgba(37, 211, 102, 0.35);
        }

        /* ═══════════════════════════════════════════
           9. FOOTER
           ═══════════════════════════════════════════ */
        .bzl-footer {
            padding: 40px 0;
            border-top: 1px solid var(--border);
        }

        .bzl-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(var(--cyan-rgb), 0.3), transparent);
        }

        .bzl-footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .bzl-footer-logo {
            font-size: 18px;
            font-weight: 900;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, var(--cyan), #0090cc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .bzl-footer-copy {
            font-size: 13px;
            color: var(--text-muted);
        }

        .bzl-footer-links {
            display: flex;
            gap: 24px;
            list-style: none;
        }

        .bzl-footer-links a {
            font-size: 13px;
            color: var(--text-muted);
            transition: color var(--transition);
        }

        .bzl-footer-links a:hover {
            color: var(--text);
        }

        /* ═══════════════════════════════════════════
           RESPONSIVE
           ═══════════════════════════════════════════ */
        @media (max-width: 1024px) {
            .bzl-products-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .bzl-benefits-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .bzl-contact-inner {
                grid-template-columns: 1fr;
                gap: 40px;
            }
        }

        @media (max-width: 768px) {
            .bzl-nav-links {
                display: none;
            }

            .bzl-hamburger {
                display: flex;
            }

            .bzl-section {
                padding: 64px 0;
            }

            .bzl-section-title {
                font-size: 28px;
            }

            .bzl-hero {
                padding: 100px 0 60px;
            }

            .bzl-hero h1 {
                font-size: 36px;
            }

            .bzl-hero-sub {
                font-size: 16px;
            }

            .bzl-steps {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .bzl-steps::before {
                display: none;
            }

            .bzl-products-grid {
                grid-template-columns: 1fr;
            }

            .bzl-digital-grid {
                grid-template-columns: 1fr;
            }

            .bzl-benefits-grid {
                grid-template-columns: 1fr;
            }

            .bzl-trust-grid {
                gap: 12px;
            }

            .bzl-trust-item {
                font-size: 10px;
                letter-spacing: 1px;
            }

            .bzl-trust-icon {
                width: 38px;
                height: 38px;
            }

            .bzl-footer-inner {
                flex-direction: column;
                text-align: center;
            }

            .bzl-btn-whatsapp {
                margin-left: 0;
                margin-top: 12px;
            }
        }

        @media (max-width: 480px) {
            .bzl-container {
                padding: 0 16px;
            }

            .bzl-hero h1 {
                font-size: 30px;
            }

            .bzl-trust-item {
                font-size: 9px;
                gap: 8px;
            }
        }

        /* ═══════════════════════════════════════════
           PRODUCT MODAL
           ═══════════════════════════════════════════ */
        .bzl-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 2000;
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            align-items: center;
            justify-content: center;
            padding: 24px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .bzl-modal-overlay.is-open {
            display: flex;
            opacity: 1;
        }

        .bzl-modal {
            background: var(--bg-card);
            border: 1px solid var(--border-hover);
            border-radius: var(--radius-xl);
            max-width: 600px;
            width: 100%;
            max-height: 85vh;
            overflow-y: auto;
            position: relative;
            transform: translateY(20px);
            transition: transform 0.3s ease;
            overscroll-behavior: contain;
        }

        .bzl-modal-overlay.is-open .bzl-modal {
            transform: translateY(0);
        }

        .bzl-modal-header {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 28px 28px 0;
        }

        .bzl-modal-emoji {
            font-size: 40px;
            line-height: 1;
        }

        .bzl-modal-title {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .bzl-modal-close {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            border: none;
            color: var(--text-secondary);
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background var(--transition), color var(--transition);
        }

        .bzl-modal-close:hover {
            background: rgba(255, 255, 255, 0.12);
            color: var(--text);
        }

        .bzl-modal-body {
            padding: 24px 28px 28px;
        }

        .bzl-modal-intro {
            font-size: 16px;
            color: var(--text-secondary);
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .bzl-modal-features {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 28px;
        }

        .bzl-modal-features li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 15px;
            line-height: 1.5;
        }

        .bzl-modal-check {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: rgba(var(--cyan-rgb), 0.12);
            color: var(--cyan);
            flex-shrink: 0;
            margin-top: 1px;
        }

        .bzl-modal-features .bzl-gold-check {
            background: rgba(var(--gold-rgb), 0.12);
            color: var(--gold);
        }

        .bzl-modal-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: var(--cyan);
            color: #000;
            border-radius: 100px;
            font-size: 14px;
            font-weight: 700;
            transition: transform var(--transition), box-shadow var(--transition);
            border: none;
            cursor: pointer;
        }

        .bzl-modal-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(var(--cyan-rgb), 0.35);
            color: #000;
        }

        .bzl-modal-cta--gold {
            background: var(--gold);
        }

        .bzl-modal-cta--gold:hover {
            box-shadow: 0 6px 24px rgba(var(--gold-rgb), 0.35);
        }

        .bzl-modal-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 4px;
        }

        .bzl-modal-demo {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 28px;
            background: transparent;
            color: var(--cyan);
            border: 2px solid var(--cyan);
            border-radius: 100px;
            font-size: 14px;
            font-weight: 700;
            transition: transform var(--transition), background var(--transition), color var(--transition);
            cursor: pointer;
            text-decoration: none;
        }

        .bzl-modal-demo:hover {
            background: var(--cyan);
            color: #000;
            transform: translateY(-2px);
            text-decoration: none;
        }

        .bzl-modal-demo--gold {
            color: var(--gold);
            border-color: var(--gold);
        }

        .bzl-modal-demo--gold:hover {
            background: var(--gold);
            color: #000;
        }

        .bzl-modal-demo--hidden {
            display: none;
        }

        /* Button reset for product links */
        button.bzl-product-link {
            background: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        @media (max-width: 768px) {
            .bzl-modal {
                max-height: 90vh;
            }
            .bzl-modal-header {
                padding: 24px 20px 0;
            }
            .bzl-modal-body {
                padding: 20px 20px 24px;
            }
            .bzl-modal-title {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>

    <!-- ═══════════════════════════════════════════
         1. NAVIGATION
         ═══════════════════════════════════════════ -->
    <nav class="bzl-nav" id="bzl-nav">
        <div class="bzl-container">
            <div class="bzl-nav-inner">
                <a href="#" class="bzl-logo">bizzeee</a>

                <ul class="bzl-nav-links">
                    <li><a href="#produkte">Produkte</a></li>
                    <li><a href="#vorteile">Vorteile</a></li>
                    <li><a href="#kontakt">Kontakt</a></li>
                    <li><a href="#kontakt" class="bzl-nav-cta">Jetzt starten <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></a></li>
                </ul>

                <button class="bzl-hamburger" id="bzl-hamburger" aria-label="Menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="bzl-mobile-menu" id="bzl-mobile-menu">
        <a href="#produkte" class="bzl-mobile-link">Produkte</a>
        <a href="#vorteile" class="bzl-mobile-link">Vorteile</a>
        <a href="#kontakt" class="bzl-mobile-link">Kontakt</a>
    </div>

    <!-- ═══════════════════════════════════════════
         2. HERO
         ═══════════════════════════════════════════ -->
    <section class="bzl-hero">
        <div class="bzl-ripple">
            <div class="bzl-ripple-ring"></div>
            <div class="bzl-ripple-ring"></div>
            <div class="bzl-ripple-ring"></div>
        </div>

        <div class="bzl-container">
            <div class="bzl-hero-content">
                <div class="bzl-hero-badge">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    NFC &amp; QR-Technologie
                </div>

                <h1>Aktive Touchpoints,<br>die <span class="bzl-highlight">verbinden.</span></h1>

                <p class="bzl-hero-sub">Physische Produkte mit digitaler Kraft. Ein Tap gen&uuml;gt &ndash; und deine Kunden sind verbunden.</p>

                <a href="#produkte" class="bzl-hero-cta">
                    Produkte entdecken
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>

                <!-- Hero Video -->
                <div class="bzl-hero-video">
                    <div class="bzl-hero-video-inner">
                        <iframe src="https://www.youtube.com/embed/DEINE_VIDEO_ID?rel=0&modestbranding=1&controls=1&showinfo=0" title="bizzeee Touchpoints" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>

        <div class="bzl-scroll-hint">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"/><path d="m19 12-7 7-7-7"/></svg>
            Scroll
        </div>
    </section>

    <!-- ═══════════════════════════════════════════
         3. TRUST BAR
         ═══════════════════════════════════════════ -->
    <div class="bzl-trust">
        <div class="bzl-container">
            <div class="bzl-trust-grid bzl-reveal">
                <div class="bzl-trust-item">
                    <div class="bzl-trust-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    DSGVO-konform
                </div>
                <div class="bzl-trust-item">
                    <div class="bzl-trust-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M9 8h1"/><path d="M9 12h1"/><path d="M9 16h1"/><path d="M14 8h1"/><path d="M14 12h1"/><path d="M14 16h1"/><path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/></svg>
                    </div>
                    Made in Germany
                </div>
                <div class="bzl-trust-item">
                    <div class="bzl-trust-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="20" height="12" rx="2"/><path d="M12 12h.01"/><path d="M17 12h.01"/><path d="M7 12h.01"/></svg>
                    </div>
                    NFC &amp; QR
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════
         TOUCHPOINT MARQUEE
         ═══════════════════════════════════════════ -->
    <div class="bzl-marquee-section">
        <div class="bzl-container">
            <p class="bzl-marquee-label">Entdecke unsere <span class="bzl-marquee-hl">Touch</span> &amp; <span class="bzl-marquee-hl bzl-marquee-hl--gold">Salespoints</span></p>
        </div>
        <div class="bzl-marquee">
            <div class="bzl-marquee-track">
                <span class="bzl-marquee-item">&#9997;&#65039; Kugelschreiber</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#128273; Schl&uuml;sselanh&auml;nger</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#128062; Hundemarken</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#11015;&#65039; Armb&auml;nder</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#128188; Visitenkarten</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#128196; Briefpapier</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#129691; Aufsteller</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#128204; Aufkleber</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#127991;&#65039; Sticker</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#127918; Magnete</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#128085; T-Shirts</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#128230; Verpackungen</span>
                <span class="bzl-marquee-dot"></span>
                <!-- Duplicate for seamless loop -->
                <span class="bzl-marquee-item">&#9997;&#65039; Kugelschreiber</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#128273; Schl&uuml;sselanh&auml;nger</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#128062; Hundemarken</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#11015;&#65039; Armb&auml;nder</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#128188; Visitenkarten</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#128196; Briefpapier</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#129691; Aufsteller</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#128204; Aufkleber</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#127991;&#65039; Sticker</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#127918; Magnete</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#128085; T-Shirts</span>
                <span class="bzl-marquee-dot"></span>
                <span class="bzl-marquee-item">&#128230; Verpackungen</span>
                <span class="bzl-marquee-dot"></span>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════
         4. SO FUNKTIONIERT'S
         ═══════════════════════════════════════════ -->
    <section class="bzl-section" id="so-gehts">
        <div class="bzl-container">
            <div class="bzl-section-header bzl-reveal">
                <div class="bzl-accent-bar bzl-accent-bar--center"></div>
                <h2 class="bzl-section-title">So <span>funktioniert&rsquo;s</span></h2>
                <p class="bzl-section-subtitle">In drei einfachen Schritten zum digitalen Touchpoint.</p>
            </div>

            <div class="bzl-steps">
                <div class="bzl-step bzl-reveal bzl-reveal-delay-1">
                    <div class="bzl-step-icon">
                        &#128230;
                        <div class="bzl-step-num">1</div>
                    </div>
                    <h3>Produkt w&auml;hlen</h3>
                    <p>W&auml;hle den passenden Touch & Salespoint f&uuml;r dein Anliegen &ndash; von Kugelschreiber bis zum Fanbase-Anh&auml;nger.</p>
                </div>

                <div class="bzl-step bzl-reveal bzl-reveal-delay-2">
                    <div class="bzl-step-icon">
                        &#128241;
                        <div class="bzl-step-num">2</div>
                    </div>
                    <h3>Scannen oder Tippen</h3>
                    <p>Deine Kunden scannen den QR-Code oder halten ihr Smartphone an den NFC-Chip. Ein Tap gen&uuml;gt.</p>
                </div>

                <div class="bzl-step bzl-reveal bzl-reveal-delay-3">
                    <div class="bzl-step-icon">
                        &#128640;
                        <div class="bzl-step-num">3</div>
                    </div>
                    <h3>Digitales Erlebnis</h3>
                    <p>Sofort &ouml;ffnet sich die digitale Seite &ndash; Produktkataloge, Lost & Found Systeme, Kontaktdaten, Angebote, Fanbase, Galerie oder was immer du brauchst.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════
         5. PHYSISCHE PRODUKTE
         ═══════════════════════════════════════════ -->
    <section class="bzl-section" id="produkte">
        <div class="bzl-container">
            <div class="bzl-section-header bzl-reveal">
                <div class="bzl-accent-bar bzl-accent-bar--center"></div>
                <h2 class="bzl-section-title">Unsere <span>Produkte</span></h2>
                <p class="bzl-section-subtitle">Physische Touch & Salepoints mit digitaler Kraft &ndash; f&uuml;r jede Zielgruppe die passende L&ouml;sung.</p>
            </div>

            <div class="bzl-products-grid">
                <div class="bzl-product-card bzl-reveal bzl-reveal-delay-1" data-product="keytag">
                    <div class="bzl-product-emoji">&#128273;</div>
                    <div class="bzl-product-name">My KeyTag</div>
                    <div class="bzl-product-desc">Schl&uuml;sselanh&auml;nger mit QR-Code. Finder kontaktieren den Besitzer &ndash; ohne pers&ouml;nliche Daten preiszugeben.</div>
                    <button type="button" class="bzl-product-link bzl-open-modal">
                        Mehr erfahren
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </div>

                <div class="bzl-product-card bzl-reveal bzl-reveal-delay-2" data-product="fantag">
                    <div class="bzl-product-emoji">&#9917;</div>
                    <div class="bzl-product-name">My FanTag</div>
                    <div class="bzl-product-desc">NFC-Anh&auml;nger f&uuml;r Fu&szlig;ballfans. Fanbase, Matchday Challenge und Spielzeit &ndash; alles auf einen Tap.</div>
                    <button type="button" class="bzl-product-link bzl-open-modal">
                        Mehr erfahren
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </div>

                <div class="bzl-product-card bzl-reveal bzl-reveal-delay-3" data-product="bizcard">
                    <div class="bzl-product-emoji">&#128188;</div>
                    <div class="bzl-product-name">Bizcard</div>
                    <div class="bzl-product-desc">Digitale Visitenkarten mit NFC &amp; QR. Kontaktdaten, Social Media, vCard Scanner und vCard-Download in Sekunden.</div>
                    <button type="button" class="bzl-product-link bzl-open-modal">
                        Mehr erfahren
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </div>

                <div class="bzl-product-card bzl-reveal bzl-reveal-delay-1" data-product="urlaubsmagnet">
                    <div class="bzl-product-emoji">&#127796;</div>
                    <div class="bzl-product-name">Urlaubsmagnet</div>
                    <div class="bzl-product-desc">K&uuml;hlschrankmagnet mit QR-Code. Digitale Fotogalerie als Urlaubserinnerung &ndash; ein Andenken, das bleibt.</div>
                    <button type="button" class="bzl-product-link bzl-open-modal">
                        Mehr erfahren
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </div>

                <div class="bzl-product-card bzl-reveal bzl-reveal-delay-2" data-product="pettag">
                    <div class="bzl-product-emoji">&#128062;</div>
                    <div class="bzl-product-name">My PetTag</div>
                    <div class="bzl-product-desc">Smarte Haustier-Marke mit QR-Code. Hilft beim Wiederfinden deines Vierbeiners &ndash; schnell und unkompliziert.</div>
                    <button type="button" class="bzl-product-link bzl-open-modal">
                        Mehr erfahren
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </div>

                <div class="bzl-product-card bzl-reveal bzl-reveal-delay-1" data-product="notfallpass">
                    <div class="bzl-product-emoji">&#128657;</div>
                    <div class="bzl-product-name">Notfallpass</div>
                    <div class="bzl-product-desc">Medizinischer Notfallpass mit NFC. Lebensrettende Informationen sofort verf&uuml;gbar &ndash; im Ernstfall entscheidend.</div>
                    <button type="button" class="bzl-product-link bzl-open-modal">
                        Mehr erfahren
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════
         6. DIGITALE PLATTFORMEN
         ═══════════════════════════════════════════ -->
    <section class="bzl-section">
        <div class="bzl-container">
            <div class="bzl-section-header bzl-reveal">
                <div class="bzl-accent-bar bzl-accent-bar--gold bzl-accent-bar--center"></div>
                <h2 class="bzl-section-title bzl-gold">Digitale <span>L&ouml;sungen</span></h2>
                <p class="bzl-section-subtitle">Software-Plattformen f&uuml;r Wachstum &ndash; von Kundenfeedback bis Lead-Generierung.</p>
            </div>

            <div class="bzl-digital-grid">
                <div class="bzl-product-card bzl-product-card--gold bzl-reveal bzl-reveal-delay-1" data-product="feedback">
                    <div class="bzl-product-emoji">&#11088;</div>
                    <div class="bzl-product-name">Bizzeee Feedback</div>
                    <div class="bzl-product-desc">Kundenbewertungen sammeln und verwalten. Mehr Sichtbarkeit durch echte Rezensionen &ndash; automatisiert und einfach.</div>
                    <button type="button" class="bzl-product-link bzl-open-modal">
                        Mehr erfahren
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </div>

                <div class="bzl-product-card bzl-product-card--gold bzl-reveal bzl-reveal-delay-2" data-product="leadauction">
                    <div class="bzl-product-emoji">&#128296;</div>
                    <div class="bzl-product-name">LeadAuction</div>
                    <div class="bzl-product-desc">Lead-Auktionsplattform. Qualifizierte Anfragen in Echtzeit an den Meistbietenden &ndash; maximaler Wert pro Lead.</div>
                    <button type="button" class="bzl-product-link bzl-open-modal">
                        Mehr erfahren
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </div>

                <div class="bzl-product-card bzl-product-card--gold bzl-reveal bzl-reveal-delay-3" data-product="scale">
                    <div class="bzl-product-emoji">&#128640;</div>
                    <div class="bzl-product-name">Bizzeee &amp; Scale</div>
                    <div class="bzl-product-desc">Beratung f&uuml;r digitale Transformation. Von der Strategie bis zur Umsetzung &ndash; dein Wachstumspartner.</div>
                    <button type="button" class="bzl-product-link bzl-open-modal">
                        Mehr erfahren
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </div>

                <div class="bzl-product-card bzl-product-card--gold bzl-reveal bzl-reveal-delay-4" data-product="digisales">
                    <div class="bzl-product-emoji">&#128722;</div>
                    <div class="bzl-product-name">Digisales</div>
                    <div class="bzl-product-desc">Digitaler Vertrieb. Automatisierte Verkaufsprozesse f&uuml;r physische und digitale Produkte &ndash; rund um die Uhr.</div>
                    <button type="button" class="bzl-product-link bzl-open-modal">
                        Mehr erfahren
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════
         7. VORTEILE
         ═══════════════════════════════════════════ -->
    <section class="bzl-section" id="vorteile">
        <div class="bzl-container">
            <div class="bzl-section-header bzl-reveal">
                <div class="bzl-accent-bar bzl-accent-bar--center"></div>
                <h2 class="bzl-section-title">Warum <span>bizzeee?</span></h2>
                <p class="bzl-section-subtitle">Touchpoints, die nicht verschwinden, sondern verbinden. Freude, die bleibt.</p>
            </div>

            <div class="bzl-benefits-grid">
                <div class="bzl-benefit bzl-reveal bzl-reveal-delay-1">
                    <div class="bzl-benefit-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M2.5 22v-6h6M2 11.5a10 10 0 0 1 18.8-4.3M22 12.5a10 10 0 0 1-18.8 4.3"/></svg>
                    </div>
                    <h3>Immer aktuell</h3>
                    <p>Inhalte jederzeit &auml;nderbar &ndash; kein Neudruck, keine veralteten Infos.</p>
                </div>

                <div class="bzl-benefit bzl-reveal bzl-reveal-delay-2">
                    <div class="bzl-benefit-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <h3>DSGVO-konform</h3>
                    <p>Datenschutz Made in Germany. Deine Daten bleiben bei dir.</p>
                </div>

                <div class="bzl-benefit bzl-reveal bzl-reveal-delay-3">
                    <div class="bzl-benefit-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <h3>Ein Tap gen&uuml;gt</h3>
                    <p>NFC oder QR-Code &ndash; sofort verbunden, ohne App-Download.</p>
                </div>

                <div class="bzl-benefit bzl-reveal bzl-reveal-delay-1">
                    <div class="bzl-benefit-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    </div>
                    <h3>Einfach verwaltet</h3>
                    <p>Intuitive Online-Verwaltung &uuml;ber dein Dashboard. Keine Agentur n&ouml;tig.</p>
                </div>

                <div class="bzl-benefit bzl-reveal bzl-reveal-delay-2">
                    <div class="bzl-benefit-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="2" x2="12" y2="22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <h3>Skalierbar</h3>
                    <p>Von 1 bis 10.000+ Touchpoints. W&auml;chst mit deinem Business.</p>
                </div>

                <div class="bzl-benefit bzl-reveal bzl-reveal-delay-3">
                    <div class="bzl-benefit-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>
                    </div>
                    <h3>Kein App-Download</h3>
                    <p>Funktioniert direkt im Browser. Sofort einsatzbereit f&uuml;r jeden.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════
         8. KONTAKT
         ═══════════════════════════════════════════ -->
    <section class="bzl-section bzl-contact" id="kontakt">
        <div class="bzl-container">
            <div class="bzl-contact-inner">
                <div class="bzl-reveal">
                    <div class="bzl-accent-bar"></div>
                    <h2 class="bzl-section-title">Lass uns <span>sprechen.</span></h2>
                    <p class="bzl-section-subtitle" style="margin-bottom: 32px;">Ob du Fragen hast oder direkt loslegen m&ouml;chtest &ndash; wir sind f&uuml;r dich da.</p>

                    <div class="bzl-contact-info">
                        <div class="bzl-contact-item">
                            <div class="bzl-contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </div>
                            <span>Hans Dreckmann</span>
                        </div>
                        <div class="bzl-contact-item">
                            <div class="bzl-contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </div>
                            <a href="tel:+491725152039">0172 515 2039</a>
                        </div>
                        <div class="bzl-contact-item">
                            <div class="bzl-contact-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            </div>
                            <a href="mailto:hans@bizzeee.com">hans@bizzeee.com</a>
                        </div>
                    </div>
                </div>

                <div class="bzl-contact-cta-box bzl-reveal bzl-reveal-delay-2">
                    <h3>Bereit loszulegen?</h3>
                    <p>Erz&auml;hl uns von deinem Projekt und wir finden die passende L&ouml;sung f&uuml;r dich.</p>
                    <div>
                        <a href="tel:+491725152039" class="bzl-btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            Jetzt anrufen
                        </a>
                        <a href="https://wa.me/491725152039?text=Hallo%20Hans%2C%20ich%20interessiere%20mich%20f%C3%BCr%20bizzeee%20Produkte." class="bzl-btn-primary bzl-btn-whatsapp" target="_blank" rel="noopener">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══════════════════════════════════════════
         PRODUKT-MODAL
         ═══════════════════════════════════════════ -->
    <div class="bzl-modal-overlay" id="bzl-modal">
        <div class="bzl-modal">
            <button type="button" class="bzl-modal-close" id="bzl-modal-close">&times;</button>
            <div class="bzl-modal-header">
                <div class="bzl-modal-emoji" id="bzl-modal-emoji"></div>
                <div class="bzl-modal-title" id="bzl-modal-title"></div>
            </div>
            <div class="bzl-modal-body">
                <div class="bzl-modal-intro" id="bzl-modal-intro"></div>
                <ul class="bzl-modal-features" id="bzl-modal-features"></ul>
                <div class="bzl-modal-actions">
                    <a href="#kontakt" class="bzl-modal-cta" id="bzl-modal-cta">
                        Jetzt anfragen
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                    <a href="#" class="bzl-modal-demo bzl-modal-demo--hidden" id="bzl-modal-demo" target="_blank" rel="noopener">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        Live Beispiel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════
         9. FOOTER
         ═══════════════════════════════════════════ -->
    <footer class="bzl-footer" role="contentinfo">
        <div class="bzl-container">
            <div class="bzl-footer-inner">
                <span class="bzl-footer-logo">bizzeee</span>
                <span class="bzl-footer-copy">&copy; <?php echo date( 'Y' ); ?> bizzeee. Alle Rechte vorbehalten.</span>
                <ul class="bzl-footer-links">
                    <li><a href="/impressum/">Impressum</a></li>
                    <li><a href="/datenschutz/">Datenschutz</a></li>
                    <li><a href="/agb/">AGB</a></li>
                </ul>
            </div>
        </div>
    </footer>

    <!-- ═══════════════════════════════════════════
         JAVASCRIPT
         ═══════════════════════════════════════════ -->
    <script>
        (function() {
            'use strict';

            // ═══════════ Produktdaten ═══════════
            var products = {
                keytag: {
                    emoji: '\u{1F511}',
                    name: 'My KeyTag',
                    gold: false,
                    demoUrl: 'https://bizzeee.com/finderly/QS00537/',
                    intro: 'Jeder verliert mal seinen Schl\u00fcssel \u2013 aber nicht jeder bekommt ihn zur\u00fcck. My KeyTag ist der smarte Schl\u00fcsselanh\u00e4nger mit QR-Code, der daf\u00fcr sorgt, dass ehrliche Finder dich kontaktieren k\u00f6nnen. Ohne dass du deine Telefonnummer oder Adresse preisgeben musst.',
                    features: [
                        'Anonyme Kontaktaufnahme \u2013 der Finder sieht nur ein Kontaktformular, niemals deine privaten Daten',
                        'Sofortige Benachrichtigung per E-Mail, wenn jemand deinen Schl\u00fcssel findet und scannt',
                        'Status-System: markiere deinen Schl\u00fcssel als \u201eVerloren\u201c und der Finder sieht sofort, dass du ihn suchst',
                        'Optionaler Finderlohn \u2013 motiviere ehrliche Finder mit einer kleinen Belohnung',
                        'Robust und wetterfest \u2013 der QR-Code h\u00e4lt jahrelang an deinem Schl\u00fcsselbund'
                    ]
                },
                fantag: {
                    emoji: '\u26BD',
                    name: 'My FanTag',
                    gold: false,
                    demoUrl: 'https://bizzeee.com/fan/sv-bevern/',
                    intro: 'My FanTag verwandelt einen einfachen NFC-Anh\u00e4nger in das digitale Zuhause deines Vereins. Fans scannen oder tippen \u2013 und landen sofort auf der Fanbase-Seite ihres Clubs. Vereinsnews, n\u00e4chstes Spiel, Tippspiel-Challenge, Browsergames und mehr \u2013 alles in einer mobilen Erlebniswelt.',
                    features: [
                        'Fanbase-Seite mit Vereinsfarben, Logo, Spielplan, Ergebnissen und Fan-Links',
                        'Matchday Challenge \u2013 Fans tippen Ergebnisse und sammeln Punkte in der Rangliste',
                        'Spielzeit \u2013 integrierte Browsergames gegen Langeweile in der Halbzeitpause',
                        'Sponsor-Integration \u2013 Partner werden prominent auf der Fanbase pr\u00e4sentiert',
                        'Einfach verwaltbar \u2013 Vereinsmitarbeiter pflegen Inhalte selbst \u00fcber das Online-Dashboard'
                    ]
                },
                bizcard: {
                    emoji: '\u{1F4BC}',
                    name: 'Bizcard',
                    gold: false,
                    demoUrl: 'https://bizzeee.com/card/BC22972/',
                    intro: 'Die Visitenkarte der Zukunft. Bizcard kombiniert NFC-Technologie mit einem QR-Code auf einer physischen Karte. Ein Tap oder Scan gen\u00fcgt und dein Gegen\u00fcber hat alle Kontaktdaten, Social-Media-Profile und den vCard-Download direkt auf dem Smartphone.',
                    features: [
                        'vCard-Download \u2013 Kontakt mit einem Klick ins Adressbuch speichern',
                        'Social Media, LinkedIn, XING, Kalender-Links und Zahlungslinks \u2013 alles auf einer Seite',
                        'Inhalte jederzeit \u00e4nderbar \u2013 neue Nummer? Neuer Job? Einfach online aktualisieren',
                        'Individuelle Farben und Themes \u2013 passend zu deinem Branding',
                        'Analytics \u2013 sieh genau, wie oft deine Karte aufgerufen und dein Kontakt gespeichert wird'
                    ]
                },
                urlaubsmagnet: {
                    emoji: '\u{1F334}',
                    name: 'Urlaubsmagnet',
                    gold: false,
                    demoUrl: 'https://bizzeee.com/urlaub/88XV4AJV/',
                    intro: 'Ein K\u00fchlschrankmagnet, der mehr kann als nur h\u00fcbsch aussehen. Der Urlaubsmagnet kommt mit QR-Code und f\u00fchrt zu einer digitalen Fotogalerie des Urlaubsorts. Perfekt f\u00fcr Souvenir-Shops, Hotels und Ferienregionen \u2013 ein Andenken, das im Haushalt bleibt und dein Marketing auf den K\u00fchlschrank bringt.',
                    features: [
                        'Digitale Fotogalerie mit Alben \u2013 professionelle Fotos und Videos vom Urlaubsort',
                        'K\u00fchlschrank-Marketing \u2013 dein Branding bleibt dauerhaft im Haushalt sichtbar',
                        'Drag & Drop Upload \u2013 Bilder und Videos einfach per Browser hochladen',
                        'Perfekt f\u00fcr Hotels, Regionen und Souvenir-Shops als Verkaufsartikel',
                        'Mobile-optimiert \u2013 der QR-Code wird zu 95% mit dem Smartphone gescannt'
                    ]
                },
                pettag: {
                    emoji: '\u{1F43E}',
                    name: 'My PetTag',
                    gold: false,
                    demoUrl: 'https://bizzeee.com/finderly/QS00133/',
                    intro: 'Dein Haustier kann dir nicht sagen, wo es wohnt \u2013 aber My PetTag schon. Die smarte Haustier-Marke mit QR-Code hilft dabei, entlaufene Tiere schnell und unkompliziert nach Hause zu bringen. Ohne App, ohne Registrierung f\u00fcr den Finder.',
                    features: [
                        'Finder scannt den QR-Code und kann dich sofort anonym kontaktieren',
                        'Tierinfos hinterlegen \u2013 Name, Rasse, besondere Merkmale und medizinische Hinweise',
                        'Keine App n\u00f6tig \u2013 funktioniert direkt im Browser auf jedem Smartphone',
                        'Wetterfest und robust \u2013 h\u00e4lt am Halsband jeder Outdoor-Abenteuer stand',
                        'DSGVO-konform \u2013 deine Privatadresse bleibt gesch\u00fctzt'
                    ]
                },
                notfallpass: {
                    emoji: '\u{1F691}',
                    name: 'Notfallpass',
                    gold: false,
                    demoUrl: 'https://bizzeee.com/notfall/5nphhKkA',
                    intro: 'Im Notfall z\u00e4hlt jede Sekunde. Der Notfallpass mit NFC-Chip speichert lebenswichtige medizinische Informationen und macht sie f\u00fcr Ersthelfer und Rettungskr\u00e4fte sofort zug\u00e4nglich. Allergien, Blutgruppe, Medikamente, Notfallkontakte \u2013 alles auf einen Scan.',
                    features: [
                        'Medizinische Daten sofort verf\u00fcgbar \u2013 Allergien, Blutgruppe, chronische Erkrankungen',
                        'Notfallkontakte hinterlegen \u2013 Angeh\u00f6rige werden im Ernstfall schnell informiert',
                        'NFC + QR-Code \u2013 funktioniert auch ohne Smartphone-Entsperrung des Patienten',
                        'Daten jederzeit aktualisierbar \u2013 neues Medikament? In Sekunden ge\u00e4ndert',
                        'Kann Leben retten \u2013 wenn der Patient nicht mehr selbst kommunizieren kann'
                    ]
                },
                feedback: {
                    emoji: '\u2B50',
                    name: 'Bizzeee Feedback',
                    gold: true,
                    demoUrl: 'https://bizzeee.com/feedback/DWT2CFWA/',
                    intro: 'Bewertungen sind die W\u00e4hrung des Vertrauens. Bizzeee Feedback hilft Unternehmen, systematisch echte Kundenbewertungen zu sammeln und auf den wichtigsten Plattformen sichtbar zu werden. Mehr Bewertungen bedeuten mehr Sichtbarkeit, mehr Vertrauen und mehr Kunden.',
                    features: [
                        'Automatisierte Bewertungsanfragen \u2013 nach dem Kauf oder Besuch per NFC, QR oder Link',
                        'Multi-Plattform \u2013 Kunden direkt zu Google, Trustpilot, ProvenExpert und Co. leiten',
                        'Dashboard mit \u00dcbersicht \u2013 alle Bewertungen an einem Ort verwalten',
                        'Negative Erfahrungen abfangen \u2013 unzufriedene Kunden melden sich intern statt \u00f6ffentlich',
                        'Steigende Sichtbarkeit \u2013 mehr echte Bewertungen verbessern dein lokales Google-Ranking'
                    ]
                },
                leadauction: {
                    emoji: '\u{1F528}',
                    name: 'LeadAuction',
                    gold: true,
                    intro: 'Nicht jeder Lead ist gleich viel wert \u2013 und nicht jeder Anbieter ist der richtige. LeadAuction bringt qualifizierte Kundenanfragen und Dienstleister in Echtzeit zusammen. Anfragen werden versteigert an den Anbieter, der am meisten bietet \u2013 maximaler Wert f\u00fcr beide Seiten.',
                    features: [
                        'Echtzeit-Auktionen \u2013 Leads gehen an den Meistbietenden, nicht an den Schnellsten',
                        'Qualifizierte Anfragen \u2013 Leads werden vorab gefiltert und bewertet',
                        'Transparente Preisgestaltung \u2013 du zahlst nur, was dir der Lead wert ist',
                        'Branchenspezifisch konfigurierbar \u2013 von Handwerk \u00fcber Finanzen bis Immobilien',
                        'Dashboard mit Statistiken \u2013 Conversion-Rate, ROI und Lead-Qualit\u00e4t im Blick'
                    ]
                },
                scale: {
                    emoji: '\u{1F680}',
                    name: 'Bizzeee & Scale',
                    gold: true,
                    intro: 'Du hast eine Vision, aber der Weg zur Umsetzung ist komplex? Bizzeee & Scale ist dein Partner f\u00fcr digitale Transformation. Wir beraten, planen und setzen um \u2013 von der Digitalisierung interner Prozesse bis zur Entwicklung neuer digitaler Gesch\u00e4ftsmodelle.',
                    features: [
                        'Strategieberatung \u2013 wo steht dein Unternehmen, wo soll es hin?',
                        'Digitalisierung von Prozessen \u2013 weniger Papier, mehr Effizienz, weniger Fehler',
                        'Individuelle Software-Entwicklung \u2013 ma\u00dfgeschneiderte L\u00f6sungen statt Standardware',
                        'Wachstumsplanung \u2013 skalierbare Systeme, die mit deinem Erfolg mitwachsen',
                        'Pers\u00f6nliche Betreuung \u2013 kein Callcenter, sondern direkter Draht zu deinem Berater'
                    ]
                },
                digisales: {
                    emoji: '\u{1F6D2}',
                    name: 'Digisales',
                    gold: true,
                    intro: 'Verkaufen im Schlaf? Mit Digisales wird dein Vertrieb digital und automatisiert. Von der Produktpr\u00e4sentation \u00fcber den Bestellprozess bis zur Nachverfolgung \u2013 alles l\u00e4uft, auch wenn du nicht am Schreibtisch sitzt.',
                    features: [
                        'Automatisierte Verkaufsprozesse \u2013 vom ersten Klick bis zur Bestellung',
                        'Physische und digitale Produkte \u2013 eine Plattform f\u00fcr alles',
                        'Kundenmanagement integriert \u2013 Bestellhistorie, Kontakte und Follow-ups',
                        'Anbindung an bestehende Systeme \u2013 Online-Shop, CRM und mehr',
                        'Rund um die Uhr verf\u00fcgbar \u2013 dein digitaler Vertrieb arbeitet 24/7'
                    ]
                }
            };

            // ═══════════ Modal Logic ═══════════
            var modal = document.getElementById('bzl-modal');
            var modalEmoji = document.getElementById('bzl-modal-emoji');
            var modalTitle = document.getElementById('bzl-modal-title');
            var modalIntro = document.getElementById('bzl-modal-intro');
            var modalFeatures = document.getElementById('bzl-modal-features');
            var modalCta = document.getElementById('bzl-modal-cta');
            var modalDemo = document.getElementById('bzl-modal-demo');
            var modalClose = document.getElementById('bzl-modal-close');

            function openModal(productKey) {
                var p = products[productKey];
                if (!p) return;

                modalEmoji.textContent = p.emoji;
                modalTitle.textContent = p.name;
                modalIntro.textContent = p.intro;

                var checkClass = p.gold ? 'bzl-modal-check bzl-gold-check' : 'bzl-modal-check';
                modalFeatures.innerHTML = p.features.map(function(f) {
                    return '<li><span class="' + checkClass + '"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>' + f + '</li>';
                }).join('');

                if (p.gold) {
                    modalCta.classList.add('bzl-modal-cta--gold');
                } else {
                    modalCta.classList.remove('bzl-modal-cta--gold');
                }

                // Demo-Button anzeigen/verstecken
                if (p.demoUrl) {
                    modalDemo.href = p.demoUrl;
                    modalDemo.classList.remove('bzl-modal-demo--hidden');
                    if (p.gold) {
                        modalDemo.classList.add('bzl-modal-demo--gold');
                    } else {
                        modalDemo.classList.remove('bzl-modal-demo--gold');
                    }
                } else {
                    modalDemo.classList.add('bzl-modal-demo--hidden');
                }

                modal.classList.add('is-open');
                document.body.style.overflow = 'hidden';
            }

            function closeModal() {
                modal.classList.remove('is-open');
                document.body.style.overflow = '';
            }

            // Open modal on "Mehr erfahren" click
            document.querySelectorAll('.bzl-open-modal').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    var card = btn.closest('[data-product]');
                    if (card) {
                        openModal(card.getAttribute('data-product'));
                    }
                });
            });

            // Close modal
            modalClose.addEventListener('click', closeModal);
            modal.addEventListener('click', function(e) {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeModal();
            });

            // Close modal on CTA click
            modalCta.addEventListener('click', function() {
                closeModal();
            });

            // ═══════════ Sticky Nav ═══════════
            var nav = document.getElementById('bzl-nav');
            var scrolled = false;

            function onScroll() {
                var shouldBeScrolled = window.scrollY > 40;
                if (shouldBeScrolled !== scrolled) {
                    scrolled = shouldBeScrolled;
                    nav.classList.toggle('is-scrolled', scrolled);
                }
            }

            window.addEventListener('scroll', onScroll, { passive: true });

            // ═══════════ Hamburger Menu ═══════════
            var hamburger = document.getElementById('bzl-hamburger');
            var mobileMenu = document.getElementById('bzl-mobile-menu');

            hamburger.addEventListener('click', function() {
                hamburger.classList.toggle('is-open');
                mobileMenu.classList.toggle('is-open');
                document.body.style.overflow = mobileMenu.classList.contains('is-open') ? 'hidden' : '';
            });

            var mobileLinks = document.querySelectorAll('.bzl-mobile-link');
            for (var i = 0; i < mobileLinks.length; i++) {
                mobileLinks[i].addEventListener('click', function() {
                    hamburger.classList.remove('is-open');
                    mobileMenu.classList.remove('is-open');
                    document.body.style.overflow = '';
                });
            }

            // ═══════════ Scroll Reveal ═══════════
            if ('IntersectionObserver' in window) {
                var reveals = document.querySelectorAll('.bzl-reveal');
                var observer = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, {
                    threshold: 0.15,
                    rootMargin: '0px 0px -40px 0px'
                });

                reveals.forEach(function(el) {
                    observer.observe(el);
                });
            } else {
                document.querySelectorAll('.bzl-reveal').forEach(function(el) {
                    el.classList.add('is-visible');
                });
            }

            // ═══════════ Smooth Scroll ═══════════
            document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
                anchor.addEventListener('click', function(e) {
                    var href = this.getAttribute('href');
                    if (href === '#') return;
                    var target = document.querySelector(href);
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            });

            // ═══════════ Scroll Hint ═══════════
            var scrollHint = document.querySelector('.bzl-scroll-hint');
            if (scrollHint) {
                var hideHint = function() {
                    if (window.scrollY > 100) {
                        scrollHint.style.opacity = '0';
                        scrollHint.style.transition = 'opacity 0.5s';
                        window.removeEventListener('scroll', hideHint);
                    }
                };
                window.addEventListener('scroll', hideHint, { passive: true });
            }

        })();
    </script>

</body>
</html>
