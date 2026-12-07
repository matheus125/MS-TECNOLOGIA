<?php
require_once dirname(__DIR__) . '/includes/portfolio-data.php';
require_once dirname(__DIR__) . '/includes/portfolio-components.php';

$portfolioProjects = msPortfolioProjects();
$portfolioCategories = msPortfolioCategories($portfolioProjects);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Portfólio | MS Soluções em Tecnologia</title>
  <meta name="description" content="Conheça os sistemas web, sites, soluções mobile e automações desenvolvidos pela MS Soluções em Tecnologia.">
  <meta name="keywords" content="portfólio de tecnologia, sistemas web, sites, automação, software sob medida, Manaus">
  <meta name="author" content="MS Soluções em Tecnologia">
  <meta property="og:title" content="Portfólio | MS Soluções em Tecnologia">
  <meta property="og:description" content="Explore soluções digitais desenvolvidas para operações, instituições e negócios.">
  <meta property="og:type" content="website">
  <meta property="og:image" content="/assets/img/logo-ms.png">
  <meta property="og:locale" content="pt_BR">

  <link href="/assets/img/favicon/favicon.ico" rel="icon">
  <link href="/assets/img/favicon/apple-touch-icon.png" rel="apple-touch-icon">
  <link rel="icon" type="image/png" sizes="32x32" href="/assets/img/favicon/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/assets/img/favicon/favicon-16x16.png">
  <link rel="manifest" href="/assets/img/favicon/site.webmanifest">

  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,500,600,700|Poppins:300,400,500,600,700|Raleway:400,500,600,700" rel="stylesheet">
  <link href="/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="/assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="/assets/css/style.css" rel="stylesheet">
  <link href="/assets/css/portfolio.css" rel="stylesheet">
  <link href="/assets/css/cookies.css" rel="stylesheet">
</head>

