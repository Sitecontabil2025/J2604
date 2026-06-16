<?php
$titulo_pagina = "Advocacia Especializada";
$descricação_pagina = "Escritório de advocacia com atendimento humanizado e soluções jurídicas eficazes em Direito Civil, Trabalhista, Empresarial e muito mais.";
require_once 'header.php';
?>

<!-- Hero Section -->
<section class="hero-section vh-100 d-flex align-items-center position-relative overflow-hidden" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('<?php echo link_site('assets/images/imagem01.jpg'); ?>'); background-size: cover; background-position: center;">
    <div class="container">
        <div class="hero-content text-white">
            <h1 class="display-2 fw-bold mb-4" style="line-height: 1.1;">Defendemos seus direitos com compromisso e excelência</h1>
            <p class="lead mb-5 opacity-75 fs-5">Estabelecidos Nacionalmente. Reconhecidos Internacionalmente.</p>
            <div class="d-flex align-items-center gap-4">
                <a href="<?php echo whatsapp_link(); ?>" target="_blank" class="btn btn-secondary btn-lg px-5 py-3 rounded-0 fw-bold">Consulta Gratuita</a>
            </div>
        </div>
    </div>
</section>

<!-- Features Bar -->
<section class="features-bar py-0 position-relative" style="margin-top: -60px; z-index: 10;">
    <div class="container">
        <div class="row g-0 shadow-lg text-center bg-white">
            <div class="col-md-3 border-end">
                <div class="p-4 py-5 h-100 feature-item">
                    <i class="bi bi-briefcase fs-1 mb-3 d-block"></i>
                    <h6 class="mb-0">Direito Civil<br><small class="opacity-75">Assessoria Completa</small></h6>
                </div>
            </div>
            <div class="col-md-3 border-end">
                <div class="p-4 py-5 h-100 feature-item">
                    <i class="bi bi-person-heart fs-1 mb-3 d-block"></i>
                    <h6 class="mb-0">Direito de Família<br><small class="text-muted">Atendimento Humanizado</small></h6>
                </div>
            </div>
            <div class="col-md-3 border-end">
                <div class="p-4 py-5 h-100 feature-item">
                    <i class="bi bi-building fs-1 mb-3 d-block"></i>
                    <h6 class="mb-0">Direito do Trabalho<br><small class="text-muted">Defesa Estratégica</small></h6>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-4 py-5 h-100 feature-item">
                    <i class="bi bi-shield-check fs-1 mb-3 d-block"></i>
                    <h6 class="mb-0">Direito Empresarial<br><small class="text-muted">Foco em Resultados</small></h6>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0 pe-lg-5">
                <span class="text-secondary fw-bold text-uppercase small ls-2 d-block mb-3">Sobre o Escritório</span>
                <h2 class="display-4 fw-bold mb-4" style="line-height: 1.2;">Somos o Escritório Mais Procurado Com Diversos Serviços!</h2>
                <p class="text-muted mb-4"><?php echo $descricação; ?></p>
                <p class="text-muted mb-4">Contamos com uma equipe multidisciplinar comprometida com a Ética, a transparência e a busca incessante pela justiça em cada caso que assumimos.</p>
                <a href="<?php echo link_site('institucional'); ?>" class="text-secondary fw-bold text-decoration-none">Saiba mais sobre nós &rarr;</a>
            </div>
            <div class="col-lg-6">
                <div class="row g-4">
                    <div class="col-8">
                        <img src="<?php echo link_site('assets/images/imagem08.png'); ?>" alt="Sobre Nós" class="img-fluid rounded shadow">
                    </div>
                    <div class="col-4">
                        <div class="bg-light p-4 rounded h-100 d-flex flex-column justify-content-center">
                            <p class="mb-0 italic small text-muted">"Compromisso com a Ética e a excelência em cada solução jurídica entregue açãos nossos clientes."</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Practice Areas -->
