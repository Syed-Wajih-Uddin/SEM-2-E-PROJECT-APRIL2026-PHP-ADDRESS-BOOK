<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Jenny's GlamourHub | Luxury Cosmetics & Imitation Jewelry</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            transition: all 0.2s ease;
        }

        html {
            font-size: 18px;
            scroll-behavior: smooth;
        }

        @media (max-width: 1400px) {
            html {
                font-size: 17px;
            }
        }

        @media (max-width: 1200px) {
            html {
                font-size: 16px;
            }
        }

        @media (max-width: 900px) {
            html {
                font-size: 15px;
            }
        }

        @media (max-width: 600px) {
            html {
                font-size: 14px;
            }
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: var(--banner-sand);
            color: #2c2b28;
            overflow-x: hidden;
            width: 100%;
        }

        :root {
            --banner-green: #2d4c3e;
            --banner-camel: #b89463;
            --banner-sand: #e8ddcf;
            --text-dark: #2c2b28;
            --success: #2e7d64;
            --error: #c0392b;
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.04);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.12);
        }

        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--banner-sand);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--banner-camel);
            border-radius: 10px;
        }

        .loader {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .toast {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--banner-green);
            color: white;
            padding: 12px 24px;
            border-radius: 60px;
            font-size: 0.9rem;
            z-index: 1300;
            box-shadow: var(--shadow-lg);
            opacity: 0;
            transition: opacity 0.2s ease;
            pointer-events: none;
        }

        .toast.show {
            opacity: 1;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            background: var(--banner-green);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-sm);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0.8rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo h1 {
            font-size: 1.6rem;
            color: white;
            letter-spacing: -0.5px;
        }

        .logo h1 i {
            color: var(--banner-camel);
            margin-right: 8px;
        }

        .logo p {
            font-size: 0.7rem;
            color: #cbd5e1;
            margin-top: 2px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .search-wrapper {
            display: flex;
            background: white;
            border-radius: 60px;
            overflow: hidden;
            transition: all 0.2s;
        }

        .search-wrapper:focus-within {
            box-shadow: 0 0 0 2px var(--banner-camel);
        }

        .search-wrapper input {
            padding: 10px 18px;
            border: none;
            width: 240px;
            outline: none;
            background: white;
            font-size: 0.9rem;
        }

        .search-wrapper button {
            background: var(--banner-camel);
            border: none;
            padding: 0 20px;
            color: white;
            cursor: pointer;
            transition: 0.2s;
            font-weight: 600;
        }

        .search-wrapper button:hover {
            background: #9e7a52;
        }

        .cart-icon {
            position: relative;
            cursor: pointer;
            background: rgba(255, 255, 255, 0.12);
            padding: 10px 16px;
            border-radius: 60px;
            transition: 0.2s;
        }

        .cart-icon:hover {
            background: var(--banner-camel);
        }

        .cart-icon i {
            font-size: 1.3rem;
            color: white;
        }

        .cart-icon:hover i {
            color: var(--banner-green);
        }

        .cart-count {
            position: absolute;
            top: -4px;
            right: -4px;
            background: var(--banner-camel);
            color: white;
            border-radius: 50%;
            min-width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            padding: 0 4px;
        }

        .admin-link {
            background: var(--banner-camel);
            padding: 8px 20px;
            border-radius: 60px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .admin-link:hover {
            background: white;
            color: var(--banner-green);
            transform: translateY(-2px);
        }

        /* ===== BANNER ===== */
        .banner {
            position: relative;
            background-image: url('image/banner.png');
            background-size: cover;
            background-position: center 25%;
            background-repeat: no-repeat;
            height: 650px;
            width: 100%;
            margin-bottom: 0;
            border-radius: 0 0 48px 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            overflow: hidden;
        }

        .banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(120deg, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 240, 0.15) 40%, rgba(255, 255, 255, 0.3) 50%, rgba(255, 255, 240, 0.15) 60%, rgba(255, 255, 255, 0) 100%);
            pointer-events: none;
            animation: shine 6s infinite;
        }

        @keyframes shine {
            0% {
                transform: translateX(-100%);
            }

            20% {
                transform: translateX(100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        .banner-content {
            position: relative;
            z-index: 10;
            max-width: 750px;
            padding: 2rem;
            animation: fadeUp 0.9s ease-out;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .banner-content h2 {
            font-size: 3.2rem;
            color: white;
            text-shadow: 0 2px 15px rgba(0, 0, 0, 0.4);
            margin-bottom: 1rem;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .banner-content h2 i {
            color: var(--banner-camel);
            margin-right: 10px;
            text-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
        }

        .banner-content p {
            font-size: 1.2rem;
            color: white;
            text-shadow: 0 1px 8px rgba(0, 0, 0, 0.3);
            margin-bottom: 1.8rem;
            font-weight: 400;
        }

        .banner-btn {
            background: var(--banner-camel);
            color: white;
            padding: 14px 38px;
            border-radius: 60px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            transition: 0.3s;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
            font-size: 1rem;
        }

        .banner-btn:hover {
            background: var(--banner-green);
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.25);
        }

        /* ===== ABOUT SECTION ===== */
        .about-section {
            max-width: 1400px;
            margin: 3rem auto;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(8px);
            border-radius: 48px;
            display: flex;
            flex-wrap: wrap;
            gap: 2rem;
            align-items: center;
        }

        .about-text {
            flex: 1.2;
            padding: 1rem;
        }

        .about-text h2 {
            font-size: 2rem;
            color: var(--banner-green);
            margin-bottom: 1rem;
            border-left: 5px solid var(--banner-camel);
            padding-left: 1rem;
            font-weight: 600;
        }

        .about-text .quote {
            color: var(--banner-camel);
            font-size: 2rem;
            font-weight: 600;
            line-height: 1;
            vertical-align: top;
        }

        .about-text p {
            line-height: 1.6;
            color: var(--text-dark);
            margin-bottom: 0;
            display: inline;
        }

        .about-images {
            flex: 0.8;
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .person-card {
            text-align: center;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 24px;
            padding: 1rem;
            width: 200px;
        }

        .person-card img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--banner-camel);
            margin-bottom: 0.5rem;
        }

        .person-card h4 {
            color: var(--banner-green);
            font-weight: 600;
        }

        .person-card p {
            font-size: 0.8rem;
            color: #7a6a5a;
        }

        /* ===== MAIN CONTENT ===== */
        .main-bg {
            background-image: url('image/background.png');
            background-size: cover;
            background-position: center top;
            background-repeat: repeat;
            background-attachment: fixed;
            padding: 2rem 0 0 0;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .gallery-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .gallery-header h2 {
            font-size: 2.2rem;
            color: var(--banner-green);
            display: inline-block;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .gallery-header h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 25%;
            width: 50%;
            height: 3px;
            background: linear-gradient(90deg, var(--banner-camel), var(--banner-green));
            border-radius: 3px;
        }

        .gallery-header p {
            color: #7a6a5a;
            margin-top: 0.5rem;
        }

        /* Categories */
        .categories {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 2rem;
            justify-content: center;
        }

        .cat-btn {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(4px);
            border: 1px solid #d6c8b8;
            padding: 10px 24px;
            border-radius: 60px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--text-dark);
        }

        .cat-btn i {
            color: var(--banner-camel);
        }

        .cat-btn.active,
        .cat-btn:hover {
            background: var(--banner-camel);
            color: white;
            border-color: var(--banner-camel);
            transform: translateY(-2px);
        }

        .cat-btn.active i,
        .cat-btn:hover i {
            color: white;
        }

        /* Products */
        .products-section {
            background: transparent;
            border-radius: 40px;
            padding: 2rem;
            margin-top: 0.5rem;
            box-shadow: none;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.8rem;
        }

        .product-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(8px);
            border-radius: 28px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-sm);
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.4);
            outline: none;
            box-shadow: 0 0 0 1px transparent, var(--shadow-sm);
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 0 0 3px var(--banner-camel), 0 12px 28px rgba(0, 0, 0, 0.15);
            background: rgba(255, 255, 255, 0.9);
        }

        .product-img {
            background: rgba(232, 221, 207, 0.6);
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.2s;
        }

        .product-card:hover .product-img img {
            transform: scale(1.05);
        }

        .product-img i {
            font-size: 3.5rem;
            color: var(--banner-camel);
        }

        .product-info {
            padding: 1.2rem;
        }

        .product-name {
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--banner-green);
            line-height: 1.3;
        }

        .product-price {
            color: var(--banner-camel);
            font-size: 1.4rem;
            font-weight: bold;
            margin: 10px 0;
        }

        .qty-control {
            display: flex;
            gap: 10px;
            margin: 12px 0;
        }

        .qty-control input {
            width: 70px;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 40px;
            text-align: center;
            font-weight: 500;
            background: rgba(255, 255, 255, 0.8);
        }

        .add-btn {
            background: var(--banner-green);
            color: white;
            border: none;
            width: 100%;
            padding: 10px;
            border-radius: 40px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: 0.2s;
        }

        .add-btn:hover {
            background: var(--banner-camel);
            color: white;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .page-btn {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(4px);
            border: 1px solid #d6c8b8;
            padding: 8px 18px;
            border-radius: 40px;
            cursor: pointer;
            transition: 0.2s;
            font-weight: 500;
            color: var(--text-dark);
        }

        .page-btn.active,
        .page-btn:hover {
            background: var(--banner-camel);
            color: white;
            border-color: var(--banner-camel);
        }

        .page-btn.disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }


        .modal,
        .product-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(8px);
            z-index: 1200;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            border-radius: 48px;
            max-width: 650px;
            width: 90%;
            padding: 2rem;
            position: relative;
            animation: scaleIn 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            box-shadow: 0 30px 50px rgba(0, 0, 0, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .success-modal .modal-content {
            text-align: center;
            max-width: 500px;
        }

        .success-modal i {
            font-size: 4rem;
            color: #2e7d64;
            margin-bottom: 1rem;
        }

        .order-details {
            background: rgba(0, 0, 0, 0.05);
            padding: 1rem;
            border-radius: 28px;
            margin: 1rem 0;
        }

        .product-modal-content {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(16px);
            border-radius: 48px;
            max-width: 1000px;
            width: 90%;
            position: relative;
            animation: scaleIn 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            box-shadow: 0 0 0 2px var(--banner-camel), 0 0 0 6px rgba(184, 148, 99, 0.2), 0 20px 35px rgba(0, 0, 0, 0.2);
            border: 1px solid var(--banner-camel);
            display: flex;
            flex-direction: row;
            overflow: hidden;
            min-height: 550px;
        }

        .modal-left {
            flex: 1.2;
            background: rgba(245, 237, 225, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
        }

        .modal-left img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 24px;
            transition: transform 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1), box-shadow 0.3s ease;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .modal-left img:hover {
            transform: scale(1.05);
            box-shadow: 0 0 0 3px var(--banner-camel), 0 15px 25px rgba(0, 0, 0, 0.2);
        }

        .modal-left i {
            font-size: 5rem;
            color: var(--banner-camel);
            background: rgba(255, 255, 255, 0.6);
            padding: 2rem;
            border-radius: 50%;
        }

        .modal-right {
            flex: 1;
            padding: 2rem 2rem 2rem 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: transparent;
        }

        /* Product title */
        .modal-right .product-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--banner-green);
            letter-spacing: -0.3px;
            margin-bottom: 0.75rem;
            position: relative;
            display: inline-block;
            padding-bottom: 0.5rem;
        }

        .modal-right .product-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--banner-camel);
            border-radius: 3px;
        }

        /* Product price */
        .modal-right .product-price {
            font-size: 2rem;
            font-weight: bold;
            color: var(--banner-camel);
            margin: 0.5rem 0 1rem 0;
            letter-spacing: -0.2px;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        /* Description */
        .modal-right .product-desc {
            color: #4a4a4a;
            line-height: 1.6;
            margin-bottom: 1.8rem;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(4px);
            padding: 1rem;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.6);
        }

        /* Quantity section */
        .modal-qty-section {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.8rem;
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(4px);
            padding: 0.8rem 1.2rem;
            border-radius: 60px;
            width: fit-content;
        }

        .modal-qty-section label {
            font-weight: 600;
            color: var(--banner-green);
            margin: 0;
        }

        .modal-qty-section input {
            width: 80px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 60px;
            text-align: center;
            font-weight: 500;
            background: white;
            transition: 0.2s;
        }

        .modal-qty-section input:focus {
            outline: none;
            border-color: var(--banner-camel);
            box-shadow: 0 0 0 2px rgba(184, 148, 99, 0.2);
        }

        /* Add to cart button */
        .modal-add-btn {
            background: var(--banner-camel);
            color: white;
            border: none;
            width: 100%;
            padding: 14px;
            border-radius: 60px;
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .modal-add-btn:hover {
            background: var(--banner-green);
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
        }

        /* Close button */
        .close-modal,
        .modal .close {
            position: absolute;
            top: 20px;
            right: 24px;
            font-size: 28px;
            cursor: pointer;
            color: #888;
            transition: 0.2s;
            background: rgba(0, 0, 0, 0.05);
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            z-index: 10;
        }

        .close-modal:hover,
        .modal .close:hover {
            color: var(--banner-green);
            background: rgba(0, 0, 0, 0.1);
            transform: rotate(90deg);
        }

        /* Modal headings */
        .modal-content h2,
        .product-modal-content .product-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--banner-green);
            margin-bottom: 0.5rem;
        }

        .modal-content h2 i,
        .product-modal-content .product-title i {
            color: var(--banner-camel);
            margin-right: 10px;
        }

        /* Checkout form grid */
        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.8rem 1rem;
        }

        .checkout-grid .full-width {
            grid-column: span 2;
        }

        .checkout-grid input,
        .checkout-grid textarea,
        .checkout-grid select {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 60px;
            font-size: 0.95rem;
            font-family: inherit;
            transition: 0.2s;
            background: white;
        }

        .checkout-grid input:focus,
        .checkout-grid textarea:focus,
        .checkout-grid select:focus {
            outline: none;
            border-color: var(--banner-camel);
            box-shadow: 0 0 0 3px rgba(184, 148, 99, 0.2);
        }

        .checkout-grid textarea {
            border-radius: 28px;
            resize: vertical;
        }

        /* Submit button */
        .modal-content button[type="submit"] {
            background: var(--banner-green);
            color: white;
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 60px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .modal-content button[type="submit"]:hover {
            background: var(--banner-camel);
            transform: translateY(-2px);
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Cart sidebar */
        .cart-sidebar {
            position: fixed;
            right: -450px;
            top: 0;
            width: 450px;
            height: 100%;
            background: white;
            box-shadow: -5px 0 30px rgba(0, 0, 0, 0.15);
            z-index: 1001;
            transition: 0.35s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            display: flex;
            flex-direction: column;
            border-radius: 32px 0 0 32px;
        }

        .cart-sidebar.open {
            right: 0;
        }

        .cart-header {
            background: var(--banner-green);
            color: white;
            padding: 1.2rem 1.5rem;
            border-radius: 32px 0 0 0;
            display: flex;
            justify-content: space-between;
            font-weight: 600;
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 1.2rem;
        }

        .cart-item {
            background: var(--banner-sand);
            border-radius: 20px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .cart-item-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .cart-item-qty {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-top: 8px;
        }

        .cart-item-qty input {
            width: 65px;
            padding: 8px 10px;
            border: 1px solid #d4c4b0;
            border-radius: 30px;
            text-align: center;
            font-weight: 500;
            background: #fffdf9;
            transition: all 0.2s;
            outline: none;
        }

        .cart-item-qty input:focus {
            border-color: var(--banner-camel);
            box-shadow: 0 0 0 2px rgba(184, 148, 99, 0.2);
            background: white;
        }

        .cart-item-qty button {
            background: var(--banner-camel);
            border: none;
            padding: 6px 12px;
            border-radius: 30px;
            color: white;
            cursor: pointer;
            transition: 0.2s;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .cart-item-qty button:hover {
            background: #9e7a52;
            transform: translateY(-2px);
        }

        .cart-footer {
            padding: 1.2rem;
            border-top: 1px solid #d6c8b8;
            background: white;
        }

        .checkout-btn {
            background: var(--banner-camel);
            width: 100%;
            padding: 14px;
            border-radius: 60px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: 0.2s;
            color: white;
        }

        .checkout-btn:hover {
            background: #9e7a52;
            transform: scale(0.98);
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(3px);
            z-index: 1000;
            display: none;
        }

        /* Footer */
        footer {
            background: var(--banner-green);
            color: #cbd5e1;
            padding: 3rem 2rem 1.5rem;
            margin-top: 0;
        }

        .footer-container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-col h3 {
            color: white;
            font-size: 1.2rem;
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
            padding-bottom: 0.5rem;
        }

        .footer-col h3:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--banner-camel);
        }

        .footer-col p,
        .footer-col ul {
            margin: 0.5rem 0;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col ul li {
            margin-bottom: 0.3rem;
        }

        .footer-col ul li a {
            color: #cbd5e1;
            text-decoration: none;
            transition: 0.2s;
        }

        .footer-col ul li a:hover {
            color: var(--banner-camel);
            padding-left: 5px;
        }

        .social-icons {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            font-size: 1.2rem;
            transition: 0.2s;
        }

        .social-icons a:hover {
            background: var(--banner-camel);
            color: var(--banner-green);
            transform: translateY(-3px);
        }

        .member-list {
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }

        .member-list li {
            margin-bottom: 0.25rem;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.8rem;
        }

        .footer-bottom .designer-names {
            margin-top: 0.3rem;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        @media (max-width: 1300px) {
            .products-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 900px) {
            .products-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .cart-sidebar {
                width: 100%;
                right: -100%;
                border-radius: 0;
            }

            .banner {
                height: 500px;
            }

            .banner-content h2 {
                font-size: 2.2rem;
            }

            .container {
                padding: 0 1rem;
            }

            .about-section {
                flex-direction: column;
                text-align: center;
            }

            .about-text h2 {
                border-left: none;
                border-bottom: 3px solid var(--banner-camel);
                display: inline-block;
                padding-bottom: 0.5rem;
            }

            .product-modal-content {
                flex-direction: column;
                max-width: 500px;
                min-height: auto;
            }

            .modal-left {
                min-height: 250px;
                padding: 1rem;
            }

            .modal-left img {
                max-height: 200px;
            }

            .modal-right {
                padding: 1.5rem;
            }

            .footer-container {
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            }

            .checkout-grid {
                grid-template-columns: 1fr;
            }

            .checkout-grid .full-width {
                grid-column: span 1;
            }
        }

        @media (max-width: 600px) {
            .products-grid {
                grid-template-columns: 1fr;
            }

            .nav-container {
                flex-direction: column;
                align-items: stretch;
            }

            .nav-links {
                justify-content: center;
            }

            .search-wrapper input {
                width: 180px;
            }

            .banner {
                height: 420px;
            }

            .banner-content h2 {
                font-size: 1.8rem;
            }

            .person-card img {
                width: 120px;
                height: 120px;
            }

            .person-card {
                width: 160px;
            }
        }
    </style>
</head>

<body>
    <div class="navbar">
        <div class="nav-container">
            <div class="logo">
                <h1><i class="fas fa-spa"></i> Jenny's GlamourHub</h1>
                <p>Cosmetics & Imitation Jewelry</p>
            </div>
            <div class="nav-links">
                <div class="search-wrapper">
                    <input type="text" id="searchInput" placeholder="Search products...">
                    <button id="searchBtn"><i class="fas fa-search"></i></button>
                </div>
                <div class="cart-icon" onclick="openCart()">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="cart-count" id="cartCount">0</span>
                </div>
                <a href="admin_login.php" class="admin-link"><i class="fas fa-user-shield"></i> Admin</a>
            </div>
        </div>
    </div>

    <div class="banner">
        <div class="banner-content">
            <h2><i class="fas fa-gem"></i> Your Journey Begins</h2>
            <p>Discover premium global cosmetics and handcrafted imitation jewelry — inspired by the world's finest.</p>
            <a href="#products" class="banner-btn" onclick="document.getElementById('products').scrollIntoView({behavior: 'smooth'});"><i class="fas fa-shopping-bag"></i> Explore Collection</a>
        </div>
    </div>

    <div class="about-section">
        <div class="about-text">
            <h2>Our Story</h2>
            <span class="quote">“</span>
            <p>Jenny began her journey from home, sharing her love for cosmetics and imitation jewelry with friends. With Maria’s dedication to client care and a curated product catalogue, their passion grew into a trusted brand. Today, Jenny’s GlamourHub brings you global elegance with a personal touch.</p>
            <span class="quote">”</span>
        </div>
        <div class="about-images">
            <div class="person-card">
                <img src="image/Jenny.png" alt="Jenny">
                <h4>Jenny</h4>
                <p>Founder & Visionary</p>
            </div>
            <div class="person-card">
                <img src="image/Maria.png" alt="Maria">
                <h4>Maria</h4>
                <p>Operations & Client Care</p>
            </div>
        </div>
    </div>

    <div class="main-bg">
        <div class="container" id="products">
            <div class="gallery-header">
                <h2>Our Signature Collection</h2>
                <p>Timeless pieces crafted for the modern woman</p>
            </div>
            <div class="categories" id="categoriesList"></div>
            <div class="products-section">
                <div class="products-grid" id="productsGrid"></div>
                <div class="pagination" id="paginationControls"></div>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-container">
            <div class="footer-col">
                <h3>Jenny's GlamourHub</h3>
                <p>Premium cosmetics & imitation jewelry.<br>Elegance delivered to your door.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-pinterest-p"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#products">Shop Now</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Shipping Info</a></li>
                    <li><a href="#">Returns & Exchanges</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Contact Us</h3>
                <p><i class="fas fa-phone-alt"></i> +1 234 567 890</p>
                <p><i class="fas fa-envelope"></i> hello@jennysglamour.com</p>
                <p><i class="fas fa-map-marker-alt"></i> 123 Beauty Street<br>Fashion District, NY 10001</p>
            </div>
            <div class="footer-col">
                <h3>Project Members</h3>
                <ul class="member-list">
                    <li>SYED WAJIH UDDIN</li>
                    <li>SYEDA HOORAIN TUFAIL</li>
                    <li>BUSHRA ANDLEEB</li>
                    <li>SUMMAIYA AZAM</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>Designed with <i class="fas fa-heart" style="color:var(--banner-camel);"></i> for elegance</p>
            <div class="designer-names">
                By SYED WAJIH UDDIN | SYEDA HOORAIN TUFAIL | BUSHRA ANDLEEB | SUMMAIYA AZAM
            </div>
        </div>
    </footer>

    <!-- Cart Sidebar -->
    <div class="overlay" id="overlay" onclick="closeCart()"></div>
    <div class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <span><i class="fas fa-shopping-bag"></i> Your Bag</span>
            <i class="fas fa-times" onclick="closeCart()" style="cursor:pointer;"></i>
        </div>
        <div class="cart-items" id="cartItemsList"></div>
        <div class="cart-footer">
            <div class="cart-total" style="font-size:1.3rem; font-weight:bold; margin-bottom:1rem;">Total: <span id="cartTotal">$0.00</span></div>
            <button class="checkout-btn" onclick="openCheckout()"><i class="fas fa-credit-card"></i> Secure Checkout</button>
        </div>
    </div>

    <!-- Product Modal -->
    <div id="productModal" class="product-modal">
        <div class="product-modal-content">
            <span class="close-modal" onclick="closeProductModal()">&times;</span>
            <div class="modal-left" id="modalProductImage">
                <i class="fas fa-gem"></i>
            </div>
            <div class="modal-right">
                <div class="product-title" id="modalProductName"></div>
                <div class="product-price" id="modalProductPrice"></div>
                <div class="product-desc" id="modalProductDesc"></div>
                <div class="modal-qty-section">
                    <label>Quantity:</label>
                    <input type="number" id="modalQty" value="1" min="1">
                </div>
                <button class="modal-add-btn" id="modalAddToCartBtn"><i class="fas fa-cart-plus"></i> Add to Cart</button>
            </div>
        </div>
    </div>

    <!-- Checkout Modal -->
    <div id="checkoutModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeCheckout()">&times;</span>
            <h2><i class="fas fa-clipboard-list"></i> Complete Your Order</h2>
            <form id="orderForm">
                <div class="checkout-grid">
                    <input type="text" id="name" placeholder="Full Name" required>
                    <input type="email" id="email" placeholder="Email Address" required>
                    <textarea id="address" placeholder="Delivery Address" rows="2" class="full-width" required></textarea>
                    <input type="tel" id="work_phone" placeholder="Work Phone">
                    <input type="tel" id="cell_phone" placeholder="Cell Phone" required>
                    <input type="date" id="dob" placeholder="Date of Birth">
                    <input type="text" id="category" placeholder="Customer Category">
                    <textarea id="remarks" placeholder="Special Instructions" rows="2" class="full-width"></textarea>
                </div>
                <button type="submit"><i class="fas fa-check-circle"></i> Place Order</button>
            </form>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="modal success-modal">
        <div class="modal-content">
            <span class="close" onclick="closeSuccessModal()">&times;</span>
            <i class="fas fa-check-circle"></i>
            <h2>Thank You for Your Order!</h2>
            <div class="order-details">
                <p><strong>Order #<span id="successOrderId"></span></strong></p>
                <p>Placed on <span id="successOrderDate"></span></p>
            </div>
            <p>Your order has been received and will be processed shortly.</p>
            <button onclick="closeSuccessModal()" class="add-btn" style="margin-top: 1rem;">Continue Shopping</button>
        </div>
    </div>

    <div id="toast" class="toast"></div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        let allProducts = [];
        let currentCategory = null;
        let currentPage = 1;
        const itemsPerPage = 8;
        let currentProductForModal = null;

        function showToast(message, isError = false) {
            const toast = $('#toast');
            toast.text(message);
            toast.css('background', isError ? 'var(--error)' : 'var(--banner-green)');
            toast.addClass('show');
            setTimeout(() => toast.removeClass('show'), 3000);
        }

        function loadCategories() {
            $.get('get_categories.php', function(data) {
                let html = '<button class="cat-btn active" onclick="loadProducts()"><i class="fas fa-th-large"></i> All</button>';
                data.forEach(c => {
                    html += `<button class="cat-btn" onclick="loadProducts(${c.id})"><i class="fas fa-tag"></i> ${c.name}</button>`;
                });
                $('#categoriesList').html(html);
            }, 'json').fail(() => showToast("Failed to load categories", true));
        }

        function loadProducts(catId = null) {
            currentCategory = catId;
            currentPage = 1;
            $('#productsGrid').html('<div style="text-align:center; padding:40px;"><div class="loader"></div> Loading products...</div>');
            $.get('get_products.php', {
                category_id: catId
            }, function(data) {
                allProducts = data;
                renderProductsPage();
            }, 'json').fail(() => showToast("Failed to load products", true));
        }

        function renderProductsPage() {
            const start = (currentPage - 1) * itemsPerPage;
            const end = start + itemsPerPage;
            const pageProducts = allProducts.slice(start, end);

            let html = '';
            if (pageProducts.length === 0) {
                html = '<div style="grid-column: 1 / -1; display: flex; justify-content: center; width: 100%; margin: 2rem 0;">' +
                    '<div style="background: rgba(255,255,255,0.75); backdrop-filter: blur(8px); border-radius: 32px; padding: 1.5rem 2rem; max-width: 380px; text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.05); border: 1px solid rgba(184,148,99,0.3);">' +
                    '<i class="fas fa-box-open" style="font-size: 2.5rem; color: var(--banner-camel); margin-bottom: 0.5rem; display: block;"></i>' +
                    '<p style="font-size: 1.1rem; font-weight: 500; color: var(--banner-green); margin: 0;">No products found in this category</p>' +
                    '<p style="font-size: 0.85rem; color: #7a6a5a; margin-top: 0.5rem;">Try adjusting your search or browse other collections</p>' +
                    '</div></div>';
            } else {
                pageProducts.forEach(p => {
                    const productImage = p.image ? `assets/products/${p.image}` : null;
                    html += `<div class="product-card" onclick="openProductModal(${p.id}, '${escapeHtml(p.name)}', ${p.price}, '${escapeHtml(p.description || 'Premium quality product')}')">
                        <div class="product-img">
                            ${productImage ? `<img src="${productImage}" alt="${escapeHtml(p.name)}">` : '<i class="fas fa-gem"></i>'}
                        </div>
                        <div class="product-info">
                            <div class="product-name">${escapeHtml(p.name)}</div>
                            <div class="product-price">$${parseFloat(p.price).toFixed(2)}</div>
                            <div class="qty-control" onclick="event.stopPropagation()">
                                <input type="number" id="qty_${p.id}" value="1" min="1">
                                <button class="add-btn" onclick="event.stopPropagation(); addToCart(${p.id})"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                            </div>
                        </div>
                     </div>`;
                });
            }
            $('#productsGrid').html(html);
            renderPagination();
        }

        function renderPagination() {
            const totalPages = Math.ceil(allProducts.length / itemsPerPage);
            if (totalPages <= 1) {
                $('#paginationControls').html('');
                return;
            }
            let pagHtml = '';
            pagHtml += `<button class="page-btn ${currentPage === 1 ? 'disabled' : ''}" onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}><i class="fas fa-chevron-left"></i> Prev</button>`;
            for (let i = 1; i <= totalPages; i++) {
                pagHtml += `<button class="page-btn ${i === currentPage ? 'active' : ''}" onclick="changePage(${i})">${i}</button>`;
            }
            pagHtml += `<button class="page-btn ${currentPage === totalPages ? 'disabled' : ''}" onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}>Next <i class="fas fa-chevron-right"></i></button>`;
            $('#paginationControls').html(pagHtml);
        }

        function changePage(page) {
            const totalPages = Math.ceil(allProducts.length / itemsPerPage);
            if (page < 1 || page > totalPages) return;
            currentPage = page;
            renderProductsPage();
            document.querySelector('.products-section').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        function escapeHtml(s) {
            return $('<div/>').text(s).html();
        }

        function addToCart(pid) {
            let qty = $(`#qty_${pid}`).val();
            if (qty < 1) qty = 1;
            console.log('Adding to cart:', pid, qty);
            $.ajax({
                url: 'add_to_cart.php',
                type: 'POST',
                data: {
                    product_id: pid,
                    quantity: qty
                },
                dataType: 'json',
                success: function(res) {
                    console.log('Add to cart response:', res);
                    if (res.success) {
                        loadCart(); // Refresh cart display
                        showToast("Product added to cart");
                    } else {
                        showToast('Error: ' + (res.error || 'Unknown'), true);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', status, error);
                    console.error('Response text:', xhr.responseText);
                    showToast('Could not add to cart (server error)', true);
                }
            });
        }

        function updateCartQuantity(productId, newQty) {
            if (newQty < 1) newQty = 1;
            $.ajax({
                url: 'update_cart.php',
                type: 'POST',
                data: {
                    product_id: productId,
                    quantity: newQty
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        loadCart();
                    } else {
                        showToast('Error updating cart', true);
                    }
                },
                error: function() {
                    showToast('Update failed', true);
                }
            });
        }

        function loadCart() {
            console.log('Loading cart...');
            $.ajax({
                url: 'get_cart.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log('Cart data:', data);
                    let html = '',
                        total = 0,
                        count = 0;
                    if (data.items.length === 0) {
                        html = '<p style="text-align:center; padding:1rem;">Your bag is empty</p>';
                    } else {
                        data.items.forEach(i => {
                            total += i.subtotal;
                            count += i.quantity;
                            html += `<div class="cart-item">
                                <div class="cart-item-row">
                                    <strong>${escapeHtml(i.name)}</strong>
                                    <span>$${i.subtotal.toFixed(2)}</span>
                                </div>
                                <div class="cart-item-qty">
                                    <label>Qty:</label>
                                    <input type="number" id="cart_qty_${i.id}" value="${i.quantity}" min="1" style="width:65px;">
                                    <button onclick="updateCartQuantity(${i.id}, $('#cart_qty_${i.id}').val())"><i class="fas fa-sync-alt"></i> Update</button>
                                    <button onclick="removeFromCart(${i.id})" style="background:#6c757d;"><i class="fas fa-trash"></i> Remove</button>
                                </div>
                             </div>`;
                        });
                    }
                    $('#cartItemsList').html(html);
                    $('#cartTotal').text(`$${total.toFixed(2)}`);
                    $('#cartCount').text(count);
                },
                error: function(xhr, status, error) {
                    console.error('Failed to load cart:', status, error, xhr.responseText);
                    showToast('Error loading cart', true);
                }
            });
        }

        function removeFromCart(pid) {
            $.ajax({
                url: 'remove_from_cart.php',
                type: 'POST',
                data: {
                    product_id: pid
                },
                dataType: 'json',
                success: function(res) {
                    if (res.success) {
                        loadCart();
                        showToast("Item removed");
                    } else {
                        showToast('Error: ' + (res.error || 'Unknown'), true);
                    }
                },
                error: function() {
                    showToast('Remove failed', true);
                }
            });
        }

        $('#searchBtn').click(function() {
            let q = $('#searchInput').val().trim();
            if (q === '') {
                loadProducts(currentCategory);
                return;
            }
            $('#productsGrid').html('<div style="text-align:center; padding:40px;"><div class="loader"></div> Searching...</div>');
            $.get('search_products.php', {
                q: q
            }, function(data) {
                allProducts = data;
                currentPage = 1;
                renderProductsPage();
            }, 'json').fail(() => showToast("Search failed", true));
        });

        function openProductModal(id, name, price, desc) {
            currentProductForModal = id;
            $('#modalProductName').text(name);
            $('#modalProductPrice').text('$' + parseFloat(price).toFixed(2));
            $('#modalProductDesc').text(desc);
            $('#modalQty').val(1);

            const product = allProducts.find(p => p.id == id);
            const imgContainer = $('#modalProductImage');
            imgContainer.html('<div style="text-align:center;"><i class="fas fa-spinner fa-pulse" style="font-size:2rem; color:var(--banner-camel);"></i></div>');

            if (product && product.image) {
                const img = new Image();
                img.onload = function() {
                    imgContainer.html(`<img src="assets/products/${product.image}" alt="${escapeHtml(product.name)}">`);
                };
                img.onerror = function() {
                    imgContainer.html('<i class="fas fa-gem" style="font-size:4rem;"></i>');
                    console.warn('Image not found:', `assets/products/${product.image}`);
                };
                img.src = `assets/products/${product.image}`;
            } else {
                imgContainer.html('<i class="fas fa-gem" style="font-size:4rem;"></i>');
            }

            $('#productModal').css('display', 'flex');
        }

        function closeProductModal() {
            $('#productModal').hide();
        }
        $('#modalAddToCartBtn').click(function() {
            if (currentProductForModal) {
                let qty = $('#modalQty').val();
                $.post('add_to_cart.php', {
                    product_id: currentProductForModal,
                    quantity: qty
                }, function() {
                    loadCart();
                    closeProductModal();
                    showToast("Product added");
                }).fail(() => showToast("Error adding", true));
            }
        });

        function openCart() {
            $('#cartSidebar').addClass('open');
            $('#overlay').show();
        }

        function closeCart() {
            $('#cartSidebar').removeClass('open');
            $('#overlay').hide();
        }

        function openCheckout() {
            closeCart();
            $('#checkoutModal').css('display', 'flex');
        }

        function closeCheckout() {
            $('#checkoutModal').hide();
        }

        function closeSuccessModal() {
            $('#successModal').hide();
        }

        $('#orderForm').submit(function(e) {
            e.preventDefault();
            let data = {
                name: $('#name').val(),
                address: $('#address').val(),
                email: $('#email').val(),
                work_phone: $('#work_phone').val(),
                cell_phone: $('#cell_phone').val(),
                dob: $('#dob').val(),
                category: $('#category').val(),
                remarks: $('#remarks').val()
            };
            $.post('place_order.php', data, function(res) {
                if (res.success) {
                    $('#successOrderId').text(res.order_id);
                    $('#successOrderDate').text(res.order_date);
                    $('#successModal').css('display', 'flex');
                    closeCheckout();
                    loadCart();
                    $('#orderForm')[0].reset();
                } else {
                    showToast('Error: ' + res.error, true);
                }
            }, 'json').fail(() => showToast("Server error. Please try again.", true));
        });

        loadCategories();
        loadProducts();
        loadCart();
    </script>
</body>

</html>