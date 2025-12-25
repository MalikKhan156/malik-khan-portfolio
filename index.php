<?php
include 'includes/config.php';

// Fetch about data
$aboutStmt = $pdo->query("SELECT * FROM about LIMIT 1");
$about = $aboutStmt->fetch(PDO::FETCH_ASSOC);

// Fetch experience data
$expStmt = $pdo->query("SELECT * FROM experience ORDER BY display_order, end_date DESC");
$experiences = $expStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch education data
$eduStmt = $pdo->query("SELECT * FROM education ORDER BY display_order, completion_year DESC");
$educations = $eduStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch certificates data
$certStmt = $pdo->query("SELECT * FROM certificate ORDER BY display_order, completion_date DESC");
$certificates = $certStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch skills data
$skillsStmt = $pdo->query("SELECT * FROM skills ORDER BY category, display_order");
$skills = $skillsStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch projects data
$projectsStmt = $pdo->query("SELECT * FROM projects ORDER BY display_order");
$projects = $projectsStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch contact data
$contactStmt = $pdo->query("SELECT * FROM contact_info LIMIT 1");
$contact = $contactStmt->fetch(PDO::FETCH_ASSOC);

// Fetch interest data
$interests = [];
if ($contact) {
    $stmt = $pdo->prepare("SELECT * FROM interests WHERE contact_id=?");
    $stmt->execute([$contact['id']]);
    $interests = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fetch social links
$socialStmt = $pdo->query("SELECT * FROM social_links ORDER BY id");
$socialLinks = $socialStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Malik Khan | PHP Developer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d'
                        },
                        secondary: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            300: '#6ee7b7',
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b'
                        },
                        dark: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a'
                        },
                        accent: {
                            50: '#f7fee7',
                            100: '#ecfccb',
                            200: '#d9f99d',
                            300: '#bef264',
                            400: '#a3e635',
                            500: '#84cc16',
                            600: '#65a30d',
                            700: '#4d7c0f',
                            800: '#365314',
                            900: '#1a2e05'
                        },
                        forest: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#052e16'
                        }
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.8s ease-out',
                        'slide-up': 'slideUp 0.8s ease-out',
                        'slide-down': 'slideDown 0.8s ease-out',
                        'bounce-in': 'bounceIn 0.8s ease-out',
                        'pulse-slow': 'pulse 3s infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                        'rotate-slow': 'rotate 20s linear infinite',
                        'scale-pulse': 'scalePulse 2s ease-in-out infinite',
                        'gradient-shift': 'gradientShift 3s ease-in-out infinite',
                        'wiggle': 'wiggle 1s ease-in-out infinite',
                        'bounce-slow': 'bounce 3s infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(30px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        slideDown: {
                            '0%': { transform: 'translateY(-30px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        bounceIn: {
                            '0%': { transform: 'scale(0.8)', opacity: '0' },
                            '50%': { transform: 'scale(1.05)', opacity: '0.8' },
                            '100%': { transform: 'scale(1)', opacity: '1' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px) rotate(0deg)' },
                            '50%': { transform: 'translateY(-20px) rotate(2deg)' },
                        },
                        glow: {
                            '0%': { boxShadow: '0 0 20px rgba(108, 117, 125, 0.5)' },
                            '100%': { boxShadow: '0 0 40px rgba(108, 117, 125, 0.8), 0 0 60px rgba(108, 117, 125, 0.4)' },
                        },
                        scalePulse: {
                            '0%, 100%': { transform: 'scale(1)' },
                            '50%': { transform: 'scale(1.05)' },
                        },
                        gradientShift: {
                            '0%': { backgroundPosition: '0% 50%' },
                            '50%': { backgroundPosition: '100% 50%' },
                            '100%': { backgroundPosition: '0% 50%' },
                        },
                        wiggle: {
                            '0%, 100%': { transform: 'rotate(-3deg)' },
                            '50%': { transform: 'rotate(3deg)' },
                        }
                    },
                    backgroundImage: {
                        'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
                        'gradient-conic': 'conic-gradient(from 180deg at 50% 50%, var(--tw-gradient-stops))',
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&display=swap');
        
        body {
            font-family: 'Poppins', 'Inter', sans-serif;
            transition: all 0.2s ease;
            scroll-behavior: smooth;
            background: linear-gradient(135deg, #1a1a1a 0%, #0f2027 25%, #203a43 50%, #0f2027 75%, #1a1a1a 100%);
            background-attachment: fixed;
            background-size: 400% 400%;
            animation: forestBreeze 20s ease-in-out infinite;
            position: relative;
            overflow-x: hidden;
            will-change: scroll-position;
        }
        
        @keyframes forestBreeze {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        /* Ocean Waves Background */
        .ocean-waves {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            opacity: 0.3;
        }
        
        .wave {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 200%;
            height: 200px;
            background: linear-gradient(180deg, transparent, rgba(59, 130, 246, 0.2));
            border-radius: 50%;
            animation: waveMove 8s ease-in-out infinite;
        }
        
        .wave:nth-child(2) {
            animation-delay: -2s;
            opacity: 0.5;
            background: linear-gradient(180deg, transparent, rgba(6, 182, 212, 0.15));
        }
        
        .wave:nth-child(3) {
            animation-delay: -4s;
            opacity: 0.3;
            background: linear-gradient(180deg, transparent, rgba(20, 184, 166, 0.1));
        }
        
        @keyframes waveMove {
            0%, 100% {
                transform: translateX(-50%) translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateX(-50%) translateY(-20px) rotate(180deg);
            }
        }
        
        /* Bubbles Effect */
        .bubble {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: bubbleFloat 6s infinite ease-in-out;
        }
        
        @keyframes bubbleFloat {
            0% {
                transform: translateY(100vh) scale(0);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) scale(1);
                opacity: 0;
            }
        }
        
        /* Animated Stars Background - Neutral Theme */
        .stars {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }
        
        .star {
            position: absolute;
            background: #9ca3af;
            border-radius: 50%;
            animation: twinkle 3s infinite;
        }
        
        .star:nth-child(odd) {
            animation-delay: 1s;
        }
        
        .star:nth-child(3n) {
            animation-delay: 2s;
        }
        
        .star.small {
            width: 1px;
            height: 1px;
            box-shadow: 0 0 6px rgba(156, 163, 175, 0.8);
        }
        
        .star.medium {
            width: 2px;
            height: 2px;
            box-shadow: 0 0 10px rgba(107, 114, 128, 0.8);
        }
        
        .star.large {
            width: 3px;
            height: 3px;
            box-shadow: 0 0 15px rgba(75, 85, 99, 0.9);
        }
        
        @keyframes twinkle {
            0%, 100% { 
                opacity: 0.3;
                transform: scale(1);
            }
            50% { 
                opacity: 1;
                transform: scale(1.2);
            }
        }
        
        /* Shooting Stars - Neutral Theme */
        .shooting-star {
            position: absolute;
            width: 2px;
            height: 2px;
            background: linear-gradient(45deg, #9ca3af, #6b7280);
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(156, 163, 175, 0.8);
            animation: shoot 4s linear infinite;
        }
        
        @keyframes shoot {
            0% {
                transform: translateX(-100px) translateY(-100px);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateX(100vw) translateY(100vh);
                opacity: 0;
            }
        }
        
        .shooting-star::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 50px;
            height: 1px;
            background: linear-gradient(90deg, rgba(156, 163, 175, 0.8), transparent);
            transform: translateX(-50px);
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #000000;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(45deg, #6b7280, #9ca3af);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(45deg, #4b5563, #6b7280);
        }
        
        .skill-bar {
            transition: width 1.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            will-change: width;
        }
        
        .skill-bar::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(156,163,175,0.3), transparent);
            animation: shimmer 1.5s infinite;
            will-change: left;
        }
        
        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        
        .mode-transition {
            transition: all 0.3s ease;
        }
        
        .project-card {
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            will-change: transform;
        }
        
        .project-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(156, 163, 175, 0.15), transparent);
            transition: left 0.3s ease;
            will-change: left;
        }
        
        .project-card:hover::before {
            left: 100%;
        }
        
        .project-card:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: 0 20px 40px -12px rgba(156, 163, 175, 0.3), 0 0 25px rgba(107, 114, 128, 0.2);
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: linear-gradient(180deg, #6b7280, #9ca3af, #d1d5db);
            border-radius: 2px;
        }
        
        /* Enhanced Modal styles */
        .modal {
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0;
            visibility: hidden;
            backdrop-filter: blur(8px);
            will-change: opacity, visibility;
        }
        
        .modal.active {
            opacity: 1;
            visibility: visible;
        }
        
        .modal-content {
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateY(20px) scale(0.95);
            will-change: transform;
        }
        
        .modal.active .modal-content {
            transform: translateY(0) scale(1);
        }
        
        .header-shadow {
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(20px);
        }
        
        .profile-image {
            background: linear-gradient(145deg, #f8f9fa, #e9ecef);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1), 0 0 80px rgba(0, 0, 0, 0.05), inset 0 0 20px rgba(255, 255, 255, 0.8);
            position: relative;
            border: 4px solid rgba(255, 255, 255, 0.9);
        }
        
        .profile-image::before {
            content: '';
            position: absolute;
            inset: -3px;
            background: linear-gradient(45deg, #dee2e6, #adb5bd, #6c757d, #dee2e6);
            border-radius: 50%;
            z-index: -1;
            filter: blur(1px);
        }
        
        .profile-image::after {
            content: '';
            position: absolute;
            inset: -6px;
            background: linear-gradient(45deg, rgba(222, 226, 230, 0.3), rgba(173, 181, 189, 0.3), rgba(108, 117, 125, 0.3));
            border-radius: 50%;
            z-index: -2;
            filter: blur(3px);
        }
        
        .profile-image img {
            position: relative;
            z-index: 2;
            filter: brightness(1.1) contrast(1.1) saturate(1.2);
            border-radius: 50%;
        }
        
        /* Mobile menu animation */
        .mobile-menu {
            transform: translateX(-100%);
            transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: transform;
        }
        
        .mobile-menu.open {
            transform: translateX(0);
        }
        
        .section-title {
            position: relative;
            display: inline-block;
            padding-bottom: 1rem;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #6c757d, #adb5bd, #6c757d);
            border-radius: 2px;
        }
        
        /* Animation for elements when they come into view */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: opacity, transform;
        }
        
        .animate-on-scroll.animated {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Enhanced Floating animation */
        .floating {
            animation: float 6s ease-in-out infinite;
        }
        
        .floating:hover {
            animation: floatHover 2s ease-in-out infinite;
        }
        
        @keyframes floatHover {
            0%, 100% { transform: translateY(-10px) rotate(1deg); }
            50% { transform: translateY(-25px) rotate(-1deg); }
        }
        
        /* Enhanced Typewriter effect */
        .typewriter {
            overflow: hidden;
            border-right: .15em solid #343a40;
            white-space: nowrap;
            margin: 0 auto;
            letter-spacing: .15em;
            animation: typing 3.5s steps(40, end), blink-caret .75s step-end infinite;
        }
        
        @keyframes typing {
            from { width: 0 }
            to { width: 100% }
        }
        
        @keyframes blink-caret {
            from, to { border-color: transparent }
            50% { border-color: #343a40; }
        }
        
        /* Enhanced Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #d9ebdfff, #edf5f2ff, #f6f9f1ff);
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradient-shift 3s ease-in-out infinite;
        }
        
        /* Glowing effects */
        .glow-on-hover {
            transition: all 0.2s ease;
            will-change: box-shadow, transform;
        }
        
        .glow-on-hover:hover {
            box-shadow: 0 0 15px rgba(107, 114, 128, 0.5), 0 0 30px rgba(156, 163, 175, 0.3);
            transform: translateY(-1px);
        }
        
        /* Particle background effect */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .particle {
            position: absolute;
            width: 2px;
            height: 2px;
            background: rgba(156, 163, 175, 0.4);
            border-radius: 50%;
            animation: float 20s infinite linear;
        }
        
        /* Enhanced button styles */
        .btn-enhanced {
            position: relative;
            overflow: hidden;
            transition: all 0.2s ease;
            will-change: transform;
        }
        
        .btn-enhanced::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(156,163,175,0.2), transparent);
            transition: left 0.3s ease;
            will-change: left;
        }
        
        .btn-enhanced:hover::before {
            left: 100%;
        }
        
        /* Card hover effects */
        .card-hover {
            transition: all 0.2s ease;
            will-change: transform, box-shadow;
        }
        
        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body class="bg-gray-900 text-gray-100 dark:bg-black dark:text-gray-200">
    <!-- Ocean Waves Background -->
    <div class="ocean-waves">
        <div class="wave"></div>
        <div class="wave"></div>
        <div class="wave"></div>
        
        <!-- Ocean Bubbles -->
        <div class="bubble" style="left: 10%; width: 20px; height: 20px; animation-delay: 0s;"></div>
        <div class="bubble" style="left: 20%; width: 15px; height: 15px; animation-delay: 1s;"></div>
        <div class="bubble" style="left: 30%; width: 25px; height: 25px; animation-delay: 2s;"></div>
        <div class="bubble" style="left: 40%; width: 10px; height: 10px; animation-delay: 3s;"></div>
        <div class="bubble" style="left: 50%; width: 18px; height: 18px; animation-delay: 4s;"></div>
        <div class="bubble" style="left: 60%; width: 22px; height: 22px; animation-delay: 5s;"></div>
        <div class="bubble" style="left: 70%; width: 12px; height: 12px; animation-delay: 1.5s;"></div>
        <div class="bubble" style="left: 80%; width: 16px; height: 16px; animation-delay: 2.5s;"></div>
        <div class="bubble" style="left: 90%; width: 14px; height: 14px; animation-delay: 3.5s;"></div>
    </div>
    
    <!-- Animated Stars Background -->
    <div class="stars">
        <!-- Small Stars -->
        <div class="star small" style="top: 10%; left: 15%;"></div>
        <div class="star small" style="top: 20%; left: 80%;"></div>
        <div class="star small" style="top: 30%; left: 25%;"></div>
        <div class="star small" style="top: 40%; left: 70%;"></div>
        <div class="star small" style="top: 50%; left: 10%;"></div>
        <div class="star small" style="top: 60%; left: 90%;"></div>
        <div class="star small" style="top: 70%; left: 35%;"></div>
        <div class="star small" style="top: 80%; left: 60%;"></div>
        <div class="star small" style="top: 15%; left: 45%;"></div>
        <div class="star small" style="top: 85%; left: 20%;"></div>
        <div class="star small" style="top: 25%; left: 55%;"></div>
        <div class="star small" style="top: 65%; left: 75%;"></div>
        <div class="star small" style="top: 5%; left: 65%;"></div>
        <div class="star small" style="top: 95%; left: 40%;"></div>
        <div class="star small" style="top: 35%; left: 85%;"></div>
        
        <!-- Medium Stars -->
        <div class="star medium" style="top: 12%; left: 30%;"></div>
        <div class="star medium" style="top: 45%; left: 15%;"></div>
        <div class="star medium" style="top: 75%; left: 80%;"></div>
        <div class="star medium" style="top: 55%; left: 50%;"></div>
        <div class="star medium" style="top: 25%; left: 75%;"></div>
        <div class="star medium" style="top: 85%; left: 10%;"></div>
        <div class="star medium" style="top: 15%; left: 90%;"></div>
        <div class="star medium" style="top: 65%; left: 25%;"></div>
        
        <!-- Large Stars -->
        <div class="star large" style="top: 8%; left: 60%;"></div>
        <div class="star large" style="top: 40%; left: 85%;"></div>
        <div class="star large" style="top: 70%; left: 15%;"></div>
        <div class="star large" style="top: 90%; left: 70%;"></div>
        <div class="star large" style="top: 20%; left: 40%;"></div>
        
        <!-- Shooting Stars -->
        <div class="shooting-star" style="top: 20%; animation-delay: 0s;"></div>
        <div class="shooting-star" style="top: 50%; animation-delay: 2s;"></div>
        <div class="shooting-star" style="top: 80%; animation-delay: 4s;"></div>
    </div>
    <!-- Header -->
<header class="fixed w-full z-50 bg-gray-900/95 dark:bg-black/95 backdrop-blur-md py-4 header-shadow border-b border-gray-700">
    <div class="container mx-auto px-4 flex justify-between items-center">
        
        <!-- Logo -->
        <div class="text-2xl font-bold">
            <a href="#" class="text-primary-600 dark:text-primary-400 flex items-center animate-bounce-in">
                <span class="bg-primary-600 text-white p-1 rounded mr-2">
                    <i class="fas fa-code"></i>
                </span>
                Malik<span class="text-secondary-600 dark:text-secondary-400">Khan</span>
            </a>
        </div>
        
        <!-- Navigation -->
        <nav class="hidden md:flex items-center space-x-8">
            <a href="#about" class="hover:text-primary-600 dark:hover:text-primary-400 font-medium flex items-center transition-all duration-300 hover:translate-y-1">
                <i class="fas fa-user mr-2"></i> About
            </a>
            <a href="#experience" class="hover:text-primary-600 dark:hover:text-primary-400 font-medium flex items-center transition-all duration-300 hover:translate-y-1">
                <i class="fas fa-briefcase mr-2"></i> Experience
            </a>
            <a href="#skills" class="hover:text-primary-600 dark:hover:text-primary-400 font-medium flex items-center transition-all duration-300 hover:translate-y-1">
                <i class="fas fa-tools mr-2"></i> Skills
            </a>
            <a href="#projects" class="hover:text-primary-600 dark:hover:text-primary-400 font-medium flex items-center transition-all duration-300 hover:translate-y-1">
                <i class="fas fa-project-diagram mr-2"></i> Projects
            </a>
            <a href="#contact" class="hover:text-primary-600 dark:hover:text-primary-400 font-medium flex items-center transition-all duration-300 hover:translate-y-1">
                <i class="fas fa-envelope mr-2"></i> Contact
            </a>
            <!-- Admin Link -->
            <a href="admin/login.php" class="hover:text-primary-600 dark:hover:text-primary-400 font-medium flex items-center transition-all duration-300 hover:translate-y-1">
                <i class="fas fa-lock mr-2"></i> Admin
            </a>
        </nav>
        
        <!-- Right Icons -->
        <div class="flex items-center space-x-4">
            <button id="mobile-menu-button" class="md:hidden p-2 rounded-md bg-gray-200 dark:bg-dark-700 hover:bg-gray-300 dark:hover:bg-dark-600 transition transform hover:scale-110">
                <i class="fas fa-bars text-gray-800 dark:text-white"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="mobile-menu absolute top-full left-0 w-full bg-white dark:bg-dark-800 shadow-lg md:hidden py-4">
        <div class="container mx-auto px-4 flex flex-col space-y-4">
            <a href="#about" class="hover:text-primary-600 dark:hover:text-primary-400 font-medium flex items-center py-2 transition-all duration-300 hover:translate-x-2">
                <i class="fas fa-user mr-3"></i> About
            </a>
            <a href="#experience" class="hover:text-primary-600 dark:hover:text-primary-400 font-medium flex items-center py-2 transition-all duration-300 hover:translate-x-2">
                <i class="fas fa-briefcase mr-3"></i> Experience
            </a>
            <a href="#skills" class="hover:text-primary-600 dark:hover:text-primary-400 font-medium flex items-center py-2 transition-all duration-300 hover:translate-x-2">
                <i class="fas fa-tools mr-3"></i> Skills
            </a>
            <a href="#projects" class="hover:text-primary-600 dark:hover:text-primary-400 font-medium flex items-center py-2 transition-all duration-300 hover:translate-x-2">
                <i class="fas fa-project-diagram mr-3"></i> Projects
            </a>
            <a href="#contact" class="hover:text-primary-600 dark:hover:text-primary-400 font-medium flex items-center py-2 transition-all duration-300 hover:translate-x-2">
                <i class="fas fa-envelope mr-3"></i> Contact
            </a>
            <!-- Admin Link -->
            <a href="admin/login.php" class="hover:text-primary-600 dark:hover:text-primary-400 font-medium flex items-center py-2 transition-all duration-300 hover:translate-x-2">
                <i class="fas fa-lock mr-3"></i> Admin
            </a>
        </div>
    </div>
</header>


   <!-- Hero Section -->
<section class="pt-24 md:pt-32 pb-16 md:pb-20 bg-gradient-to-br from-gray-800 via-slate-700 to-gray-900 dark:from-gray-800 dark:to-slate-800 text-white relative overflow-hidden">
  <!-- Animated Background Elements -->
  <div class="absolute inset-0 overflow-hidden">
    <div class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-br from-gray-500/30 to-transparent rounded-full blur-3xl animate-pulse-slow"></div>
    <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-gradient-to-tr from-slate-500/30 to-transparent rounded-full blur-3xl animate-pulse-slow" style="animation-delay: 1s;"></div>
    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-gradient-radial from-gray-500/20 to-transparent rounded-full blur-2xl animate-scale-pulse"></div>
    
    <!-- Neutral Elements -->
    <div class="absolute bottom-0 left-0 w-full h-32 bg-gradient-to-t from-gray-900/50 to-transparent"></div>
    <div class="absolute top-20 left-20 w-3 h-3 bg-gray-300 rounded-full animate-pulse"></div>
    <div class="absolute top-40 right-32 w-2 h-2 bg-slate-300 rounded-full animate-pulse" style="animation-delay: 0.5s;"></div>
    <div class="absolute bottom-32 left-40 w-2 h-2 bg-gray-400 rounded-full animate-pulse" style="animation-delay: 1s;"></div>
    <div class="absolute top-60 right-20 w-1 h-1 bg-slate-400 rounded-full animate-pulse" style="animation-delay: 1.5s;"></div>
  </div>
  
  <div class="container mx-auto px-4 text-center relative z-10">
    
    <!-- Typewriter Heading with Enhanced Animation -->
    <h1 class="typewriter text-2xl sm:text-3xl md:text-5xl font-bold mb-3 md:mb-4 leading-snug animate-fade-in">
      Malik Khan
    </h1>

    <!-- Subheading -->
    <p class="text-base sm:text-lg md:text-2xl mb-6 md:mb-8 text-gray-200 animate-slide-up" style="animation-delay: 0.5s;">
      Full-Stack Developer / PHP / Laravel 
    </p>
    
    <!-- Enhanced Description -->
    <p class="text-sm sm:text-base md:text-lg mb-8 text-gray-200 max-w-2xl mx-auto animate-fade-in" style="animation-delay: 1s;">
      Crafting digital experiences with modern web technologies and creative solutions
    </p>

    <!-- Enhanced Buttons with Neutral Effects -->
    <div class="flex flex-col sm:flex-row justify-center items-center sm:space-x-6 space-y-4 sm:space-y-0 animate-bounce-in" style="animation-delay: 1.5s;">
      <a href="#projects" 
         class="btn-enhanced glow-on-hover px-6 py-4 sm:px-8 bg-gradient-to-r from-gray-600 to-slate-600 text-white rounded-xl font-semibold hover:from-gray-500 hover:to-slate-500 transition flex items-center justify-center transform hover:-translate-y-2 w-full sm:w-auto shadow-lg">
        <i class="fas fa-eye mr-2"></i> View My Work
      </a>

      <a href="#contact" 
         class="btn-enhanced glow-on-hover px-6 py-4 sm:px-8 bg-gradient-to-r from-slate-600 to-gray-600 text-white rounded-xl font-semibold hover:from-slate-500 hover:to-gray-500 transition flex items-center justify-center transform hover:-translate-y-2 w-full sm:w-auto shadow-lg">
        <i class="fas fa-paper-plane mr-2"></i> Get in Touch
      </a>
    </div>
  </div>
</section>

<!-- Typewriter CSS -->
<style>
.typewriter {
  overflow: hidden;
  white-space: nowrap;
  border-right: .15em solid #6c757d;  /* cursor */
  width: 0;
  margin: 0 auto;
  animation: typing 6s steps(30, end) infinite,
             blink-caret .75s step-end infinite;
}

@keyframes typing {
  0% { width: 0 }
  40% { width: 100% }
  60% { width: 100% }
  100% { width: 0 }
}

@keyframes blink-caret {
  from, to { border-color: transparent }
  50% { border-color: #6c757d; }
}
</style>


    <!-- About Section -->
<section id="about" class="py-16 bg-gradient-to-br from-slate-700 via-gray-800 to-slate-900 dark:bg-gradient-to-br dark:from-slate-800 dark:via-gray-900 dark:to-slate-700 relative">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold section-title animate-on-scroll">
                About Me
            </h2>
        </div>
        
       
        <div class="flex flex-col md:flex-row items-center gap-10">
            <div class="md:w-1/2 animate-on-scroll">
                <div class="flex items-center mb-6">
                    <div class="mr-4 text-primary-500">
                        <i class="fas fa-user-tie text-3xl"></i>
                    </div>
                    <div>
                        <?php if ($about): ?>
                            <h3 class="text-xl font-semibold mb-2"><?php echo htmlspecialchars($about['title']); ?></h3>
                            <p class="mb-4"><?php echo nl2br(htmlspecialchars($about['content'])); ?></p>
                        <?php else: ?>
                            <h3 class="text-xl font-semibold mb-2">PHP Developer</h3>
                            <p class="mb-4">I am a passionate Full Stack Developer with expertise in PHP, Laravel, and CodeIgniter frameworks.</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <p class="mb-4 flex items-start">
                    <i class="fas fa-quote-left text-primary-400 mr-3 mt-1"></i>
                    I am a passionate Full Stack Developer with expertise in PHP, Laravel, and CodeIgniter frameworks. I have hands-on experience in building responsive websites and web applications using modern technologies.
                </p>
                
                <div class="flex items-center mb-4">
                    <i class="fas fa-bullseye text-primary-500 mr-3"></i>
                    <p class="mb-4">My objective is to obtain a position as a Full Stack Developer where I can apply my knowledge of front-end and back-end technologies, contribute to innovative projects while enhancing my skills in web development, problem-solving, and team collaboration.</p>
                </div>
                
                <div class="flex items-center mb-8">
                    <i class="fas fa-graduation-cap text-primary-500 mr-3"></i>
                    <p>Enthusiastic Full Stack Developer with experience in PHP, Laravel, and CodeIgniter, and a strong foundation in building responsive web applications. Also have 6 months of hands-on experience as a Cloud Support Engineer, handling cloud deployments and troubleshooting. Seeking an opportunity to apply my skills, learn continuously, and contribute to innovative development teams.</p>
                </div>
                
          <div class="flex space-x-4">
    <a href="#contact" class="px-6 py-3 bg-gray-600 text-white rounded-lg flex items-center hover:bg-gray-500">
        <i class="fas fa-handshake mr-2"></i> Hire Me
    </a>

    <?php if (!empty($about['cv_path'])): ?>
        <a href="download_cv.php" 
           class="px-6 py-3 border border-gray-600 text-gray-300 rounded-lg flex items-center hover:bg-gray-700">
            <i class="fas fa-download mr-2"></i> Download CV
        </a>
    <?php endif; ?>
</div>

</div>

<div class="md:w-1/2 flex justify-center animate-on-scroll relative">
    <!-- Star exclusion zone -->
    <div class="absolute inset-0 flex justify-center items-center z-10 pointer-events-none">
        <div class="w-80 h-80 rounded-full bg-gray-800" style="box-shadow: 0 0 0 50px rgba(31, 41, 55, 0.95);"></div>
    </div>
    
    <div class="relative z-20">
        <div class="profile-image w-80 h-80 rounded-full flex items-center justify-center text-white text-xl font-bold relative overflow-hidden">
            <?php if ($about && !empty($about['image_path']) && file_exists($about['image_path'])): ?>
                <img id="profile-image" src="<?= $baseUrl . htmlspecialchars($about['image_path']); ?>" 
                     alt="Malik Khan" class="w-80 h-80 object-cover rounded-full"
                     onerror="this.src='<?= $baseUrl ?>images/my photo.jpeg'">
            <?php else: ?>
                <img id="profile-image" src="<?= $baseUrl ?>images/my photo.jpeg" 
                     alt="Malik Khan" class="w-80 h-80 object-cover rounded-full">
            <?php endif; ?>
        </div>
    </div>
</div>

</section>

<!-- Experience Section -->
<section id="experience" class="py-16 bg-gradient-to-br from-gray-50 via-white to-gray-100 dark:bg-gradient-to-br dark:from-gray-100 dark:via-white dark:to-gray-50 text-gray-800">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800 animate-on-scroll glow-on-hover">
                Experience & Education
            </h2>
            <p class="text-gray-600 mt-4 animate-fade-in" style="animation-delay: 0.3s;">My professional journey and academic background</p>
        </div>
        <div class="max-w-4xl mx-auto">
            <div class="relative">

                <!-- Experience Items -->
                <div class="mb-12 ml-8 relative animate-on-scroll">
                    <div class="absolute -left-11 top-1 w-8 h-8 bg-gradient-to-r from-blue-600 to-blue-700 rounded-full flex items-center justify-center text-white shadow-lg">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-lg border border-gray-200 hover:shadow-xl transition-all duration-300">
                        <h3 class="text-xl font-bold mb-2 text-gray-800">Full Stack Developer</h3>
                        <h4 class="text-lg text-blue-600 mb-2">Tech Company</h4>
                        <p class="text-gray-600">Developing end-to-end web applications using modern technologies including PHP, Laravel, JavaScript, and database management. Working on both frontend and backend development with focus on user experience and performance optimization.</p>
                        <p class="text-gray-500 mt-2 text-sm">2023 - Present</p>
                    </div>
                </div>

                <div class="mb-12 ml-8 relative animate-on-scroll">
                    <div class="absolute -left-11 top-1 w-8 h-8 bg-gradient-to-r from-green-600 to-green-700 rounded-full flex items-center justify-center text-white shadow-lg">
                        <i class="fas fa-server"></i>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-lg border border-gray-200 hover:shadow-xl transition-all duration-300">
                        <h3 class="text-xl font-bold mb-2 text-gray-800">RHEL System Administrator</h3>
                        <h4 class="text-lg text-green-600 mb-2">IT Infrastructure</h4>
                        <p class="text-gray-600">Managing Red Hat Enterprise Linux systems, server configuration, security implementation, and system monitoring. Responsible for maintaining high availability and performance of enterprise-level infrastructure.</p>
                        <p class="text-gray-500 mt-2 text-sm">2022 - 2023</p>
                    </div>
                </div>

                <!-- Education Items -->
                <div class="mb-12 ml-8 relative animate-on-scroll">
                    <div class="absolute -left-11 top-1 w-8 h-8 bg-gradient-to-r from-purple-600 to-purple-700 rounded-full flex items-center justify-center text-white shadow-lg">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-lg border border-gray-200 hover:shadow-xl transition-all duration-300">
                        <h3 class="text-xl font-bold mb-2 text-gray-800">Bachelor of Science in Information Technology</h3>
                        <h4 class="text-lg text-purple-600 mb-2">University</h4>
                        <p class="text-gray-600">Comprehensive study of information technology including programming, database management, network administration, software engineering, and system analysis. Strong foundation in computer science principles and practical application.</p>
                        <p class="text-gray-500 mt-2 text-sm">Completed: 2022</p>
                    </div>
                </div>

                <div class="mb-12 ml-8 relative animate-on-scroll">
                    <div class="absolute -left-11 top-1 w-8 h-8 bg-gradient-to-r from-orange-600 to-orange-700 rounded-full flex items-center justify-center text-white shadow-lg">
                        <i class="fas fa-school"></i>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow-lg border border-gray-200 hover:shadow-xl transition-all duration-300">
                        <h3 class="text-xl font-bold mb-2 text-gray-800">HSC, Commerce</h3>
                        <h4 class="text-lg text-orange-600 mb-2">Higher Secondary Education</h4>
                        <p class="text-gray-600">Higher Secondary Certificate in Commerce stream with focus on business studies, economics, and mathematics. Built strong analytical and problem-solving skills that complement technical expertise.</p>
                        <p class="text-gray-500 mt-2 text-sm">Completed: 2019</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>



   <!-- Skills Section --> 
<section id="skills" class="py-16 bg-gray-800 dark:bg-gray-900">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-center mb-12 section-title animate-on-scroll">
                Skills
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Frontend Skills -->
            <div class="bg-gray-900 dark:bg-black p-6 rounded-lg shadow-md border border-gray-600 animate-on-scroll">
                <div class="flex items-center justify-center mb-6">
                    <div class="bg-gray-700 dark:bg-gray-800 p-3 rounded-full mr-3">
                        <i class="fas fa-paint-brush text-gray-300 dark:text-gray-400 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-center text-gray-300 dark:text-gray-400">Frontend Technologies</h3>
                </div>
                <?php 
                $frontendSkills = array_filter($skills, fn($s) => $s['category'] == 'frontend');
                foreach ($frontendSkills as $skill): ?>
                    <div class="mb-5">
                        <div class="flex justify-between mb-2">
                            <span class="flex items-center">
                                <?php if (!empty($skill['icon'])): ?>
                                    <i class="<?= htmlspecialchars($skill['icon']); ?> mr-2"></i>
                                <?php endif; ?>
                                <?= htmlspecialchars($skill['name']); ?>
                            </span>
                            <span><?= htmlspecialchars($skill['percentage']); ?>%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-dark-600 rounded-full h-2.5">
                            <div class="skill-bar bg-primary-600 h-2.5 rounded-full" style="width: <?= htmlspecialchars($skill['percentage']); ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Backend Skills -->
            <div class="bg-gray-900 dark:bg-black p-6 rounded-lg shadow-md border border-gray-600 animate-on-scroll">
                <div class="flex items-center justify-center mb-6">
                    <div class="bg-gray-700 dark:bg-gray-800 p-3 rounded-full mr-3">
                        <i class="fas fa-server text-gray-300 dark:text-gray-400 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-center text-gray-300 dark:text-gray-400">Backend Technologies</h3>
                </div>
                <?php 
                $backendSkills = array_filter($skills, fn($s) => $s['category'] == 'backend');
                foreach ($backendSkills as $skill): ?>
                    <div class="mb-5">
                        <div class="flex justify-between mb-2">
                            <span class="flex items-center">
                                <?php if (!empty($skill['icon'])): ?>
                                    <i class="<?= htmlspecialchars($skill['icon']); ?> mr-2"></i>
                                <?php endif; ?>
                                <?= htmlspecialchars($skill['name']); ?>
                            </span>
                            <span><?= htmlspecialchars($skill['percentage']); ?>%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-dark-600 rounded-full h-2.5">
                            <div class="skill-bar bg-primary-600 h-2.5 rounded-full" style="width: <?= htmlspecialchars($skill['percentage']); ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Other Skills -->
            <div class="bg-gray-900 dark:bg-black p-6 rounded-lg shadow-md border border-gray-600 animate-on-scroll">
                <div class="flex items-center justify-center mb-6">
                    <div class="bg-gray-700 dark:bg-gray-800 p-3 rounded-full mr-3">
                        <i class="fas fa-star text-gray-300 dark:text-gray-400 text-xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-center text-gray-300 dark:text-gray-400">Other Skills</h3>
                </div>
                <?php 
                $otherSkills = array_filter($skills, fn($s) => $s['category'] == 'other');
                foreach ($otherSkills as $skill): ?>
                    <div class="mb-5">
                        <div class="flex justify-between mb-2">
                            <span class="flex items-center">
                                <?php if (!empty($skill['icon'])): ?>
                                    <i class="<?= htmlspecialchars($skill['icon']); ?> mr-2"></i>
                                <?php endif; ?>
                                <?= htmlspecialchars($skill['name']); ?>
                            </span>
                            <span><?= htmlspecialchars($skill['percentage']); ?>%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-dark-600 rounded-full h-2.5">
                            <div class="skill-bar bg-primary-600 h-2.5 rounded-full" style="width: <?= htmlspecialchars($skill['percentage']); ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</section>



    <section id="projects" class="py-16 bg-gray-900 dark:bg-black">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold section-title">Projects</h2>
        </div>

        <?php 
        $gradients = ["from-blue-500 to-blue-700","from-green-500 to-green-700","from-purple-500 to-purple-700","from-pink-500 to-pink-700","from-yellow-500 to-yellow-700","from-red-500 to-red-700","from-indigo-500 to-indigo-700","from-teal-500 to-teal-700"];
        $badgeColors = ["bg-blue-200 text-blue-900","bg-green-200 text-green-900","bg-purple-200 text-purple-900","bg-pink-200 text-pink-900","bg-yellow-200 text-yellow-900","bg-red-200 text-red-900","bg-indigo-200 text-indigo-900","bg-teal-200 text-teal-900"];
        $i = 0;
        ?>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($projects as $project): 
                $gradient = $gradients[$i % count($gradients)];
                $i++;
            ?>
                <div class="project-card bg-gray-800 dark:bg-gray-700 rounded-lg shadow-md overflow-hidden flex flex-col border border-gray-600">
                    <div class="h-24 flex items-center justify-center bg-gradient-to-r <?= $gradient; ?> text-white px-4 gap-4">
                        <i class="<?= htmlspecialchars($project['icon']); ?> text-4xl"></i>
                        <h3 class="text-xl font-bold"><?= htmlspecialchars($project['title']); ?></h3>
                    </div>

                    <div class="p-6 text-center flex-1 flex flex-col">
                        <?php if (!empty($project['technologies'])): 
                            $techs = explode(',', $project['technologies']);
                            $t = 0;
                        ?>
                            <div class="flex flex-wrap justify-center gap-2 mb-4">
                                <?php foreach ($techs as $tech): 
                                    $badgeColor = $badgeColors[$t % count($badgeColors)];
                                    $t++;
                                ?>
                                    <span class="px-3 py-1 <?= $badgeColor; ?> text-sm rounded-full font-semibold">
                                        <?= htmlspecialchars(trim($tech)); ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <p class="text-gray-300 dark:text-gray-400 mb-6 flex-1 text-base">
                            <?= nl2br(htmlspecialchars($project['description'])); ?>
                        </p>

                        <?php if (!empty($project['project_link'])): ?>
                            <a href="<?= htmlspecialchars($project['project_link']); ?>" target="_blank" 
                               class="inline-block px-5 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-500 transition text-base font-semibold">
                                <i class="fas fa-external-link-alt mr-2"></i> View Live
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>







    <!-- Contact Section -->
    <section id="contact" class="py-16 bg-gray-800 dark:bg-gray-900">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-center mb-12 section-title animate-on-scroll">
                Contact Me
            </h2>
    </div>
            <div class="flex flex-col md:flex-row gap-10">
                <div class="md:w-1/2 animate-on-scroll">
                    <h3 class="text-xl font-bold mb-6 flex items-center">
                        <i class="fas fa-paper-plane text-gray-400 mr-3"></i> Get in Touch
                    </h3>
                    
                     <div class="space-y-6">
                        <?php if ($contact && !empty($contact['address'])): ?>
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-full bg-gray-700 dark:bg-gray-600 flex items-center justify-center text-gray-300 dark:text-gray-400 mr-4">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h4 class="font-medium">Address</h4>
                                <p class="text-gray-600 dark:text-gray-400"><?php echo nl2br(htmlspecialchars($contact['address'])); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($contact && !empty($contact['phone'])): ?>
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-full bg-gray-700 dark:bg-gray-600 flex items-center justify-center text-gray-300 dark:text-gray-400 mr-4">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h4 class="font-medium">Phone</h4>
                                <p class="text-gray-600 dark:text-gray-400"><?php echo htmlspecialchars($contact['phone']); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($contact && !empty($contact['email'])): ?>
                        <div class="flex items-start">
                            <div class="w-10 h-10 rounded-full bg-gray-700 dark:bg-gray-600 flex items-center justify-center text-gray-300 dark:text-gray-400 mr-4">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h4 class="font-medium">Email</h4>
                                <p class="text-gray-600 dark:text-gray-400"><?php echo htmlspecialchars($contact['email']); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                   <?php if($contact): ?>
<div class="mt-10">
    <h3 class="text-xl font-bold mb-4 flex items-center">
        <i class="fas fa-user text-gray-400 mr-3"></i> Personal Details
    </h3>
    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
        <?php if($contact['dob']): ?>
        <li class="flex items-center"><strong class="w-32 text-gray-800 dark:text-gray-200">Date of Birth:</strong> <?= date('d/m/Y', strtotime($contact['dob'])) ?></li>
        <?php endif; ?>
        <?php if($contact['gender']): ?>
        <li class="flex items-center"><strong class="w-32 text-gray-800 dark:text-gray-200">Gender:</strong> <?= htmlspecialchars($contact['gender']) ?></li>
        <?php endif; ?>
        <?php if($interests): ?>
        <li class="flex items-center"><strong class="w-32 text-gray-800 dark:text-gray-200">Interests:</strong>
            <?php foreach($interests as $i => $int): ?>
                <?php if($int['icon']): ?><i class="<?= htmlspecialchars($int['icon']) ?> ml-2 text-gray-400"></i><?php endif; ?>
                <?= htmlspecialchars($int['name']) ?><?= $i<count($interests)-1?',' : '' ?>
            <?php endforeach; ?>
        </li>
        <?php endif; ?>
    </ul>
</div>
<?php endif; ?>
                    
                    <?php if (!empty($socialLinks)): ?>
                    <div class="mt-10">
                        <h3 class="text-xl font-bold mb-4 flex items-center">
                            <i class="fas fa-share-alt text-gray-400 mr-3"></i> Follow Me
                        </h3>
                        <div class="flex space-x-4">
                            <?php foreach ($socialLinks as $link): ?>
                            <a href="<?php echo htmlspecialchars($link['url']); ?>" target="_blank" class="w-10 h-10 rounded-full bg-gray-700 dark:bg-gray-600 flex items-center justify-center text-gray-300 dark:text-gray-400 hover:bg-gray-600 hover:text-white transition transform hover:-translate-y-1">
                                <i class="<?php echo htmlspecialchars($link['icon_class']); ?>"></i>
                            </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                
                <div class="md:w-1/2 animate-on-scroll">
                    <h3 class="text-xl font-bold mb-6 flex items-center">
                        <i class="fas fa-envelope text-gray-400 mr-3"></i> Send a Message
                    </h3>
                    
                    <form id="contactForm" class="space-y-6" action="send_email.php" method="POST">
                        <div>
                            <label for="name" class="block mb-2 font-medium">Name</label>
                            <input type="text" id="name" name="name" class="w-full px-4 py-3 border border-gray-600 bg-gray-700 text-white rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-transparent transition-all duration-300 focus:scale-[1.02]" required>
                        </div>
                        
                        <div>
                            <label for="email" class="block mb-2 font-medium">Email</label>
                            <input type="email" id="email" name="email" class="w-full px-4 py-3 border border-gray-600 bg-gray-700 text-white rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-transparent transition-all duration-300 focus:scale-[1.02]" required>
                        </div>
                        
                        <div>
                            <label for="subject" class="block mb-2 font-medium">Subject</label>
                            <input type="text" id="subject" name="subject" class="w-full px-4 py-3 border border-gray-600 bg-gray-700 text-white rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-transparent transition-all duration-300 focus:scale-[1.02]" required>
                        </div>
                        
                        <div>
                            <label for="message" class="block mb-2 font-medium">Message</label>
                            <textarea id="message" name="message" rows="5" class="w-full px-4 py-3 border border-gray-600 bg-gray-700 text-white rounded-lg focus:ring-2 focus:ring-gray-500 focus:border-transparent transition-all duration-300 focus:scale-[1.02]" required></textarea>
                        </div>
                        
                        <button type="submit" class="px-6 py-3 bg-gray-600 text-white rounded-lg font-medium hover:bg-gray-500 transition flex items-center transform hover:-translate-y-1">
                            <i class="fas fa-paper-plane mr-2"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

     <!-- Footer -->
    <footer class="py-8 bg-black dark:bg-black text-white border-t border-gray-700">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; <?php echo date('Y'); ?> Malik Khan. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Floating Action Button -->
    <div class="fixed bottom-6 right-6 z-50">
        <div class="relative group">
            <!-- Main FAB -->
            <button id="fab-main" class="w-14 h-14 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-500 hover:to-gray-600 text-white rounded-full shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-110 animate-glow">
                <i class="fas fa-plus transition-transform duration-300 group-hover:rotate-45"></i>
            </button>
            
            <!-- FAB Menu Items -->
            <div id="fab-menu" class="absolute bottom-16 right-0 space-y-3 opacity-0 invisible transition-all duration-300 transform translate-y-4">
                <a href="#contact" class="flex items-center justify-center w-12 h-12 bg-gray-700 hover:bg-gray-600 text-white rounded-full shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-110 glow-on-hover">
                    <i class="fas fa-envelope text-sm"></i>
                </a>
                <a href="download_cv.php" class="flex items-center justify-center w-12 h-12 bg-gray-700 hover:bg-gray-600 text-white rounded-full shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-110 glow-on-hover">
                    <i class="fas fa-download text-sm"></i>
                </a>
                <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="flex items-center justify-center w-12 h-12 bg-gray-700 hover:bg-gray-600 text-white rounded-full shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-110 glow-on-hover">
                    <i class="fas fa-arrow-up text-sm"></i>
                </button>
            </div>
        </div>
    </div>

    <script>
        // FAB Menu Toggle
        const fabMain = document.getElementById('fab-main');
        const fabMenu = document.getElementById('fab-menu');
        let fabOpen = false;
        
        fabMain.addEventListener('click', function() {
            fabOpen = !fabOpen;
            if (fabOpen) {
                fabMenu.classList.remove('opacity-0', 'invisible', 'translate-y-4');
                fabMenu.classList.add('opacity-100', 'visible', 'translate-y-0');
            } else {
                fabMenu.classList.add('opacity-0', 'invisible', 'translate-y-4');
                fabMenu.classList.remove('opacity-100', 'visible', 'translate-y-0');
            }
        });
        
        // Close FAB menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('#fab-main') && !event.target.closest('#fab-menu')) {
                fabOpen = false;
                fabMenu.classList.add('opacity-0', 'invisible', 'translate-y-4');
                fabMenu.classList.remove('opacity-100', 'visible', 'translate-y-0');
            }
        });
        
        // Enhanced scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                }
            });
        }, observerOptions);
        
        // Observe all animate-on-scroll elements
        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            observer.observe(el);
        });
        
        // Create Dynamic Stars (Optimized)
        function createDynamicStars() {
            const starsContainer = document.querySelector('.stars');
            const numberOfStars = 30; // Reduced for better performance
            
            // Create stars in batches to avoid blocking
            const createBatch = (start, end) => {
                for (let i = start; i < end; i++) {
                    const star = document.createElement('div');
                    star.className = 'star small';
                    star.style.top = Math.random() * 100 + '%';
                    star.style.left = Math.random() * 100 + '%';
                    star.style.animationDelay = Math.random() * 3 + 's';
                    star.style.animationDuration = (Math.random() * 1 + 2) + 's';
                    starsContainer.appendChild(star);
                }
            };
            
            createBatch(0, numberOfStars);
            
            // Add fewer medium and large stars
            for (let i = 0; i < 10; i++) {
                const star = document.createElement('div');
                star.className = 'star medium';
                star.style.top = Math.random() * 100 + '%';
                star.style.left = Math.random() * 100 + '%';
                star.style.animationDelay = Math.random() * 3 + 's';
                star.style.animationDuration = (Math.random() * 1 + 2.5) + 's';
                starsContainer.appendChild(star);
            }
            
            for (let i = 0; i < 5; i++) {
                const star = document.createElement('div');
                star.className = 'star large';
                star.style.top = Math.random() * 100 + '%';
                star.style.left = Math.random() * 100 + '%';
                star.style.animationDelay = Math.random() * 3 + 's';
                star.style.animationDuration = (Math.random() * 1 + 3) + 's';
                starsContainer.appendChild(star);
            }
        }
        
        // Create shooting stars periodically
        function createShootingStar() {
            const starsContainer = document.querySelector('.stars');
            const shootingStar = document.createElement('div');
            shootingStar.className = 'shooting-star';
            shootingStar.style.top = Math.random() * 50 + '%';
            shootingStar.style.left = '-100px';
            starsContainer.appendChild(shootingStar);
            
            // Remove shooting star after animation
            setTimeout(() => {
                if (shootingStar.parentNode) {
                    shootingStar.parentNode.removeChild(shootingStar);
                }
            }, 4000);
        }
        
        // Initialize stars
        createDynamicStars();
        
        // Create Ocean Bubbles
        function createBubble() {
            const oceanContainer = document.querySelector('.ocean-waves');
            const bubble = document.createElement('div');
            bubble.className = 'bubble';
            
            // Random size and position
            const size = Math.random() * 20 + 5;
            bubble.style.width = size + 'px';
            bubble.style.height = size + 'px';
            bubble.style.left = Math.random() * 100 + '%';
            bubble.style.animationDuration = (Math.random() * 4 + 4) + 's';
            bubble.style.animationDelay = Math.random() * 2 + 's';
            
            oceanContainer.appendChild(bubble);
            
            // Remove bubble after animation
            setTimeout(() => {
                if (bubble.parentNode) {
                    bubble.parentNode.removeChild(bubble);
                }
            }, 8000);
        }
        
        // Create bubbles every 2-4 seconds
        setInterval(createBubble, Math.random() * 2000 + 2000);
        
        // Create shooting stars every 6-10 seconds
        setInterval(createShootingStar, Math.random() * 4000 + 6000);
        
        // Optimized scroll handling with throttling
        let ticking = false;
        
        function updateParallax() {
            const scrolled = window.pageYOffset;
            
            // Only update stars on every 3rd frame for better performance
            if (scrolled % 3 === 0) {
                const stars = document.querySelectorAll('.star');
                stars.forEach((star, index) => {
                    if (index % 2 === 0) { // Only move every other star
                        const speed = (index % 3 + 1) * 0.05; // Reduced speed
                        star.style.transform = `translateY(${scrolled * speed}px)`;
                    }
                });
            }
            
            ticking = false;
        }
        
        function requestTick() {
            if (!ticking) {
                requestAnimationFrame(updateParallax);
                ticking = true;
            }
        }
        
        // Add optimized parallax effect
        window.addEventListener('scroll', requestTick, { passive: true });
        
        // Add typing sound effect (optional)
        const typewriterElement = document.querySelector('.typewriter');
        if (typewriterElement) {
            typewriterElement.addEventListener('animationstart', () => {
                // You can add typing sound here if needed
            });
        }
    </script>

    

    <script>
        // Mobile menu functionality
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        
        mobileMenuButton.addEventListener('click', function() {
            mobileMenu.classList.toggle('open');
        });
        
        // Close mobile menu when clicking on a link
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.classList.remove('open');
            });
        });
        
      
        
        // Animate elements on scroll
        const animateOnScroll = () => {
            const elements = document.querySelectorAll('.animate-on-scroll');
            
            elements.forEach(element => {
                const elementTop = element.getBoundingClientRect().top;
                const elementBottom = element.getBoundingClientRect().bottom;
                const isVisible = (elementTop < window.innerHeight - 100) && (elementBottom > 0);
                
                if (isVisible) {
                    element.classList.add('animated');
                }
            });
        };
        
        // Initial check and add scroll event listener
        window.addEventListener('load', animateOnScroll);
        window.addEventListener('scroll', animateOnScroll);
        
        // Animate skill bars when they come into view
        const observerOptions = {
            threshold: 0.5
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const skillBars = entry.target.querySelectorAll('.skill-bar');
                    skillBars.forEach(bar => {
                        const width = bar.style.width;
                        bar.style.width = '0';
                        setTimeout(() => {
                            bar.style.width = width;
                        }, 200);
                    });
                }
            });
        }, observerOptions);
        
        const skillsSection = document.getElementById('skills');
        if (skillsSection) {
            observer.observe(skillsSection);
        }
        
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>