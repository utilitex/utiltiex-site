<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/assets/images/utilitex-logo-200px.png">

    <?php wp_head(); // Função essencial do WordPress para plugins e scripts ?>
</head>
<body <?php body_class(); ?>>

    <header class="hero-section">
        <h1>Utilitex<span>!</span></h1>
        <p>Transforme seus arquivos digitais em objetos reais com a precisão surreal da nossa Creality Halot Mage Pro 8k. Você imagina, nós imprimimos.</p>
        <a href="https://wa.me/5531975187588?text=Olá!%20Gostaria%20de%20fazer%20um%20orçamento." class="cta-button" target="_blank">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/whatsapp-icon.svg" alt="Ícone WhatsApp" class="cta-icon">
            FAZER ORÇAMENTO VIA CHAT
        </a>
        
        <div class="hero-video-container">
            <video controls autoplay loop playsinline muted>
                <source src="<?php echo get_template_directory_uri(); ?>/assets/video/propvid-lp.mp4" type="video/mp4">
                Seu navegador não suporta o elemento de vídeo.
            </video>
        </div>
    </header>

    <main>