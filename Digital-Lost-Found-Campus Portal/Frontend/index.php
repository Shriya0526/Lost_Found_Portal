<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Campus Lost & Found Portal</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #050816;
            --bg2: #0b1024;
            --card: rgba(255, 255, 255, .06);
            --card2: rgba(255, 255, 255, .08);
            --border: rgba(255, 255, 255, .12);
            --text: #ecf2ff;
            --muted: rgba(236, 242, 255, .75);
            --blue: #00e5ff;
            --purple: #7a00ff;
            --pink: #ff4fd8;
            --green: #22f7a7;
            --shadow: 0 18px 60px rgba(0, 0, 0, .45);
            --radius: 22px;
        }

        * {
            box-sizing: border-box
        }

        html {
            scroll-behavior: smooth
        }

        body {
            margin: 0;
            font-family: Poppins, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(122, 0, 255, .18), transparent 25%),
                radial-gradient(circle at top right, rgba(0, 229, 255, .12), transparent 28%),
                radial-gradient(circle at bottom, rgba(255, 79, 216, .08), transparent 20%),
                var(--bg);
            color: var(--text);
            overflow-x: hidden;
        }

        /* particles canvas */
        #bgCanvas {
            position: fixed;
            inset: 0;
            z-index: -2;
            pointer-events: none;
        }

        /* top nav */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(18px);
            background: rgba(5, 8, 22, .72);
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .nav {
            max-width: 1200px;
            margin: 0 auto;
            padding: 16px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            letter-spacing: .3px;
            white-space: nowrap;
        }

        .brand-badge {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, rgba(0, 229, 255, .22), rgba(122, 0, 255, .3));
            border: 1px solid rgba(255, 255, 255, .12);
            box-shadow: 0 0 25px rgba(122, 0, 255, .16);
        }

        .brand-badge span {
            color: #fff;
            font-size: 20px;
        }

        .brand-text {
            line-height: 1.05;
        }

        .brand-text small {
            display: block;
            font-size: 12px;
            color: var(--muted);
            font-weight: 500;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .menu a {
            color: var(--text);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            opacity: .86;
            padding: 10px 14px;
            border-radius: 12px;
            transition: .25s ease;
        }

        .menu a:hover {
            opacity: 1;
            background: rgba(255, 255, 255, .06);
            transform: translateY(-1px);
        }

        .nav-cta {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 700;
            border: 1px solid transparent;
            transition: .25s ease;
            will-change: transform;
        }

        .btn:hover {
            transform: translateY(-2px) scale(1.01)
        }

        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--blue), var(--purple));
            box-shadow: 0 12px 30px rgba(122, 0, 255, .22);
        }

        .btn-primary:hover {
            box-shadow: 0 16px 34px rgba(0, 229, 255, .18);
        }

        .btn-ghost {
            color: var(--text);
            background: rgba(255, 255, 255, .05);
            border-color: rgba(255, 255, 255, .10);
        }

        /* hero */
        .hero {
            min-height: calc(100vh - 76px);
            display: grid;
            place-items: center;
            padding: 42px 18px 24px;
            position: relative;
        }

        .hero-wrap {
            max-width: 1200px;
            width: 100%;
            display: grid;
            grid-template-columns: 1.2fr .95fr;
            gap: 26px;
            align-items: center;
        }

        .hero-left {
            padding: 24px 6px;
            animation: fadeUp .95s ease both;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 9px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .05);
            border: 1px solid rgba(255, 255, 255, .10);
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 18px;
        }

        .eyebrow i {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: var(--green);
            box-shadow: 0 0 12px var(--green);
            display: inline-block;
        }

        .hero h1 {
            margin: 0;
            font-size: clamp(42px, 5.8vw, 72px);
            line-height: 1.02;
            letter-spacing: -1.5px;
        }

        .hero h1 .accent {
            background: linear-gradient(90deg, var(--blue), var(--purple), var(--pink));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: none;
        }

        .hero p {
            max-width: 640px;
            color: var(--muted);
            font-size: clamp(15px, 1.6vw, 18px);
            line-height: 1.75;
            margin: 18px 0 24px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 24px;
        }

        .mini-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 18px;
        }

        .mini-stat {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 16px 16px 15px;
            backdrop-filter: blur(14px);
            box-shadow: var(--shadow);
        }

        .mini-stat strong {
            display: block;
            font-size: 24px;
            margin-bottom: 4px;
        }

        .mini-stat span {
            color: var(--muted);
            font-size: 13px;
        }

        /* hero right card */
        .hero-right {
            position: relative;
            animation: fadeIn .9s ease both;
        }

        .glass-panel {
            position: relative;
            border-radius: 28px;
            padding: 22px;
            background: linear-gradient(180deg, rgba(255, 255, 255, .10), rgba(255, 255, 255, .05));
            border: 1px solid rgba(255, 255, 255, .13);
            box-shadow: var(--shadow);
            backdrop-filter: blur(18px);
            overflow: hidden;
            transform-style: preserve-3d;
            transition: transform .25s ease;
        }

        .glass-panel:hover {
            transform: perspective(1100px) rotateX(3deg) rotateY(-4deg) translateY(-4px);
        }

        .panel-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
            gap: 12px;
        }

        .panel-pill {
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(0, 229, 255, .10);
            border: 1px solid rgba(0, 229, 255, .18);
            color: #dffcff;
            font-size: 12px;
            font-weight: 700;
        }

        .panel-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .feature-box {
            min-height: 140px;
            border-radius: 22px;
            padding: 18px;
            background: rgba(8, 12, 31, .72);
            border: 1px solid rgba(255, 255, 255, .09);
            position: relative;
            overflow: hidden;
        }

        .feature-box::before {
            content: "";
            position: absolute;
            inset: -2px;
            background: linear-gradient(135deg, rgba(0, 229, 255, .22), rgba(122, 0, 255, .18), transparent);
            opacity: 0;
            transition: .3s ease;
        }

        .feature-box:hover::before {
            opacity: 1
        }

        .feature-box h3 {
            margin: 0 0 8px;
            font-size: 16px;
        }

        .feature-box p {
            margin: 0;
            font-size: 13px;
            color: var(--muted);
            line-height: 1.65;
        }

        .feature-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            margin-bottom: 12px;
            background: linear-gradient(135deg, rgba(0, 229, 255, .20), rgba(122, 0, 255, .22));
            border: 1px solid rgba(255, 255, 255, .10);
            font-size: 20px;
        }

        /* sections */
        .section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 54px 18px;
        }

        .section-head {
            text-align: center;
            margin-bottom: 28px;
        }

        .section-head h2 {
            margin: 0 0 10px;
            font-size: clamp(28px, 3.6vw, 42px);
        }

        .section-head p {
            margin: 0 auto;
            max-width: 720px;
            color: var(--muted);
            line-height: 1.75;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px;
            box-shadow: var(--shadow);
            backdrop-filter: blur(16px);
            transition: .28s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: rgba(0, 229, 255, .22);
            box-shadow: 0 20px 50px rgba(0, 0, 0, .5);
        }

        .card h3 {
            margin: 0 0 10px;
            font-size: 20px;
        }

        .card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.75;
            font-size: 14px;
        }

        .steps .step-no {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, rgba(0, 229, 255, .22), rgba(122, 0, 255, .3));
            border: 1px solid rgba(255, 255, 255, .12);
            font-weight: 800;
            margin-bottom: 12px;
        }

        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 16px;
        }

        .chip {
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .10);
            color: var(--text);
            font-size: 13px;
        }

        .cta {
            text-align: center;
            padding: 62px 18px 76px;
        }

        .cta-inner {
            max-width: 980px;
            margin: 0 auto;
            padding: 30px 22px;
            border-radius: 30px;
            background: linear-gradient(135deg, rgba(0, 229, 255, .10), rgba(122, 0, 255, .14));
            border: 1px solid rgba(255, 255, 255, .10);
            box-shadow: var(--shadow);
        }

        .footer {
            text-align: center;
            color: rgba(236, 242, 255, .65);
            padding: 14px 18px 28px;
            font-size: 13px;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(24px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0
            }

            to {
                opacity: 1
            }
        }

        /* responsive */
        @media (max-width: 980px) {
            .hero-wrap {
                grid-template-columns: 1fr
            }

            .mini-stats,
            .grid-3,
            .grid-2 {
                grid-template-columns: 1fr
            }

            .panel-grid {
                grid-template-columns: 1fr
            }

            .nav {
                flex-wrap: wrap
            }

            .menu {
                justify-content: center
            }

            .nav-cta {
                width: 100%;
                justify-content: center
            }

            .hero {
                min-height: auto;
                padding-top: 34px
            }
        }

        @media (max-width: 640px) {
            .nav {
                padding: 14px 14px
            }

            .brand-text small {
                display: none
            }

            .menu a {
                padding: 8px 10px;
                font-size: 13px
            }

            .hero h1 {
                font-size: 38px
            }

            .hero p {
                font-size: 15px
            }

            .btn {
                width: 100%
            }

            .hero-actions {
                flex-direction: column
            }

            .mini-stats {
                gap: 12px
            }
        }

        .feature-box {
            cursor: pointer;
            transition: 0.3s;
        }

        .feature-box:hover {
            transform: scale(1.05);
            box-shadow: 0 0 25px #7a00ff;
        }

        /* MODAL */
        .search-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .search-box {
            background: #11142a;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            text-align: center;
            animation: fadeUp 0.4s ease;
        }

        .search-box input,
        .search-box select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: none;
        }

        #results {
            max-height: 200px;
            overflow: auto;
            margin-top: 10px;
        }

        /* FULLSCREEN MODAL */
        .search-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(5, 8, 22, 0.95);
            backdrop-filter: blur(20px);
            display: none;
            z-index: 2000;
        }

        /* CONTAINER */
        .search-container {
            width: 80%;
            margin: 80px auto;
            text-align: center;
        }

        /* INPUT */
        .search-container input {
            width: 100%;
            padding: 15px;
            font-size: 18px;
            border: none;
            border-radius: 12px;
            background: #11142a;
            color: white;
            outline: none;
            box-shadow: 0 0 20px #7a00ff;
        }

        /* FILTER BUTTONS */
        .filters {
            margin-top: 15px;
        }

        .filters button {
            margin: 5px;
            padding: 8px 15px;
            border: none;
            border-radius: 20px;
            background: #222;
            color: white;
            cursor: pointer;
        }

        .filters button:hover {
            background: #7a00ff;
        }

        /* SUGGESTIONS */
        #suggestions {
            text-align: left;
            margin-top: 10px;
        }

        .suggest {
            padding: 10px;
            cursor: pointer;
            border-bottom: 1px solid #333;
        }

        .suggest:hover {
            background: #222;
        }

        /* GRID */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        /* CARD */
        .card {
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 15px;
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px #00e5ff;
        }

        .how-container {
            display: flex;
            justify-content: space-around;
            gap: 20px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .how-card {
            width: 300px;
            padding: 25px;
            text-align: center;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            transition: 0.3s;
        }

        .how-card:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 0 25px rgba(0, 198, 255, 0.3);
        }

        .icon {
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 30px;
            margin: 0 auto 15px;
            color: white;
        }

        /* ICON COLORS */
        .blue {
            background: linear-gradient(45deg, #3b82f6, #00c6ff);
        }

        .green {
            background: linear-gradient(45deg, #22c55e, #4ade80);
        }

        .purple {
            background: linear-gradient(45deg, #a855f7, #6366f1);
        }

        /* OLD STEPS STYLE */
        .steps {
            margin-top: 40px;
        }

        .step-no {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #6a5cff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            margin-bottom: 10px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .card {
            padding: 25px;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 0 25px rgba(106, 92, 255, 0.3);
        }

        .chips {
            margin-top: 15px;
        }

        .chip {
            display: inline-block;
            padding: 6px 12px;
            margin: 5px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.08);
            font-size: 12px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .feature-card {
            padding: 30px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            text-align: left;
            position: relative;
            transition: 0.4s;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* HOVER EFFECT */
        .feature-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 0 40px rgba(106, 92, 255, 0.4);
        }

        /* ICON STYLE */
        .feature-icon {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 15px;
        }

        /* COLORS */
        .feature-icon.blue {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
        }

        .feature-icon.purple {
            background: linear-gradient(135deg, #6a5cff, #b06cff);
        }

        .feature-icon.yellow {
            background: linear-gradient(135deg, #f7971e, #ffd200);
        }

        /* TEXT */
        .feature-card h3 {
            margin-bottom: 10px;
            font-size: 20px;
        }

        .feature-card p {
            opacity: 0.8;
            font-size: 14px;
            line-height: 1.5;
        }

        .search-page {
            background: #0b0f2a;
            color: white;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            padding: 15px 30px;
            background: rgba(255, 255, 255, 0.05);
        }

        .search-box {
            display: flex;
            gap: 10px;
            margin: 20px 0;
        }

        .search-box input,
        .search-box select {
            padding: 12px;
            border-radius: 10px;
            border: none;
            background: #111;
            color: white;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 15px;
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.03);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
        }

        .tag {
            background: green;
            padding: 5px 10px;
            border-radius: 10px;
            margin-right: 5px;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
        }

        .modal-content {
            background: white;
            color: black;
            padding: 20px;
            margin: 5% auto;
            width: 500px;
            border-radius: 15px;
        }

        .admin-btn {
            padding: 10px 18px;
            border-radius: 12px;
            text-decoration: none;
            color: #fff;
            font-weight: 600;
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            box-shadow: 0 8px 18px rgba(79, 70, 229, 0.25);
            transition: 0.3s ease;
        }

        .admin-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(79, 70, 229, 0.35);
        }

        .auth-section {
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        .auth-inline {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: nowrap;
            white-space: nowrap;
        }

        .user-name {
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            display: flex;
            align-items: center;
            padding: 10px 14px;
            border-radius: 14px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 22px;
            border-radius: 16px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s ease;
            white-space: nowrap;
        }

        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, #22d3ee, #6d28d9);
            box-shadow: 0 10px 25px rgba(109, 40, 217, 0.35);
        }

        .btn-ghost {
            color: #fff;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .admin-btn {
            color: #fff;
            background: linear-gradient(135deg, #3b82f6, #4f46e5);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.28);
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .topbar {
            width: 100%;
            background: linear-gradient(90deg, #050816, #020617 45%, #031a33 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            position: sticky;
            top: 0;
            z-index: 999;
            backdrop-filter: blur(16px);
        }

        .nav {
            max-width: 1450px;
            margin: auto;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
            min-width: max-content;
        }

        .brand-badge {
            width: 54px;
            height: 54px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.24), rgba(124, 58, 237, 0.24));
            border: 1px solid rgba(255, 255, 255, 0.10);
            box-shadow: 0 10px 24px rgba(59, 130, 246, 0.14);
        }

        .brand-badge span {
            font-size: 24px;
        }

        .brand-text {
            color: #fff;
            font-size: 22px;
            font-weight: 800;
            line-height: 1.1;
            white-space: nowrap;
        }

        .brand-text small {
            display: block;
            margin-top: 4px;
            color: rgba(255, 255, 255, 0.68);
            font-size: 13px;
            font-weight: 500;
        }

        .menu {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 24px;
            flex: 1;
            min-width: 0;
        }

        .menu a {
            color: rgba(255, 255, 255, 0.82);
            text-decoration: none;
            font-size: 15px;
            font-weight: 600;
            white-space: nowrap;
            transition: 0.3s ease;
        }

        .menu a:hover {
            color: #fff;
        }

        .auth-section {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-shrink: 0;
        }

        .auth-inline {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: nowrap;
        }

        .user-name {
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            white-space: nowrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 56px;
            padding: 0 26px;
            border-radius: 18px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            white-space: nowrap;
            transition: 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, #3cc8f4, #7c3aed);
            box-shadow: 0 14px 34px rgba(124, 58, 237, 0.28);
        }

        .btn-ghost {
            color: #fff;
            background: rgba(255, 255, 255, 0.05);
        }

        .admin-btn {
            color: #fff;
            background: linear-gradient(135deg, #4f7cff, #5865f2);
            box-shadow: 0 12px 28px rgba(79, 124, 255, 0.24);
        }
    </style>
</head>

<body>

    <canvas id="bgCanvas"></canvas>

    <header class="topbar">
        <div class="nav">

            <div class="brand">
                <div class="brand-badge"><span>📍</span></div>
                <div class="brand-text">
                    Campus Lost & Found
                    <small>Report • Search • Claim • Recover</small>
                </div>
            </div>

            <nav class="menu">
                <a href="#features">Features</a>
                <a href="#how">How It Works</a>
                <a href="#stats">Stats</a>
                <a href="#cta">Get Started</a>
            </nav>

            <div class="auth-section">
                <?php if (isset($_SESSION['user'])) { ?>
                    <div class="auth-inline">
                        <span class="user-name">
                            👋 Hello, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>
                        </span>

                        <a href="home.php" class="btn btn-primary">Dashboard</a>
                        <a href="logout.php" class="btn btn-ghost">Logout</a>
                        <a href="admin/login.php" class="btn admin-btn">Admin</a>
                    </div>
                <?php } else { ?>
                    <div class="auth-inline">
                        <a href="login.php" class="btn btn-ghost">Login</a>
                        <a href="register.php" class="btn btn-primary">Register</a>
                    </div>
                <?php } ?>
            </div>

        </div>
    </header>

    <main>
        <section class="hero">
            <div class="hero-wrap">
                <div class="hero-left">
                    <div class="eyebrow"><i></i> Smart campus recovery platform</div>
                    <h1>
                        Welcome to <span class="accent">Campus Lost & Found</span>
                    </h1>
                    <p>
                        Report missing items, discover found belongings, match ownership faster, and help students recover valuables with a modern, animated campus portal.
                    </p>

                    <div class="hero-actions">
                        <a href="report-item.php" class="btn btn-primary">Report Lost Item →</a>
                        <a href="browse-item.php" class="btn btn-ghost">Browse Found Items</a>
                    </div>

                    <div class="mini-stats">
                        <div class="mini-stat">
                            <strong id="c1">0</strong>
                            <span>Items Reported</span>
                        </div>
                        <div class="mini-stat">
                            <strong id="c2">0</strong>
                            <span>Successful Matches</span>
                        </div>
                        <div class="mini-stat">
                            <strong id="c3">0</strong>
                            <span>Active Students</span>
                        </div>
                    </div>
                </div>

                <div class="hero-right">
                    <div class="glass-panel">
                        <div class="panel-top">
                            <div class="panel-pill">Live Campus Dashboard</div>
                        </div>

                        <div class="panel-grid">

                            <!-- SMART SEARCH -->
                            <div class="feature-box" onclick="window.location.href='search.php'">
                                <div class="feature-icon">🔍</div>
                                <h3>Smart Search</h3>
                                <p>Search items by category, color, location, and time.</p>
                            </div>

                            <!-- AI MATCHING -->
                             <div class="feature-box" onclick="window.location='<?php echo isset($_SESSION['user']) ? 'ai-matching.php' : 'login.php'; ?>'">
                                <div class="feature-icon">🧠</div>
                                <h3>AI Matching</h3>
                                <p>Suggested matches based on item details, campus area, and reported time.</p>
                            </div>

                            <!-- MAP -->
                            <div class="feature-box" onclick="window.location='map.php'">
                                <div class="feature-icon">📍</div>
                                <h3>Campus Map</h3>
                                <p>See where items were last seen with interactive location-based pins.</p>
                            </div>

                            <!-- CHAT -->
                            <div class="feature-box" onclick="window.location='<?php echo isset($_SESSION['user']) ? 'chat.php' : 'login.php'; ?>'">
                                <div class="feature-icon">💬</div>
                                <h3>Quick Chat</h3>
                                <p>Message finders and owners instantly for fast verification and handover.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section id="features" class="section">

            <div class="section-head">
                <h2>Portal Features</h2>
                <p>
                    Designed for college use with a premium animated look, easy navigation, and powerful tools.
                </p>
            </div>

            <div class="grid-3 features-grid">

                <!-- FEATURE 1 -->
                <div class="feature-card">
                    <div class="feature-icon blue">📦</div>
                    <h3>Report Lost / Found Items</h3>
                    <p>Upload item details, images, and location in seconds with a simple form.</p>
                </div>

                <!-- FEATURE 2 -->
                <div class="feature-card">
                    <div class="feature-icon purple">🧊</div>
                    <h3>Smart Dashboard</h3>
                    <p>Modern admin dashboard with analytics, item tracking, and clean UI.</p>
                </div>

                <!-- FEATURE 3 -->
                <div class="feature-card">
                    <div class="feature-icon yellow">🔔</div>
                    <h3>Live Notifications</h3>
                    <p>Get instant updates for matches, claims, approvals, and alerts.</p>
                </div>

            </div>

        </section>
        <section id="how" class="section">

            <div class="section-head">
                <h2>How It Works</h2>
                <p>Simple flow with a clean experience for students and admin users.</p>
            </div>

            <!-- TOP FLOW -->
            <div class="how-container">

                <div class="how-card">
                    <div class="icon blue">🔍</div>
                    <h3>1. Search</h3>
                    <p>Browse through found items using smart filters.</p>
                </div>

                <div class="how-card">
                    <div class="icon green">📍</div>
                    <h3>2. Report</h3>
                    <p>Submit item details with image, description, and location.</p>
                </div>

                <div class="how-card">
                    <div class="icon purple">👥</div>
                    <h3>3. Connect</h3>
                    <p>Contact the finder or admin to collect your item.</p>
                </div>

            </div>

            <!-- SYSTEM FLOW -->
            <div class="grid-3 steps">

                <!-- REMOVE REPORT HERE ❌ -->

                <div class="card">
                    <div class="step-no">1</div>
                    <h3>Match</h3>
                    <p>The portal helps surface similar items and possible owners quickly.</p>
                </div>

                <div class="card">
                    <div class="step-no">2</div>
                    <h3>Verify</h3>
                    <p>Admin verifies ownership and confirms request securely.</p>
                </div>

                <div class="card">
                    <div class="step-no">3</div>
                    <h3>Claim</h3>
                    <p>Item is successfully claimed and marked completed.</p>
                </div>

            </div>

        </section>

        <section id="stats" class="section">

            <div class="section-head">
                <h2>Why Students Use It</h2>
                <p>Powerful features designed to quickly recover lost items on campus.</p>
            </div>

            <div class="grid-2">

                <!-- FEATURE 1 -->
                <div class="card">
                    <h3>🔍 Smart Search</h3>
                    <p>Find your lost items instantly using filters like category, location, and date.</p>
                    <div class="chips">
                        <span class="chip">Live search</span>
                        <span class="chip">Category filter</span>
                        <span class="chip">Location based</span>
                        <span class="chip">Fast results</span>
                    </div>
                </div>

                <!-- FEATURE 2 -->
                <div class="card">
                    <h3>📦 Easy Reporting</h3>
                    <p>Quickly report lost or found items with images and detailed descriptions.</p>
                    <div class="chips">
                        <span class="chip">Upload images</span>
                        <span class="chip">Simple form</span>
                        <span class="chip">Instant submit</span>
                        <span class="chip">Secure data</span>
                    </div>
                </div>

                <!-- FEATURE 3 -->
                <div class="card">
                    <h3>🤝 Claim & Verify</h3>
                    <p>Claim your item securely with verification and admin approval system.</p>
                    <div class="chips">
                        <span class="chip">Claim request</span>
                        <span class="chip">Admin approval</span>
                        <span class="chip">Secure process</span>
                        <span class="chip">Fast recovery</span>
                    </div>
                </div>

                <!-- FEATURE 4 -->
                <div class="card">
                    <h3>📊 Admin Dashboard</h3>
                    <p>Admin manages reports, users, and claims with powerful dashboard controls.</p>
                    <div class="chips">
                        <span class="chip">Manage items</span>
                        <span class="chip">User control</span>
                        <span class="chip">Claim tracking</span>
                        <span class="chip">Reports</span>
                    </div>
                </div>

            </div>

        </section>

        <section id="cta" class="cta">
            <div class="cta-inner">
                <h2 style="margin:0 0 10px; font-size:clamp(28px, 3.6vw, 40px);">Ready to find your item faster?</h2>
                <p style="margin:0 0 20px; color:var(--muted); line-height:1.7;">
                    Start by reporting a lost item or browse the latest found items from your campus.
                </p>
                <div class="hero-actions" style="justify-content:center; margin-bottom:0;">
                    <a href="report-item.php" class="btn btn-primary">Report Now</a>
                    <a href="browse-item.php" class="btn btn-ghost">Browse Items</a>
                </div>
            </div>
        </section>
    </main>

    <div class="footer">
        © 2026 Campus Lost & Found Portal
    </div>

    <script>
        // particle background
        const canvas = document.getElementById("bgCanvas");
        const ctx = canvas.getContext("2d");
        let w, h, particles = [];

        function resize() {
            w = canvas.width = window.innerWidth * devicePixelRatio;
            h = canvas.height = window.innerHeight * devicePixelRatio;
            canvas.style.width = window.innerWidth + "px";
            canvas.style.height = window.innerHeight + "px";
            particles = [];
            const count = Math.min(110, Math.floor(window.innerWidth / 12));
            for (let i = 0; i < count; i++) {
                particles.push({
                    x: Math.random() * w,
                    y: Math.random() * h,
                    r: (Math.random() * 1.8 + 0.6) * devicePixelRatio,
                    vx: (Math.random() - 0.5) * 0.28 * devicePixelRatio,
                    vy: (Math.random() - 0.5) * 0.28 * devicePixelRatio
                });
            }
        }

        window.addEventListener("resize", resize);
        resize();

        function animate() {
            ctx.clearRect(0, 0, w, h);
            ctx.fillStyle = "rgba(122, 0, 255, 0.9)";
            ctx.strokeStyle = "rgba(0, 229, 255, 0.18)";

            for (let i = 0; i < particles.length; i++) {
                const p = particles[i];
                p.x += p.vx;
                p.y += p.vy;

                if (p.x < 0 || p.x > w) p.vx *= -1;
                if (p.y < 0 || p.y > h) p.vy *= -1;

                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fill();

                for (let j = i + 1; j < particles.length; j++) {
                    const q = particles[j];
                    const dx = p.x - q.x;
                    const dy = p.y - q.y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < 135 * devicePixelRatio) {
                        ctx.globalAlpha = 1 - dist / (135 * devicePixelRatio);
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(q.x, q.y);
                        ctx.stroke();
                        ctx.globalAlpha = 1;
                    }
                }
            }

            requestAnimationFrame(animate);
        }
        animate();

        // counter animation
        function countUp(id, target, speed) {
            const el = document.getElementById(id);
            let n = 0;
            const timer = setInterval(() => {
                n += Math.ceil(target / speed);
                if (n >= target) {
                    n = target;
                    clearInterval(timer);
                }
                el.textContent = n;
            }, 30);
        }

        setTimeout(() => {
            countUp("c1", 128, 28);
            countUp("c2", 74, 22);
            countUp("c3", 325, 36);
        }, 500);
    </script>
    <script>
        let selectedType = "";

        // OPEN
        function openSearch() {
            document.getElementById("searchModal").style.display = "block";
            document.getElementById("searchInput").focus();
        }

        // CLOSE (ESC)
        document.addEventListener("keydown", function(e) {
            if (e.key === "Escape") {
                document.getElementById("searchModal").style.display = "none";
            }
        });

        // SET TYPE
        function setType(type) {
            selectedType = type;
            fetchData();
        }

        // LIVE SEARCH
        document.getElementById("searchInput").addEventListener("keyup", function() {
            let value = this.value;

            // AUTO SUGGESTIONS
            fetch(`search_api.php?search=${value}`)
                .then(res => res.text())
                .then(data => {
                    document.getElementById("suggestions").innerHTML = data;
                });

            // RESULTS
            fetchData();
        });

        // FETCH RESULTS
        function fetchData() {
            let q = document.getElementById("searchInput").value;

            fetch(`search_api.php?search=${q}&type=${selectedType}`)
                .then(res => res.text())
                .then(data => {
                    document.getElementById("results").innerHTML = data;
                });
        }

        // CLICK SUGGESTION
        function selectSuggestion(text) {
            document.getElementById("searchInput").value = text;
            document.getElementById("suggestions").innerHTML = "";
            fetchData();
        }
    </script>

</body>

</html>