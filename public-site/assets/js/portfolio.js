(function () {
  'use strict';

  const dataElement = document.getElementById('portfolio-data');
  const modalElement = document.getElementById('portfolioProjectModal');

  if (!dataElement || !modalElement) return;

  let projects = [];

  try {
    projects = JSON.parse(dataElement.textContent || '[]');
  } catch (error) {
    console.error('Não foi possível carregar os dados do portfólio.', error);
    return;
  }

  const projectsById = new Map(projects.map((project) => [project.id, project]));
  const normalize = (value) => String(value || '')
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .toLowerCase()
    .trim();

  const searchInput = document.getElementById('portfolioSearch');
  const clearButton = document.getElementById('portfolioClearFilters');
  const resultCount = document.getElementById('portfolioResultCount');
  const emptyState = document.getElementById('portfolioEmptyState');
  const filterButtons = Array.from(document.querySelectorAll('[data-portfolio-filter]'));
  const projectCards = Array.from(document.querySelectorAll('[data-project-card]'));
  let activeCategory = 'Todos';

  function applyCatalogFilters() {
    if (!projectCards.length) return;

    const term = normalize(searchInput ? searchInput.value : '');
    let visibleCount = 0;

    projectCards.forEach((card) => {
      const categories = (card.dataset.projectCategories || '').split('|');
      const categoryMatches = activeCategory === 'Todos' || categories.includes(activeCategory);
      const searchMatches = !term || normalize(card.dataset.projectSearch).includes(term);
      const visible = categoryMatches && searchMatches;

      card.hidden = !visible;
      if (visible) visibleCount += 1;
    });

    if (resultCount) {
      resultCount.textContent = `${visibleCount} ${visibleCount === 1 ? 'projeto encontrado' : 'projetos encontrados'}`;
    }

    if (emptyState) emptyState.hidden = visibleCount !== 0;
    if (clearButton) clearButton.disabled = activeCategory === 'Todos' && !term;
  }

  filterButtons.forEach((button) => {
    button.addEventListener('click', () => {
      activeCategory = button.dataset.portfolioFilter || 'Todos';
      filterButtons.forEach((item) => {
        const selected = item === button;
        item.classList.toggle('is-active', selected);
        item.setAttribute('aria-pressed', selected ? 'true' : 'false');
      });
      applyCatalogFilters();
    });
  });

  if (searchInput) searchInput.addEventListener('input', applyCatalogFilters);

  if (clearButton) {
    clearButton.addEventListener('click', () => {
      activeCategory = 'Todos';
      if (searchInput) {
        searchInput.value = '';
        searchInput.focus();
      }
      filterButtons.forEach((button) => {
        const selected = button.dataset.portfolioFilter === 'Todos';
        button.classList.toggle('is-active', selected);
        button.setAttribute('aria-pressed', selected ? 'true' : 'false');
      });
      applyCatalogFilters();
    });

    document.querySelectorAll('[data-portfolio-clear]').forEach((button) => {
      button.addEventListener('click', () => clearButton.click());
    });
  }

  applyCatalogFilters();

  const modalTitle = document.getElementById('portfolioProjectModalTitle');
  const modalKicker = document.getElementById('portfolioProjectModalKicker');
  const modalDescription = document.getElementById('portfolioProjectModalDescription');
  const technologySection = document.getElementById('portfolioModalTechnologies');
  const technologyList = document.getElementById('portfolioModalTechnologyList');
  const featureSection = document.getElementById('portfolioModalFeatures');
  const featureList = document.getElementById('portfolioModalFeatureList');
  const linksSection = document.getElementById('portfolioModalLinks');
  const demoLink = document.getElementById('portfolioDemoLink');
  const repositoryLink = document.getElementById('portfolioRepositoryLink');
  const gallery = document.getElementById('portfolioGallery');
  const galleryImage = document.getElementById('portfolioGalleryImage');
  const galleryPrev = document.getElementById('portfolioGalleryPrev');
  const galleryNext = document.getElementById('portfolioGalleryNext');
  const galleryCounter = document.getElementById('portfolioGalleryCounter');
  const galleryLabel = document.getElementById('portfolioGalleryLabel');
  const galleryGroup = document.getElementById('portfolioGalleryGroup');
  const galleryThumbs = document.getElementById('portfolioGalleryThumbs');
  let activeProject = null;
  let activeImageIndex = 0;
  let touchStartX = 0;
  let modalTrigger = null;
  let thumbnailObserver = null;

  function fillList(list, values) {
    list.replaceChildren();
    values.forEach((value) => {
      const item = document.createElement('li');
      item.textContent = value;
      list.appendChild(item);
    });
  }

  function configureLink(link, url) {
    link.hidden = !url;
    if (url) link.href = url;
    else link.removeAttribute('href');
  }

  function selectGalleryImage(index) {
    if (!activeProject || !activeProject.screenshots.length) return;

    const total = activeProject.screenshots.length;
    activeImageIndex = (index + total) % total;
    const image = activeProject.screenshots[activeImageIndex];

    galleryImage.src = image.src;
    galleryImage.alt = `${activeProject.title} — ${image.label}`;
    gallery.classList.toggle('is-mobile-image', Boolean(image.mobile));
    galleryCounter.textContent = `${activeImageIndex + 1} de ${total}`;
    galleryLabel.textContent = image.label;
    galleryGroup.textContent = image.group;
    galleryPrev.disabled = total < 2;
    galleryNext.disabled = total < 2;

    Array.from(galleryThumbs.children).forEach((thumb, thumbIndex) => {
      const selected = thumbIndex === activeImageIndex;
      thumb.classList.toggle('is-active', selected);
      if (selected) thumb.setAttribute('aria-current', 'true');
      else thumb.removeAttribute('aria-current');

      if (selected) {
        const thumbnail = thumb.querySelector('img[data-src]');
        if (thumbnail && !thumbnail.src) thumbnail.src = thumbnail.dataset.src;
      }
    });
  }

  function buildGallery(project) {
    const screenshots = project.screenshots.length ? project.screenshots : [{
      src: project.cover,
      label: 'Imagem de capa',
      group: 'Projeto',
      mobile: false
    }];

    activeProject = { ...project, screenshots };
    galleryThumbs.replaceChildren();
    if (thumbnailObserver) thumbnailObserver.disconnect();

    if ('IntersectionObserver' in window) {
      thumbnailObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.src = entry.target.dataset.src;
          observer.unobserve(entry.target);
        });
      }, { root: galleryThumbs, rootMargin: '0px 90px' });
    }

    screenshots.forEach((image, index) => {
      const button = document.createElement('button');
      const thumbnail = document.createElement('img');

      button.type = 'button';
      button.className = 'portfolio-gallery-thumb';
      button.setAttribute('aria-label', `Ver imagem ${index + 1}: ${image.label}`);
      button.addEventListener('click', () => selectGalleryImage(index));

      thumbnail.dataset.src = image.src;
      thumbnail.alt = '';
      thumbnail.loading = 'lazy';
      thumbnail.width = 112;
      thumbnail.height = 72;
      button.appendChild(thumbnail);
      galleryThumbs.appendChild(button);
      if (thumbnailObserver) thumbnailObserver.observe(thumbnail);
      else if (index < 5) thumbnail.src = image.src;
    });

    selectGalleryImage(0);
  }

  function renderProject(project) {
    modalTitle.textContent = project.title;
    modalKicker.textContent = `${project.platform} · ${project.category}`;
    modalDescription.textContent = project.description;

    technologySection.hidden = project.technologies.length === 0;
    fillList(technologyList, project.technologies);

    featureSection.hidden = project.features.length === 0;
    fillList(featureList, project.features);

    configureLink(demoLink, project.demoUrl);
    configureLink(repositoryLink, project.repositoryUrl);
    linksSection.hidden = !project.demoUrl && !project.repositoryUrl;

    buildGallery(project);
  }

  modalElement.addEventListener('show.bs.modal', (event) => {
    const trigger = event.relatedTarget;
    modalTrigger = trigger || document.activeElement;
    const project = trigger ? projectsById.get(trigger.dataset.projectId) : null;
    if (project) renderProject(project);
  });

  modalElement.addEventListener('shown.bs.modal', () => {
    const closeButton = modalElement.querySelector('.btn-close');
    if (closeButton) closeButton.focus();
  });

  modalElement.addEventListener('hidden.bs.modal', () => {
    galleryImage.removeAttribute('src');
    galleryImage.alt = '';
    galleryThumbs.replaceChildren();
    if (thumbnailObserver) thumbnailObserver.disconnect();
    activeProject = null;
    if (modalTrigger && typeof modalTrigger.focus === 'function') {
      window.requestAnimationFrame(() => modalTrigger.focus());
    }
  });

  galleryPrev.addEventListener('click', () => selectGalleryImage(activeImageIndex - 1));
  galleryNext.addEventListener('click', () => selectGalleryImage(activeImageIndex + 1));

  modalElement.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowLeft') selectGalleryImage(activeImageIndex - 1);
    if (event.key === 'ArrowRight') selectGalleryImage(activeImageIndex + 1);
  });

  gallery.addEventListener('touchstart', (event) => {
    touchStartX = event.changedTouches[0].clientX;
  }, { passive: true });

  gallery.addEventListener('touchend', (event) => {
    const distance = event.changedTouches[0].clientX - touchStartX;
    if (Math.abs(distance) < 50) return;
    selectGalleryImage(activeImageIndex + (distance < 0 ? 1 : -1));
  }, { passive: true });
})();
