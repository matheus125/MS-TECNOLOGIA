<?php
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($path === '/wpp') {
  $backendWppUrl = getenv('MS_BACKEND_WPP_URL') ?: 'http://127.0.0.1:8000/wpp';
  header('Location: '.$backendWppUrl, true, 302);
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>MS Soluções em Tecnologia | Sites, Sistemas Web e Automação</title>
  <meta name="description" content="A MS Soluções em Tecnologia desenvolve sites, sistemas web, landing pages, automações e soluções sob medida para empresas em Manaus e em todo o Brasil.">
  <meta name="keywords" content="MS Soluções em Tecnologia, desenvolvimento web, sistemas web, automação, landing page, site institucional, software sob medida, Manaus">
  <meta name="author" content="MS Soluções em Tecnologia">
  <meta property="og:title" content="MS Soluções em Tecnologia">
  <meta property="og:description" content="Sites, sistemas web, automações e soluções digitais sob medida para o seu negócio.">
  <meta property="og:type" content="website">
  <meta property="og:image" content="assets/img/logo-ms.png">
  <meta property="og:locale" content="pt_BR">

  <link href="assets/img/favicon/favicon.ico" rel="icon">
  <link href="assets/img/favicon/apple-touch-icon.png" rel="apple-touch-icon">
  <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicon/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="assets/img/favicon/favicon-16x16.png">
  <link rel="manifest" href="assets/img/favicon/site.webmanifest">

  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,500,600,700|Poppins:300,400,500,600,700|Raleway:400,500,600,700" rel="stylesheet">

  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/cookies.css" rel="stylesheet">
</head>

<body>
  <header id="header" class="fixed-top d-flex align-items-center">
    <div class="container d-flex align-items-center justify-content-between">
      <div class="logo">
        <a href="#hero" class="scrollto d-flex align-items-center logo-link">
          <img src="assets/img/logo-ms-header.png" alt="Logo da MS Soluções em Tecnologia" class="img-fluid">
        </a>
      </div>

      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto active" href="#hero">Home</a></li>
          <li><a class="nav-link scrollto" href="#about">Sobre</a></li>
          <li><a class="nav-link scrollto" href="#servicos">Serviços</a></li>
          <li><a class="nav-link scrollto" href="#portfolio">Portfólio</a></li>
          <li><a class="nav-link" href="planos.html">Planos</a></li>
          <li><a class="nav-link scrollto" href="#area-cliente" data-track="login" data-analytics-cta="site_login_1">Área do Cliente</a></li>
          <li><a class="nav-link scrollto" href="#depoimentos">Depoimentos</a></li>
          <li><a class="nav-link scrollto" href="#contact">Contato</a></li>
          <li><a class="getstarted" href="/wpp" target="_blank" rel="noopener" data-track="orcamento" data-analytics-cta="site_quote_1">Solicitar orçamento</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav>
    </div>
  </header>

  <section id="hero" class="d-flex align-items-center hero-premium">
    <div class="container">
      <div class="row align-items-center gy-4">
        <div class="col-lg-6 pt-5 pt-lg-0 order-2 order-lg-1 d-flex flex-column justify-content-center">
          <span class="hero-badge" data-aos="fade-up">Tecnologia sob medida para negócios reais</span>
          <h1 data-aos="fade-up">Sites, sistemas e automações para acelerar o crescimento da sua empresa</h1>
          <h2 data-aos="fade-up" data-aos-delay="200">Criamos soluções digitais com visual profissional, foco em desempenho e organização de processos para pequenas e médias empresas.</h2>
          <div class="hero-cta" data-aos="fade-up" data-aos-delay="400">
            <a href="#contact" class="btn-get-started scrollto" data-track="orcamento" data-analytics-cta="site_quote_2">Falar com a MS</a>
            <a href="/wpp" class="btn-outline-hero" target="_blank" rel="noopener" data-track="whatsapp" data-analytics-cta="site_whatsapp_1"><i class="bi bi-whatsapp"></i> WhatsApp</a>
          </div>
          <div class="hero-mini-stats" data-aos="fade-up" data-aos-delay="500">
            <div><strong>+15</strong><span>projetos entregues</span></div>
            <div><strong>3 anos</strong><span>de atuação</span></div>
            <div><strong>100%</strong><span>foco em solução</span></div>
          </div>
        </div>
        <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="fade-left" data-aos-delay="200">
          <img src="assets/img/hero-img.png" class="img-fluid animated" alt="Ilustração de tecnologia e desenvolvimento web">
        </div>
      </div>
    </div>
  </section>

  <main id="main">
    <section id="clients" class="clients clients">
      <div class="container">
        <div class="section-title" data-aos="fade-up">
          <h2>Tecnologias e ecossistema</h2>
          <p>Trabalhamos com ferramentas, linguagens e frameworks que permitem criar soluções modernas, estáveis e escaláveis.</p>
        </div>
        <div class="row justify-content-center align-items-center gy-4">
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/clients/05.png" class="img-fluid" alt="Logo de tecnologia parceira" data-aos="zoom-in" data-aos-delay="50"></div>
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/clients/01.png" class="img-fluid" alt="Logo de tecnologia parceira" data-aos="zoom-in" data-aos-delay="100"></div>
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/clients/02.png" class="img-fluid" alt="Logo de tecnologia parceira" data-aos="zoom-in" data-aos-delay="150"></div>
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/clients/03.png" class="img-fluid" alt="Logo de tecnologia parceira" data-aos="zoom-in" data-aos-delay="200"></div>
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/clients/04.png" class="img-fluid" alt="Logo de tecnologia parceira" data-aos="zoom-in" data-aos-delay="250"></div>
        </div>
      </div>
    </section>

    <section id="about" class="about">
      <div class="container">
        <div class="section-title" data-aos="fade-up">
          <h2>Sobre a MS</h2>
          <p>A MS Soluções em Tecnologia nasceu em Manaus com uma proposta clara: entregar soluções digitais com atendimento próximo, linguagem simples e foco no que realmente gera resultado. Atuamos com desenvolvimento de sites, sistemas web, landing pages, integrações e automações para empresas que querem crescer com mais organização e presença digital.</p>
        </div>

        <div class="row gy-4 align-items-stretch about-cards">
          <div class="col-md-6 col-lg-4 d-flex align-items-stretch">
            <div class="icon-box" data-aos="fade-up" data-aos-delay="100">
              <div class="icon"><i class="bx bi-eye"></i></div>
              <h4 class="title">Visão</h4>
              <p class="description">Usar a tecnologia como ferramenta prática de transformação, crescimento e competitividade para negócios de todos os portes.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 d-flex align-items-stretch">
            <div class="icon-box" data-aos="fade-up" data-aos-delay="200">
              <div class="icon"><i class="bx bi-list-task"></i></div>
              <h4 class="title">Missão</h4>
              <p class="description">Entender a necessidade do cliente e transformar processos, ideias e demandas em soluções funcionais, modernas e sustentáveis.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-4 d-flex align-items-stretch">
            <div class="icon-box" data-aos="fade-up" data-aos-delay="300">
              <div class="icon"><i class="bx bi-star"></i></div>
              <h4 class="title">Valores</h4>
              <p class="description">Compromisso, clareza, parceria, evolução contínua e responsabilidade em cada entrega realizada.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="counts" class="counts">
      <div class="container">
        <div class="row">
          <div class="image col-xl-5 d-flex align-items-stretch justify-content-center justify-content-xl-start" data-aos="fade-right" data-aos-delay="150">
            <img src="assets/img/counts-img.svg" alt="Ilustração de indicadores e resultados" class="img-fluid">
          </div>
          <div class="col-xl-7 d-flex align-items-stretch pt-4 pt-xl-0" data-aos="fade-left" data-aos-delay="300">
            <div class="content d-flex flex-column justify-content-center">
              <div class="row">
                <div class="col-md-6 d-md-flex align-items-md-stretch">
                  <div class="count-box">
                    <i class="bi bi-emoji-smile"></i>
                    <span data-purecounter-start="0" data-purecounter-end="5" data-purecounter-duration="1" class="purecounter"></span>
                    <p><strong>Clientes satisfeitos</strong><br>Atendimento próximo e foco em resultado.</p>
                  </div>
                </div>
                <div class="col-md-6 d-md-flex align-items-md-stretch">
                  <div class="count-box">
                    <i class="bi bi-journal-richtext"></i>
                    <span data-purecounter-start="0" data-purecounter-end="15" data-purecounter-duration="1" class="purecounter"></span>
                    <p><strong>Projetos entregues</strong><br>Soluções web, institucionais e automações.</p>
                  </div>
                </div>
                <div class="col-md-6 d-md-flex align-items-md-stretch">
                  <div class="count-box">
                    <i class="bi bi-clock-history"></i>
                    <span data-purecounter-start="0" data-purecounter-end="3" data-purecounter-duration="1" class="purecounter"></span>
                    <p><strong>Anos de atuação</strong><br>Evolução constante com experiência prática.</p>
                  </div>
                </div>
                <div class="col-md-6 d-md-flex align-items-md-stretch">
                  <div class="count-box">
                    <i class="bi bi-gear-wide-connected"></i>
                    <span data-purecounter-start="0" data-purecounter-end="24" data-purecounter-duration="1" class="purecounter"></span>
                    <p><strong>Processos mapeados</strong><br>Automação e eficiência para rotinas operacionais.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="servicos" class="services">
      <div class="container">
        <div class="section-title" data-aos="fade-up">
          <h2>Serviços</h2>
          <p>Desenvolvimento com estética profissional, boa usabilidade e foco na operação do seu negócio.</p>
        </div>
        <div class="row gy-4">
          <div class="col-md-6 col-lg-3 d-flex align-items-stretch">
            <div class="icon-box" data-aos="fade-up" data-aos-delay="100" data-analytics-service="desenvolvimento-web">
              <div class="icon"><i class="bx bx-code-alt"></i></div>
              <h4 class="title">Desenvolvimento web</h4>
              <p class="description">Sites institucionais, landing pages e sistemas web sob medida com layout moderno e responsivo.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3 d-flex align-items-stretch">
            <div class="icon-box" data-aos="fade-up" data-aos-delay="200" data-analytics-service="consultoria">
              <div class="icon"><i class="bx bx-line-chart"></i></div>
              <h4 class="title">Consultoria</h4>
              <p class="description">Análise de processos, melhoria de fluxos e apoio técnico para tomada de decisão e evolução do sistema.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3 d-flex align-items-stretch">
            <div class="icon-box" data-aos="fade-up" data-aos-delay="300" data-analytics-service="automacao-processos">
              <div class="icon"><i class="bx bx-cog"></i></div>
              <h4 class="title">Automação de processos</h4>
              <p class="description">Reduza tarefas repetitivas, organize informações e ganhe produtividade com automações e integrações.</p>
            </div>
          </div>
          <div class="col-md-6 col-lg-3 d-flex align-items-stretch">
            <div class="icon-box" data-aos="fade-up" data-aos-delay="400" data-analytics-service="solucoes-sob-medida">
              <div class="icon"><i class="bx bx-devices"></i></div>
              <h4 class="title">Soluções sob medida</h4>
              <p class="description">Projetos personalizados para necessidades específicas, com foco em escalabilidade e eficiência operacional.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="tecnologias" class="tecnologias tecnologias">
      <div class="container">
        <div class="section-title" data-aos="fade-up">
          <h2>Tecnologias</h2>
          <p>Nosso repertório técnico combina design, banco de dados, desenvolvimento e organização de processos para entregar soluções completas.</p>
        </div>
        <div class="row justify-content-center align-items-center gy-4">
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/tecnologia/android.png" class="img-fluid" alt="Android" data-aos="zoom-in"></div>
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/tecnologia/java.png" class="img-fluid" alt="Java" data-aos="zoom-in" data-aos-delay="50"></div>
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/tecnologia/bootstrap.png" class="img-fluid" alt="Bootstrap" data-aos="zoom-in" data-aos-delay="100"></div>
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/tecnologia/html5.png" class="img-fluid" alt="HTML5" data-aos="zoom-in" data-aos-delay="150"></div>
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/tecnologia/css3.png" class="img-fluid" alt="CSS3" data-aos="zoom-in" data-aos-delay="200"></div>
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/tecnologia/laravel.png" class="img-fluid" alt="Laravel" data-aos="zoom-in" data-aos-delay="250"></div>
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/tecnologia/mysql.png" class="img-fluid" alt="MySQL" data-aos="zoom-in" data-aos-delay="300"></div>
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/tecnologia/sqlServer.png" class="img-fluid" alt="SQL Server" data-aos="zoom-in" data-aos-delay="350"></div>
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/tecnologia/postgreSQL.png" class="img-fluid" alt="PostgreSQL" data-aos="zoom-in" data-aos-delay="400"></div>
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/tecnologia/uml.png" class="img-fluid" alt="UML" data-aos="zoom-in" data-aos-delay="450"></div>
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/tecnologia/scrum.png" class="img-fluid" alt="Scrum" data-aos="zoom-in" data-aos-delay="500"></div>
          <div class="col-lg-2 col-md-4 col-6"><img src="assets/img/tecnologia/php.png" class="img-fluid" alt="PHP" data-aos="zoom-in" data-aos-delay="550"></div>
        </div>
      </div>
    </section>

    <section id="portfolio" class="portfolio">
      <div class="container">
        <div class="section-title" data-aos="fade-up">
          <h2>Portfólio</h2>
          <p>Exemplos de soluções que representam o tipo de projeto que a MS pode desenvolver para o seu negócio.</p>
        </div>
        <div class="row" data-aos="fade-up" data-aos-delay="200">
          <div class="col-lg-12 d-flex justify-content-center">
            <ul id="portfolio-flters">
              <li data-filter="*" class="filter-active">Tudo</li>
              <li data-filter=".filter-sistemas">Sistemas</li>
              <li data-filter=".filter-mobile">Mobile</li>
              <li data-filter=".filter-sites">Sites</li>
              <li data-filter=".filter-automacao">Automação</li>
              <li data-filter=".filter-governo">Governo</li>
              <li data-filter=".filter-instituto">Instituto</li>
            </ul>
          </div>
        </div>
        <div class="row portfolio-container" data-aos="fade-up" data-aos-delay="400">
          <?php
          function msPortfolioFiles(string $relativeFolder): array
          {
            $files = glob(__DIR__ . '/' . $relativeFolder . '/*.png') ?: [];
            natsort($files);
            return array_map(fn ($file) => $relativeFolder . '/' . basename($file), $files);
          }

          function msPortfolioScreenName(string $src, string $project): string
          {
            $filename = basename($src);
            $slug = preg_replace('/^\d+-/', '', pathinfo($filename, PATHINFO_FILENAME));
            $prefixes = [
              'prato_web' => 'prato-web-',
              'API_RELATORIO_PRATO' => 'api-relatorio-prato-',
              'CENAF' => 'cenaf-',
              'YANOMAMI' => 'yanomami-',
              'locmotos' => 'locmotos-',
              'romulo-nutri' => 'romulo-nutri-',
              'SIGES' => 'siges-',
              'restaurant-system' => 'restaurant-system-',
            ];
            $suffixes = ['-desktop', '-web-desktop', '-mobile-version'];
            $slug = preg_replace('/^' . preg_quote($prefixes[$project] ?? '', '/') . '/', '', $slug);
            $slug = preg_replace('/(' . implode('|', array_map(fn ($suffix) => preg_quote($suffix, '/'), $suffixes)) . ')$/', '', $slug);
            return ucwords(str_replace('-', ' ', $slug));
          }

          $portfolioProjects = [
            [
              'name' => 'prato_web',
              'title' => 'Prato Web',
              'type' => 'Governo',
              'platform' => 'Sistema Web Responsivo',
              'filters' => ['filter-sistemas', 'filter-governo'],
              'cover' => 'assets/img/portfolio/screenshots/prato_web/desktop/02-prato-web-dashboard-desktop.png',
              'description' => 'Sistema web para gestão operacional, cadastros, senhas, relatórios e fechamento diário do Programa Prato Cheio.',
              'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/prato_web/desktop'),
              ],
            ],
            [
              'name' => 'API_RELATORIO_PRATO',
              'title' => 'API Relatório Prato',
              'type' => 'Governo',
              'platform' => 'Dashboard Web Responsivo',
              'filters' => ['filter-sistemas', 'filter-automacao', 'filter-governo'],
              'cover' => 'assets/img/portfolio/screenshots/API_RELATORIO_PRATO/desktop/02-api-relatorio-prato-dashboard-central-desktop.png',
              'description' => 'Plataforma central para consolidação de relatórios, monitoramento de unidades, status de atualizações e indicadores operacionais.',
              'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/API_RELATORIO_PRATO/desktop'),
              ],
            ],
            [
              'name' => 'YANOMAMI',
              'title' => 'Yanomami',
              'type' => 'Governo',
              'platform' => 'Sistema Web Responsivo',
              'filters' => ['filter-sistemas', 'filter-governo'],
              'cover' => 'assets/img/portfolio/screenshots/YANOMAMI/desktop/02-yanomami-dashboard-desktop.png',
              'description' => 'Sistema web desenvolvido para gestão, acompanhamento e organização de informações operacionais do projeto Yanomami.',
              'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/YANOMAMI/desktop'),
              ],
            ],
            [
              'name' => 'CENAF',
              'title' => 'CENAF',
              'type' => 'Instituto',
              'platform' => 'Sistema Web + Versão Mobile',
              'filters' => ['filter-sistemas', 'filter-mobile', 'filter-instituto'],
              'cover' => 'assets/img/portfolio/screenshots/CENAF/web-desktop/02-cenaf-dashboard-web-desktop.png',
              'description' => 'Sistema web e mobile para cadastro, carteirinhas, atividades, relatórios e gestão de beneficiários.',
              'screenshots' => [
                'Web Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/CENAF/web-desktop'),
                'Web Mobile' => msPortfolioFiles('assets/img/portfolio/screenshots/CENAF/web-mobile'),
                'Versão Mobile' => msPortfolioFiles('assets/img/portfolio/screenshots/CENAF/mobile-version'),
              ],
            ],
            [
              'name' => 'locmotos',
              'title' => 'Locmotos',
              'type' => 'Comércio e Serviços',
              'platform' => 'Sistema Web Responsivo',
              'filters' => ['filter-sistemas'],
              'cover' => 'assets/img/portfolio/screenshots/locmotos/desktop/01-locmotos-dashboard-desktop.png',
              'description' => 'Gestão de locação de motos e bicicletas, com controle de frota, produtos, vendas, financeiro e relatórios.',
              'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/locmotos/desktop'),
              ],
            ],
            [
              'name' => 'romulo-nutri',
              'title' => 'Rômulo Nutri',
              'type' => 'Nutrição',
              'platform' => 'Site Institucional',
              'filters' => ['filter-sites'],
              'cover' => 'assets/img/portfolio/screenshots/romulo-nutri/desktop/01-romulo-nutri-inicio-desktop.png',
              'description' => 'Site institucional para apresentação profissional, planos de acompanhamento nutricional, serviços e contato com a equipe.',
              'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/romulo-nutri/desktop'),
              ],
            ],
            [
              'name' => 'SIGES',
              'title' => 'SIGES — Gestão SEAS',
              'type' => 'Governo',
              'platform' => 'Sistema Web Responsivo',
              'filters' => ['filter-sistemas', 'filter-governo'],
              'cover' => 'assets/img/portfolio/screenshots/SIGES/desktop/01-siges-dashboard-desktop.png',
              'description' => 'Sistema integrado para gestão da Secretaria de Estado da Assistência Social, com transporte, materiais, patrimônio, suporte de informática e relatórios.',
              'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/SIGES/desktop'),
              ],
            ],
            [
              'name' => 'restaurant-system',
              'title' => 'Restaurant System',
              'type' => 'Alimentação',
              'platform' => 'Sistema Web Responsivo',
              'filters' => ['filter-sistemas'],
              'cover' => 'assets/img/portfolio/screenshots/restaurant-system/desktop/02-restaurant-system-atendimento-desktop.png',
              'description' => 'Gestão de restaurantes com atendimento, pedidos, cozinha, produtos, combos, mesas e indicadores operacionais.',
              'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/restaurant-system/desktop'),
              ],
            ],
          ];

          foreach ($portfolioProjects as $project) {
            $modalId = 'portfolioProject' . preg_replace('/[^A-Za-z0-9]/', '', $project['name']);
            $filters = implode(' ', $project['filters']);
            $totalScreens = array_sum(array_map('count', $project['screenshots']));
            ?>
            <div class="col-lg-6 portfolio-item <?php echo htmlspecialchars($filters); ?>">
              <article class="portfolio-project-card">
                <button class="portfolio-project-cover" type="button" data-bs-toggle="modal" data-bs-target="#<?php echo htmlspecialchars($modalId); ?>" aria-label="Ver telas do projeto <?php echo htmlspecialchars($project['title']); ?>">
                  <img src="<?php echo htmlspecialchars($project['cover']); ?>" loading="lazy" alt="Capa do projeto <?php echo htmlspecialchars($project['title']); ?>">
                  <span><?php echo htmlspecialchars($totalScreens); ?> telas</span>
                </button>
                <div class="portfolio-project-body">
                  <div class="portfolio-project-meta">
                    <span><?php echo htmlspecialchars($project['platform']); ?></span>
                    <span><?php echo htmlspecialchars($project['type']); ?></span>
                  </div>
                  <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                  <p><?php echo htmlspecialchars($project['description']); ?></p>
                  <button class="portfolio-project-action" type="button" data-bs-toggle="modal" data-bs-target="#<?php echo htmlspecialchars($modalId); ?>">Ver telas</button>
                </div>
              </article>
            </div>
            <?php
          }
          ?>
        </div>

        <?php foreach ($portfolioProjects as $project) {
          $modalId = 'portfolioProject' . preg_replace('/[^A-Za-z0-9]/', '', $project['name']);
          ?>
          <div class="modal fade portfolio-project-modal" id="<?php echo htmlspecialchars($modalId); ?>" tabindex="-1" aria-labelledby="<?php echo htmlspecialchars($modalId); ?>Label" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
              <div class="modal-content">
                <div class="modal-header">
                  <div>
                    <span class="portfolio-modal-kicker"><?php echo htmlspecialchars($project['platform']); ?> | <?php echo htmlspecialchars($project['type']); ?></span>
                    <h3 class="modal-title" id="<?php echo htmlspecialchars($modalId); ?>Label"><?php echo htmlspecialchars($project['title']); ?></h3>
                  </div>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                  <p class="portfolio-modal-description"><?php echo htmlspecialchars($project['description']); ?></p>
                  <?php foreach ($project['screenshots'] as $groupName => $screenshots) {
                    if (count($screenshots) === 0) {
                      continue;
                    }
                    ?>
                    <div class="portfolio-screenshot-group">
                      <h4><?php echo htmlspecialchars($groupName); ?></h4>
                      <div class="row g-3">
                        <?php foreach ($screenshots as $src) {
                          $screenTitle = $project['title'] . ' - ' . msPortfolioScreenName($src, $project['name']);
                          $isMobileShot = str_contains($src, 'mobile-version') || str_contains($src, 'web-mobile');
                          ?>
                          <div class="<?php echo $isMobileShot ? 'col-6 col-md-4 col-lg-3' : 'col-md-6 col-lg-4'; ?>">
                            <a class="portfolio-screenshot-card portfolio-lightbox <?php echo $isMobileShot ? 'is-mobile-shot' : ''; ?>" href="<?php echo htmlspecialchars($src); ?>" data-gallery="<?php echo htmlspecialchars($project['name']); ?>Gallery" title="<?php echo htmlspecialchars($screenTitle); ?>">
                              <img src="<?php echo htmlspecialchars($src); ?>" loading="lazy" alt="<?php echo htmlspecialchars($screenTitle); ?>">
                              <span><?php echo htmlspecialchars(msPortfolioScreenName($src, $project['name'])); ?></span>
                            </a>
                          </div>
                          <?php
                        } ?>
                      </div>
                    </div>
                    <?php
                  } ?>
                </div>
              </div>
            </div>
          </div>
        <?php } ?>
      </div>
    </section>

    <section id="area-cliente" class="client-area">
      <div class="container">
        <div class="section-title" data-aos="fade-up">
          <h2>Área do Cliente</h2>
          <p>Um espaço preparado para centralizar atendimento, solicitações, acompanhamento de demandas e materiais do seu projeto.</p>
        </div>
        <div class="row gy-4 align-items-stretch">
          <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
            <div class="client-area-card">
              <h3>Painel do cliente em evolução</h3>
              <p>No momento, o acesso é liberado conforme o projeto e a necessidade do cliente. Este espaço pode incluir acompanhamento de chamados, arquivos, cronograma, entregas e histórico de atendimento.</p>
              <div class="client-area-list">
                <span><i class="bi bi-check-circle"></i> Acompanhamento de demandas</span>
                <span><i class="bi bi-check-circle"></i> Compartilhamento de materiais</span>
                <span><i class="bi bi-check-circle"></i> Comunicação centralizada</span>
              </div>
            </div>
          </div>
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="client-area-side">
              <h4>Já é cliente?</h4>
              <p>Entre em contato para receber seu acesso ou solicitar suporte diretamente pelo WhatsApp.</p>
              <a class="btn-client-primary" href="/wpp" target="_blank" rel="noopener" data-track="whatsapp" data-analytics-cta="site_whatsapp_2">Solicitar suporte</a>
              <a class="btn-client-secondary scrollto" href="#contact" data-track="login" data-analytics-cta="site_login_2">Pedir acesso</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="depoimentos" class="testimonials section-bg">
      <div class="container">
        <div class="section-title" data-aos="fade-up">
          <h2>Depoimentos</h2>
          <p>Exemplos de percepções que nossos clientes costumam valorizar no atendimento, na organização e na entrega dos projetos.</p>
        </div>
        <div class="testimonials-slider swiper" data-aos="fade-up" data-aos-delay="200">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="testimonial-item">
                <p><i class="bx bxs-quote-alt-left quote-icon-left"></i>A MS conseguiu traduzir nossa necessidade em uma solução prática, com comunicação clara e organização em cada etapa.<i class="bx bxs-quote-alt-right quote-icon-right"></i></p>
                <h3>Cliente institucional</h3>
                <h4>Projeto de sistema web</h4>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="testimonial-item">
                <p><i class="bx bxs-quote-alt-left quote-icon-left"></i>O atendimento foi rápido, objetivo e muito próximo. Tivemos mais confiança para colocar o projeto em produção.<i class="bx bxs-quote-alt-right quote-icon-right"></i></p>
                <h3>Cliente comercial</h3>
                <h4>Site e presença digital</h4>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="testimonial-item">
                <p><i class="bx bxs-quote-alt-left quote-icon-left"></i>As automações reduziram tarefas repetitivas e melhoraram bastante o controle interno. O ganho de tempo foi perceptível.<i class="bx bxs-quote-alt-right quote-icon-right"></i></p>
                <h3>Cliente operacional</h3>
                <h4>Automação de processos</h4>
              </div>
            </div>
          </div>
          <div class="swiper-pagination"></div>
        </div>
      </div>
    </section>

    <section id="mapa" class="map-section">
      <div class="container">
        <div class="section-title" data-aos="fade-up">
          <h2>Atendimento e localização</h2>
          <p>Atendemos empresas em Manaus e também clientes de forma remota. Abaixo, você pode exibir sua localização institucional no Google Maps.</p>
        </div>
        <div class="map-card" data-aos="fade-up" data-aos-delay="150">
          <iframe title="Mapa de localização da MS Soluções em Tecnologia" src="https://www.google.com/maps?q=Rua%20Mantiqueira%2C%20208%2C%20Reden%C3%A7%C3%A3o%2C%20Manaus%20AM&z=16&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </section>

    

    <section id="cta" class="cta-section">
      <div class="container" data-aos="zoom-in">
        <div class="row align-items-center gy-4">
          <div class="col-lg-8">
            <h3>Vamos transformar sua ideia em uma solução digital profissional?</h3>
            <p>Fale com a MS para receber um atendimento rápido, entender a melhor estratégia e tirar seu projeto do papel.</p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="/wpp" target="_blank" rel="noopener" class="cta-button" data-track="whatsapp" data-analytics-cta="site_whatsapp_3">Chamar no WhatsApp</a>
          </div>
        </div>
      </div>
    </section>

    <section id="contact" class="contact">
      <div class="container">
        <div class="section-title" data-aos="fade-up">
          <h2>Contato</h2>
          <p>Escolha o melhor canal para falar com a MS. Respondemos com agilidade para entender sua necessidade e propor a melhor solução.</p>
        </div>
        <div class="row gy-4">
          <div class="col-lg-6 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="contact-about">
              <h3>MS Soluções em Tecnologia</h3>
              <p>Atendimento com foco em clareza, proximidade e solução. Conte com a gente para estruturar seu site, sistema ou automação.</p>
              <div class="social-links">
                <a href="https://github.com/" class="twitter" target="_blank" rel="noopener" aria-label="GitHub"><i class="bi bi-github"></i></a>
                <a href="https://facebook.com/" class="facebook" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="https://instagram.com/" class="instagram" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="/wpp" class="linkedin" target="_blank" rel="noopener" aria-label="WhatsApp" data-track="whatsapp" data-analytics-cta="site_whatsapp_4"><i class="bi bi-whatsapp"></i></a>
              </div>
            </div>
          </div>
          <div class="col-lg-6 col-md-6 mt-4 mt-md-0" data-aos="fade-up" data-aos-delay="200">
            <div class="info">
              <div>
                <i class="ri-map-pin-line"></i>
                <p>Endereço:<br>Rua Waldir Normando, nº 170, Planalto<br>Manaus / AM - CEP: 69044-236</p>
              </div>
              <div>
                <i class="ri-mail-send-line"></i>
                <p>contato@mstecnologia.dev.br</p>
              </div>
              <div>
                <i class="ri-phone-line"></i>
                <p>+55 (92) 98841-1136</p>
              </div>
            </div>
          </div>
        </div>

        <div class="row gy-4 mt-4">
          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <form action="#" method="post" role="form" class="public-api-form php-email-form" data-endpoint="quote-request">
              <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off">
              <h4>Solicitar orçamento</h4>
              <div class="form-group mt-3">
                <input type="text" name="name" class="form-control" placeholder="Seu nome" required>
              </div>
              <div class="form-group mt-3">
                <input type="email" name="email" class="form-control" placeholder="Seu e-mail" required>
              </div>
              <div class="form-group mt-3">
                <input type="tel" name="phone" class="form-control" placeholder="WhatsApp ou telefone">
              </div>
              <div class="form-group mt-3">
                <input type="text" name="company_name" class="form-control" placeholder="Empresa">
              </div>
              <div class="form-group mt-3">
                <input type="text" name="interest" class="form-control" placeholder="Serviço de interesse" required>
              </div>
              <div class="form-group mt-3">
                <textarea name="message" class="form-control" rows="4" placeholder="Descreva o que você precisa" required></textarea>
              </div>
              <div class="my-3">
                <div class="loading">Enviando...</div>
                <div class="error-message"></div>
                <div class="sent-message">Solicitação recebida. Vamos retornar em breve.</div>
              </div>
              <div class="text-center"><button type="submit">Solicitar orçamento</button></div>
            </form>
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <form action="#" method="post" role="form" class="public-api-form php-email-form" data-endpoint="support-request">
              <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off">
              <h4>Solicitar suporte</h4>
              <div class="form-group mt-3">
                <input type="text" name="name" class="form-control" placeholder="Seu nome" required>
              </div>
              <div class="form-group mt-3">
                <input type="email" name="email" class="form-control" placeholder="Seu e-mail" required>
              </div>
              <div class="form-group mt-3">
                <input type="tel" name="phone" class="form-control" placeholder="WhatsApp ou telefone">
              </div>
              <div class="form-group mt-3">
                <input type="text" name="company_name" class="form-control" placeholder="Empresa">
              </div>
              <div class="form-group mt-3">
                <input type="text" name="subject" class="form-control" placeholder="Assunto" required>
              </div>
              <div class="form-group mt-3">
                <textarea name="message" class="form-control" rows="4" placeholder="Descreva o problema ou solicitação" required></textarea>
              </div>
              <div class="my-3">
                <div class="loading">Enviando...</div>
                <div class="error-message"></div>
                <div class="sent-message">Solicitação de suporte recebida.</div>
              </div>
              <div class="text-center"><button type="submit">Solicitar suporte</button></div>
            </form>
          </div>

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <form action="#" method="post" role="form" class="public-api-form php-email-form" data-endpoint="job-application" enctype="multipart/form-data">
              <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off">
              <h4>Trabalhe conosco</h4>
              <div class="form-group mt-3">
                <input type="text" name="name" class="form-control" placeholder="Seu nome" required>
              </div>
              <div class="form-group mt-3">
                <input type="email" name="email" class="form-control" placeholder="Seu e-mail" required>
              </div>
              <div class="form-group mt-3">
                <input type="tel" name="phone" class="form-control" placeholder="WhatsApp ou telefone">
              </div>
              <div class="form-group mt-3">
                <input type="text" name="position" class="form-control" placeholder="Área ou vaga de interesse">
              </div>
              <div class="form-group mt-3">
                <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx">
              </div>
              <div class="form-group mt-3">
                <textarea name="message" class="form-control" rows="4" placeholder="Conte um pouco sobre você"></textarea>
              </div>
              <div class="my-3">
                <div class="loading">Enviando...</div>
                <div class="error-message"></div>
                <div class="sent-message">Candidatura enviada com sucesso.</div>
              </div>
              <div class="text-center"><button type="submit">Enviar candidatura</button></div>
            </form>
          </div>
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
          <nav class="footer-links text-lg-right text-center pt-2 pt-lg-0">
            <a href="#hero" class="scrollto">Home</a>
            <a href="#about" class="scrollto">Sobre</a>
            <a href="planos.html">Planos</a>
            <a href="politica-privacidade.html">Política de Privacidade</a>
            <a href="politica-de-cookies.html">Política de Cookies</a>
            <a href="termos-de-uso.html">Termos de Uso</a>
            <button type="button" class="ms-cookie-link" data-cookie-manage>Gerenciar cookies</button>
          </nav>
        </div>
      </div>
    </div>
  </footer>

  <a href="/wpp" class="whatsapp-float d-flex align-items-center justify-content-center" target="_blank" rel="noopener" aria-label="Falar no WhatsApp" data-track="whatsapp" data-analytics-cta="site_whatsapp_5"><i class="bi bi-whatsapp"></i></a>
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
  <script>
    window.MS_COOKIE_CONFIG = {
      gaId: 'G-DXHVS5L4ZQ',
      consentVersion: '1.0',
      privacyPolicyUrl: '/politica-privacidade.html',
      cookiePolicyUrl: '/politica-de-cookies.html'
    };
  </script>
  <script src="assets/js/cookies.js"></script>
  <script defer src="assets/js/analytics.js"></script>
</body>
</html>
