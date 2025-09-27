<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VOXAFRO - Actualités Modernes</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- <style>
        :root {
            --primary: #4361ee;
            --secondary: #f72585;
            --accent: #4cc9f0;
            --dark: #2b2d42;
            --light: #f8f9fa;
            --gray: #e9ecef;
            --text: #2b2d42;
            --text-light: #6c757d;
            --white: #ffffff;
            --card-bg: #ffffff;
            --gradient-primary: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            --gradient-secondary: linear-gradient(135deg, #f72585 0%, #b5179e 100%);
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.15);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            --border-radius: 16px;
            --border-radius-sm: 8px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            line-height: 1.6;
            color: var(--text);
            background-color: var(--light);
            padding-bottom: 2rem;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: var(--transition);
        }

        ul {
            list-style: none;
        }

        img {
            max-width: 100%;
            height: auto;
            border-radius: var(--border-radius-sm);
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Header modernisé */
        header {
            background: var(--white);
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 1rem 0;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 2rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            display: flex;
            align-items: center;
        }

        .logo img {
         height: 60px;   /* taille du logo */
        width: auto;    /* garde les proportions */
         object-fit: contain;
        }

        .logo i {
            margin-right: 0.5rem;
            color: var(--primary);
        }

        .nav-menu {
            display: flex;
            gap: 2rem;
        }

        .nav-menu li a {
            font-weight: 600;
            font-size: 1rem;
            padding: 0.5rem 0;
            position: relative;
            color: var(--text);
        }

        .nav-menu li a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: 0;
            left: 0;
            background: var(--gradient-primary);
            border-radius: 3px;
            transition: var(--transition);
        }

        .nav-menu li a:hover:after {
            width: 100%;
        }

        .nav-menu li a:hover {
            color: var(--primary);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn {
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: var(--transition);
            border: none;
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: var(--white);
            box-shadow: var(--shadow-sm);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-secondary {
            background: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-secondary:hover {
            background: var(--primary);
            color: var(--white);
        }

        .search-btn, .menu-toggle {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: var(--text);
            transition: var(--transition);
        }

        .search-btn:hover, .menu-toggle:hover {
            color: var(--primary);
        }

        .menu-toggle {
            display: none;
        }

        /* Featured Articles Grid */
        .featured-section {
            margin: 1rem 0;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: 1.8rem;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 4px;
            background: var(--gradient-primary);
            border-radius: 2px;
        }

        .view-all {
            color: var(--primary);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .view-all:hover {
            gap: 0.8rem;
        }

        .featured-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .main-article {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            height: 100%;
        }

        .main-article:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .main-article img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        .main-article-content {
            padding: 1.5rem;
        }

        .article-meta {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            font-size: 0.85rem;
            color: var(--text-light);
            gap: 1rem;
        }

        .category-tag {
            display: inline-block;
            background: var(--gradient-primary);
            color: var(--white);
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            margin-right: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .article-title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .article-excerpt {
            color: var(--text-light);
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .article-stats {
            display: flex;
            gap: 1.5rem;
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .article-stats span {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Side Articles */
        .side-articles {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .side-article {
            display: flex;
            gap: 1rem;
            background: var(--card-bg);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            padding: 1rem;
        }

        .side-article:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .side-article-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: var(--border-radius-sm);
        }

        .side-article-content {
            flex: 1;
        }

        .side-article-title {
            font-size: 1rem;
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        /* Articles Grid */
        .articles-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .article-card {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

         .article-card-secondary-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: var(--border-radius) var(--border-radius) var(--border-radius) var(--border-radius);
        }

        .article-card-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: var(--border-radius) var(--border-radius) var(--border-radius) var(--border-radius);
        }

        .article-card-content {
            padding: 1.5rem;
        }
        .article-card-content .category-tag {
            margin-bottom: 0.5rem;
        }

        .article-card-title {
            font-size: 1.1rem;
            margin-bottom: 0.8rem;
            line-height: 1.4;
        }

        /* Newsletter */
        .newsletter {
            background: var(--gradient-primary);
            color: var(--white);
            padding: 4rem 0;
            margin: 4rem 0;
            border-radius: var(--border-radius);
            text-align: center;
        }

        .newsletter h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .newsletter p {
            max-width: 600px;
            margin: 0 auto 2rem;
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .newsletter-form {
            display: flex;
            max-width: 500px;
            margin: 0 auto;
            background: var(--white);
            border-radius: 50px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .newsletter-form input {
            flex: 1;
            padding: 1rem 1.5rem;
            border: none;
            font-size: 1rem;
            outline: none;
        }

        .newsletter-form button {
            background: var(--gradient-secondary);
            color: var(--white);
            border: none;
            padding: 0 1.5rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .newsletter-form button:hover {
            padding: 0 2rem;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: var(--white);
            padding: 4rem 0 1rem;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .footer-column h3 {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 30px;
            height: 3px;
            background: var(--gradient-secondary);
            border-radius: 2px;
        }

        .footer-column ul li {
            margin-bottom: 0.8rem;
        }

        .footer-column a {
            color: rgba(255, 255, 255, 0.7);
            transition: var(--transition);
        }

        .footer-column a:hover {
            color: var(--white);
            padding-left: 5px;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--gradient-primary);
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .articles-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .footer-content {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .featured-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            
            .nav-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background-color: var(--white);
                padding: 1.5rem;
                box-shadow: var(--shadow-md);
                flex-direction: column;
                gap: 1rem;
                border-radius: 0 0 var(--border-radius) var(--border-radius);
            }
            
            .nav-menu.active {
                display: flex;
            }
            
            .header-actions .btn {
                display: none;
            }
            
            .newsletter-form {
                flex-direction: column;
                border-radius: var(--border-radius);
            }
            
            .newsletter-form input {
                border-radius: var(--border-radius) var(--border-radius) 0 0;
            }
            
            .newsletter-form button {
                border-radius: 0 0 var(--border-radius) var(--border-radius);
                padding: 1rem;
            }
        }
        
        @media (max-width: 576px) {
        .article-card-secondary-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: var(--border-radius) var(--border-radius) var(--border-radius) var(--border-radius);
        }

            .articles-grid {
                grid-template-columns: 1fr;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .side-article {
                flex-direction: column;
            }
            
            .side-article-img {
                width: 100%;
                height: 150px;
            }
            
            .article-title {
                font-size: 1.3rem;
            }
        }
    </style> -->

     <style>
        :root {
            --primary: #1a1a1a;
            --secondary: #e31e25;
            --accent: #f9a01b;
            --dark: #2b2d42;
            --light: #f8f9fa;
            --gray: #e9ecef;
            --text: #2b2d42;
            --text-light: #6c757d;
            --white: #ffffff;
            --card-bg: #ffffff;
            --gradient-primary: linear-gradient(135deg, #1a1a1a 0%, #3a3a3a 100%);
            --gradient-secondary: linear-gradient(135deg, #e31e25 0%, #b5171e 100%);
            --gradient-accent: linear-gradient(135deg, #f9a01b 0%, #d6850f 100%);
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.15);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            --border-radius: 16px;
            --border-radius-sm: 8px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            line-height: 1.6;
            color: var(--text);
            background-color: var(--light);
            padding-bottom: 2rem;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: var(--transition);
        }

        ul {
            list-style: none;
        }

        img {
            max-width: 100%;
            height: auto;
            border-radius: var(--border-radius-sm);
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Header modernisé */
        header {
            background: var(--white);
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 1rem 0;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            flex-direction: column;
            line-height: 1;
        }

        .logo img {
            height: 70px;   /* taille du logo */
            width: auto;    /* garde les proportions */
            object-fit: contain;
        }

        .logo-main {
            font-family: 'Montserrat', sans-serif;
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: 1px;
        }

        .logo-slogan {
            font-size: 0.9rem;
            color: var(--secondary);
            font-style: italic;
            margin-top: 0.25rem;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .nav-menu {
            display: flex;
            gap: 2rem;
        }

        .nav-menu li a {
            font-weight: 600;
            font-size: 1rem;
            padding: 0.5rem 0;
            position: relative;
            color: var(--text);
        }

        .nav-menu li a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: 0;
            left: 0;
            background: var(--gradient-secondary);
            border-radius: 3px;
            transition: var(--transition);
        }

        .nav-menu li a:hover:after {
            width: 100%;
        }

        .nav-menu li a:hover {
            color: var(--secondary);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn {
            padding: 0.6rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: var(--transition);
            border: none;
        }

        .btn-primary {
            background: var(--gradient-secondary);
            color: var(--white);
            box-shadow: var(--shadow-sm);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-secondary {
            background: transparent;
            color: var(--secondary);
            border: 2px solid var(--secondary);
        }

        .btn-secondary:hover {
            background: var(--secondary);
            color: var(--white);
        }

        .search-btn, .menu-toggle {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: var(--text);
            transition: var(--transition);
        }

        .search-btn:hover, .menu-toggle:hover {
            color: var(--secondary);
        }

        .menu-toggle {
            display: none;
        }

        /* Featured Articles Grid */
        .featured-section {
            margin: 1rem 0;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: 1.8rem;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 4px;
            background: var(--gradient-secondary);
            border-radius: 2px;
        }

        .view-all {
            color: var(--secondary);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .view-all:hover {
            gap: 0.8rem;
        }

        .featured-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .main-article {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            height: 100%;
        }

        .main-article:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .main-article img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        .main-article-content {
            padding: 1.5rem;
        }

        .article-meta {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
            font-size: 0.85rem;
            color: var(--text-light);
            gap: 1rem;
        }

        .category-tag {
            display: inline-block;
            background: var(--gradient-secondary);
            color: var(--white);
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            margin-right: 1rem;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .article-title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .article-excerpt {
            color: var(--text-light);
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .article-stats {
            display: flex;
            gap: 1.5rem;
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .article-stats span {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Side Articles */
        .side-articles {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .side-article {
            display: flex;
            gap: 1rem;
            background: var(--card-bg);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            padding: 1rem;
        }

        .side-article:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .side-article-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: var(--border-radius-sm);
        }

        .side-article-content {
            flex: 1;
        }

        .side-article-title {
            font-size: 1rem;
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        /* Articles Grid */
        .articles-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .article-card {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .article-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

         .article-card-secondary-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: var(--border-radius) var(--border-radius) var(--border-radius) var(--border-radius);
        }

        .article-card-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: var(--border-radius) var(--border-radius) var(--border-radius) var(--border-radius);
        }

        .article-card-content {
            padding: 1.5rem;
        }
        .article-card-content .category-tag {
            margin-bottom: 0.5rem;
        }

        .article-card-title {
            font-size: 1.1rem;
            margin-bottom: 0.8rem;
            line-height: 1.4;
        }

        /* Newsletter */
        .newsletter {
            background: var(--gradient-primary);
            color: var(--white);
            padding: 4rem 0;
            margin: 4rem 0;
            border-radius: var(--border-radius);
            text-align: center;
        }

        .newsletter h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .newsletter p {
            max-width: 600px;
            margin: 0 auto 2rem;
            opacity: 0.9;
            font-size: 1.1rem;
        }

        .newsletter-form {
            display: flex;
            max-width: 500px;
            margin: 0 auto;
            background: var(--white);
            border-radius: 50px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .newsletter-form input {
            flex: 1;
            padding: 1rem 1.5rem;
            border: none;
            font-size: 1rem;
            outline: none;
        }

        .newsletter-form button {
            background: var(--gradient-secondary);
            color: var(--white);
            border: none;
            padding: 0 1.5rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .newsletter-form button:hover {
            padding: 0 2rem;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: var(--white);
            padding: 4rem 0 1rem;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .footer-column h3 {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 30px;
            height: 3px;
            background: var(--gradient-secondary);
            border-radius: 2px;
        }

        .footer-column ul li {
            margin-bottom: 0.8rem;
        }

        .footer-column a {
            color: rgba(255, 255, 255, 0.7);
            transition: var(--transition);
        }

        .footer-column a:hover {
            color: var(--white);
            padding-left: 5px;
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--gradient-secondary);
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.6);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .articles-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .footer-content {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .featured-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            
            .nav-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background-color: var(--white);
                padding: 1.5rem;
                box-shadow: var(--shadow-md);
                flex-direction: column;
                gap: 1rem;
                border-radius: 0 0 var(--border-radius) var(--border-radius);
            }
            
            .nav-menu.active {
                display: flex;
            }
            
            .header-actions .btn {
                display: none;
            }
            
            .newsletter-form {
                flex-direction: column;
                border-radius: var(--border-radius);
            }
            
            .newsletter-form input {
                border-radius: var(--border-radius) var(--border-radius) 0 0;
            }
            
            .newsletter-form button {
                border-radius: 0 0 var(--border-radius) var(--border-radius);
                padding: 1rem;
            }
            
            .logo-main {
                font-size: 1.8rem;
            }
            
            .logo-slogan {
                font-size: 0.8rem;
            }
        }
        
        @media (max-width: 576px) {
        .article-card-secondary-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: var(--border-radius) var(--border-radius) var(--border-radius) var(--border-radius);
        }

            .articles-grid {
                grid-template-columns: 1fr;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .side-article {
                flex-direction: column;
            }
            
            .side-article-img {
                width: 100%;
                height: 150px;
            }
            
            .article-title {
                font-size: 1.3rem;
            }
            
            .logo {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

 <header>
        <div class="container header-container">
            <a href="#" class="logo">
                 <img src="logo-vox-afro.png" alt="Logo">
            </a>
            
            <nav>
                <ul class="nav-menu">
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="politique.php">Politique</a></li>
                    <li><a href="culture.php">Culture</a></li>
                    <li><a href="technologie.php">Technologie</a></li>
                    <li><a href="sport.php">Sports</a></li>
                    <li><a href="#">À propos</a></li>
                </ul>
            </nav>
            
            <div class="header-actions">
                <!-- <a href="#">
                <button class="btn btn-primary">S'abonner</button>
                </a> -->
                <!-- <button class="search-btn">
                    <i class="fas fa-search"></i>
                </button> -->
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <script>
    const menuToggle = document.getElementById("menuToggle");
    const navMenu = document.querySelector(".nav-menu");

    menuToggle.addEventListener("click", () => {
        navMenu.classList.toggle("active");

        // Change l’icône entre "bars" et "times"
        const icon = menuToggle.querySelector("i");
        icon.classList.toggle("fa-bars");
        icon.classList.toggle("fa-times");
    });
</script>

    
</body>
