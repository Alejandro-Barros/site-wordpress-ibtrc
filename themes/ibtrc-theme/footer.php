<footer id="site-footer">
    <div class="container">
        <div class="footer-inner">

            <!-- Brand -->
            <div class="footer-brand">
                <?php if ( has_custom_logo() ) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                    <span class="nav-logo-text"><?php bloginfo('name'); ?></span>
                <?php endif; ?>
                <p>Instituto Brasileiro do Transporte Rodoviário de Carga.<br>Excelência, Integridade e Inovação.</p>
            </div>

            <!-- Jurídico -->
            <div class="footer-col">
                <h4>Jurídico</h4>
                <ul>
                    <li><a href="<?php echo esc_url( ibtrc_mod('contato_url_privacidade', '/politicaprivacidade.html') ); ?>">Política de Privacidade</a></li>
                    <li><a href="<?php echo esc_url( ibtrc_mod('contato_url_cookies', '/politicacookies.html') ); ?>">Política de Cookies</a></li>
                </ul>
            </div>

            <!-- Institucional -->
            <div class="footer-col">
                <h4>Institucional</h4>
                <ul>
                    <li><a href="#home">Início</a></li>
                    <li><a href="#sobre">Sobre o IBTRC</a></li>
                    <li><a href="#ifretes">Ecossistema iFretes</a></li>
                    <li><a href="#contato">Contato</a></li>
                </ul>
            </div>

        </div>

        <!-- Bottom Bar -->
        <div class="footer-bottom">
            <span>© <?php echo date('Y'); ?> <?php bloginfo('name'); ?> – Instituto Brasileiro do Transporte Rodoviário de Carga. Todos os direitos reservados.</span>
            <span>CNPJ: <?php echo esc_html( ibtrc_mod('contato_cnpj', '62.157.456/0001-17') ); ?></span>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
