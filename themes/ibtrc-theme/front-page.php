<?php get_header(); ?>

<!-- ============================================================
     HERO
     ============================================================ -->
<section id="home">
    <div class="hero-bg"></div>
    <div class="hero-grid-lines"></div>

    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">
                <?php echo esc_html( ibtrc_mod('hero_badge', 'Instituto • TRC • Brasil') ); ?>
            </div>

            <h1 class="hero-title">
                <?php echo esc_html( ibtrc_mod('hero_titulo', 'IBTRC') ); ?><br>
                <span class="highlight"><?php echo esc_html( ibtrc_mod('hero_subtitulo', 'Excelência, Integridade e Inovação') ); ?></span>
            </h1>

            <p class="hero-desc">
                <?php echo esc_html( ibtrc_mod('hero_desc', 'Instituto Brasileiro do Transporte Rodoviário de Carga: a espinha dorsal da economia brasileira.') ); ?>
            </p>

            <div class="hero-actions">
                <a href="<?php echo esc_url( ibtrc_mod('hero_btn1_link', '#sobre') ); ?>" class="btn btn-primary">
                    <?php echo esc_html( ibtrc_mod('hero_btn1_texto', 'Conheça o Instituto') ); ?>
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="<?php echo esc_url( ibtrc_mod('hero_btn2_link', '#contato') ); ?>" class="btn btn-outline">
                    <?php echo esc_html( ibtrc_mod('hero_btn2_texto', 'Fale Conosco') ); ?>
                </a>
            </div>
        </div>
    </div>

    <div class="hero-scroll">
        <span>scroll</span>
        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </div>
</section>

<!-- ============================================================
     SOBRE
     ============================================================ -->
<section id="sobre">
    <div class="container">
        <div class="section-header fade-up">
            <span class="section-label"><?php echo esc_html( ibtrc_mod('sobre_label', 'Quem Somos') ); ?></span>
            <h2><?php echo esc_html( ibtrc_mod('sobre_titulo', 'Sobre o Instituto') ); ?></h2>
            <div class="divider"></div>
            <p><?php echo esc_html( ibtrc_mod('sobre_desc', 'Atuamos como um polo de fomento e representação técnica, conectando os principais atores da cadeia logística nacional.') ); ?></p>
        </div>

        <div class="grid-3 stagger">
            <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
            <div class="card fade-up">
                <div class="card-icon"><?php echo esc_html( ibtrc_mod("sobre_card{$i}_icon", '🏛️') ); ?></div>
                <h3><?php echo esc_html( ibtrc_mod("sobre_card{$i}_titulo", "Card {$i}") ); ?></h3>
                <p><?php echo esc_html( ibtrc_mod("sobre_card{$i}_desc", '') ); ?></p>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     ATUAÇÃO
     ============================================================ -->
<section id="atuacao">
    <div class="container">
        <div class="section-header fade-up">
            <span class="section-label"><?php echo esc_html( ibtrc_mod('atuacao_label', 'Serviços') ); ?></span>
            <h2><?php echo esc_html( ibtrc_mod('atuacao_titulo', 'Serviços e Atuação') ); ?></h2>
            <div class="divider"></div>
            <p><?php echo esc_html( ibtrc_mod('atuacao_desc', 'Uma ponte estratégica entre transportadores e soluções de mercado.') ); ?></p>
        </div>

        <div class="grid-3 stagger">
            <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
            <div class="card fade-up">
                <div class="card-icon"><?php echo esc_html( ibtrc_mod("atuacao_card{$i}_icon", '⚙️') ); ?></div>
                <h3><?php echo esc_html( ibtrc_mod("atuacao_card{$i}_titulo", "Serviço {$i}") ); ?></h3>
                <p><?php echo esc_html( ibtrc_mod("atuacao_card{$i}_desc", '') ); ?></p>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     AUTORREGULAÇÃO
     ============================================================ -->
<section id="autorregulacao">
    <div class="container">
        <div class="section-header fade-up">
            <span class="section-label"><?php echo esc_html( ibtrc_mod('autoreg_label', 'Autorregulação') ); ?></span>
            <h2><?php echo esc_html( ibtrc_mod('autoreg_titulo', 'Eixos da Autorregulação') ); ?></h2>
            <div class="divider"></div>
            <p><?php echo esc_html( ibtrc_mod('autoreg_desc', 'Padrões elevados de governança para um setor forte e independente.') ); ?></p>
        </div>

        <div class="grid-3 stagger">
            <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
            <div class="autoreg-card fade-up">
                <div class="autoreg-num"><?php echo esc_html( ibtrc_mod("autoreg_card{$i}_num", "0{$i}") ); ?></div>
                <h3><?php echo esc_html( ibtrc_mod("autoreg_card{$i}_titulo", "Eixo {$i}") ); ?></h3>
                <p><?php echo esc_html( ibtrc_mod("autoreg_card{$i}_desc", '') ); ?></p>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     IFRETES
     ============================================================ -->
