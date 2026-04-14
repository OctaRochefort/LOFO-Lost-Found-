<?php
require_once 'config/database.php';
include 'includes/header.php';
?>

<style>
    /* ===== PREMIUM DARK THEME WITH GRADIENTS ===== */
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    :root {
        /* Premium Dark Color Palette */
        --bg-primary: #0A0F1E;
        --bg-secondary: #151B2B;
        --bg-card: rgba(21, 27, 43, 0.8);
        
        /* Accent Colors */
        --primary: #6366F1;
        --primary-dark: #4F46E5;
        --primary-light: #818CF8;
        --secondary: #EC4899;
        --secondary-dark: #DB2777;
        --secondary-light: #F472B6;
        --success: #10B981;
        --warning: #F59E0B;
        --info: #14B8A6;
        
        /* Gradients */
        --gradient-primary: linear-gradient(135deg, #6366F1, #8B5CF6);
        --gradient-secondary: linear-gradient(135deg, #EC4899, #8B5CF6);
        --gradient-success: linear-gradient(135deg, #10B981, #14B8A6);
        
        /* Text Colors */
        --text-primary: #FFFFFF;
        --text-secondary: #94A3B8;
        --text-muted: #64748B;
        
        /* Shadows */
        --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 10px 15px rgba(0, 0, 0, 0.2);
        --shadow-lg: 0 20px 25px rgba(0, 0, 0, 0.3);
        --shadow-xl: 0 30px 40px rgba(0, 0, 0, 0.4);
        --shadow-glow: 0 0 30px rgba(99, 102, 241, 0.3);
        
        /* Border Radius */
        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --radius-xl: 20px;
        --radius-2xl: 24px;
        --radius-full: 9999px;
        
        /* Spacing */
        --space-xs: 4px;
        --space-sm: 8px;
        --space-md: 12px;
        --space-lg: 16px;
        --space-xl: 20px;
        --space-2xl: 24px;
        --space-3xl: 32px;
        --space-4xl: 40px;
        --space-5xl: 48px;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: var(--bg-primary);
        color: var(--text-primary);
        min-height: 100vh;
        position: relative;
        overflow-x: hidden;
        line-height: 1.5;
    }

    /* ===== ANIMATED BACKGROUND ===== */
    .premium-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -1;
        overflow: hidden;
    }

    .gradient-sphere {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.1;
        mix-blend-mode: screen;
        animation: sphereFloat 20s ease-in-out infinite;
    }

    .sphere-1 {
        width: 600px;
        height: 600px;
        background: var(--primary);
        top: -200px;
        right: -200px;
        animation-delay: 0s;
    }

    .sphere-2 {
        width: 500px;
        height: 500px;
        background: var(--secondary);
        bottom: -200px;
        left: -200px;
        animation-delay: 5s;
    }

    .sphere-3 {
        width: 400px;
        height: 400px;
        background: var(--success);
        top: 50%;
        left: 30%;
        transform: translate(-50%, -50%);
        animation-delay: 10s;
    }

    .noise-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMDAiIGhlaWdodD0iMzAwIj48ZmlsdGVyIGlkPSJmIj48ZmVUdXJidWxlbmNlIHR5cGU9ImZyYWN0YWxOb2lzZSIgYmFzZUZyZXF1ZW5jeT0iLjc0IiBudW1PY3RhdmVzPSIzIiAvPjwvZmlsdGVyPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbHRlcj0idXJsKCNmKSIgb3BhY2l0eT0iMC4wMjUiIC8+PC9zdmc+');
        opacity: 0.15;
        pointer-events: none;
        z-index: -1;
    }

    .grid-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: 
            linear-gradient(rgba(99, 102, 241, 0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(99, 102, 241, 0.03) 1px, transparent 1px);
        background-size: 50px 50px;
        pointer-events: none;
        z-index: -1;
    }

    @keyframes sphereFloat {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -30px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
    }

    /* ===== PREMIUM CONTAINER ===== */
    .premium-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 var(--space-3xl);
        position: relative;
    }

    /* ===== HERO SECTION ===== */
    .premium-hero {
        min-height: 80vh;
        display: flex;
        align-items: center;
        position: relative;
        padding: var(--space-5xl) 0;
    }

    .premium-badge {
        display: inline-flex;
        align-items: center;
        gap: var(--space-sm);
        background: rgba(99, 102, 241, 0.1);
        border: 1px solid rgba(99, 102, 241, 0.2);
        backdrop-filter: blur(10px);
        padding: var(--space-sm) var(--space-xl);
        border-radius: var(--radius-full);
        color: var(--text-primary);
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: var(--space-3xl);
        animation: slideInUp 0.8s ease;
    }

    .premium-badge i {
        color: var(--primary);
        animation: pulse 2s ease-in-out infinite;
    }

    .premium-title {
        font-size: clamp(2rem, 5vw, 4rem);
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: var(--space-2xl);
        color: var(--text-primary);
        animation: slideInUp 1s ease;
    }

    .premium-gradient-text {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        position: relative;
        display: inline-block;
    }

    .premium-desc {
        font-size: 1.1rem;
        color: var(--text-secondary);
        max-width: 550px;
        margin-bottom: var(--space-4xl);
        line-height: 1.6;
        animation: slideInUp 1.2s ease;
    }

    .premium-buttons {
        display: flex;
        gap: var(--space-lg);
        margin-bottom: var(--space-5xl);
        animation: slideInUp 1.4s ease;
        flex-wrap: wrap;
    }

    .btn-premium-primary {
        background: var(--gradient-primary);
        color: var(--text-primary);
        border: none;
        padding: var(--space-lg) var(--space-4xl);
        border-radius: var(--radius-full);
        font-weight: 600;
        font-size: 1rem;
        display: inline-flex;
        align-items: center;
        gap: var(--space-sm);
        box-shadow: var(--shadow-glow);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-premium-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px -5px var(--primary);
    }

    .btn-premium-outline {
        background: transparent;
        color: var(--text-primary);
        border: 1px solid rgba(99, 102, 241, 0.3);
        padding: var(--space-lg) var(--space-4xl);
        border-radius: var(--radius-full);
        font-weight: 600;
        font-size: 1rem;
        display: inline-flex;
        align-items: center;
        gap: var(--space-sm);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-premium-outline:hover {
        border-color: var(--primary);
        background: rgba(99, 102, 241, 0.1);
        transform: translateY(-2px);
    }

    /* ===== PREMIUM STATS ===== */
    .premium-stats {
        display: flex;
        gap: var(--space-5xl);
        animation: slideInUp 1.6s ease;
        flex-wrap: wrap;
    }

    .premium-stat {
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .premium-stat:not(:last-child)::after {
        content: '';
        position: absolute;
        right: -40px;
        top: 50%;
        transform: translateY(-50%);
        width: 1px;
        height: 40px;
        background: rgba(99, 102, 241, 0.2);
    }

    .premium-stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        line-height: 1;
        margin-bottom: var(--space-xs);
    }

    .premium-stat-label {
        font-size: 0.9rem;
        color: var(--text-secondary);
        font-weight: 500;
    }

    /* ===== HERO IMAGE ===== */
    .premium-hero-image {
        position: relative;
        animation: floatImage 6s ease-in-out infinite;
        max-width: 500px;
        margin: 0 auto;
    }

    .premium-hero-image img {
        width: 100%;
        height: auto;
        border-radius: var(--radius-2xl);
        box-shadow: var(--shadow-xl), var(--shadow-glow);
        border: 2px solid rgba(99, 102, 241, 0.2);
        position: relative;
        z-index: 2;
    }

    .image-glow {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: var(--gradient-primary);
        border-radius: var(--radius-2xl);
        filter: blur(30px);
        opacity: 0.2;
        z-index: 1;
        animation: glowPulse 3s ease-in-out infinite;
    }

    .floating-card {
        position: absolute;
        background: rgba(21, 27, 43, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(99, 102, 241, 0.2);
        padding: var(--space-sm) var(--space-lg);
        border-radius: var(--radius-full);
        display: flex;
        align-items: center;
        gap: var(--space-sm);
        box-shadow: var(--shadow-lg), var(--shadow-glow);
        z-index: 3;
        animation: float 5s ease-in-out infinite;
        white-space: nowrap;
    }

    .floating-card i {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        background: var(--gradient-primary);
        color: white;
    }

    .card-1 {
        top: 15%;
        left: -20px;
        animation-delay: 0s;
    }

    .card-2 {
        bottom: 15%;
        right: -20px;
        animation-delay: 2.5s;
    }

    @keyframes floatImage {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-15px); }
    }

    @keyframes float {
        0%, 100% { transform: translate(0, 0); }
        50% { transform: translate(-5px, -5px); }
    }

    /* ===== STATISTICS CARDS ===== */
    .stats-grid {
        margin: var(--space-5xl) 0;
    }

    .stat-card {
        background: rgba(21, 27, 43, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(99, 102, 241, 0.1);
        border-radius: var(--radius-xl);
        padding: var(--space-2xl);
        display: flex;
        align-items: center;
        gap: var(--space-xl);
        box-shadow: var(--shadow-md);
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 0;
        background: var(--gradient-primary);
        transition: height 0.3s ease;
    }

    .stat-card:hover::before {
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg), var(--shadow-glow);
        border-color: rgba(99, 102, 241, 0.2);
    }

    .stat-icon {
        width: 70px;
        height: 70px;
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        flex-shrink: 0;
    }

    .stat-card:nth-child(1) .stat-icon { background: var(--gradient-primary); }
    .stat-card:nth-child(2) .stat-icon { background: var(--gradient-secondary); }
    .stat-card:nth-child(3) .stat-icon { background: var(--gradient-success); }

    .stat-content {
        flex: 1;
    }

    .stat-number {
        font-size: 2.2rem;
        font-weight: 800;
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        line-height: 1;
        margin-bottom: var(--space-xs);
    }

    .stat-label {
        color: var(--text-secondary);
        font-size: 0.95rem;
        font-weight: 500;
        margin: 0;
    }

    /* ===== SECTION HEADER ===== */
    .section-header {
        text-align: center;
        margin-bottom: var(--space-5xl);
    }

    .section-subtitle {
        display: inline-flex;
        align-items: center;
        gap: var(--space-sm);
        background: rgba(99, 102, 241, 0.1);
        border: 1px solid rgba(99, 102, 241, 0.2);
        backdrop-filter: blur(10px);
        padding: var(--space-xs) var(--space-xl);
        border-radius: var(--radius-full);
        color: var(--text-primary);
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: var(--space-lg);
    }

    .section-title {
        font-size: clamp(1.8rem, 4vw, 2.8rem);
        font-weight: 800;
        margin-bottom: var(--space-lg);
        color: var(--text-primary);
    }

    .section-title span {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .section-desc {
        font-size: 1rem;
        color: var(--text-secondary);
        max-width: 600px;
        margin: 0 auto;
        line-height: 1.6;
    }

    /* ===== FEATURE CARDS ===== */
    .feature-card {
        background: rgba(21, 27, 43, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(99, 102, 241, 0.1);
        border-radius: var(--radius-xl);
        padding: var(--space-3xl);
        text-align: center;
        box-shadow: var(--shadow-md);
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-primary);
        transform: scaleX(0);
        transition: transform 0.3s ease;
        transform-origin: left;
    }

    .feature-card:hover::before {
        transform: scaleX(1);
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg), var(--shadow-glow);
        border-color: rgba(99, 102, 241, 0.2);
    }

    .feature-icon {
        width: 100px;
        height: 100px;
        border-radius: var(--radius-xl);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto var(--space-2xl);
        font-size: 2.5rem;
        color: white;
    }

    .feature-card:nth-child(1) .feature-icon { background: var(--gradient-primary); }
    .feature-card:nth-child(2) .feature-icon { background: var(--gradient-secondary); }
    .feature-card:nth-child(3) .feature-icon { background: var(--gradient-success); }

    .feature-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: var(--space-lg);
        color: var(--text-primary);
    }

    .feature-desc {
        color: var(--text-secondary);
        margin-bottom: var(--space-2xl);
        line-height: 1.6;
        font-size: 0.95rem;
    }

    .feature-link {
        color: var(--text-primary);
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: var(--space-sm);
        transition: gap 0.3s ease;
        background: rgba(99, 102, 241, 0.1);
        padding: var(--space-sm) var(--space-2xl);
        border-radius: var(--radius-full);
        border: 1px solid rgba(99, 102, 241, 0.2);
    }

    .feature-link:hover {
        gap: var(--space-lg);
        background: var(--gradient-primary);
        border-color: transparent;
    }

    /* ===== ITEM CARDS ===== */
    .items-grid {
        margin: var(--space-4xl) 0;
    }

    .item-card {
        background: rgba(21, 27, 43, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(99, 102, 241, 0.1);
        border-radius: var(--radius-xl);
        padding: var(--space-2xl);
        box-shadow: var(--shadow-md);
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }

    .item-card::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--gradient-primary);
        transform: scaleX(0);
        transition: transform 0.3s ease;
        transform-origin: left;
    }

    .item-card:hover::after {
        transform: scaleX(1);
    }

    .item-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg), var(--shadow-glow);
        border-color: rgba(99, 102, 241, 0.2);
    }

    .item-badge {
        position: absolute;
        top: var(--space-lg);
        right: var(--space-lg);
        padding: var(--space-xs) var(--space-lg);
        border-radius: var(--radius-full);
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: rgba(99, 102, 241, 0.2);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(99, 102, 241, 0.2);
        color: var(--text-primary);
    }

    .item-icon {
        width: 60px;
        height: 60px;
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: white;
        margin-bottom: var(--space-lg);
        background: var(--gradient-primary);
    }

    .item-title {
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: var(--space-lg);
        color: var(--text-primary);
    }

    .item-info {
        display: flex;
        flex-direction: column;
        gap: var(--space-sm);
        margin-bottom: var(--space-lg);
    }

    .item-info div {
        display: flex;
        align-items: center;
        gap: var(--space-sm);
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    .item-info i {
        width: 18px;
        color: var(--primary);
        font-size: 0.9rem;
    }

    .view-all {
        display: inline-flex;
        align-items: center;
        gap: var(--space-sm);
        color: var(--text-primary);
        font-weight: 600;
        text-decoration: none;
        padding: var(--space-sm) var(--space-2xl);
        border-radius: var(--radius-full);
        background: rgba(99, 102, 241, 0.1);
        border: 1px solid rgba(99, 102, 241, 0.2);
        transition: all 0.3s ease;
    }

    .view-all:hover {
        gap: var(--space-lg);
        background: var(--gradient-primary);
        border-color: transparent;
        transform: translateY(-2px);
        box-shadow: var(--shadow-glow);
    }

    /* ===== CTA SECTION ===== */
    .cta-section {
        background: rgba(21, 27, 43, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(99, 102, 241, 0.2);
        border-radius: var(--radius-2xl);
        padding: var(--space-5xl);
        margin: var(--space-5xl) 0;
        position: relative;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }

    .cta-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.1), transparent 70%);
        border-radius: 50%;
        animation: pulseGlow 4s ease-in-out infinite;
    }

    .cta-content {
        position: relative;
        z-index: 2;
    }

    .cta-title {
        font-size: clamp(1.8rem, 4vw, 2.5rem);
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: var(--space-lg);
    }

    .cta-desc {
        font-size: 1rem;
        color: var(--text-secondary);
        max-width: 450px;
        line-height: 1.6;
    }

    .cta-buttons {
        display: flex;
        gap: var(--space-lg);
        justify-content: flex-end;
        flex-wrap: wrap;
        position: relative;
        z-index: 2;
    }

    .btn-cta-1 {
        background: var(--gradient-primary);
        color: var(--text-primary);
        border: none;
        padding: var(--space-lg) var(--space-3xl);
        border-radius: var(--radius-full);
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: var(--space-sm);
        box-shadow: var(--shadow-glow);
        transition: all 0.3s ease;
    }

    .btn-cta-1:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 25px -5px var(--primary);
    }

    .btn-cta-2 {
        background: transparent;
        color: var(--text-primary);
        border: 1px solid rgba(99, 102, 241, 0.3);
        padding: var(--space-lg) var(--space-3xl);
        border-radius: var(--radius-full);
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: var(--space-sm);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }

    .btn-cta-2:hover {
        border-color: var(--primary);
        background: rgba(99, 102, 241, 0.1);
        transform: translateY(-2px);
    }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        background: rgba(21, 27, 43, 0.7);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(99, 102, 241, 0.1);
        border-radius: var(--radius-2xl);
        padding: var(--space-5xl);
        text-align: center;
        box-shadow: var(--shadow-md);
    }

    .empty-state i {
        font-size: 4rem;
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: var(--space-lg);
    }

    .empty-state p {
        color: var(--text-secondary);
        font-size: 1.1rem;
    }

    /* ===== ANIMATIONS ===== */
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    @keyframes pulseGlow {
        0%, 100% { opacity: 0.1; transform: scale(1); }
        50% { opacity: 0.2; transform: scale(1.1); }
    }

    @keyframes glowPulse {
        0%, 100% { opacity: 0.2; filter: blur(30px); }
        50% { opacity: 0.3; filter: blur(35px); }
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .premium-container {
            padding: 0 var(--space-xl);
        }

        .premium-hero {
            min-height: auto;
            padding: var(--space-4xl) 0;
        }

        .premium-stats {
            gap: var(--space-4xl);
        }

        .premium-stat:not(:last-child)::after {
            right: -30px;
        }

        .cta-section {
            padding: var(--space-4xl);
        }

        .cta-buttons {
            justify-content: flex-start;
            margin-top: var(--space-3xl);
        }

        .premium-hero-image {
            margin-top: var(--space-4xl);
            max-width: 400px;
        }

        .floating-card {
            display: none;
        }
    }

    @media (max-width: 768px) {
        .premium-container {
            padding: 0 var(--space-lg);
        }

        .premium-hero {
            padding: var(--space-3xl) 0;
        }

        .premium-badge {
            margin-bottom: var(--space-2xl);
        }

        .premium-desc {
            margin-bottom: var(--space-3xl);
        }

        .premium-buttons {
            margin-bottom: var(--space-4xl);
            flex-direction: column;
        }

        .btn-premium-primary,
        .btn-premium-outline {
            width: 100%;
            justify-content: center;
        }

        .premium-stats {
            flex-direction: column;
            gap: var(--space-2xl);
        }

        .premium-stat:not(:last-child)::after {
            display: none;
        }

        .premium-stat-number {
            font-size: 2rem;
        }

        .stat-card {
            padding: var(--space-xl);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
        }

        .stat-number {
            font-size: 1.8rem;
        }

        .feature-card {
            padding: var(--space-2xl);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            font-size: 2rem;
            margin-bottom: var(--space-xl);
        }

        .feature-title {
            font-size: 1.3rem;
            margin-bottom: var(--space-lg);
        }

        .cta-section {
            padding: var(--space-3xl);
        }

        .cta-buttons {
            flex-direction: column;
        }

        .btn-cta-1,
        .btn-cta-2 {
            width: 100%;
            justify-content: center;
        }

        .premium-hero-image {
            max-width: 300px;
        }
    }

    @media (max-width: 576px) {
        .premium-container {
            padding: 0 var(--space-lg);
        }

        .premium-title {
            font-size: 1.8rem;
        }

        .premium-desc {
            font-size: 0.95rem;
        }

        .premium-badge {
            font-size: 0.8rem;
            padding: var(--space-xs) var(--space-lg);
        }

        .stat-card {
            flex-direction: column;
            text-align: center;
            padding: var(--space-xl);
        }

        .stat-icon {
            margin-bottom: var(--space-lg);
        }

        .stat-number {
            font-size: 1.6rem;
        }

        .section-title {
            font-size: 1.6rem;
        }

        .section-desc {
            font-size: 0.95rem;
        }

        .feature-card {
            padding: var(--space-xl);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            font-size: 1.8rem;
        }

        .feature-title {
            font-size: 1.2rem;
        }

        .feature-desc {
            font-size: 0.9rem;
        }

        .item-card {
            padding: var(--space-lg);
        }

        .item-icon {
            width: 50px;
            height: 50px;
            font-size: 1.5rem;
        }

        .item-title {
            font-size: 1.1rem;
        }

        .item-info div {
            font-size: 0.85rem;
        }

        .cta-section {
            padding: var(--space-2xl);
        }

        .cta-title {
            font-size: 1.5rem;
        }

        .cta-desc {
            font-size: 0.95rem;
        }

        .empty-state {
            padding: var(--space-3xl);
        }

        .empty-state i {
            font-size: 3rem;
        }

        .empty-state p {
            font-size: 1rem;
        }

        .premium-hero-image {
            max-width: 250px;
        }
    }

    /* Landscape Mode */
    @media (max-height: 600px) and (orientation: landscape) {
        .premium-hero {
            min-height: auto;
            padding: var(--space-3xl) 0;
        }

        .premium-hero-image {
            max-width: 300px;
        }

        .floating-card {
            display: none;
        }
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }

    ::-webkit-scrollbar-track {
        background: var(--bg-secondary);
    }

    ::-webkit-scrollbar-thumb {
        background: var(--gradient-primary);
        border-radius: var(--radius-full);
    }

    ::-webkit-scrollbar-thumb:hover {
        background: var(--gradient-secondary);
    }
