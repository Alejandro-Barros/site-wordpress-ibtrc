<?php
/**
 * IBTRC Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'IBTRC_VERSION', '1.0.0' );
define( 'IBTRC_DIR', get_template_directory() );
define( 'IBTRC_URI', get_template_directory_uri() );

/* -------------------------------------------------------
   SETUP
   ------------------------------------------------------- */
function ibtrc_setup() {
    load_theme_textdomain( 'ibtrc', IBTRC_DIR . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form','comment-form','comment-list','gallery','caption','style','script' ] );
    add_theme_support( 'custom-logo', [
        'height'      => 80,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ] );
    register_nav_menus( [
        'primary' => __( 'Menu Principal', 'ibtrc' ),
        'footer'  => __( 'Menu Rodapé', 'ibtrc' ),
    ] );
}
add_action( 'after_setup_theme', 'ibtrc_setup' );

/* -------------------------------------------------------
   ENQUEUE ASSETS
   ------------------------------------------------------- */
function ibtrc_enqueue() {
    // Google Fonts
    wp_enqueue_style(
        'ibtrc-fonts',
        'https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=DM+Sans:wght@400;500;600&display=swap',
        [],
        null
    );
    // Main stylesheet
    wp_enqueue_style( 'ibtrc-style', get_stylesheet_uri(), ['ibtrc-fonts'], IBTRC_VERSION );
    // Main JS
    wp_enqueue_script( 'ibtrc-main', IBTRC_URI . '/assets/js/main.js', [], IBTRC_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'ibtrc_enqueue' );

/* -------------------------------------------------------
   CUSTOMIZER
   ------------------------------------------------------- */
function ibtrc_customizer( $wp_customize ) {

    /* ---- Painel Principal ---- */
    $wp_customize->add_panel( 'ibtrc_panel', [
        'title'    => __( 'IBTRC – Configurações do Tema', 'ibtrc' ),
        'priority' => 10,
    ] );

    // ========================= HERO =========================
    $wp_customize->add_section( 'ibtrc_hero', [
        'title' => __( '1. Seção Hero (Início)', 'ibtrc' ),
        'panel' => 'ibtrc_panel',
    ] );
    ibtrc_add_text( $wp_customize, 'hero_badge',      'ibtrc_hero', __( 'Badge (linha acima do título)', 'ibtrc' ),    'Instituto • TRC • Brasil' );
    ibtrc_add_text( $wp_customize, 'hero_titulo',     'ibtrc_hero', __( 'Título', 'ibtrc' ),                           'IBTRC' );
    ibtrc_add_text( $wp_customize, 'hero_subtitulo',  'ibtrc_hero', __( 'Texto Destaque (azul)', 'ibtrc' ),            'Excelência, Integridade e Inovação' );
    ibtrc_add_textarea( $wp_customize, 'hero_desc',   'ibtrc_hero', __( 'Descrição', 'ibtrc' ),
        'Instituto Brasileiro do Transporte Rodoviário de Carga: a espinha dorsal da economia brasileira.' );
    ibtrc_add_text( $wp_customize, 'hero_btn1_texto', 'ibtrc_hero', __( 'Botão 1 – Texto', 'ibtrc' ),  'Conheça o Instituto' );
    ibtrc_add_text( $wp_customize, 'hero_btn1_link',  'ibtrc_hero', __( 'Botão 1 – Link', 'ibtrc' ),   '#sobre' );
    ibtrc_add_text( $wp_customize, 'hero_btn2_texto', 'ibtrc_hero', __( 'Botão 2 – Texto', 'ibtrc' ),  'Fale Conosco' );
    ibtrc_add_text( $wp_customize, 'hero_btn2_link',  'ibtrc_hero', __( 'Botão 2 – Link', 'ibtrc' ),   '#contato' );

    // ========================= SOBRE =========================
    $wp_customize->add_section( 'ibtrc_sobre', [
        'title' => __( '2. Sobre o Instituto', 'ibtrc' ),
        'panel' => 'ibtrc_panel',
    ] );
    ibtrc_add_text(     $wp_customize, 'sobre_label',  'ibtrc_sobre', __( 'Label (pequena acima)', 'ibtrc' ), 'Quem Somos' );
    ibtrc_add_text(     $wp_customize, 'sobre_titulo', 'ibtrc_sobre', __( 'Título da seção', 'ibtrc' ),       'Sobre o Instituto' );
    ibtrc_add_textarea( $wp_customize, 'sobre_desc',   'ibtrc_sobre', __( 'Descrição', 'ibtrc' ),
        'Atuamos como um polo de fomento e representação técnica, conectando os principais atores da cadeia logística nacional.' );
    // Cards
    for ( $i = 1; $i <= 3; $i++ ) {
        $defaults = [
            1 => [ 'icon' => '🏛️', 'titulo' => 'Valorização do TRC',   'desc' => 'Promovemos a importância do setor perante a sociedade e governo, evidenciando seu papel essencial no PIB nacional.' ],
            2 => [ 'icon' => '⚖️', 'titulo' => 'Integridade e Ética',  'desc' => 'Fomentamos as melhores práticas de governança e transparência para um ambiente de negócios justo e seguro.' ],
            3 => [ 'icon' => '💡', 'titulo' => 'Inovação Digital',      'desc' => 'Transformação digital como ferramenta indispensável para a eficiência e competitividade do setor.' ],
        ];
        ibtrc_add_text( $wp_customize, "sobre_card{$i}_icon",   'ibtrc_sobre', __( "Card {$i} – Ícone (emoji)", 'ibtrc' ), $defaults[$i]['icon'] );
        ibtrc_add_text( $wp_customize, "sobre_card{$i}_titulo", 'ibtrc_sobre', __( "Card {$i} – Título", 'ibtrc' ),         $defaults[$i]['titulo'] );
        ibtrc_add_textarea( $wp_customize, "sobre_card{$i}_desc", 'ibtrc_sobre', __( "Card {$i} – Descrição", 'ibtrc' ),   $defaults[$i]['desc'] );
    }

    // ========================= ATUAÇÃO =========================
    $wp_customize->add_section( 'ibtrc_atuacao', [
        'title' => __( '3. Serviços e Atuação', 'ibtrc' ),
        'panel' => 'ibtrc_panel',
    ] );
    ibtrc_add_text(     $wp_customize, 'atuacao_label',  'ibtrc_atuacao', __( 'Label', 'ibtrc' ),  'Serviços' );
    ibtrc_add_text(     $wp_customize, 'atuacao_titulo', 'ibtrc_atuacao', __( 'Título', 'ibtrc' ), 'Serviços e Atuação' );
    ibtrc_add_textarea( $wp_customize, 'atuacao_desc',   'ibtrc_atuacao', __( 'Descrição', 'ibtrc' ),
        'Uma ponte estratégica entre transportadores e soluções de mercado.' );
    $cards_a = [
        1 => [ 'icon' => '🏛️', 'titulo' => 'Relações Governamentais', 'desc' => 'Voz ativa nas discussões regulatórias para garantir políticas públicas que favoreçam o desenvolvimento logístico.' ],
        2 => [ 'icon' => '✅', 'titulo' => 'Fomento ao Compliance',    'desc' => 'Diretrizes para que as empresas implementem práticas de integridade e fortaleçam a confiança no mercado.' ],
        3 => [ 'icon' => '🤝', 'titulo' => 'Expertise Associativa',    'desc' => 'Busca contínua pelas melhores soluções do mercado para todos os envolvidos na cadeia do TRC.' ],
    ];
    for ( $i = 1; $i <= 3; $i++ ) {
        ibtrc_add_text(     $wp_customize, "atuacao_card{$i}_icon",   'ibtrc_atuacao', __( "Card {$i} – Ícone", 'ibtrc' ),    $cards_a[$i]['icon'] );
        ibtrc_add_text(     $wp_customize, "atuacao_card{$i}_titulo", 'ibtrc_atuacao', __( "Card {$i} – Título", 'ibtrc' ),   $cards_a[$i]['titulo'] );
        ibtrc_add_textarea( $wp_customize, "atuacao_card{$i}_desc",   'ibtrc_atuacao', __( "Card {$i} – Desc", 'ibtrc' ),    $cards_a[$i]['desc'] );
    }

    // ========================= AUTORREGULAÇÃO =========================
    $wp_customize->add_section( 'ibtrc_autoreg', [
        'title' => __( '4. Eixos da Autorregulação', 'ibtrc' ),
        'panel' => 'ibtrc_panel',
    ] );
    ibtrc_add_text(     $wp_customize, 'autoreg_label',  'ibtrc_autoreg', __( 'Label', 'ibtrc' ),  'Autorregulação' );
    ibtrc_add_text(     $wp_customize, 'autoreg_titulo', 'ibtrc_autoreg', __( 'Título', 'ibtrc' ), 'Eixos da Autorregulação' );
    ibtrc_add_textarea( $wp_customize, 'autoreg_desc',   'ibtrc_autoreg', __( 'Descrição', 'ibtrc' ),
        'Padrões elevados de governança para um setor forte e independente.' );
    $cards_r = [
        1 => [ 'num' => '01', 'titulo' => 'Fiscal e Tributário', 'desc' => 'Conformidade rigorosa para redução de riscos jurídicos em toda a malha tributária.' ],
        2 => [ 'num' => '02', 'titulo' => 'ESG',                 'desc' => 'Práticas ambientalmente corretas e socialmente responsáveis no transporte de carga.' ],
        3 => [ 'num' => '03', 'titulo' => 'Compliance Humano',   'desc' => 'Respeito às normas trabalhistas e valorização da segurança do capital humano.' ],
    ];
    for ( $i = 1; $i <= 3; $i++ ) {
        ibtrc_add_text(     $wp_customize, "autoreg_card{$i}_num",    'ibtrc_autoreg', __( "Card {$i} – Número", 'ibtrc' ),  $cards_r[$i]['num'] );
        ibtrc_add_text(     $wp_customize, "autoreg_card{$i}_titulo", 'ibtrc_autoreg', __( "Card {$i} – Título", 'ibtrc' ), $cards_r[$i]['titulo'] );
        ibtrc_add_textarea( $wp_customize, "autoreg_card{$i}_desc",   'ibtrc_autoreg', __( "Card {$i} – Desc", 'ibtrc' ),   $cards_r[$i]['desc'] );
    }

    // ========================= IFRETES =========================
    $wp_customize->add_section( 'ibtrc_ifretes', [
        'title' => __( '5. iFretes', 'ibtrc' ),
        'panel' => 'ibtrc_panel',
    ] );
    ibtrc_add_text(     $wp_customize, 'ifretes_badge',  'ibtrc_ifretes', __( 'Badge', 'ibtrc' ),   'Hub de Inteligência' );
    ibtrc_add_text(     $wp_customize, 'ifretes_titulo', 'ibtrc_ifretes', __( 'Título', 'ibtrc' ),  'iFretes: O Futuro da Conectividade' );
    ibtrc_add_textarea( $wp_customize, 'ifretes_desc',   'ibtrc_ifretes', __( 'Descrição', 'ibtrc' ),
        'O iFretes é a plataforma estratégica desenhada para transformar a dinâmica do transporte no Brasil, atuando como um Hub de Inteligência de Mercado e Dados Estratégicos.' );
    $cards_f = [
        1 => [ 'icon' => '📊', 'titulo' => 'Dados em Tempo Real',     'desc' => 'Indicação de fluxos, demanda e sazonalidade para decisões assertivas.' ],
        2 => [ 'icon' => '🔗', 'titulo' => 'Confiança Mútua',         'desc' => 'O elo de transparência entre transportadoras e caminhoneiros qualificados.' ],
        3 => [ 'icon' => '⚡', 'titulo' => 'Eficiência Operacional',  'desc' => 'Tecnologia para garantir que cada quilômetro rodado seja rentável.' ],
    ];
    for ( $i = 1; $i <= 3; $i++ ) {
        ibtrc_add_text(     $wp_customize, "ifretes_card{$i}_icon",   'ibtrc_ifretes', __( "Card {$i} – Ícone", 'ibtrc' ),   $cards_f[$i]['icon'] );
        ibtrc_add_text(     $wp_customize, "ifretes_card{$i}_titulo", 'ibtrc_ifretes', __( "Card {$i} – Título", 'ibtrc' ),  $cards_f[$i]['titulo'] );
        ibtrc_add_textarea( $wp_customize, "ifretes_card{$i}_desc",   'ibtrc_ifretes', __( "Card {$i} – Desc", 'ibtrc' ),    $cards_f[$i]['desc'] );
    }

    // ========================= CONTATO =========================
    $wp_customize->add_section( 'ibtrc_contato', [
        'title' => __( '6. Contato', 'ibtrc' ),
        'panel' => 'ibtrc_panel',
    ] );
    ibtrc_add_text(     $wp_customize, 'contato_titulo',    'ibtrc_contato', __( 'Título', 'ibtrc' ),          'Canais de Atendimento' );
    ibtrc_add_textarea( $wp_customize, 'contato_desc',      'ibtrc_contato', __( 'Descrição', 'ibtrc' ),
        'Entre em contato conosco para suporte, parcerias ou informações institucionais.' );
    ibtrc_add_text( $wp_customize, 'contato_whatsapp',      'ibtrc_contato', __( 'Número WhatsApp (com DDD)', 'ibtrc' ),  '5561920054085' );
    ibtrc_add_text( $wp_customize, 'contato_whatsapp_label','ibtrc_contato', __( 'Label WhatsApp', 'ibtrc' ),             '61 92005-4085' );
    ibtrc_add_text( $wp_customize, 'contato_email',         'ibtrc_contato', __( 'E-mail', 'ibtrc' ),                     'contato@ibtrc.org.br' );
    ibtrc_add_text( $wp_customize, 'contato_cnpj',          'ibtrc_contato', __( 'CNPJ', 'ibtrc' ),                       '62.157.456/0001-17' );
    ibtrc_add_textarea( $wp_customize, 'contato_endereco',  'ibtrc_contato', __( 'Endereço', 'ibtrc' ),
        'SGAN Q 601 - Asa Norte, Brasília - DF, 70830-018' );
    ibtrc_add_text( $wp_customize, 'contato_telefone',      'ibtrc_contato', __( 'Telefone', 'ibtrc' ), '61 92005-4085' );
    ibtrc_add_text( $wp_customize, 'contato_url_privacidade','ibtrc_contato', __( 'URL – Política de Privacidade', 'ibtrc' ), '/politicaprivacidade.html' );
    ibtrc_add_text( $wp_customize, 'contato_url_cookies',   'ibtrc_contato', __( 'URL – Política de Cookies', 'ibtrc' ),    '/politicacookies.html' );

    // ========================= CORES =========================
    $wp_customize->add_section( 'ibtrc_cores', [
        'title' => __( '7. Cores do Tema', 'ibtrc' ),
        'panel' => 'ibtrc_panel',
    ] );
    ibtrc_add_color( $wp_customize, 'cor_primaria',  'ibtrc_cores', __( 'Cor Primária (azul)', 'ibtrc' ),   '#1a56db' );
    ibtrc_add_color( $wp_customize, 'cor_acento',    'ibtrc_cores', __( 'Cor Acento (ciano)', 'ibtrc' ),    '#38bdf8' );
    ibtrc_add_color( $wp_customize, 'cor_fundo',     'ibtrc_cores', __( 'Cor de Fundo', 'ibtrc' ),          '#0a0e1a' );
    ibtrc_add_color( $wp_customize, 'cor_ouro',      'ibtrc_cores', __( 'Cor Ouro (iFretes)', 'ibtrc' ),    '#f59e0b' );
}
add_action( 'customize_register', 'ibtrc_customizer' );

/* Helpers ------------------------------------------------ */
function ibtrc_add_text( $wpc, $id, $section, $label, $default ) {
    $wpc->add_setting( $id, [ 'default' => $default, 'sanitize_callback' => 'wp_kses_post', 'transport' => 'postMessage' ] );
    $wpc->add_control( $id, [ 'label' => $label, 'section' => $section, 'type' => 'text' ] );
}
function ibtrc_add_textarea( $wpc, $id, $section, $label, $default ) {
    $wpc->add_setting( $id, [ 'default' => $default, 'sanitize_callback' => 'wp_kses_post', 'transport' => 'postMessage' ] );
    $wpc->add_control( $id, [ 'label' => $label, 'section' => $section, 'type' => 'textarea' ] );
}
function ibtrc_add_color( $wpc, $id, $section, $label, $default ) {
    $wpc->add_setting( $id, [ 'default' => $default, 'sanitize_callback' => 'sanitize_hex_color' ] );
    $wpc->add_control( new WP_Customize_Color_Control( $wpc, $id, [ 'label' => $label, 'section' => $section ] ) );
}

/* Inline CSS for customizer colors */
function ibtrc_customizer_css() {
    $primaria = get_theme_mod( 'cor_primaria', '#1a56db' );
    $acento   = get_theme_mod( 'cor_acento',   '#38bdf8' );
    $fundo    = get_theme_mod( 'cor_fundo',    '#0a0e1a' );
    $ouro     = get_theme_mod( 'cor_ouro',     '#f59e0b' );
    echo '<style>:root{--cor-primaria:' . esc_attr($primaria) . ';--cor-acento:' . esc_attr($acento) . ';--cor-fundo:' . esc_attr($fundo) . ';--cor-ouro:' . esc_attr($ouro) . ';}</style>';
}
add_action( 'wp_head', 'ibtrc_customizer_css' );

/* Helper: get mod with default */
function ibtrc_mod( $key, $default = '' ) {
    return get_theme_mod( $key, $default );
}