<section class="section-padding bg-dark text-white overflow-hidden position-relative">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-5 mb-lg-0 position-relative">
                <div class="practice-image">
                    <img src="<?php echo link_site('assets/images/imagem09.png'); ?>" alt="Prática" class="img-fluid opacity-50 rounded shadow">
                    <div class="quote-box position-absolute bottom-0 start-0 p-4 bg-primary bg-opacity-75 w-100">
                        <p class="mb-0 italic">"Justiça e compromisso são a base de nossa atuação diária para garantir seus direitos."</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 ps-lg-5">
                <span class="text-secondary fw-bold text-uppercase small ls-2 d-block mb-3">Nossas Especialidades</span>
                <h2 class="display-5 fw-bold mb-5">Áreas de Prática Jurídica</h2>
                <div class="row g-5">
                    <div class="col-md-6">
                        <div class="d-flex">
                            <i class="bi bi-briefcase fs-3 text-secondary me-3"></i>
                            <div>
                                <h5 class="mb-2">Direito Civil</h5>
                                <p class="small opacity-50">Assessoria completa em contratos, responsabilidade civil e direitos de propriedade.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex">
                            <i class="bi bi-person-heart fs-3 text-secondary me-3"></i>
                            <div>
                                <h5 class="mb-2">Direito de Família</h5>
                                <p class="small opacity-50">Tratamento humanizado em questões de divórcio, guarda e sucessões.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex">
                            <i class="bi bi-building fs-3 text-secondary me-3"></i>
                            <div>
                                <h5 class="mb-2">Direito do Trabalho</h5>
                                <p class="small opacity-50">Defesa estratégica nas relações entre empregadores e empregados.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex">
                            <i class="bi bi-shield-lock fs-3 text-secondary me-3"></i>
                            <div>
                                <h5 class="mb-2">Direito Penal</h5>
                                <p class="small opacity-50">Atuação técnica e diligente na defesa de direitos fundamentais.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex">
                            <i class="bi bi-file-earmark-text fs-3 text-secondary me-3"></i>
                            <div>
                                <h5 class="mb-2">Direito Contratual</h5>
                                <p class="small opacity-50">Elaboração e análise minuciosa de instrumentos jurídicos.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex">
                            <i class="bi bi-bank fs-3 text-secondary me-3"></i>
                            <div>
                                <h5 class="mb-2">Direito Empresarial</h5>
                                <p class="small opacity-50">Consultoria jurídica para o crescimento sustentável da sua empresa.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 position-relative" style="background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('<?php echo link_site('assets/images/imagem02.jpg'); ?>'); background-size: cover; background-position: center; background-attachment: fixed;">
    <div class="container text-center py-5 text-white">
        <i class="bi bi-telephone display-3 text-secondary mb-4"></i>
        <p class="text-uppercase fw-bold ls-2 mb-3">Ligue 24h por dia</p>
        <h2 class="display-3 fw-bold mb-5"><?php echo $telefone; ?></h2>
        <a href="<?php echo whatsapp_link(); ?>" target="_blank" class="btn btn-light px-5 py-3 rounded-0 fw-bold">Agendar Consulta</a>
    </div>
</section>

<!-- Blog Section -->
<section id="news" class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-md-8">
                <span class="text-secondary fw-bold text-uppercase small ls-2">Notícias e Artigos</span>
                <h2 class="display-5 fw-bold mt-2">Notícias Jurídicas</h2>
            </div>
            <div class="col-md-4 text-md-end mt-4 mt-md-0">
                <a href="https://jurisite.com.br/noticias_juridicas/" target="_blank" class="btn btn-secondary px-4 py-2 rounded-0">Ver Todas Notícias</a>
            </div>
        </div>
        <div class="row g-4">
            <?php
            $materias = get_materias();
            if ($materias):
                foreach ($materias as $materia):
            ?>
            <div class="col-lg-4">
                <div class="news-card-modern bg-white shadow-sm h-100 p-4 border-top border-4 border-secondary transition-base">
                    <span class="text-muted small d-block mb-2"><?php echo date('d/m/Y', strtotime($materia->pubdate)); ?></span>
                    <h5 class="mb-3 lh-base"><?php echo $materia->title; ?></h5>
                    <p class="text-muted small mb-4 opacity-75"><?php echo limitar_texto($materia->description, 130); ?></p>
                    <a href="<?php echo $materia->link; ?>" target="_blank" class="text-secondary text-decoration-none small fw-bold">Leia Mais &rarr;</a>
                </div>
            </div>
            <?php
                endforeach;
            endif;
            ?>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>

