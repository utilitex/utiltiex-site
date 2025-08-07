<?php

function utilitex_theme_scripts() {
    // Carrega o CSS principal
    wp_enqueue_style( 
        'utilitex-main-style', 
        get_template_directory_uri() . '/assets/css/style.css', 
        array(), 
        '1.0' 
    );

    // Carrega o JavaScript
    wp_enqueue_script( 
        'utilitex-main-script', 
        get_template_directory_uri() . '/assets/js/script.js', 
        array(), 
        '1.0', 
        true // O 'true' no final carrega o script no rodapé da página
    );
}
add_action( 'wp_enqueue_scripts', 'utilitex_theme_scripts' );

// Adiciona suporte a títulos de página dinâmicos
function utilitex_theme_setup() {
    add_theme_support( 'title-tag' );
}
add_action( 'after_setup_theme', 'utilitex_theme_setup' );

?>