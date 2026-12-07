<?php

declare(strict_types=1);

function msPortfolioFiles(string $relativeFolder): array
{
    $siteRoot = dirname(__DIR__);
    $relativeFolder = trim($relativeFolder, '/');
    $files = glob($siteRoot . '/' . $relativeFolder . '/*.png') ?: [];
    natsort($files);

    return array_values(array_map(
        static fn (string $file): string => '/' . $relativeFolder . '/' . basename($file),
        $files
    ));
}

function msPortfolioScreenName(string $src, string $projectId): string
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
        'SGC-CONTRATOS' => 'sgc-contratos-',
        'performance-musical' => 'performance-musical-',
        'portal-viagens' => 'portal-viagens-',
        'sistema-comercial' => 'sistema-comercial-',
        'sistema-eleitoral' => 'sistema-eleitoral-',
        'sorteador-nomes' => 'sorteador-nomes-',
    ];
    $suffixes = ['-desktop', '-web-desktop', '-web-mobile', '-mobile-version', '-mobile'];

    $slug = preg_replace('/^' . preg_quote($prefixes[$projectId] ?? '', '/') . '/', '', (string) $slug);
    $slug = preg_replace('/(' . implode('|', array_map(
        static fn (string $suffix): string => preg_quote($suffix, '/'),
        $suffixes
    )) . ')$/', '', (string) $slug);

    return ucwords(str_replace('-', ' ', (string) $slug));
}