</style>

<!-- PREMIUM ANIMATED BACKGROUND -->
<div class="premium-bg">
    <div class="gradient-sphere sphere-1"></div>
    <div class="gradient-sphere sphere-2"></div>
    <div class="gradient-sphere sphere-3"></div>
    <div class="noise-overlay"></div>
    <div class="grid-overlay"></div>
</div>

<!-- HERO SECTION -->
<section class="premium-hero">
    <div class="premium-container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="premium-badge" data-aos="fade-up">
                    <i class="bi bi-stars"></i>
                    <span>#LostAndFoundSMKN2BKL</span>
                </div>
                
                <h1 class="premium-title" data-aos="fade-up" data-aos-delay="100">
                    Temukan Kembali <br>
                    <span class="premium-gradient-text">Barang Berharga</span> Mu
                </h1>
                
                <p class="premium-desc" data-aos="fade-up" data-aos-delay="200">
                    Platform digital premium khusus siswa SMKN 2 Bangkalan untuk melaporkan dan mencari barang hilang dengan cepat, mudah, dan terpercaya.
                </p>
                
                <div class="premium-buttons" data-aos="fade-up" data-aos-delay="300">
                    <a href="cari-barang.php" class="btn-premium-primary">
                        <i class="bi bi-search"></i> Cari Barang
                    </a>
                    <a href="laporkan-hilang.php" class="btn-premium-outline">
                        <i class="bi bi-flag"></i> Laporkan Sekarang
                    </a>
                </div>
                
                <div class="premium-stats" data-aos="fade-up" data-aos-delay="400">
                    <?php 
                        $count_success = $conn->query("SELECT COUNT(*) as total FROM lost_items WHERE status = 'dikembalikan'")->fetch_assoc()['total'] ?? 0;
                        $count_items = $conn->query("SELECT (SELECT COUNT(*) FROM lost_items) + (SELECT COUNT(*) FROM found_items) as total")->fetch_assoc()['total'] ?? 0;
                    ?>
                    <div class="premium-stat">
                        <span class="premium-stat-number"><?php echo $count_success; ?>+</span>
                        <span class="premium-stat-label">Berhasil Dikembalikan</span>
                    </div>
                    <div class="premium-stat">
                        <span class="premium-stat-number"><?php echo $count_items; ?>+</span>
                        <span class="premium-stat-label">Total Laporan</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="premium-hero-image" data-aos="fade-left" data-aos-delay="500">
                    <div class="image-glow"></div>
                    <img src="img/lofo_logo's.png" alt="LOFO Premium" loading="lazy">
                    <div class="floating-card card-1">
                        <i class="bi bi-shield-check"></i>
                        <span>100% Aman</span>
                    </div>
                    <div class="floating-card card-2">
                        <i class="bi bi-check-circle"></i>
                        <span>100% Terpercaya</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATISTICS CARDS -->
