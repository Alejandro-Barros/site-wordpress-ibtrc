<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="site-header">
    <div class="container nav-inner">

        <!-- Logo -->
        <a href="<?php echo esc_url( home_url('/') ); ?>" class="nav-logo">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <span class="nav-logo-text"><?php bloginfo('name'); ?></span>
            <?php endif; ?>
        </a>

        <!-- Navigation -->
        <nav id="site-nav" role="navigation" aria-label="Menu principal">
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#sobre">Sobre o Instituto</a></li>
                <li><a href="#atuacao">Atuação</a></li>
                <li><a href="#autorregulacao">Autorregulação</a></li>
                <li><a href="#ifretes">iFretes</a></li>
                <li><a href="#contato" class="nav-cta">Contato</a></li>
            </ul>
        </nav>

        <!-- Mobile Toggle -->
        <button class="nav-toggle" aria-label="Abrir menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

    </div>
</header>