<section id="ifretes">
    <div class="ifretes-glow"></div>
    <div class="container ifretes-wrapper">

        <div class="ifretes-title-block fade-up">
            <span class="ifretes-badge"><?php echo esc_html( ibtrc_mod('ifretes_badge', 'Hub de Inteligência') ); ?></span>
            <h2><?php
                $titulo = ibtrc_mod('ifretes_titulo', 'iFretes: O Futuro da Conectividade');
                // Destacar "iFretes" em dourado
                echo esc_html($titulo);
            ?></h2>
            <p><?php echo esc_html( ibtrc_mod('ifretes_desc', 'O iFretes é a plataforma estratégica desenhada para transformar a dinâmica do transporte no Brasil.') ); ?></p>
        </div>

        <div class="ifretes-grid stagger">
            <?php for ( $i = 1; $i <= 3; $i++ ) : ?>
            <div class="ifretes-card fade-up">
                <div class="ifretes-icon"><?php echo esc_html( ibtrc_mod("ifretes_card{$i}_icon", '⚡') ); ?></div>
                <h4><?php echo esc_html( ibtrc_mod("ifretes_card{$i}_titulo", "Feature {$i}") ); ?></h4>
                <p><?php echo esc_html( ibtrc_mod("ifretes_card{$i}_desc", '') ); ?></p>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- ============================================================
     CONTATO
     ============================================================ -->
<section id="contato">
    <div class="container">
        <div class="contato-grid">

            <!-- Info e canais -->
            <div class="contato-info">
                <span class="section-label">Atendimento</span>
                <h2 class="fade-up"><?php echo esc_html( ibtrc_mod('contato_titulo', 'Canais de Atendimento') ); ?></h2>
                <p class="fade-up"><?php echo esc_html( ibtrc_mod('contato_desc', 'Entre em contato conosco para suporte, parcerias ou informações institucionais.') ); ?></p>

                <div class="contato-links">
                    <?php
                    $whatsapp = ibtrc_mod('contato_whatsapp', '5561920054085');
                    $wp_label = ibtrc_mod('contato_whatsapp_label', '61 92005-4085');
                    $email    = ibtrc_mod('contato_email', 'contato@ibtrc.org.br');
                    ?>
                    <a href="https://wa.me/<?php echo esc_attr($whatsapp); ?>" class="contato-item" target="_blank" rel="noopener">
                        <div class="contato-item-icon">📱</div>
                        <div class="contato-details">
                            <strong>WhatsApp</strong>
                            <span><?php echo esc_html($wp_label); ?></span>
                        </div>
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                    <a href="mailto:<?php echo esc_attr($email); ?>" class="contato-item">
                        <div class="contato-item-icon">✉️</div>
                        <div class="contato-details">
                            <strong>E-mail</strong>
                            <span><?php echo esc_html($email); ?></span>
                        </div>
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
            </div>

            <!-- Dados institucionais -->
            <div class="contato-dados fade-up">
                <h3>Dados Institucionais</h3>

                <div class="dado-row">
                    <span class="dado-label">Razão Social</span>
                    <span class="dado-value">INSTITUTO BRASILEIRO DO TRANSPORTE RODOVIARIO DE CARGAS - IBTRC</span>
                </div>
                <div class="dado-row">
                    <span class="dado-label">CNPJ</span>
                    <span class="dado-value"><?php echo esc_html( ibtrc_mod('contato_cnpj', '62.157.456/0001-17') ); ?></span>
                </div>
                <div class="dado-row">
                    <span class="dado-label">Endereço</span>
                    <span class="dado-value"><?php echo nl2br( esc_html( ibtrc_mod('contato_endereco', 'SGAN Q 601 - Asa Norte, Brasília - DF, 70830-018') ) ); ?></span>
                </div>
                <div class="dado-row">
                    <span class="dado-label">Telefone</span>
                    <span class="dado-value"><?php echo esc_html( ibtrc_mod('contato_telefone', '61 92005-4085') ); ?></span>
                </div>
            </div>

        </div>
    </div>
</section>

<?php get_footer(); ?>