<section class="stats-grid">
    <div class="premium-container">
        <?php
        $query_lost = "SELECT COUNT(*) as total FROM lost_items WHERE status = 'hilang'";
        $query_found = "SELECT COUNT(*) as total FROM found_items WHERE status = 'ditemukan'";
        $query_returned = "SELECT COUNT(*) as total FROM lost_items WHERE status = 'dikembalikan'";
        
        $result_lost = $conn->query($query_lost);
        $result_found = $conn->query($query_found);
        $result_returned = $conn->query($query_returned);
        
        $total_lost = $result_lost->fetch_assoc()['total'] ?? 0;
        $total_found = $result_found->fetch_assoc()['total'] ?? 0;
        $total_returned = $result_returned->fetch_assoc()['total'] ?? 0;
        ?>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number"><?php echo $total_lost; ?></div>
                        <p class="stat-label">Barang Hilang</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-gift"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number"><?php echo $total_found; ?></div>
                        <p class="stat-label">Barang Temuan</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number"><?php echo $total_returned; ?></div>
                        <p class="stat-label">Dikembalikan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES SECTION -->
<section>
    <div class="premium-container">
        <div class="section-header" data-aos="fade-up">
            <div class="section-subtitle">
                <i class="bi bi-stars"></i>
                <span>Cara Kerja</span>
            </div>
            <h2 class="section-title">
                Bagaimana <span>LOFO</span> Bekerja?
            </h2>
            <p class="section-desc">
                Tiga langkah mudah untuk menemukan atau mengembalikan barang
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-search"></i>
                    </div>
                    <h3 class="feature-title">Cari Barang</h3>
                    <p class="feature-desc">
                        Temukan barang hilang dengan pencarian cepat berdasarkan nama, jenis, atau lokasi.
                    </p>
                    <a href="cari-barang.php" class="feature-link">
                        Mulai Cari <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-flag"></i>
                    </div>
                    <h3 class="feature-title">Lapor Hilang</h3>
                    <p class="feature-desc">
                        Laporkan barang yang hilang dengan detail lengkap untuk memudahkan pencarian.
                    </p>
                    <a href="laporkan-hilang.php" class="feature-link">
                        Laporkan <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-gift"></i>
                    </div>
                    <h3 class="feature-title">Lapor Temuan</h3>
                    <p class="feature-desc">
                        Temukan barang? Laporkan segera agar bisa dikembalikan kepada pemiliknya.
                    </p>
                    <a href="laporkan-ditemukan.php" class="feature-link">
                        Laporkan <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- LATEST ITEMS SECTION -->