function msPortfolioProjects(): array
{
    return [
        [
            'id' => 'prato_web',
            'title' => 'Prato Web',
            'category' => 'Governo',
            'categories' => ['Sistemas', 'Governo'],
            'platform' => 'Sistema Web Responsivo',
            'technologies' => [],
            'features' => [],
            'cover' => '/assets/img/portfolio/screenshots/prato_web/desktop/02-prato-web-dashboard-desktop.png',
            'shortDescription' => 'Gestão operacional, cadastros, senhas e relatórios do Programa Prato Cheio.',
            'description' => 'Sistema web para gestão operacional, cadastros, senhas, relatórios e fechamento diário do Programa Prato Cheio.',
            'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/prato_web/desktop'),
                'Mobile' => msPortfolioFiles('assets/img/portfolio/screenshots/prato_web/mobile'),
            ],
            'featured' => true,
            'demoUrl' => null,
            'repositoryUrl' => null,
        ],
        [
            'id' => 'API_RELATORIO_PRATO',
            'title' => 'API Relatório Prato',
            'category' => 'Governo',
            'categories' => ['Sistemas', 'Automação', 'Governo'],
            'platform' => 'Dashboard Web Responsivo',
            'technologies' => [],
            'features' => [],
            'cover' => '/assets/img/portfolio/screenshots/API_RELATORIO_PRATO/desktop/02-api-relatorio-prato-dashboard-central-desktop.png',
            'shortDescription' => 'Consolidação de relatórios, indicadores e monitoramento de unidades.',
            'description' => 'Plataforma central para consolidação de relatórios, monitoramento de unidades, status de atualizações e indicadores operacionais.',
            'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/API_RELATORIO_PRATO/desktop'),
                'Mobile' => msPortfolioFiles('assets/img/portfolio/screenshots/API_RELATORIO_PRATO/mobile'),
            ],
            'featured' => true,
            'demoUrl' => null,
            'repositoryUrl' => null,
        ],
        [
            'id' => 'YANOMAMI',
            'title' => 'Yanomami',
            'category' => 'Governo',
            'categories' => ['Sistemas', 'Governo'],
            'platform' => 'Sistema Web Responsivo',
            'technologies' => [],
            'features' => [],
            'cover' => '/assets/img/portfolio/screenshots/YANOMAMI/desktop/02-yanomami-dashboard-desktop.png',
            'shortDescription' => 'Gestão e acompanhamento de informações operacionais do projeto Yanomami.',
            'description' => 'Sistema web desenvolvido para gestão, acompanhamento e organização de informações operacionais do projeto Yanomami.',
            'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/YANOMAMI/desktop'),
                'Mobile' => msPortfolioFiles('assets/img/portfolio/screenshots/YANOMAMI/mobile'),
            ],
            'featured' => true,
            'demoUrl' => null,
            'repositoryUrl' => null,
        ],
        [
            'id' => 'CENAF',
            'title' => 'CENAF',
            'category' => 'Instituto',
            'categories' => ['Sistemas', 'Mobile', 'Instituto'],
            'platform' => 'Sistema Web + Versão Mobile',
            'technologies' => [],
            'features' => [],
            'cover' => '/assets/img/portfolio/screenshots/CENAF/web-desktop/02-cenaf-dashboard-web-desktop.png',
            'shortDescription' => 'Cadastros, carteirinhas, atividades e gestão de beneficiários.',
            'description' => 'Sistema web e mobile para cadastro, carteirinhas, atividades, relatórios e gestão de beneficiários.',
            'screenshots' => [
                'Web Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/CENAF/web-desktop'),
                'Web Mobile' => msPortfolioFiles('assets/img/portfolio/screenshots/CENAF/web-mobile'),
                'Versão Mobile' => msPortfolioFiles('assets/img/portfolio/screenshots/CENAF/mobile-version'),
            ],
            'featured' => false,
            'demoUrl' => null,
            'repositoryUrl' => null,
        ],
        [
            'id' => 'locmotos',
            'title' => 'Locmotos',
            'category' => 'Comércio e Serviços',
            'categories' => ['Sistemas'],
            'platform' => 'Sistema Web Responsivo',
            'technologies' => [],
            'features' => [],
            'cover' => '/assets/img/portfolio/screenshots/locmotos/desktop/01-locmotos-dashboard-desktop.png',
            'shortDescription' => 'Controle de frota, locações, produtos, vendas e financeiro.',
            'description' => 'Gestão de locação de motos e bicicletas, com controle de frota, produtos, vendas, financeiro e relatórios.',
            'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/locmotos/desktop'),
            ],
            'featured' => false,
            'demoUrl' => null,
            'repositoryUrl' => null,
        ],
        [
            'id' => 'romulo-nutri',
            'title' => 'Rômulo Nutri',
            'category' => 'Nutrição',
            'categories' => ['Sites'],
            'platform' => 'Site Institucional',
            'technologies' => [],
            'features' => [],
            'cover' => '/assets/img/portfolio/screenshots/romulo-nutri/desktop/01-romulo-nutri-inicio-desktop.png',
            'shortDescription' => 'Apresentação profissional, planos nutricionais, serviços e contato.',
            'description' => 'Site institucional para apresentação profissional, planos de acompanhamento nutricional, serviços e contato com a equipe.',
            'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/romulo-nutri/desktop'),
            ],
            'featured' => false,
            'demoUrl' => null,
            'repositoryUrl' => null,
        ],
        [
            'id' => 'SIGES',
            'title' => 'SIGES — Gestão SEAS',
            'category' => 'Governo',
            'categories' => ['Sistemas', 'Governo'],
            'platform' => 'Sistema Web Responsivo',
            'technologies' => [],
            'features' => [],
            'cover' => '/assets/img/portfolio/screenshots/SIGES/desktop/01-siges-dashboard-desktop.png',
            'shortDescription' => 'Gestão integrada de transporte, patrimônio, suporte e relatórios.',
            'description' => 'Sistema integrado para gestão da Secretaria de Estado da Assistência Social, com transporte, materiais, patrimônio, suporte de informática e relatórios.',
            'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/SIGES/desktop'),
            ],
            'featured' => false,
            'demoUrl' => null,
            'repositoryUrl' => null,
        ],
        [
            'id' => 'restaurant-system',
            'title' => 'Restaurant System',
            'category' => 'Alimentação',
            'categories' => ['Sistemas'],
            'platform' => 'Sistema Web Responsivo',
            'technologies' => [],
            'features' => [],
            'cover' => '/assets/img/portfolio/screenshots/restaurant-system/desktop/02-restaurant-system-atendimento-desktop.png',
            'shortDescription' => 'Atendimento, pedidos, cozinha, produtos, mesas e indicadores.',
            'description' => 'Gestão de restaurantes com atendimento, pedidos, cozinha, produtos, combos, mesas e indicadores operacionais.',
            'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/restaurant-system/desktop'),
            ],
            'featured' => false,
            'demoUrl' => null,
            'repositoryUrl' => null,
        ],
        [
            'id' => 'SGC-CONTRATOS',
            'title' => 'SGC — Gestão de Contratos',
            'category' => 'Gestão Contratual',
            'categories' => ['Sistemas'],
            'platform' => 'Sistema Web Corporativo',
            'technologies' => ['React', 'TypeScript', 'Material UI', 'Node.js'],
            'features' => [
                'Gestão do ciclo de vida de contratos',
                'Cadastro de fornecedores e unidades',
                'Acompanhamento de pendências, riscos e alertas',
                'Relatórios, fiscalizações e auditoria',
            ],
            'cover' => '/assets/img/portfolio/screenshots/SGC-CONTRATOS/desktop/01-sgc-contratos-dashboard-desktop.png',
            'shortDescription' => 'Gestão corporativa de contratos, fornecedores, unidades, riscos e alertas.',
            'description' => 'Plataforma web corporativa para gestão completa do ciclo de vida contratual, com contratos, fornecedores, unidades, responsáveis, documentos, aditivos, garantias, fiscalizações, pendências, riscos, alertas, relatórios e auditoria.',
            'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/SGC-CONTRATOS/desktop'),
            ],
            'featured' => false,
            'demoUrl' => null,
            'repositoryUrl' => null,
        ],
        [
            'id' => 'performance-musical',
            'title' => 'Performance Musical Competitiva',
            'category' => 'Música e Competição',
            'categories' => ['Sistemas', 'Mobile'],
            'platform' => 'Aplicação Web PWA',
            'technologies' => ['Next.js', 'React', 'Tailwind CSS'],
            'features' => [
                'Cadastro de competidores',
                'Catálogo de músicas',
                'Envio e acompanhamento de performances',
                'Experiência web adaptável para dispositivos móveis',
            ],
            'cover' => '/assets/img/portfolio/screenshots/performance-musical/desktop/01-performance-musical-inicio-desktop.png',
            'shortDescription' => 'Plataforma para competidores, músicas e envio de performances musicais.',
            'description' => 'Plataforma de performance musical competitiva com cadastro de atletas musicais, catálogo de músicas e envio de performances para avaliação.',
            'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/performance-musical/desktop'),
            ],
            'featured' => false,
            'demoUrl' => null,
            'repositoryUrl' => null,
        ],
        [
            'id' => 'portal-viagens',
            'title' => 'Portal Viagens',
            'category' => 'Turismo',
            'categories' => ['Sistemas'],
            'platform' => 'Sistema Web Responsivo',
            'technologies' => ['Vue.js', 'Quasar', 'Laravel', 'SQLite'],
            'features' => [
                'Gestão de empresas e passageiros',
                'Controle de orçamentos e viagens',
                'Acompanhamento financeiro',
                'Dashboard operacional',
            ],
            'cover' => '/assets/img/portfolio/screenshots/portal-viagens/desktop/02-portal-viagens-dashboard-desktop.png',
            'shortDescription' => 'Operação de agências com empresas, passageiros, orçamentos e viagens.',
            'description' => 'Sistema administrativo para gestão operacional de agências de viagens, centralizando empresas, passageiros, orçamentos, viagens, financeiro e indicadores do negócio.',
            'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/portal-viagens/desktop'),
            ],
            'featured' => false,
            'demoUrl' => null,
            'repositoryUrl' => null,
        ],
        [
            'id' => 'sistema-comercial',
            'title' => 'Comercial Pro',
            'category' => 'Alimentação',
            'categories' => ['Sistemas'],
            'platform' => 'Sistema Web Responsivo',
            'technologies' => ['Laravel', 'PHP', 'SQLite', 'Vite'],
            'features' => [
                'Pedidos, PDV e produção por setor',
                'Mesas, comandas, retirada e delivery',
                'Estoque, inventário e fichas técnicas',
                'Caixa, financeiro e relatórios',
            ],
            'cover' => '/assets/img/portfolio/screenshots/sistema-comercial/desktop/02-sistema-comercial-dashboard-desktop.png',
            'shortDescription' => 'Operação completa de restaurantes, do PDV ao estoque e financeiro.',
            'description' => 'Sistema comercial para restaurantes com pedidos, mesas e comandas, delivery, cardápio, fichas técnicas, estoque, compras, caixa, financeiro, relatórios, auditoria e backups.',
            'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/sistema-comercial/desktop'),
            ],
            'featured' => false,
            'demoUrl' => null,
            'repositoryUrl' => null,
        ],
        [
            'id' => 'sistema-eleitoral',
            'title' => 'Conecta — Gestão Eleitoral',
            'category' => 'Gestão Eleitoral',
            'categories' => ['Sistemas'],
            'platform' => 'Sistema Web Responsivo',
            'technologies' => ['Laravel', 'Bootstrap', 'Chart.js', 'Leaflet'],
            'features' => [
                'Gestão de eleitores e lideranças',
                'Zonas, seções e locais de votação',
                'Inteligência territorial e rotas',
                'Editor de colinhas, QR Code e impressão',
            ],
            'cover' => '/assets/img/portfolio/screenshots/sistema-eleitoral/desktop/02-sistema-eleitoral-dashboard-desktop.png',
            'shortDescription' => 'Gestão de eleitores, lideranças, inteligência territorial e colinhas.',
            'description' => 'Sistema administrativo para organizar eleitores, lideranças, escolas, zonas, seções e locais de votação, com inteligência territorial, dashboard, auditoria e editor de colinhas eleitorais.',
            'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/sistema-eleitoral/desktop'),
            ],
            'featured' => false,
            'demoUrl' => null,
            'repositoryUrl' => null,
        ],
        [
            'id' => 'sorteador-nomes',
            'title' => 'Sorteador de Nomes',
            'category' => 'Ferramenta Web',
            'categories' => ['Sites'],
            'platform' => 'Aplicação Web Responsiva',
            'technologies' => ['HTML5', 'CSS3', 'JavaScript'],
            'features' => [
                'Importação e validação de nomes',
                'Sorteio de múltiplos participantes',
                'Histórico por rodada',
                'Backup local sem banco de dados',
            ],
            'cover' => '/assets/img/portfolio/screenshots/sorteador-nomes/desktop/02-sorteador-nomes-resultado-desktop.png',
            'shortDescription' => 'Sorteios rápidos com histórico, rodadas e funcionamento totalmente local.',
            'description' => 'Ferramenta web responsiva para importar listas e realizar sorteios de nomes com múltiplos resultados, histórico de rodadas e backup local, sem cadastro ou banco de dados.',
            'screenshots' => [
                'Desktop' => msPortfolioFiles('assets/img/portfolio/screenshots/sorteador-nomes/desktop'),
            ],
            'featured' => false,
            'demoUrl' => null,
            'repositoryUrl' => null,
        ],
    ];
}

