<?php
require_once 'dados.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Meta Tags -->
    <title><?php echo $titulo_pagina . ' | ' . $escritorio; ?></title>
    <meta name="description" content="<?php echo $descricação_pagina; ?>">
    <meta name="keywords" content="<?php echo $keywords; ?>">
    <meta name="author" content="<?php echo $escritorio; ?>">
    <link rel="canonical" href="<?php echo url_atual(); ?>">
    
    <!-- Open Graph / Facebook / LinkedIn / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo url_atual(); ?>">
    <meta property="og:title" content="<?php echo $titulo_pagina . ' | ' . $escritorio; ?>">
    <meta property="og:description" content="<?php echo $descricação_pagina; ?>">
    <meta property="og:image" content="<?php echo link_site('assets/images/imagem01.jpg'); ?>">

    <!-- Twitter Cards -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?php echo url_atual(); ?>">
    <meta property="twitter:title" content="<?php echo $titulo_pagina . ' | ' . $escritorio; ?>">
    <meta property="twitter:description" content="<?php echo $descricação_pagina; ?>">
    <meta property="twitter:image" content="<?php echo link_site('assets/images/imagem01.jpg'); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo link_site('assets/css/style.css'); ?>">
    <link rel="icon" type="image/png" href="<?php echo link_site('assets/images/icone.png'); ?>">

    <style>
        :root {
            --primary-color: <?php echo $cor; ?>;
            --secondary-color: #c49b4c;
        }
    </style>
</head>
<body class="<?php echo is_home() ? 'home-page' : ''; ?>">

<header class="header-overlay">
    <div class="top-bar py-2 d-none d-lg-block border-bottom border-white border-opacity-10">
        <div class="container px-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="row small text-white opacity-75">
                        <div class="col-auto"><i class="bi bi-telephone me-2 text-secondary"></i> <?php echo $telefone; ?></div>
                        <div class="col-auto"><i class="bi bi-envelope me-2 text-secondary"></i> <?php echo $email; ?></div>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <div class="social-links small">
                        <?php if(!empty($facebook)): ?><a href="<?php echo $facebook; ?>" target="_blank" class="ms-3 text-white"><i class="bi bi-facebook"></i></a><?php endif; ?>
                        <?php if(!empty($twitter)): ?><a href="<?php echo $twitter; ?>" target="_blank" class="ms-3 text-white"><i class="bi bi-twitter-x"></i></a><?php endif; ?>
                        <?php if(!empty($linkedin)): ?><a href="<?php echo $linkedin; ?>" target="_blank" class="ms-3 text-white"><i class="bi bi-linkedin"></i></a><?php endif; ?>
                        <?php if(!empty($instagram)): ?><a href="<?php echo $instagram; ?>" target="_blank" class="ms-3 text-white"><i class="bi bi-instagram"></i></a><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark py-3">
        <div class="container px-5">
            <a class="navbar-brand" href="<?php echo link_site(); ?>">
                <img src="<?php echo link_site('assets/images/logo.png'); ?>" alt="<?php echo $escritorio; ?>" height="55">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link <?php echo is_home() ? 'active' : ''; ?>" href="<?php echo link_site(); ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo link_site('institucional'); ?>">Sobre nós</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown">Áreas de atuação</a>
                        <ul class="dropdown-menu border-0 shadow">
                            <li><a class="dropdown-item" href="<?php echo link_site('area-civil'); ?>">Direito civil</a></li>
                            <li><a class="dropdown-item" href="<?php echo link_site('area-trabalhista'); ?>">Direito trabalhista</a></li>
                            <li><a class="dropdown-item" href="<?php echo link_site('area-empresarial'); ?>">Direito empresarial</a></li>
                            <li><a class="dropdown-item" href="<?php echo link_site('area-tributaria'); ?>">Direito tributário</a></li>
                            <li><a class="dropdown-item" href="<?php echo link_site('area-familia'); ?>">Direito de família</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item fw-bold" href="<?php echo link_site('areas-de-atuacao'); ?>">Todas as Áreas</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo link_site('links-uteis'); ?>">Links Úteis</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo link_site('contato'); ?>">Contato</a></li>
                </ul>
                <div class="nav-cta d-none d-lg-block">
                    <a href="<?php echo whatsapp_link(); ?>" target="_blank" class="btn btn-secondary rounded-0 px-4">WhatsApp</a>
                </div>
            </div>
        </div>
    </nav>
</header>