<section>
    <div class="premium-container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-5" data-aos="fade-up">
            <div>
                <div class="section-subtitle" style="margin-bottom: 10px;">
                    <i class="bi bi-clock-history"></i>
                    <span>Terbaru</span>
                </div>
                <h2 class="section-title" style="font-size: 2.2rem; margin-bottom: 0;">
                    Barang <span>Hilang & Temuan</span>
                </h2>
            </div>
            <a href="daftar-barang.php" class="view-all">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        
        <div class="row g-4 items-grid">
            <?php
            // Query barang hilang terbaru
            $query_recent_lost = "SELECT id, nama_barang, lokasi_hilang, tanggal_hilang, jenis_barang
                                  FROM lost_items 
                                  WHERE status = 'hilang' 
                                  ORDER BY created_at DESC 
                                  LIMIT 2";
            $result_recent_lost = $conn->query($query_recent_lost);
            
            if ($result_recent_lost && $result_recent_lost->num_rows > 0):
                $delay = 100;
                while($item = $result_recent_lost->fetch_assoc()):
            ?>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                <div class="item-card">
                    <div class="item-badge">Hilang</div>
                    <div class="item-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h4 class="item-title"><?php echo htmlspecialchars($item['nama_barang']); ?></h4>
                    <div class="item-info">
                        <div>
                            <i class="bi bi-tag"></i>
                            <span><?php echo htmlspecialchars($item['jenis_barang']); ?></span>
                        </div>
                        <div>
                            <i class="bi bi-geo-alt"></i>
                            <span><?php echo htmlspecialchars(substr($item['lokasi_hilang'], 0, 25)); ?></span>
                        </div>
                        <div>
                            <i class="bi bi-calendar3"></i>
                            <span><?php echo date('d M Y', strtotime($item['tanggal_hilang'])); ?></span>
                        </div>
                    </div>
                    <a href="detail-barang.php?id=<?php echo $item['id']; ?>&type=lost" class="stretched-link"></a>
                </div>
            </div>
            <?php 
                    $delay += 100;
                endwhile;
            endif; 
            
            // Query barang temuan terbaru
            $query_recent_found = "SELECT id, nama_barang, lokasi_ditemukan, tanggal_ditemukan, jenis_barang
                                   FROM found_items 
                                   WHERE status = 'ditemukan' 
                                   ORDER BY created_at DESC 
                                   LIMIT 2";
            $result_recent_found = $conn->query($query_recent_found);
            
            if ($result_recent_found && $result_recent_found->num_rows > 0):
                while($item = $result_recent_found->fetch_assoc()):
            ?>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
                <div class="item-card">
                    <div class="item-badge">Temuan</div>
                    <div class="item-icon">
                        <i class="bi bi-gift"></i>
                    </div>
                    <h4 class="item-title"><?php echo htmlspecialchars($item['nama_barang']); ?></h4>
                    <div class="item-info">
                        <div>
                            <i class="bi bi-tag"></i>
                            <span><?php echo htmlspecialchars($item['jenis_barang']); ?></span>
                        </div>
                        <div>
                            <i class="bi bi-geo-alt"></i>
                            <span><?php echo htmlspecialchars(substr($item['lokasi_ditemukan'], 0, 25)); ?></span>
                        </div>
                        <div>
                            <i class="bi bi-calendar3"></i>
                            <span><?php echo date('d M Y', strtotime($item['tanggal_ditemukan'])); ?></span>
                        </div>
                    </div>
                    <a href="detail-barang.php?id=<?php echo $item['id']; ?>&type=found" class="stretched-link"></a>
                </div>
            </div>
            <?php 
                    $delay += 100;
                endwhile;
            endif; 
            
            // Jika tidak ada data
            if (($result_recent_lost && $result_recent_lost->num_rows == 0) && ($result_recent_found && $result_recent_found->num_rows == 0)):
            ?>
            <div class="col-12" data-aos="fade-up">
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>Belum ada barang yang dilaporkan. Jadilah yang pertama!</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section>
    <div class="premium-container">
        <div class="cta-section" data-aos="fade-up">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="cta-content">
                        <h3 class="cta-title">Siap Membantu Sesama?</h3>
                        <p class="cta-desc">
                            Laporkan barang hilang atau temuan sekarang juga. Bersama kita bisa membantu teman yang kehilangan.
                        </p>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="cta-buttons">
                        <a href="laporkan-hilang.php" class="btn-cta-1">
                            <i class="bi bi-flag"></i> Lapor Hilang
                        </a>
                        <a href="laporkan-ditemukan.php" class="btn-cta-2">
                            <i class="bi bi-gift"></i> Lapor Temuan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SPACER -->
<div style="height: 60px;"></div>

<?php include 'includes/footer.php'; ?>