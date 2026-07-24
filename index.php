<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Portfolio - Khanssa Alicia Fair</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        /* ===== RESET ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0d0a14;
            color: #f1f0f5;
            overflow-x: hidden;
        }

        /* ================================================================
           ANIMASI BACKGROUND
           ================================================================ */

        #particles-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        .glow-orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(130px);
            opacity: 0.15;
            z-index: 0;
            pointer-events: none;
            animation: floatOrb 16s ease-in-out infinite alternate;
        }

        .glow-orb.g1 {
            width: 450px;
            height: 450px;
            background: #c084fc;
            top: -150px;
            right: -100px;
            animation-delay: 0s;
        }

        .glow-orb.g2 {
            width: 350px;
            height: 350px;
            background: #f472b6;
            bottom: -120px;
            left: -100px;
            animation-delay: -6s;
        }

        @keyframes floatOrb {
            0% {
                transform: translate(0, 0) scale(1);
            }
            50% {
                transform: translate(40px, -30px) scale(1.08);
            }
            100% {
                transform: translate(-20px, 30px) scale(0.92);
            }
        }

        /* ================================================================
           ANIMASI SCROLL - FADE IN
           ================================================================ */

        .fade-in {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .fade-in-left {
            opacity: 0;
            transform: translateX(-50px);
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .fade-in-left.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .fade-in-right {
            opacity: 0;
            transform: translateX(50px);
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .fade-in-right.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .fade-in-up {
            opacity: 0;
            transform: translateY(60px) scale(0.95);
            transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .fade-in-up.visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .delay-1 {
            transition-delay: 0.1s;
        }
        .delay-2 {
            transition-delay: 0.2s;
        }
        .delay-3 {
            transition-delay: 0.3s;
        }
        .delay-4 {
            transition-delay: 0.4s;
        }
        .delay-5 {
            transition-delay: 0.5s;
        }
        .delay-6 {
            transition-delay: 0.6s;
        }
        .delay-7 {
            transition-delay: 0.7s;
        }
        .delay-8 {
            transition-delay: 0.8s;
        }

        /* ===== CONTAINER ===== */
        .container {
            max-width: 1050px;
            margin: 0 auto;
            padding: 0 30px;
            position: relative;
            z-index: 1;
        }

        /* ===== NAVBAR ===== */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 28px;
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.04);
            border-radius: 14px;
            position: sticky;
            top: 16px;
            z-index: 999;
            margin-top: 16px;
            transition: all 0.4s;
        }

        nav:hover {
            border-color: rgba(192, 132, 252, 0.2);
            box-shadow: 0 8px 32px rgba(192, 132, 252, 0.05);
        }

        .logo {
            font-size: 1.2rem;
            font-weight: 800;
            color: #f1f0f5;
            letter-spacing: -0.3px;
        }

        .logo span {
            background: linear-gradient(135deg, #c084fc, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            gap: 28px;
            list-style: none;
        }

        .nav-links a {
            color: rgba(255, 255, 255, 0.35);
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 500;
            transition: all 0.3s;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #c084fc, #f472b6);
            transition: width 0.3s;
            border-radius: 2px;
        }

        .nav-links a:hover {
            color: #ffffff;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .hamburger {
            display: none;
            font-size: 1.2rem;
            color: #f1f0f5;
            cursor: pointer;
        }

        /* ===== HERO ===== */
        #hero {
            min-height: 85vh;
            display: flex;
            align-items: center;
            padding: 30px 0;
        }

        .hero-wrapper {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 50px;
            align-items: center;
        }

        /* ===== HERO IMAGE (KIRI) ===== */
        .hero-image {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-image .avatar-wrapper {
            position: relative;
            width: 280px;
            height: 280px;
        }

        .hero-image .avatar-wrapper .ring {
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            border: 1.5px solid rgba(192, 132, 252, 0.1);
            animation: spin 30s linear infinite;
        }

        .hero-image .avatar-wrapper .ring:nth-child(2) {
            inset: -16px;
            border-color: rgba(244, 114, 182, 0.06);
            animation-duration: 40s;
            animation-direction: reverse;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(192, 132, 252, 0.1);
            box-shadow: 0 8px 50px rgba(192, 132, 252, 0.04);
            position: relative;
            z-index: 1;
            transition: all 0.5s;
        }

        .hero-image img:hover {
            transform: scale(1.03);
            border-color: rgba(192, 132, 252, 0.3);
            box-shadow: 0 8px 60px rgba(192, 132, 252, 0.15);
        }

        /* ===== HERO TEXT (KANAN) ===== */
        .hero-text .badge {
            display: inline-block;
            padding: 3px 14px;
            background: rgba(192, 132, 252, 0.06);
            border: 1px solid rgba(192, 132, 252, 0.06);
            border-radius: 50px;
            font-size: 0.65rem;
            color: #c084fc;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
            animation: pulseBadge 3s ease-in-out infinite;
        }

        @keyframes pulseBadge {
            0%,
            100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }

        .hero-text h1 {
            font-size: 3.2rem;
            font-weight: 900;
            line-height: 1.1;
            color: #f1f0f5;
            margin-bottom: 4px;
        }

        .hero-text h1 .highlight {
            background: linear-gradient(135deg, #c084fc, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-size: 200% 200%;
            animation: gradientMove 4s ease-in-out infinite;
        }

        @keyframes gradientMove {
            0%,
            100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }

        .hero-text .subtitle {
            font-size: 1rem;
            color: rgba(255, 255, 255, 0.3);
            font-weight: 400;
            margin-bottom: 14px;
            min-height: 1.6rem;
        }

        #typing-text {
            color: #c084fc;
            font-weight: 500;
        }

        .typing-cursor {
            display: inline-block;
            width: 2px;
            height: 1rem;
            background: #c084fc;
            margin-left: 2px;
            animation: blink 0.8s step-end infinite;
            vertical-align: text-bottom;
        }

        @keyframes blink {
            0%,
            100% {
                opacity: 1;
            }
            50% {
                opacity: 0;
            }
        }

        .hero-text p {
            color: rgba(255, 255, 255, 0.25);
            max-width: 460px;
            font-size: 0.9rem;
            line-height: 1.8;
            margin-bottom: 28px;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-primary {
            display: inline-block;
            padding: 10px 28px;
            background: linear-gradient(135deg, #c084fc, #f472b6);
            color: #0d0a14;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.4s;
            box-shadow: 0 4px 20px rgba(192, 132, 252, 0.1);
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 40px rgba(192, 132, 252, 0.3);
        }

        .btn-secondary {
            display: inline-block;
            padding: 10px 28px;
            background: transparent;
            color: rgba(255, 255, 255, 0.4);
            border: 1.5px solid rgba(255, 255, 255, 0.06);
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.4s;
        }

        .btn-secondary:hover {
            border-color: #c084fc;
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(192, 132, 252, 0.05);
        }

        /* ===== BTN DOWNLOAD CV ===== */
        .btn-cv {
            display: inline-block;
            padding: 10px 28px;
            background: transparent;
            color: rgba(255, 255, 255, 0.4);
            border: 1.5px solid rgba(255, 255, 255, 0.06);
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.4s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-cv:hover {
            border-color: #c084fc;
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(192, 132, 252, 0.05);
            background: rgba(192, 132, 252, 0.05);
        }

        .btn-cv i {
            font-size: 0.9rem;
            color: #c084fc;
        }

        /* ===== SECTION ===== */
        section {
            padding: 70px 0;
        }

        .section-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: #f1f0f5;
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title .highlight {
            background: linear-gradient(135deg, #c084fc, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* ===== ABOUT ===== */
        #about {
            border-top: 1px solid rgba(255, 255, 255, 0.03);
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        }

        .about-text {
            max-width: 700px;
            margin: 0 auto;
            text-align: center;
        }

        .about-text p {
            color: rgba(255, 255, 255, 0.4);
            line-height: 1.9;
            margin-bottom: 12px;
            font-size: 0.95rem;
        }

        .about-text .highlight-text {
            background: linear-gradient(135deg, #c084fc, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 600;
        }

        /* ===== SKILLS ===== */
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            max-width: 750px;
            margin: 0 auto;
        }

        .skill-card {
            background: rgba(255, 255, 255, 0.02);
            padding: 20px 12px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.03);
            transition: all 0.4s;
            cursor: default;
        }

        .skill-card:hover {
            border-color: rgba(192, 132, 252, 0.15);
            transform: translateY(-6px) scale(1.02);
            background: rgba(192, 132, 252, 0.04);
            box-shadow: 0 12px 40px rgba(192, 132, 252, 0.05);
        }

        .skill-card .icon {
            font-size: 2rem;
            margin-bottom: 4px;
            display: block;
            transition: transform 0.4s;
        }

        .skill-card:hover .icon {
            transform: scale(1.2) rotate(-5deg);
        }

        .skill-card .icon.html {
            color: #e34f26;
        }
        .skill-card .icon.css {
            color: #1572b6;
        }
        .skill-card .icon.js {
            color: #f7df1e;
        }
        .skill-card .icon.php {
            color: #777bb4;
        }
        .skill-card .icon.mysql {
            color: #4479a1;
        }
        .skill-card .icon.figma {
            color: #f24e1e;
        }
        .skill-card .icon.canva {
            color: #00c4cc;
        }
        .skill-card .icon.vscode {
            color: #007acc;
        }

        .skill-card h4 {
            font-weight: 500;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.5);
            transition: color 0.3s;
        }

        .skill-card:hover h4 {
            color: rgba(255, 255, 255, 0.8);
        }

        /* ===== PROJECTS ===== */
        #projects {
            border-top: 1px solid rgba(255, 255, 255, 0.03);
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            max-width: 900px;
            margin: 0 auto;
        }

        .project-card {
            background: rgba(255, 255, 255, 0.02);
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.03);
            transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            cursor: default;
        }

        .project-card:hover {
            transform: translateY(-8px);
            border-color: rgba(192, 132, 252, 0.12);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }

        .project-thumbnail {
            width: 100%;
            height: 180px;
            background: rgba(255, 255, 255, 0.01);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .project-thumbnail::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg, rgba(13, 10, 20, 0.4) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.5s;
        }

        .project-card:hover .project-thumbnail::after {
            opacity: 1;
        }

        .project-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .project-card:hover .project-thumbnail img {
            transform: scale(1.08);
        }

        .project-body {
            padding: 20px 24px 24px;
            transition: transform 0.3s;
        }

        .project-card:hover .project-body {
            transform: translateY(-2px);
        }

        .project-body .tech-stack {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            margin-bottom: 10px;
        }

        .project-body .tech-stack span {
            padding: 2px 10px;
            background: rgba(192, 132, 252, 0.06);
            border-radius: 50px;
            font-size: 0.6rem;
            color: #c084fc;
            font-weight: 500;
            letter-spacing: 0.3px;
            transition: all 0.3s;
        }

        .project-card:hover .project-body .tech-stack span {
            background: rgba(192, 132, 252, 0.12);
        }

        .project-body h3 {
            font-size: 1rem;
            font-weight: 700;
            color: #f1f0f5;
            margin-bottom: 3px;
        }

        .project-body p {
            color: rgba(255, 255, 255, 0.3);
            font-size: 0.85rem;
            line-height: 1.7;
        }

        /* ===== CONTACT ===== */
        .contact-wrapper {
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .contact-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            background: rgba(255, 255, 255, 0.02);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.03);
            text-decoration: none;
            color: rgba(255, 255, 255, 0.4);
            transition: all 0.4s;
        }

        .contact-card:hover {
            border-color: rgba(192, 132, 252, 0.15);
            transform: translateY(-4px);
            color: #ffffff;
            background: rgba(192, 132, 252, 0.04);
            box-shadow: 0 12px 40px rgba(192, 132, 252, 0.05);
        }

        .contact-card i {
            font-size: 1.1rem;
            background: linear-gradient(135deg, #c084fc, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            transition: transform 0.3s;
        }

        .contact-card:hover i {
            transform: scale(1.2);
        }

        .contact-card span {
            font-size: 0.85rem;
            font-weight: 500;
        }

        /* ===== FOOTER ===== */
        footer {
            padding: 24px 0;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.02);
            color: rgba(255, 255, 255, 0.1);
            font-size: 0.8rem;
        }

        footer span {
            background: linear-gradient(135deg, #c084fc, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 500;
        }

        /* ================================================================
           RESPONSIVE
           ================================================================ */

        @media (max-width: 992px) {
            .hero-wrapper {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 30px;
            }

            .hero-image .avatar-wrapper {
                width: 200px;
                height: 200px;
            }

            .hero-text p {
                margin: 0 auto 28px;
            }

            .btn-group {
                justify-content: center;
            }

            .projects-grid {
                grid-template-columns: 1fr 1fr;
                max-width: 100%;
            }

            .skills-grid {
                grid-template-columns: repeat(4, 1fr);
                max-width: 600px;
            }
        }

        @media (max-width: 768px) {
            nav {
                padding: 10px 18px;
                border-radius: 12px;
                margin: 12px 16px 0;
            }

            .container {
                padding: 0 18px;
            }

            .nav-links {
                display: none;
                flex-direction: column;
                background: rgba(13, 10, 20, 0.95);
                backdrop-filter: blur(20px);
                position: absolute;
                top: 60px;
                left: 16px;
                right: 16px;
                padding: 20px;
                border-radius: 12px;
                border: 1px solid rgba(255, 255, 255, 0.03);
                gap: 14px;
            }

            .nav-links.active {
                display: flex;
            }

            .hamburger {
                display: block;
            }

            .hero-text h1 {
                font-size: 2rem;
            }

            .section-title {
                font-size: 1.3rem;
            }

            .projects-grid {
                grid-template-columns: 1fr;
                max-width: 400px;
            }

            .contact-wrapper {
                flex-direction: column;
                align-items: center;
            }

            .contact-card {
                width: 100%;
                max-width: 260px;
                justify-content: center;
            }

            .project-thumbnail {
                height: 150px;
            }

            .skills-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 10px;
                max-width: 100%;
            }

            .skill-card {
                padding: 14px 8px;
            }

            .skill-card .icon {
                font-size: 1.5rem;
            }

            .skill-card h4 {
                font-size: 0.7rem;
            }
        }

        @media (max-width: 480px) {
            .hero-text h1 {
                font-size: 1.6rem;
            }

            .hero-image .avatar-wrapper {
                width: 150px;
                height: 150px;
            }

            .skills-grid {
                grid-template-columns: repeat(4, 1fr);
                gap: 8px;
            }

            .skill-card {
                padding: 10px 6px;
            }

            .skill-card .icon {
                font-size: 1.2rem;
            }

            .skill-card h4 {
                font-size: 0.6rem;
            }

            .btn-group {
                flex-direction: column;
                align-items: center;
            }

            .btn-primary,
            .btn-secondary,
            .btn-cv {
                width: 100%;
                max-width: 220px;
                text-align: center;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <!-- ===== PARTICLES CANVAS ===== -->
    <canvas id="particles-canvas"></canvas>

    <!-- Glow Orbs -->
    <div class="glow-orb g1"></div>
    <div class="glow-orb g2"></div>

    <!-- ===== NAVBAR ===== -->
    <nav>
        <div class="logo">Khanssa Alicia Fairy<span>.</span></div>
        <ul class="nav-links" id="navLinks">
            <li><a href="#about">Tentang</a></li>
            <li><a href="#skills">Skill</a></li>
            <li><a href="#projects">Project</a></li>
            <li><a href="#contact">Kontak</a></li>
        </ul>
        <div class="hamburger" id="hamburger">
            <i class="fas fa-bars"></i>
        </div>
    </nav>

    <!-- ===== HERO ===== -->
    <section id="hero">
        <div class="container">
            <div class="hero-wrapper">

                <!-- FOTO DI KIRI -->
                <div class="hero-image fade-in-left visible">
                    <div class="avatar-wrapper">
                        <div class="ring"></div>
                        <div class="ring"></div>
                        <img src="foto.jpeg" alt="Khanssa Alicia Fairy" />
                    </div>
                </div>

                <!-- TEKS DI KANAN -->
                <div class="hero-text fade-in-right visible">
                    <div class="badge">
                        <i class="fas fa-code"></i> &nbsp;RPL Student
                    </div>
                    <h1>
                        Halo, saya <br />
                        <span class="highlight">Khanssa Alicia Fairy</span>
                    </h1>
                    <p class="subtitle">
                        Passionate in
                        <span id="typing-text"></span>
                        <span class="typing-cursor"></span>
                    </p>
                    <p>
                        Siswa RPL yang senang membangun website fungsional dan
                        desain yang user-friendly.
                    </p>
                    <div class="btn-group">

                        <!-- TOMBOL LIHAT PROJECT -->
                        <a href="#projects" class="btn-primary">
                            <i class="fas fa-rocket"></i> &nbsp;Lihat Project
                        </a>

                        
                        <a href="CV Khanssa Alicia Fairy (2).pdf" download class="btn-cv">
                            <i class="fas fa-file-pdf"></i> &nbsp;Download CV
                        </a>

                        <!-- TOMBOL HUBUNGI -->
                        <a href="#contact" class="btn-secondary">
                            <i class="fas fa-paper-plane"></i> &nbsp;Hubungi
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== ABOUT ===== -->
    <section id="about">
        <div class="container">
            <h2 class="section-title fade-in">
                Tentang <span class="highlight">Saya</span>
            </h2>
            <div class="about-text fade-in delay-2">
                <p>
                    Saya adalah siswa <span class="highlight-text">RPL</span> yang memiliki
                    ketertarikan besar di dunia pengembangan web dan desain antarmuka.
                </p>
                <p>
                    Saat ini saya fokus pada <span class="highlight-text">UI/UX Design</span>
                    menggunakan Figma dan pengembangan web dengan <span class="highlight-text">PHP &amp; MySQL</span>.
                    Saya selalu bersemangat untuk belajar hal baru dan berkolaborasi
                    dalam tim.
                </p>
            </div>
        </div>
    </section>

    <!-- ===== SKILLS ===== -->
    <section id="skills">
        <div class="container">
            <h2 class="section-title fade-in">
                Tech <span class="highlight">Stack</span>
            </h2>
            <div class="skills-grid">
                <div class="skill-card fade-in-up delay-1">
                    <span class="icon html"><i class="fab fa-html5"></i></span>
                    <h4>HTML</h4>
                </div>
                <div class="skill-card fade-in-up delay-2">
                    <span class="icon css"><i class="fab fa-css3-alt"></i></span>
                    <h4>CSS</h4>
                </div>
                <div class="skill-card fade-in-up delay-3">
                    <span class="icon js"><i class="fab fa-js"></i></span>
                    <h4>JavaScript</h4>
                </div>
                <div class="skill-card fade-in-up delay-4">
                    <span class="icon php"><i class="fab fa-php"></i></span>
                    <h4>PHP</h4>
                </div>
                <div class="skill-card fade-in-up delay-5">
                    <span class="icon mysql"><i class="fas fa-database"></i></span>
                    <h4>MySQL</h4>
                </div>
                <div class="skill-card fade-in-up delay-6">
                    <span class="icon figma"><i class="fab fa-figma"></i></span>
                    <h4>Figma</h4>
                </div>
                <div class="skill-card fade-in-up delay-7">
                    <span class="icon canva"><i class="fas fa-palette"></i></span>
                    <h4>Canva</h4>
                </div>
                <div class="skill-card fade-in-up delay-8">
                    <span class="icon vscode"><i class="fas fa-code"></i></span>
                    <h4>VS Code</h4>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== PROJECTS ===== -->
    <section id="projects">
        <div class="container">
            <h2 class="section-title fade-in">
                Project <span class="highlight">Saya</span>
            </h2>
            <div class="projects-grid">

                <!-- PROJECT 1 -->
                <div class="project-card fade-in-up delay-1">
                    <div class="project-thumbnail">
                        <img src="kos.png" alt="Project 1" />
                    </div>
                    <div class="project-body">
                        <div class="tech-stack">
                            <span>HTML</span>
                            <span>CSS</span>
                            <span>JavaScript</span>
                        </div>
                        <h3>Kos Eksklusif 1001</h3>
                        <p>Website informasi kos dengan desain modern dan responsif.</p>
                    </div>
                </div>

                <!-- PROJECT 2 -->
                <div class="project-card fade-in-up delay-2">
                    <div class="project-thumbnail">
                        <img src="presensi.png" alt="Project 2" />
                    </div>
                    <div class="project-body">
                        <div class="tech-stack">
                            <span>PHP</span>
                            <span>MySQL</span>
                            <span>Php</span>
                        </div>
                        <h3>Presensi</h3>
                        <p>Website tentang absensi Smk3</p>
                    </div>
                </div>

                <!-- PROJECT 3 -->
                <div class="project-card fade-in-up delay-3">
                    <div class="project-thumbnail">
                        <img src="sda.jpeg" alt="Project 3" />
                    </div>
                    <div class="project-body">
                        <div class="tech-stack">
                            <span>HTML</span>
                            <span>CSS</span>
                            <span>JS</span>
                        </div>
                        <h3>Ecosyme</h3>
                        <p>Website informasi yang berisi tentang ecoenzyme</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== CONTACT ===== -->
    <section id="contact">
        <div class="container">
            <h2 class="section-title fade-in">
                Hubungi <span class="highlight">Saya</span>
            </h2>
            <div class="contact-wrapper">
                <a href="khanssa.fairy@email.com" class="contact-card fade-in-up delay-1">
                    <i class="fas fa-envelope"></i>
                    <span>khanssa.fairy@email.com</span>
                </a>
                <a href="tel:+6285807478195" class="contact-card fade-in-up delay-2">
                    <i class="fas fa-phone"></i>
                <span>+62 858-0747-8195</span>
                </a>
                <a href="https://www.instagram.com/khssairy?igsh=aWxib3ZhNDR2Nmgx" target="_blank" class="contact-card fade-in-up delay-3">
                    <i class="fab fa-instagram"></i>
                    <span>Instagram</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer>
        <div class="container">
            &copy; 2026 <span>Khanssa Alicia Fair</span>.
        </div>
    </footer>

    <!-- ===== JAVASCRIPT ===== -->
    <script>
        // ===== HAMBURGER =====
        const hamburger = document.getElementById('hamburger');
        const navLinks = document.getElementById('navLinks');

        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });

        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
            });
        });

        // ===== TYPING EFFECT =====
        const typingText = document.getElementById('typing-text');
        const words = ['Web Development', 'UI/UX Design', 'PHP & MySQL', 'Figma', 'Canva'];
        let wordIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        let isWaiting = false;

        function typeEffect() {
            const currentWord = words[wordIndex];

            if (isDeleting) {
                typingText.textContent = currentWord.substring(0, charIndex - 1);
                charIndex--;
            } else {
                typingText.textContent = currentWord.substring(0, charIndex + 1);
                charIndex++;
            }

            let speed = isDeleting ? 50 : 100;

            if (!isDeleting && charIndex === currentWord.length) {
                speed = 2000;
                isWaiting = true;
                setTimeout(() => {
                    isWaiting = false;
                    isDeleting = true;
                    typeEffect();
                }, speed);
                return;
            }

            if (isDeleting && charIndex === 0) {
                isDeleting = false;
                wordIndex = (wordIndex + 1) % words.length;
                speed = 500;
            }

            if (!isWaiting) {
                setTimeout(typeEffect, speed);
            }
        }

        typeEffect();

        // ===== SCROLL ANIMATION =====
        const fadeElements = document.querySelectorAll('.fade-in, .fade-in-left, .fade-in-right, .fade-in-up');

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.15,
            rootMargin: '0px 0px -50px 0px'
        });

        fadeElements.forEach(el => {
            observer.observe(el);
        });

        // ===== PARTICLES =====
        const canvas = document.getElementById('particles-canvas');
        const ctx = canvas.getContext('2d');

        let width, height;
        let particles = [];
        const PARTICLE_COUNT = 80;

        function resizeCanvas() {
            width = canvas.width = window.innerWidth;
            height = canvas.height = window.innerHeight;
        }

        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        class Particle {
            constructor() {
                this.reset();
            }

            reset() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.size = Math.random() * 2 + 0.5;
                this.speedX = (Math.random() - 0.5) * 0.2;
                this.speedY = (Math.random() - 0.5) * 0.2;
                this.opacity = Math.random() * 0.3 + 0.03;
                this.pulseSpeed = 0.005 + Math.random() * 0.008;
                this.pulsePhase = Math.random() * Math.PI * 2;
            }

            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                this.pulsePhase += this.pulseSpeed;

                if (this.x < 0 || this.x > width || this.y < 0 || this.y > height) {
                    this.reset();
                    this.x = Math.random() * width;
                    this.y = Math.random() * height;
                }

                this.currentOpacity = this.opacity * (0.6 + 0.4 * Math.sin(this.pulsePhase));
            }

            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(255, 255, 255, ${this.currentOpacity})`;
                ctx.fill();
            }
        }

        for (let i = 0; i < PARTICLE_COUNT; i++) {
            particles.push(new Particle());
        }

        function drawConnections() {
            for (let i = 0; i < particles.length; i++) {
                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const distance = Math.sqrt(dx * dx + dy * dy);

                    if (distance < 130) {
                        const opacity = (1 - distance / 130) * 0.04;
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.strokeStyle = `rgba(192, 132, 252, ${opacity})`;
                        ctx.lineWidth = 0.5;
                        ctx.stroke();
                    }
                }
            }
        }

        function animateParticles() {
            ctx.clearRect(0, 0, width, height);

            for (const p of particles) {
                p.update();
                p.draw();
            }

            drawConnections();
            requestAnimationFrame(animateParticles);
        }

        animateParticles();
    </script>

</body>
</html>