function msPortfolioCategories(array $projects): array
{
    $categories = [];

    foreach ($projects as $project) {
        foreach ($project['categories'] as $category) {
            $categories[$category] = true;
        }
    }

    $preferredOrder = ['Sistemas', 'Sites', 'Mobile', 'Automação', 'Governo', 'Instituto'];

    return array_values(array_filter(
        $preferredOrder,
        static fn (string $category): bool => isset($categories[$category])
    ));
}

function msPortfolioClientData(array $projects): array
{
    return array_map(static function (array $project): array {
        $screenshots = [];

        foreach ($project['screenshots'] as $group => $images) {
            foreach ($images as $src) {
                $screenshots[] = [
                    'src' => $src,
                    'label' => msPortfolioScreenName($src, $project['id']),
                    'group' => $group,
                    'mobile' => str_contains($group, 'Mobile'),
                ];
            }
        }

        return [
            'id' => $project['id'],
            'title' => $project['title'],
            'category' => $project['category'],
            'categories' => $project['categories'],
            'platform' => $project['platform'],
            'technologies' => $project['technologies'],
            'features' => $project['features'],
            'description' => $project['description'],
            'cover' => $project['cover'],
            'screenshots' => $screenshots,
            'demoUrl' => $project['demoUrl'],
            'repositoryUrl' => $project['repositoryUrl'],
        ];
    }, $projects);
}
