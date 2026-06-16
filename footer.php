<footer class="bg-dark text-white pt-5">
    <div class="container border-bottom border-white border-opacity-10 pb-5">
        <div class="row justify-content-between align-items-center gy-4 mb-5">
            <div class="col-lg-auto text-center">
                <img src="<?php echo link_site('assets/images/logo.png'); ?>" alt="<?php echo $escritorio; ?>" height="60" style="filter: brightness(0) invert(1);">
            </div>
            <div class="col-lg-auto text-center text-lg-start">
                <div class="social-links">
                    <?php if(!empty($facebook)): ?><a href="<?php echo $facebook; ?>" target="_blank" class="me-3 text-white bg-white bg-opacity-10 p-2 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-facebook"></i></a><?php endif; ?>
                    <?php if(!empty($twitter)): ?><a href="<?php echo $twitter; ?>" target="_blank" class="me-3 text-white bg-white bg-opacity-10 p-2 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-twitter-x"></i></a><?php endif; ?>
                    <?php if(!empty($linkedin)): ?><a href="<?php echo $linkedin; ?>" target="_blank" class="me-3 text-white bg-white bg-opacity-10 p-2 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-linkedin"></i></a><?php endif; ?>
                    <?php if(!empty($instagram)): ?><a href="<?php echo $instagram; ?>" target="_blank" class="text-white bg-white bg-opacity-10 p-2 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;"><i class="bi bi-instagram"></i></a><?php endif; ?>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-4">
            <div class="col-lg-3 col-md-6">
                <h5 class="mb-4 text-white">Sobre nós</h5>
                <p class="small opacity-50 mb-4"><?php echo limitar_texto($descricação, 150); ?></p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="mb-4 text-white">Nosso endereço</h5>
                <p class="small opacity-50 mb-1"><?php echo $endereco; ?></p>
                <p class="small opacity-50 mb-1">Telefone: <?php echo $telefone; ?></p>
                <p class="small opacity-50 mb-1">E-mail: <?php echo $email; ?></p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="mb-4 text-white">Institucional</h5>
                <ul class="list-unstyled small opacity-50">
                    <li class="mb-2"><a href="<?php echo link_site('institucional'); ?>" class="text-white text-decoration-none">Sobre nós</a></li>
                    <li class="mb-2"><a href="<?php echo link_site('areas-de-atuacao'); ?>" class="text-white text-decoration-none">Nossos serviços</a></li>
                    <li class="mb-2"><a href="<?php echo link_site('contato'); ?>" class="text-white text-decoration-none">Contato</a></li>
                    <li class="mb-2"><a href="<?php echo link_site('links-uteis'); ?>" class="text-white text-decoration-none">Links Úteis</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5 class="mb-4 text-white">Áreas de atuação</h5>
                <ul class="list-unstyled small opacity-50">
                    <li class="mb-2"><a href="<?php echo link_site('area-civil'); ?>" class="text-white text-decoration-none">Direito civil</a></li>
                    <li class="mb-2"><a href="<?php echo link_site('area-trabalhista'); ?>" class="text-white text-decoration-none">Direito trabalhista</a></li>
                    <li class="mb-2"><a href="<?php echo link_site('area-tributaria'); ?>" class="text-white text-decoration-none">Direito tributário</a></li>
                    <li class="mb-2"><a href="<?php echo link_site('area-empresarial'); ?>" class="text-white text-decoration-none">Direito empresarial</a></li>
                    <li class="mb-2"><a href="<?php echo link_site('area-familia'); ?>" class="text-white text-decoration-none">Direito de família</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="footer-bottom py-4 bg-dark">
        <div class="container d-md-flex align-items-center justify-content-between">
            <p class="mb-0 small opacity-50">Copyright © <?php echo date('Y'); ?> <?php echo $escritorio; ?>. Todos os direitos reservados.</p>
            <div class="footer-bottom-links small">
                <a href="<?php echo link_site('politica-de-cookies'); ?>" class="text-white text-decoration-none opacity-50 me-4">Política de Privacidade</a>
                <a href="<?php echo link_site('institucional'); ?>" class="text-white text-decoration-none opacity-50">Sobre nós</a>
            </div>
        </div>
    </div>
</footer>

<!-- Floating WhatsApp -->
<a href="<?php echo whatsapp_link(); ?>" class="whatsapp-float" target="_blank">
    <i class="bi bi-whatsapp"></i>
</a>

<!-- LGPD Banner -->
<div id="lgpd-banner" class="lgpd-banner">
    <div class="container">
        <div class="d-md-flex align-items-center justify-content-between p-4 bg-white shadow rounded-4 border">
            <div class="pe-md-4 mb-3 mb-md-0">
                <p class="mb-0 small">Utilizamos cookies para oferecer uma melhor experiência, melhorar o desempenho e analisar como você interage em nosso site. Ação utilizar este site, você concorda com o uso de cookies conforme nossa <a href="<?php echo link_site('politica-de-cookies'); ?>" class="text-secondary fw-bold">Política de Cookies</a>.</p>
            </div>
            <div class="flex-shrink-0">
                <button id="btn-lgpd" class="btn btn-primary px-4">Prosseguir</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Navbar Scroll
    window.addEventListener('scroll', function() {
        const header = document.querySelector('.header-overlay');
        if (window.scrollY > 100) {
            header.classList.add('scrolled shadow-sm');
        } else {
            header.classList.remove('scrolled shadow-sm');
        }
    });

    // LGPD
    if (!localStorage.getItem('lgpd-accepted')) {
        document.getElementById('lgpd-banner').style.display = 'block';
    }

    document.getElementById('btn-lgpd').addEventListener('click', function() {
        localStorage.setItem('lgpd-accepted', 'true');
        document.getElementById('lgpd-banner').style.display = 'none';
    });
</script>

</body>
</html>
