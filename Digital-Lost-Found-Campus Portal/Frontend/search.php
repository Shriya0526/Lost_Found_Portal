<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "database/db.php";

if (!isset($_SESSION['user'])) {
    echo "<script>alert('Please login first.'); window.location.href='login.php';</script>";
    exit();
}

$userData = $_SESSION['user'] ?? [];
$sessionStudentId = $userData['student_id'] ?? ($_SESSION['student_id'] ?? '');
$sessionName = $userData['name'] ?? ($_SESSION['name'] ?? '');
$sessionEmail = $userData['email'] ?? ($_SESSION['email'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Lost Items</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg-1: #050816;
            --bg-2: #0b1023;
            --bg-3: #111827;
            --glass: rgba(255, 255, 255, 0.08);
            --glass-2: rgba(255, 255, 255, 0.05);
            --border: rgba(255, 255, 255, 0.10);
            --text-soft: rgba(255, 255, 255, 0.72);
            --primary-1: #38bdf8;
            --primary-2: #7c3aed;
            --success: #22c55e;
            --danger: #ef4444;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Poppins, sans-serif;
            color: white;
            overflow-x: hidden;
            min-height: 100vh;
            background:
                radial-gradient(circle at 20% 20%, rgba(56, 189, 248, 0.12), transparent 22%),
                radial-gradient(circle at 80% 30%, rgba(168, 85, 247, 0.14), transparent 24%),
                radial-gradient(circle at 50% 85%, rgba(96, 165, 250, 0.10), transparent 18%),
                linear-gradient(135deg, var(--bg-1) 0%, var(--bg-2) 50%, var(--bg-3) 100%);
            position: relative;
            animation: bgShift 18s ease-in-out infinite alternate;
        }

        @keyframes bgShift {
            0% {
                filter: hue-rotate(0deg) saturate(1);
            }

            100% {
                filter: hue-rotate(10deg) saturate(1.1);
            }
        }

        #bgCanvas {
            position: fixed;
            inset: 0;
            z-index: -2;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .bg-glow {
            position: fixed;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            overflow: hidden;
        }

        .bg-glow::before,
        .bg-glow::after,
        .bg-glow span {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.18;
            animation: floatGlow 15s ease-in-out infinite alternate;
        }

        .bg-glow::before {
            top: 6%;
            left: -8%;
            background: #60a5fa;
        }

        .bg-glow::after {
            bottom: -5%;
            right: -8%;
            background: #a855f7;
            animation-delay: 2s;
        }

        .bg-glow span {
            top: 40%;
            left: 40%;
            background: rgba(34, 197, 94, 0.22);
            width: 240px;
            height: 240px;
            animation-delay: 4s;
        }

        @keyframes floatGlow {
            0% {
                transform: translate(0, 0) scale(1);
            }

            100% {
                transform: translate(30px, -30px) scale(1.08);
            }
        }

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 16px 30px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .back-link {
            color: white;
            text-decoration: none;
            font-size: 14px;
            opacity: 0.92;
            transition: 0.3s ease;
        }

        .back-link:hover {
            color: #c4b5fd;
            transform: translateX(-2px);
        }

        .title-area {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .title-area h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
        }

        .icon {
            background: linear-gradient(45deg, var(--primary-1), var(--primary-2));
            padding: 7px 10px;
            border-radius: 10px;
            box-shadow: 0 0 18px rgba(124, 58, 237, 0.18);
            animation: pulseIcon 2.8s ease-in-out infinite;
        }

        @keyframes pulseIcon {

            0%,
            100% {
                transform: scale(1);
                box-shadow: 0 0 18px rgba(124, 58, 237, 0.18);
            }

            50% {
                transform: scale(1.05);
                box-shadow: 0 0 24px rgba(124, 58, 237, 0.32);
            }
        }

        .report-btn {
            background: linear-gradient(45deg, var(--primary-1), var(--primary-2));
            padding: 9px 16px;
            border-radius: 10px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s ease;
            box-shadow: 0 0 16px rgba(124, 58, 237, 0.18);
        }

        .report-btn:hover {
            transform: translateY(-2px) scale(1.02);
        }

        .page-header {
            padding: 28px 30px 18px;
            animation: fadeUp 0.7s ease both;
        }

        .page-header h1 {
            margin: 0;
            font-size: 30px;
            line-height: 1.2;
        }

        .page-header p {
            opacity: 0.82;
            margin: 8px 0 18px;
            font-size: 14px;
        }

        .note-box {
            background: rgba(59, 130, 246, 0.12);
            border: 1px solid rgba(96, 165, 250, 0.18);
            padding: 15px;
            border-radius: 12px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.92);
            max-width: 760px;
            backdrop-filter: blur(10px);
            animation: glowBorder 4s ease-in-out infinite alternate;
        }

        @keyframes glowBorder {
            0% {
                box-shadow: 0 0 0 rgba(96, 165, 250, 0.0);
            }

            100% {
                box-shadow: 0 0 18px rgba(96, 165, 250, 0.12);
            }
        }

        .note-box a {
            color: #93c5fd;
        }

        .search-box {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin: 8px auto 10px;
            padding: 8px 20px;
            animation: fadeUp 0.85s ease both;
        }

        .search-box input,
        .search-box select {
            padding: 12px 15px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.10);
            outline: none;
            background: rgba(255, 255, 255, 0.08);
            color: white;
            font-size: 14px;
            backdrop-filter: blur(12px);
            box-shadow: 0 0 10px rgba(168, 85, 247, 0.10);
            transition: 0.3s ease;
        }

        .search-box input {
            width: min(720px, 90vw);
        }

        .search-box input:focus,
        .search-box select:focus,
        .modal-box input:focus,
        .modal-box textarea:focus {
            border-color: rgba(168, 85, 247, 0.45);
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.14);
            transform: translateY(-1px);
        }

        .search-box input::placeholder {
            color: rgba(255, 255, 255, 0.62);
        }

        select option {
            background: #1e1e2f;
            color: white;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 220px));
            justify-content: center;
            gap: 16px;
            padding: 18px;
            align-items: start;
        }

        .card {
            background: rgba(255, 255, 255, 0.06);
            border-radius: 18px;
            overflow: hidden;
            transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            width: 100%;
            max-width: 220px;
            min-height: 320px;
            margin: auto;
            border: 1px solid rgba(255, 255, 255, 0.10);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.22);
            position: relative;
            animation: fadeUp 0.55s ease both;
        }

        .card:nth-child(2n) {
            animation-delay: 0.1s;
        }

        .card:nth-child(3n) {
            animation-delay: 0.18s;
        }

        .card:nth-child(4n) {
            animation-delay: 0.26s;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.06), transparent 30%, transparent 70%, rgba(255, 255, 255, 0.03));
            pointer-events: none;
        }

        .card:hover {
            transform: translateY(-6px) scale(1.02);
            box-shadow: 0 0 20px rgba(96, 165, 250, 0.14), 0 0 30px rgba(168, 85, 247, 0.14);
            border-color: rgba(168, 85, 247, 0.30);
        }

        .card-img {
            position: relative;
            width: 100%;
            height: 135px;
            background: rgba(255, 255, 255, 0.04);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px;
            overflow: hidden;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .card-img img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: center;
            display: block;
            border-radius: 10px;
            transition: transform 0.35s ease;
            background: rgba(255, 255, 255, 0.02);
        }

        .card:hover .card-img img {
            transform: scale(1.04);
        }

        .status {
            position: absolute;
            top: 8px;
            right: 8px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 600;
            z-index: 2;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
            animation: pulseStatus 2.5s ease-in-out infinite;
        }

        @keyframes pulseStatus {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .available {
            background: var(--success);
            color: white;
        }

        .claimed {
            background: var(--danger);
            color: white;
        }

        .card-body {
            padding: 12px;
        }

        .card-body h3 {
            margin: 0 0 6px;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.35;
            color: #fff;
        }

        .desc {
            font-size: 11px;
            opacity: 0.78;
            margin: 0 0 10px;
            line-height: 1.45;
            min-height: 32px;
        }

        .meta {
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 10.5px;
            opacity: 0.82;
            margin-bottom: 12px;
        }

        .meta span {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .actions button {
            flex: 1;
            padding: 7px 8px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(45deg, var(--primary-1), var(--primary-2));
            color: white;
            cursor: pointer;
            font-size: 11px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .actions button:hover {
            transform: translateY(-1px) scale(1.03);
            box-shadow: 0 0 12px rgba(124, 58, 237, 0.30);
        }

        .actions button:disabled {
            background: gray;
            cursor: not-allowed;
            opacity: 0.7;
            box-shadow: none;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.74);
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: 0.3s ease;
            z-index: 9999;
            padding: 20px;
            backdrop-filter: blur(8px);
        }

        .modal.show {
            opacity: 1;
        }

        .modal-box {
            background: #111827;
            padding: 24px;
            border-radius: 20px;
            width: 360px;
            max-width: 95%;
            max-height: 90vh;
            overflow-y: auto;
            transform: scale(0.82) translateY(20px);
            transition: 0.3s ease;
            box-shadow: 0 0 25px rgba(168, 85, 247, 0.20);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .modal.show .modal-box {
            transform: scale(1) translateY(0);
        }

        .modal-box img {
            width: 100%;
            max-height: 220px;
            object-fit: contain;
            border-radius: 12px;
            margin-bottom: 12px;
            background: rgba(255, 255, 255, 0.04);
            padding: 8px;
        }

        .modal-box h2,
        .modal-box h3 {
            margin-top: 0;
            color: white;
        }

        .modal-box p {
            font-size: 14px;
            opacity: 0.92;
            line-height: 1.5;
        }

        .modal-box input,
        .modal-box textarea {
            width: 100%;
            margin: 8px 0;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            outline: none;
            background: rgba(255, 255, 255, 0.08);
            color: white;
            font-size: 14px;
            box-sizing: border-box;
        }

        .modal-box input::placeholder,
        .modal-box textarea::placeholder {
            color: rgba(255, 255, 255, 0.55);
        }

        .modal-box textarea {
            min-height: 120px;
            resize: vertical;
        }

        .modal-box button {
            margin-top: 10px;
            margin-right: 8px;
            padding: 11px 16px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(45deg, var(--primary-1), var(--primary-2));
            color: white;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .modal-box button:hover {
            transform: scale(1.03);
            box-shadow: 0 0 10px rgba(168, 85, 247, 0.35);
        }

        .view-box {
            width: 820px;
            max-width: 95%;
            background: rgba(17, 17, 25, 0.76);
            color: white;
            border-radius: 22px;
            padding: 24px;
            max-height: 90vh;
            overflow-y: auto;
            border: 1px solid rgba(255, 255, 255, 0.10);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            box-shadow: 0 0 35px rgba(168, 85, 247, 0.18);
        }

        .claim-modal-box {
            width: min(980px, 96vw);
            max-width: 980px;
            min-height: 560px;
            border-radius: 24px;
            padding: 28px;
            background: linear-gradient(180deg, rgba(17, 24, 39, 0.98), rgba(15, 23, 42, 0.95));
            border: 1px solid rgba(255, 255, 255, 0.10);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35), 0 0 30px rgba(124, 58, 237, 0.12);
        }

        .claim-modal-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .claim-modal-subtitle {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.72);
            margin-bottom: 22px;
            line-height: 1.6;
        }

        .claim-layout {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 24px;
            align-items: start;
        }

        .claim-side {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 18px;
            padding: 18px;
            min-height: 100%;
        }

        .claim-preview-wrap {
            width: 100%;
            height: 260px;
            border-radius: 16px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .item-preview {
            display: none;
            width: 100%;
            height: 100%;
            object-fit: contain;
            animation: imagePop 0.45s ease both;
            margin: 0 !important;
            background: transparent !important;
            padding: 14px !important;
        }

        .claim-info-card {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 14px;
            padding: 14px;
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .claim-info-card p {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.82);
            line-height: 1.7;
        }

        .claim-form {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.07);
            border-radius: 18px;
            padding: 20px;
        }

        .claim-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .claim-grid-3 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .view-img {
            width: 100%;
            max-height: 240px;
            object-fit: contain;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.04);
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .view-box h2 {
            margin: 0 0 8px;
            font-size: 28px;
            color: white;
        }

        .top-desc {
            margin: 0 0 18px;
            color: rgba(255, 255, 255, 0.72);
            font-size: 14px;
            line-height: 1.5;
        }

        .view-details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 18px;
        }

        .detail-block {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 14px;
            padding: 14px 16px;
            backdrop-filter: blur(8px);
        }

        .detail-block.full {
            grid-column: 1 / -1;
        }

        .detail-block h4 {
            margin: 0 0 8px;
            font-size: 14px;
            font-weight: 600;
            color: #c4b5fd;
        }

        .detail-block p {
            margin: 0;
            font-size: 15px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.92);
            word-break: break-word;
        }

        .status-pill {
            display: inline-block;
            width: fit-content;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
        }

        .status-pill.available {
            background: rgba(34, 197, 94, 0.18);
            color: #86efac;
            border: 1px solid rgba(34, 197, 94, 0.25);
        }

        .status-pill.claimed {
            background: rgba(239, 68, 68, 0.18);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.25);
        }

        .view-actions {
            display: flex;
            gap: 14px;
            margin-top: 24px;
        }

        .claim-main-btn,
        .close-main-btn {
            flex: 1;
            padding: 13px 16px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .claim-main-btn {
            background: linear-gradient(45deg, #6366f1, #9333ea);
            color: white;
            box-shadow: 0 0 18px rgba(147, 51, 234, 0.28);
        }

        .close-main-btn {
            background: rgba(255, 255, 255, 0.08);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .claim-main-btn:hover,
        .close-main-btn:hover {
            transform: translateY(-2px) scale(1.01);
        }

        .claim-main-btn:hover {
            box-shadow: 0 0 22px rgba(147, 51, 234, 0.42);
        }

        .close-main-btn:hover {
            background: rgba(255, 255, 255, 0.12);
        }

        .label {
            font-size: 13px;
            margin-top: 8px;
            margin-bottom: 4px;
            color: rgba(255, 255, 255, 0.88);
            font-weight: 500;
        }

        .modal-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 18px;
        }

        .btn-primary,
        .btn-secondary {
            flex: 1;
            min-width: 180px;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.10) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
        }

        .toast {
            position: fixed;
            top: 90px;
            right: 20px;
            min-width: 260px;
            max-width: 340px;
            padding: 14px 16px;
            border-radius: 14px;
            color: white;
            z-index: 10000;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.25);
            backdrop-filter: blur(14px);
            transform: translateX(120%);
            opacity: 0;
            transition: 0.35s ease;
            font-size: 14px;
        }

        .toast.show {
            transform: translateX(0);
            opacity: 1;
        }

        .toast.success {
            background: rgba(34, 197, 94, 0.92);
        }

        .toast.error {
            background: rgba(239, 68, 68, 0.92);
        }

        @keyframes imagePop {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @media (max-width: 900px) {
            .claim-layout {
                grid-template-columns: 1fr;
            }

            .claim-modal-box {
                min-height: auto;
                padding: 22px;
            }
        }

        @media (max-width: 768px) {
            .top-header {
                padding: 14px 16px;
                flex-wrap: wrap;
            }

            .page-header {
                padding: 22px 16px 14px;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .grid {
                grid-template-columns: repeat(auto-fit, minmax(170px, 190px));
                gap: 14px;
                padding: 14px;
            }

            .card {
                max-width: 190px;
                min-height: 300px;
            }

            .card-img {
                height: 120px;
            }

            .card-body h3 {
                font-size: 13px;
            }

            .desc {
                font-size: 10.5px;
            }

            .view-details-grid,
            .claim-grid-2,
            .claim-grid-3 {
                grid-template-columns: 1fr;
            }

            .detail-block.full {
                grid-column: auto;
            }

            .view-actions {
                flex-direction: column;
            }

            .view-box h2 {
                font-size: 22px;
            }
        }

        @media (max-width: 480px) {
            .search-box {
                padding: 8px 12px;
            }

            .search-box input,
            .search-box select {
                width: 100%;
                display: block;
            }

            .grid {
                grid-template-columns: repeat(2, minmax(150px, 1fr));
                gap: 12px;
                padding: 12px;
            }

            .card {
                max-width: 100%;
                min-height: 290px;
            }

            .card-img {
                height: 110px;
                padding: 8px;
            }

            .top-header {
                justify-content: center;
                text-align: center;
            }

            .title-area h2 {
                font-size: 18px;
            }

            .toast {
                top: auto;
                bottom: 20px;
                right: 12px;
                left: 12px;
                min-width: auto;
                max-width: none;
            }

            .claim-modal-title {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>
    <div class="bg-glow"><span></span></div>
    <canvas id="bgCanvas"></canvas>
    <div id="toast" class="toast"></div>

    <div class="top-header">
        <a href="index.php" class="back-link">← Back to Home</a>

        <div class="title-area">
            <span class="icon">🔍</span>
            <h2>Search Lost Items</h2>
        </div>

        <div class="right-btn">
            <a href="report-item.php" class="report-btn">Report Found</a>
        </div>
    </div>

    <div class="page-header">
        <h1>Search Lost Items</h1>
        <p>Find your lost belongings from our database of found items</p>

        <div class="note-box">
            <b>Note:</b> This page shows found items that are available for claiming.
            If you've lost something, please
            <a href="report-item.php">report your lost item here</a>.
        </div>
    </div>

    <div class="search-box">
        <input id="searchInput" placeholder="Search items (e.g., wallet, backpack, phone)...">
        <select id="type">
            <option value="">All Items</option>
            <option value="lost">Lost</option>
            <option value="found">Found</option>
        </select>
    </div>

    <div id="results" class="grid"></div>

    <div id="viewModal" class="modal">
        <div class="modal-box view-box">
            <img id="v_img" class="view-img" alt="Item Image">
            <h2 id="v_name"></h2>
            <p id="v_desc_top" class="top-desc"></p>

            <div class="view-details-grid">
                <div class="detail-block full">
                    <h4>Description</h4>
                    <p id="v_desc"></p>
                </div>

                <div class="detail-block">
                    <h4>Category</h4>
                    <p id="v_category"></p>
                </div>

                <div class="detail-block">
                    <h4>Status</h4>
                    <span id="v_status" class="status-pill">Available</span>
                </div>

                <div class="detail-block">
                    <h4>Location Found</h4>
                    <p id="v_loc"></p>
                </div>

                <div class="detail-block">
                    <h4>Date Found</h4>
                    <p id="v_date"></p>
                </div>

                <div class="detail-block full">
                    <h4>Contact Information</h4>
                    <p id="v_contact"></p>
                </div>
            </div>

            <div class="view-actions">
                <button id="claimBtnInView" class="claim-main-btn" onclick="openClaimFromView()">Claim Item</button>
                <button class="close-main-btn" onclick="closeView()">Close</button>
            </div>
        </div>
    </div>

    <div id="claimModal" class="modal">
        <div class="modal-box claim-modal-box">
            <h3 class="claim-modal-title">Claim This Item</h3>
            <p class="claim-modal-subtitle">
                Submit your ownership details so the admin can review your request.
                After approval or rejection, the status can be shown in your claims and notification pages.
            </p>

            <div class="claim-layout">
                <div class="claim-side">
                    <div class="claim-preview-wrap">
                        <img id="c_img" class="item-preview" alt="Item">
                    </div>

                    <div class="claim-info-card">
                        <p>
                            Please provide accurate ownership details, where you lost the item, and any identifying marks.
                            Your request will be sent for admin verification.
                        </p>
                    </div>
                </div>

                <div class="claim-form">
                    <div class="claim-grid-2">
                        <div>
                            <div class="label">Full Name *</div>
                            <input type="text" id="claimName" required>
                        </div>
                        <div>
                            <div class="label">Student ID *</div>
                            <input type="text" id="claimStudentId" required>
                        </div>
                    </div>

                    <div class="claim-grid-2">
                        <div>
                            <div class="label">Email Address *</div>
                            <input type="email" id="claimEmail" required>
                        </div>
                        <div>
                            <div class="label">Phone Number (Optional)</div>
                            <input type="tel" id="claimPhone">
                        </div>
                    </div>

                    <div class="claim-grid-2">
                        <div>
                            <div class="label">Upload Proof Photo *</div>
                            <input type="file" id="claimPhoto" accept=".jpg,.jpeg,.png,.webp" required>
                        </div>
                        <div>
                            <div class="label">Selected Item ID</div>
                            <input type="text" id="itemIdPreview" readonly>
                        </div>
                    </div>

                    <input type="hidden" id="itemId">

                    <div class="label">Description of Ownership *</div>
                    <textarea id="claimProof" placeholder="Describe when and where you lost it, brand, color, unique marks, contents, serial number, or anything that proves ownership." required></textarea>

                    <div style="font-size:13px; opacity:0.74; margin-top:10px; line-height:1.7;">
                        What happens next? Your claim request will go to the admin claim-request page for verification.
                        Admin can approve or reject your request.
                        After admin action, the status can appear in your claims page and the notification page.
                        Approved claimed items can also appear in the admin claimed-items page.
                    </div>

                    <div class="modal-buttons">
                        <button class="btn-primary" id="submitClaimBtn" onclick="submitClaim()">📄 Submit Claim Request</button>
                        <button class="btn-secondary" onclick="closeClaim()">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentItemId = null;

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = `toast ${type} show`;
            clearTimeout(toast.hideTimer);
            toast.hideTimer = setTimeout(() => {
                toast.classList.remove('show');
            }, 3200);
        }

        window.onload = () => {
            fetchData();
            document.getElementById('claimStudentId').value = <?php echo json_encode($sessionStudentId); ?>;
            document.getElementById('claimName').value = <?php echo json_encode($sessionName); ?>;
            document.getElementById('claimEmail').value = <?php echo json_encode($sessionEmail); ?>;
        };

        document.getElementById("searchInput").addEventListener("keyup", fetchData);
        document.getElementById("type").addEventListener("change", fetchData);

        function fetchData() {
            let q = encodeURIComponent(document.getElementById("searchInput").value);
            let type = encodeURIComponent(document.getElementById("type").value);

            fetch(`./search_api.php?search=${q}&type=${type}`)
                .then(res => res.text())
                .then(data => {
                    document.getElementById("results").innerHTML = data;
                })
                .catch(err => {
                    console.error('Fetch error:', err);
                    showToast('Failed to load items.', 'error');
                });
        }

        document.addEventListener("click", function(e) {
            if (e.target.classList.contains("viewBtn")) {
                let id = e.target.getAttribute("data-id");
                openView(id);
            }

            if (e.target.classList.contains("claimBtn")) {
                let id = e.target.getAttribute("data-id");
                openClaim(id);
            }

            if (e.target.classList.contains("modal")) {
                closeModal(e.target.id);
            }
        });

        function openView(id) {
            fetch(`./get_item.php?id=${encodeURIComponent(id)}`)
                .then(res => res.json())
                .then(data => {
                    currentItemId = id;
                    document.getElementById("v_img").src = "uploads/items/" + (data.image || "");
                    document.getElementById("v_name").textContent = data.name || "";
                    document.getElementById("v_desc_top").textContent = data.description || "";
                    document.getElementById("v_desc").textContent = data.description || "";
                    document.getElementById("v_category").textContent = data.category || "";
                    document.getElementById("v_loc").textContent = data.location || "";
                    document.getElementById("v_date").textContent = data.date_found || "N/A";
                    document.getElementById("v_contact").textContent = data.reporter_contact || data.contact_information || "N/A";

                    let statusEl = document.getElementById("v_status");
                    let status = (data.status || "available").toLowerCase();

                    statusEl.textContent = status === "claimed" ? "Claimed" : "Available";
                    statusEl.className = "status-pill " + (status === "claimed" ? "claimed" : "available");

                    let claimBtn = document.getElementById("claimBtnInView");
                    claimBtn.style.display = status === "claimed" ? "none" : "block";

                    showModal("viewModal");
                })
                .catch(err => {
                    console.error(err);
                    showToast("Error loading item details", "error");
                });
        }

        function openClaim(id) {
            currentItemId = id;
            document.getElementById("itemId").value = id;
            document.getElementById("itemIdPreview").value = id;

            fetch(`./get_item.php?id=${encodeURIComponent(id)}`)
                .then(res => res.json())
                .then(data => {
                    const img = document.getElementById("c_img");
                    if (data.image) {
                        img.src = "uploads/items/" + data.image;
                        img.style.display = 'block';
                    } else {
                        img.style.display = 'none';
                    }

                    showModal('claimModal');
                })
                .catch(() => {
                    showToast("Unable to open claim form.", "error");
                });
        }

        function openClaimFromView() {
            closeView();
            setTimeout(() => openClaim(currentItemId), 260);
        }

        function submitClaim() {
            const name = document.getElementById('claimName').value.trim();
            const studentId = document.getElementById('claimStudentId').value.trim();
            const email = document.getElementById('claimEmail').value.trim();
            const proof = document.getElementById('claimProof').value.trim();
            const phone = document.getElementById('claimPhone').value.trim();
            const photo = document.getElementById('claimPhoto').files[0];
            const submitBtn = document.getElementById('submitClaimBtn');

            if (!currentItemId) {
                showToast('Invalid item selected.', 'error');
                return;
            }

            if (!name || !studentId || !email || !proof) {
                showToast('Please fill all required fields.', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('item_id', currentItemId);
            formData.append('name', name);
            formData.append('student_id', studentId);
            formData.append('email', email);
            formData.append('phone', phone);
            formData.append('proof', proof);

            if (photo) {
                formData.append('proof_photo', photo);
            }

            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';

            fetch("./claim.php", {
                    method: "POST",
                    body: formData
                })
                .then(async res => {
                    const text = await res.text();
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        throw new Error(text);
                    }
                })
                .then(data => {
                    if (data.status === "success") {
                        showToast(data.message || "Claim submitted successfully.", 'success');
                        closeClaim();
                        fetchData();
                    } else {
                        showToast(data.message || "Failed to submit claim.", 'error');
                    }
                })
                .catch(err => {
                    console.error('Claim error:', err);
                    showToast('Error submitting claim.', 'error');
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.textContent = '📄 Submit Claim Request';
                });
        }

        function showModal(modalId) {
            let modal = document.getElementById(modalId);
            modal.style.display = "flex";
            setTimeout(() => modal.classList.add("show"), 10);
        }

        function closeView() {
            closeModal('viewModal');
        }

        function closeClaim() {
            document.getElementById('claimProof').value = '';
            document.getElementById('claimPhone').value = '';
            document.getElementById('claimPhoto').value = '';
            closeModal('claimModal');
        }

        function closeModal(modalId) {
            let modal = document.getElementById(modalId);
            modal.classList.remove("show");
            setTimeout(() => modal.style.display = "none", 280);
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === "Escape") {
                closeView();
                closeClaim();
            }
        });

        const canvas = document.getElementById("bgCanvas");
        const ctx = canvas.getContext("2d");

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }

        resizeCanvas();

        const particles = [];
        const particleCount = window.innerWidth < 768 ? 55 : 95;

        for (let i = 0; i < particleCount; i++) {
            particles.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                r: Math.random() * 2 + 1,
                dx: (Math.random() - 0.5) * 0.45,
                dy: (Math.random() - 0.5) * 0.45
            });
        }

        function drawParticles() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            for (let i = 0; i < particles.length; i++) {
                let p = particles[i];
                p.x += p.dx;
                p.y += p.dy;

                if (p.x < 0 || p.x > canvas.width) p.dx *= -1;
                if (p.y < 0 || p.y > canvas.height) p.dy *= -1;

                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                ctx.fillStyle = "rgba(255,255,255,0.75)";
                ctx.fill();

                for (let j = i + 1; j < particles.length; j++) {
                    let p2 = particles[j];
                    let dist = Math.hypot(p.x - p2.x, p.y - p2.y);

                    if (dist < 110) {
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(p2.x, p2.y);
                        ctx.strokeStyle = `rgba(124, 58, 237, ${0.12 - dist / 1000})`;
                        ctx.lineWidth = 1;
                        ctx.stroke();
                    }
                }
            }

            requestAnimationFrame(drawParticles);
        }

        drawParticles();
        window.addEventListener("resize", resizeCanvas);
    </script>
</body>

</html>