<body class="portfolio-page">
  <header id="header" class="fixed-top d-flex align-items-center">
    <div class="container d-flex align-items-center justify-content-between">
      <div class="logo">
        <a href="/" class="d-flex align-items-center logo-link" aria-label="MS Soluções em Tecnologia — página inicial">
          <img src="/assets/img/logo-ms-header.png" alt="MS Soluções em Tecnologia" class="img-fluid">
        </a>
      </div>

      <nav id="navbar" class="navbar" aria-label="Navegação principal">
        <ul>
          <li><a class="nav-link" href="/#hero">Home</a></li>
          <li><a class="nav-link" href="/#about">Sobre</a></li>
          <li><a class="nav-link" href="/#servicos">Serviços</a></li>
          <li><a class="nav-link active" href="/portfolio" aria-current="page">Portfólio</a></li>
          <li><a class="nav-link" href="/planos.html">Planos</a></li>
          <li><a class="nav-link" href="/#contact">Contato</a></li>
          <li><a class="getstarted" href="/wpp" target="_blank" rel="noopener" data-track="orcamento" data-analytics-cta="portfolio_quote_1">Solicitar orçamento</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle" role="button" tabindex="0" aria-label="Abrir menu de navegação"></i>
      </nav>
    </div>
  </header>

  <main id="main">
    <section class="portfolio-page-hero">
      <div class="container">
        <a class="portfolio-back-link" href="/"><i class="bi bi-arrow-left" aria-hidden="true"></i> Voltar para a página inicial</a>
        <div class="row align-items-end g-4">
          <div class="col-lg-8" data-aos="fade-up">
            <span class="section-eyebrow">Projetos desenvolvidos</span>
            <h1>Portfólio</h1>
            <p>Explore soluções digitais criadas para organizar operações, simplificar processos e transformar necessidades reais em produtos funcionais.</p>
          </div>
          <div class="col-lg-4 text-lg-end" data-aos="fade-up" data-aos-delay="100">
            <span class="portfolio-total"><strong><?php echo count($portfolioProjects); ?></strong> projetos no catálogo</span>
          </div>
        </div>
      </div>
    </section>

    <section class="portfolio portfolio-catalog" aria-labelledby="portfolioCatalogTitle">
      <div class="container">
        <h2 class="visually-hidden" id="portfolioCatalogTitle">Todos os projetos</h2>
        <div class="portfolio-catalog-toolbar" data-aos="fade-up">
          <div class="portfolio-search">
            <label for="portfolioSearch">Buscar projetos</label>
            <div class="portfolio-search-field">
              <i class="bi bi-search" aria-hidden="true"></i>
              <input id="portfolioSearch" type="search" placeholder="Busque por nome, descrição ou tecnologia" autocomplete="off">
            </div>
          </div>

          <div class="portfolio-filter-group" aria-label="Filtrar por categoria">
            <span>Categoria</span>
            <div class="portfolio-filter-list">
              <button class="is-active" type="button" data-portfolio-filter="Todos" aria-pressed="true">Todos</button>
              <?php foreach ($portfolioCategories as $category) { ?>
                <button type="button" data-portfolio-filter="<?php echo htmlspecialchars($category); ?>" aria-pressed="false"><?php echo htmlspecialchars($category); ?></button>
              <?php } ?>
            </div>
          </div>

          <div class="portfolio-catalog-status">
            <p id="portfolioResultCount" aria-live="polite"><?php echo count($portfolioProjects); ?> projetos encontrados</p>
            <button id="portfolioClearFilters" type="button" disabled><i class="bi bi-x-circle" aria-hidden="true"></i> Limpar filtros</button>
          </div>
        </div>

        <div class="row g-4 portfolio-catalog-grid" data-aos="fade-up" data-aos-delay="100">
          <?php foreach ($portfolioProjects as $project) {
            msRenderPortfolioCard($project);
          } ?>
        </div>

        <div class="portfolio-empty-state" id="portfolioEmptyState" hidden>
          <i class="bi bi-search" aria-hidden="true"></i>
          <h2>Nenhum projeto encontrado</h2>
          <p>Tente outro termo ou limpe os filtros para visualizar todo o portfólio.</p>
          <button type="button" data-portfolio-clear>Limpar filtros</button>
        </div>

        <?php msRenderPortfolioModal($portfolioProjects); ?>
      </div>
    </section>

    <section class="portfolio-page-cta">
      <div class="container">
        <div class="portfolio-page-cta-inner">
          <div>
            <span>Tem um projeto em mente?</span>
            <h2>Vamos transformar sua necessidade em uma solução digital.</h2>
          </div>
          <a href="/wpp" target="_blank" rel="noopener" data-track="whatsapp" data-analytics-cta="portfolio_whatsapp_1">Falar com a MS <i class="bi bi-whatsapp" aria-hidden="true"></i></a>
        </div>
      </div>
    </section>
  </main>

  <footer id="footer">
    <div class="container">
      <div class="row d-flex align-items-center gy-3">
        <div class="col-lg-6 text-lg-left text-center">
          <div class="copyright">&copy; Copyright <strong>MS Soluções em Tecnologia</strong>. Todos os direitos reservados.</div>
          <div class="credits">Desenvolvido por <a href="https://ms-tecnologia.app.br" target="_blank" rel="noopener">MS Soluções em Tecnologia</a></div>
        </div>
        <div class="col-lg-6">
          <nav class="footer-links text-lg-right text-center pt-2 pt-lg-0" aria-label="Links institucionais">
            <a href="/">Home</a>
            <a href="/politica-privacidade.html">Política de Privacidade</a>
            <a href="/politica-de-cookies.html">Política de Cookies</a>
            <a href="/termos-de-uso.html">Termos de Uso</a>
            <button type="button" class="ms-cookie-link" data-cookie-manage>Gerenciar cookies</button>
          </nav>
        </div>
      </div>
    </div>
  </footer>

  <a href="/wpp" class="whatsapp-float d-flex align-items-center justify-content-center" target="_blank" rel="noopener" aria-label="Falar no WhatsApp" data-track="whatsapp" data-analytics-cta="portfolio_whatsapp_2"><i class="bi bi-whatsapp"></i></a>
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center" aria-label="Voltar ao topo"><i class="bi bi-arrow-up-short"></i></a>

  <script src="/assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="/assets/vendor/aos/aos.js"></script>
  <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="/assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="/assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="/assets/js/portfolio.js"></script>
  <script src="/assets/js/main.js"></script>
  <script>
    window.MS_COOKIE_CONFIG = {
      gaId: 'G-DXHVS5L4ZQ',
      consentVersion: '1.0',
      privacyPolicyUrl: '/politica-privacidade.html',
      cookiePolicyUrl: '/politica-de-cookies.html'
    };
  </script>
  <script src="/assets/js/cookies.js"></script>
  <script defer src="/assets/js/analytics.js"></script>
</body>
</html>
