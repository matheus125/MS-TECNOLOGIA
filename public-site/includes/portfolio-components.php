<?php

declare(strict_types=1);

function msRenderPortfolioCard(array $project): void
{
    $totalScreens = array_sum(array_map('count', $project['screenshots']));
    $searchText = implode(' ', array_filter([
        $project['title'],
        $project['shortDescription'],
        $project['description'],
        $project['platform'],
        $project['category'],
        implode(' ', $project['categories']),
        implode(' ', $project['technologies']),
    ]));
    ?>
    <div class="col-md-6 col-lg-4 portfolio-catalog-item"
         data-project-card
         data-project-id="<?php echo htmlspecialchars($project['id']); ?>"
         data-project-categories="<?php echo htmlspecialchars(implode('|', $project['categories'])); ?>"
         data-project-search="<?php echo htmlspecialchars($searchText); ?>">
      <article class="portfolio-project-card">
        <button class="portfolio-project-cover"
                type="button"
                data-bs-toggle="modal"
                data-bs-target="#portfolioProjectModal"
                data-project-id="<?php echo htmlspecialchars($project['id']); ?>"
                aria-label="Ver detalhes do projeto <?php echo htmlspecialchars($project['title']); ?>">
          <img src="<?php echo htmlspecialchars($project['cover']); ?>"
               loading="lazy"
               width="640"
               height="360"
               alt="Tela do projeto <?php echo htmlspecialchars($project['title']); ?>">
          <span><i class="bi bi-images" aria-hidden="true"></i> <?php echo $totalScreens; ?> telas</span>
        </button>
        <div class="portfolio-project-body">
          <div class="portfolio-project-meta">
            <span><?php echo htmlspecialchars($project['category']); ?></span>
            <span><?php echo htmlspecialchars($project['platform']); ?></span>
          </div>
          <h3><?php echo htmlspecialchars($project['title']); ?></h3>
          <p><?php echo htmlspecialchars($project['shortDescription']); ?></p>
          <?php if ($project['technologies'] !== []) { ?>
            <ul class="portfolio-tech-list" aria-label="Tecnologias">
              <?php foreach (array_slice($project['technologies'], 0, 3) as $technology) { ?>
                <li><?php echo htmlspecialchars($technology); ?></li>
              <?php } ?>
            </ul>
          <?php } ?>
          <button class="portfolio-project-action"
                  type="button"
                  data-bs-toggle="modal"
                  data-bs-target="#portfolioProjectModal"
                  data-project-id="<?php echo htmlspecialchars($project['id']); ?>">
            Ver detalhes <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
          </button>
        </div>
      </article>
    </div>
    <?php
}

function msRenderPortfolioModal(array $projects): void
{
    ?>
    <div class="modal fade portfolio-project-modal"
         id="portfolioProjectModal"
         tabindex="-1"
         aria-labelledby="portfolioProjectModalTitle"
         aria-describedby="portfolioProjectModalDescription"
         aria-hidden="true">
      <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <div>
              <span class="portfolio-modal-kicker" id="portfolioProjectModalKicker"></span>
              <h2 class="modal-title" id="portfolioProjectModalTitle"></h2>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar detalhes do projeto"></button>
          </div>
          <div class="modal-body">
            <div class="row g-4 g-lg-5">
              <div class="col-lg-8">
                <div class="portfolio-gallery" id="portfolioGallery" aria-label="Galeria de telas do projeto">
                  <div class="portfolio-gallery-stage">
                    <img id="portfolioGalleryImage" width="960" height="600" alt="">
                    <button class="portfolio-gallery-control portfolio-gallery-control-prev" type="button" id="portfolioGalleryPrev" aria-label="Imagem anterior">
                      <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button class="portfolio-gallery-control portfolio-gallery-control-next" type="button" id="portfolioGalleryNext" aria-label="Próxima imagem">
                      <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </button>
                    <span class="portfolio-gallery-counter" id="portfolioGalleryCounter" aria-live="polite"></span>
                  </div>
                  <div class="portfolio-gallery-caption">
                    <strong id="portfolioGalleryLabel"></strong>
                    <span id="portfolioGalleryGroup"></span>
                  </div>
                  <div class="portfolio-gallery-thumbs" id="portfolioGalleryThumbs" aria-label="Escolher imagem da galeria"></div>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="portfolio-modal-summary">
                  <p class="portfolio-modal-description" id="portfolioProjectModalDescription"></p>
                  <div class="portfolio-modal-section" id="portfolioModalTechnologies" hidden>
                    <h3>Tecnologias</h3>
                    <ul class="portfolio-modal-tags" id="portfolioModalTechnologyList"></ul>
                  </div>
                  <div class="portfolio-modal-section" id="portfolioModalFeatures" hidden>
                    <h3>Funcionalidades principais</h3>
                    <ul class="portfolio-modal-features" id="portfolioModalFeatureList"></ul>
                  </div>
                  <div class="portfolio-modal-links" id="portfolioModalLinks" hidden>
                    <a href="#" id="portfolioDemoLink" target="_blank" rel="noopener">Ver demonstração <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i></a>
                    <a href="#" id="portfolioRepositoryLink" target="_blank" rel="noopener">Ver repositório <i class="bi bi-github" aria-hidden="true"></i></a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <script id="portfolio-data" type="application/json"><?php echo json_encode(
        msPortfolioClientData($projects),
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
    ); ?></script>
    <?php
}
