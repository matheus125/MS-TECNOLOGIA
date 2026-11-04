#!/usr/bin/env node

const fs = require('fs/promises')
const path = require('path')

const ROOT_DIR = path.resolve(__dirname, '..')
const CONFIG_PATH = path.join(ROOT_DIR, 'config', 'screenshots.json')
const DEMO_MODE = process.argv.includes('--demo')
const INCLUDE_TABLET = process.argv.includes('--tablet')
const DRY_RUN = process.argv.includes('--dry-run')
const WEB_ONLY = process.argv.includes('--web-only')
const APPEND_MODE = process.argv.includes('--append')
const FULL_PAGE = process.argv.includes('--full-page')
const INDEX_ONLY = process.argv.includes('--index-only')
const MOBILE_VERSION_ONLY = process.argv.includes('--mobile-version-only')
const PROJECT_FILTER = getArgValue('--project')
const SCREEN_FILTER = getArgValue('--screen')
const WAIT_MS = Number(process.env.SCREENSHOT_WAIT_MS || 1200)

const PROJECT_FOLDERS = {
  prato_web: ['desktop', 'mobile'],
  API_RELATORIO_PRATO: ['desktop', 'mobile'],
  CENAF: ['web-desktop', 'web-mobile', 'mobile-version'],
  YANOMAMI: ['desktop', 'mobile']
}

const SENSITIVE_CSS = `
  .sensitive,
  [data-sensitive="true"],
  [data-debug],
  .debug,
  .debugbar,
  .phpdebugbar,
  .toast,
  .notification,
  .alert-danger,
  .alert-error,
  .local-env,
  .environment,
  [class*="debug"],
  [id*="debug"] {
    filter: blur(7px) !important;
  }
  [data-secret],
  [data-token],
  [data-api-key],
  .token,
  .api-key,
  .cpf,
  .cnpj,
  .documento,
  .email-real,
  .telefone-real,
  .valor-financeiro {
    color: transparent !important;
    text-shadow: 0 0 9px rgba(20, 24, 43, .65) !important;
  }
`

main().catch(error => {
  console.error('[screenshots] Falha geral:', error)
  process.exitCode = 1
})

async function main() {
  loadDotEnv()
  const { chromium } = await loadPlaywright()
  const config = await readJson(CONFIG_PATH)
  const outputDir = path.join(ROOT_DIR, config.outputDir || 'portfolio-screenshots')

  await prepareOutput(outputDir)

  if (INDEX_ONLY) {
    const manifest = await readExistingManifest(outputDir)
    const scanned = await scanScreenshots(outputDir)
    if (scanned.length) {
      manifest.screenshots = scanned
      manifest.projects = Array.from(new Set(scanned.map(item => item.project)))
      manifest.errors = []
    }
    await writeManifest(outputDir, manifest)
    await writeIndex(outputDir, manifest)
    console.log(`[screenshots] Índice atualizado: ${outputDir}`)
    return
  }

  if (DRY_RUN) {
    printPlan(config, outputDir)
    return
  }

  const browser = await chromium.launch({
    headless: process.env.SCREENSHOT_HEADLESS !== 'false'
  })

  const manifest = APPEND_MODE
    ? await readExistingManifest(outputDir)
    : {
        generatedAt: new Date().toISOString(),
        demoMode: DEMO_MODE,
        projects: [],
        screenshots: [],
        errors: []
      }

  manifest.generatedAt = new Date().toISOString()
  manifest.demoMode = DEMO_MODE

  const projects = filterProjects(config.projects || {})

  for (const [projectName, project] of Object.entries(projects)) {
    console.log(`[screenshots] Projeto: ${projectName}`)
    if (!manifest.projects.includes(projectName)) {
      manifest.projects.push(projectName)
    }
    await captureProject(browser, config, outputDir, manifest, projectName, resolveProject(projectName, project))
  }

  await browser.close()
  await writeManifest(outputDir, manifest)
  await writeIndex(outputDir, manifest)

  console.log(`[screenshots] Concluído: ${outputDir}`)
}

function printPlan(config, outputDir) {
  console.log(`[screenshots] Dry-run ativo. Nenhum navegador será aberto.`)
  console.log(`[screenshots] Saída: ${outputDir}`)

  const projects = filterProjects(config.projects || {})

  for (const [projectName, projectConfig] of Object.entries(projects)) {
    const project = resolveProject(projectName, projectConfig)
    const credentials = resolveCredentials(projectName, project)
    const credentialStatus = credentials.username && credentials.password
      ? `credenciais: configuradas via ${credentials.source}`
      : 'credenciais: pendentes'

    if (projectName === 'CENAF') {
      console.log(`- ${projectName}: ${project.screens?.length || 0} telas web${WEB_ONLY ? '' : ' desktop/mobile'} (${credentialStatus})`)
      if (!WEB_ONLY) {
        console.log(`- ${projectName}: ${project.mobileScreens?.length || 0} telas mobile-version (${credentialStatus})`)
      }
      continue
    }

    console.log(`- ${projectName}: ${project.screens?.length || 0} telas ${WEB_ONLY ? 'web' : 'desktop/mobile'} (${credentialStatus})`)
  }
}

function filterProjects(projects) {
  if (!PROJECT_FILTER) return projects

  const selected = Object.entries(projects).filter(([name]) => {
    return name.toLowerCase() === PROJECT_FILTER.toLowerCase()
  })

  if (!selected.length) {
    throw new Error(`Projeto não encontrado em config/screenshots.json: ${PROJECT_FILTER}`)
  }

  return Object.fromEntries(selected)
}

function resolveProject(projectName, project) {
  const prefix = envPrefix(projectName)
  const baseUrl = process.env[`${prefix}_BASE_URL`] || project.baseUrl
  const loginUrl = process.env[`${prefix}_LOGIN_URL`] || (project.loginUrl ? project.loginUrl.replace(project.baseUrl, baseUrl) : undefined)
  const mobileUrl = process.env[`${prefix}_MOBILE_URL`] || (project.mobileUrl ? project.mobileUrl.replace(project.baseUrl, baseUrl) : undefined)

  const resolved = {
    ...project,
    baseUrl,
    loginUrl,
    mobileUrl
  }

  if (SCREEN_FILTER) {
    resolved.screens = (resolved.screens || []).filter(screen => {
      return String(screen.name || '').toLowerCase().includes(SCREEN_FILTER.toLowerCase())
    })
    resolved.mobileScreens = (resolved.mobileScreens || []).filter(screen => {
      return String(screen.name || '').toLowerCase().includes(SCREEN_FILTER.toLowerCase())
    })
  }

  return resolved
}

async function loadPlaywright() {
  try {
    return require('playwright')
  } catch (error) {
    console.error('Playwright não está instalado no projeto raiz.')
    console.error('Instale com: npm install')
    console.error('Depois instale os browsers com: npx playwright install chromium')
    throw error
  }
}

function loadDotEnv() {
  const envPath = path.join(ROOT_DIR, '.env')
  try {
    const content = require('fs').readFileSync(envPath, 'utf8')
    for (const line of content.split(/\r?\n/)) {
      const match = line.match(/^\s*([A-Z0-9_]+)\s*=\s*(.*)\s*$/i)
      if (!match || process.env[match[1]]) continue
      process.env[match[1]] = match[2].replace(/^["']|["']$/g, '')
    }
  } catch (error) {
    // .env is optional.
  }
}

async function readJson(file) {
  return JSON.parse(await fs.readFile(file, 'utf8'))
}

async function prepareOutput(outputDir) {
  await fs.mkdir(outputDir, { recursive: true })
  for (const [project, folders] of Object.entries(PROJECT_FOLDERS)) {
    for (const folder of folders) {
      await fs.mkdir(path.join(outputDir, project, folder), { recursive: true })
    }
  }
}

async function captureProject(browser, config, outputDir, manifest, projectName, project) {
  if (projectName === 'CENAF') {
    if (MOBILE_VERSION_ONLY) {
      await captureMobileVersion(browser, config, outputDir, manifest, projectName, project)
      return
    }

    await captureScreenSet(browser, config, outputDir, manifest, projectName, project, {
      folderDesktop: 'web-desktop',
      folderMobile: 'web-mobile',
      labelDesktop: 'web-desktop',
      labelMobile: 'web-mobile',
      baseUrl: project.baseUrl,
      screens: project.screens || []
    })

    if (!WEB_ONLY) {
      await captureMobileVersion(browser, config, outputDir, manifest, projectName, project)
    }
    return
  }

  await captureScreenSet(browser, config, outputDir, manifest, projectName, project, {
    folderDesktop: 'desktop',
    folderMobile: 'mobile',
    labelDesktop: 'desktop',
    labelMobile: 'mobile',
    baseUrl: project.baseUrl,
    screens: project.screens || []
  })
}

async function captureMobileVersion(browser, config, outputDir, manifest, projectName, project) {
  const mobileProject = {
    ...project,
    baseUrl: project.mobileUrl || project.baseUrl,
    loginUrl: joinUrl(project.mobileUrl || project.baseUrl, '/login')
  }

  await captureViewportGroup(browser, config, outputDir, manifest, projectName, mobileProject, {
    viewportName: 'mobile',
    folder: 'mobile-version',
    label: 'mobile-version',
    baseUrl: mobileProject.baseUrl,
    screens: project.mobileScreens || []
  })
}

async function captureScreenSet(browser, config, outputDir, manifest, projectName, project, options) {
  await captureViewportGroup(browser, config, outputDir, manifest, projectName, project, {
    viewportName: 'desktop',
    folder: options.folderDesktop,
    label: options.labelDesktop,
    baseUrl: options.baseUrl,
    screens: options.screens
  })

  if (WEB_ONLY) return

  await captureViewportGroup(browser, config, outputDir, manifest, projectName, project, {
    viewportName: 'mobile',
    folder: options.folderMobile,
    label: options.labelMobile,
    baseUrl: options.baseUrl,
    screens: options.screens
  })

  if (INCLUDE_TABLET) {
    await captureViewportGroup(browser, config, outputDir, manifest, projectName, project, {
      viewportName: 'tablet',
      folder: options.folderMobile,
      label: options.labelMobile.replace('mobile', 'tablet'),
      baseUrl: options.baseUrl,
      screens: options.screens
    })
  }
}

async function captureViewportGroup(browser, config, outputDir, manifest, projectName, project, options) {
  const viewport = config.viewports[options.viewportName]
  const context = await browser.newContext({
    ...(process.env[`${envPrefix(projectName)}_STORAGE_STATE`] ? { storageState: process.env[`${envPrefix(projectName)}_STORAGE_STATE`] } : {}),
    viewport: { width: viewport.width, height: viewport.height },
    isMobile: Boolean(viewport.isMobile),
    deviceScaleFactor: viewport.isMobile ? 2 : 1,
    locale: 'pt-BR',
    timezoneId: 'America/Manaus'
  })

  const page = await context.newPage()
  page.setDefaultTimeout(Number(process.env.SCREENSHOT_TIMEOUT_MS || 15000))

  let loggedIn = Boolean(process.env[`${envPrefix(projectName)}_STORAGE_STATE`])
  let index = 1

  for (const screen of options.screens) {
    const needsAuth = screen.auth !== false
    try {
      if (needsAuth && !loggedIn) {
        loggedIn = await login(page, projectName, project)
      }

      const url = screen.url || joinUrl(options.baseUrl, screen.path || '/')
      await gotoReady(page, url)
      if (needsAuth && /(?:\/|#\/)login(?:[/?#]|$)/.test(page.url())) {
        throw new Error('A tela redirecionou para o login; captura cancelada.')
      }
      await preparePageForScreenshot(page, DEMO_MODE)
      await runScreenActions(page, screen)
      await applyDemoContentMask(page, DEMO_MODE)

      const fileName = filename(index, projectName, screen.name, options.label)
      const fullPath = path.join(outputDir, projectName, options.folder, fileName)
      await page.screenshot({ path: fullPath, fullPage: FULL_PAGE, type: 'png' })

      manifest.screenshots.push({
        project: projectName,
        screen: screen.name,
        viewport: options.label,
        path: relative(outputDir, fullPath),
        url
      })

      console.log(`  ✓ ${projectName}/${options.folder}/${fileName}`)
    } catch (error) {
      const message = `${projectName} ${options.label} ${screen.name}: ${error.message}`
      manifest.errors.push({ project: projectName, viewport: options.label, screen: screen.name, message })
      console.warn(`  ! ${message}`)
    }
    index++
  }

  await context.close()
}

async function login(page, projectName, project) {
  const { username, password } = resolveCredentials(projectName, project)

  if (!project.loginUrl || !username || !password) {
    console.warn(`  ! Login ignorado em ${projectName}: configure ${envPrefix(projectName)}_USER/${envPrefix(projectName)}_PASSWORD no .env.`)
    return false
  }

  await gotoReady(page, project.loginUrl)
  await preparePageForScreenshot(page, DEMO_MODE)

  const userSelector = 'input[type="email"], input[name="email"], input[name="username"], input[name="login"], input[type="text"]'
  const passSelector = 'input[type="password"], input[name="password"], input[name="senha"]'

  if ((await page.locator(userSelector).count()) > 0) {
    await page.locator(userSelector).first().fill(username)
  }
  if ((await page.locator(passSelector).count()) > 0) {
    await page.locator(passSelector).first().fill(password)
  }

  const submit = page.locator('button[type="submit"], input[type="submit"], button:has-text("Entrar"), button:has-text("Login"), button:has-text("Acessar")').first()
  if ((await submit.count()) > 0) {
    await Promise.allSettled([page.waitForLoadState('networkidle'), submit.click()])
  } else {
    await page.keyboard.press('Enter')
    await page.waitForLoadState('networkidle').catch(() => {})
  }

  await page.waitForTimeout(WAIT_MS)
  return true
}

function resolveCredentials(projectName, project) {
  const prefix = envPrefix(projectName)
  const projectUser = process.env[`${prefix}_USER`]
  const projectPassword = process.env[`${prefix}_PASSWORD`]

  if (projectUser || projectPassword) {
    return {
      username: projectUser || '',
      password: projectPassword || '',
      source: `${prefix}_USER/${prefix}_PASSWORD`
    }
  }

  if (process.env.SCREENSHOT_USER || process.env.SCREENSHOT_PASSWORD) {
    return {
      username: process.env.SCREENSHOT_USER || '',
      password: process.env.SCREENSHOT_PASSWORD || '',
      source: 'SCREENSHOT_USER/SCREENSHOT_PASSWORD'
    }
  }

  return {
    username: normalizeCredential(project.username),
    password: normalizeCredential(project.password),
    source: 'config/screenshots.json'
  }
}

function envPrefix(projectName) {
  return String(projectName || '')
    .toUpperCase()
    .replace(/[^A-Z0-9]+/g, '_')
}

function normalizeCredential(value) {
  if (!value || String(value).startsWith('CONFIGURAR_')) return ''
  return String(value)
}

function getArgValue(name) {
  const exact = process.argv.find(arg => arg.startsWith(`${name}=`))
  if (exact) return exact.slice(name.length + 1)

  const index = process.argv.indexOf(name)
  if (index !== -1) return process.argv[index + 1]

  return ''
}

async function gotoReady(page, url) {
  await page.goto(url, { waitUntil: 'domcontentloaded' })
  await page.waitForLoadState('networkidle').catch(() => {})
  await page.waitForTimeout(WAIT_MS)
}

async function preparePageForScreenshot(page, demoMode) {
  await page.addStyleTag({ content: SENSITIVE_CSS })
  if (demoMode) await page.addStyleTag({ content: demoCss() })

  await page.evaluate(() => {
    document.querySelectorAll('.dropdown-menu.show, .modal.show, [aria-expanded="true"]').forEach(element => {
      if (!element.matches('[data-keep-open="true"]')) {
        element.classList.remove('show')
        element.setAttribute('aria-expanded', 'false')
      }
    })
    document.querySelectorAll('.toast, .alert-dismissible, .swal2-container, .modal-backdrop').forEach(element => element.remove())
  })
}

async function applyDemoContentMask(page, demoMode) {
  if (!demoMode) return

  await page.evaluate(() => {
    const replacements = [
      [/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/gi, 'demo@exemplo.com.br'],
      [/\(?\d{2}\)?\s?\d{4,5}[-\s]?\d{4}/g, '(00) 00000-0000'],
      [/\b\d{3}\.?\d{3}\.?\d{3}-?\d{2}\b/g, '000.000.000-00'],
      [/\b\d{2}\.?\d{3}\.?\d{3}\/?\d{4}-?\d{2}\b/g, '00.000.000/0000-00'],
      [/\b\d{8,}\b/g, '00000000'],
      [/Matheus Mota da Silva/g, 'Usuário Demonstração']
    ]

    const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT)
    const nodes = []

    while (walker.nextNode()) {
      nodes.push(walker.currentNode)
    }

    nodes.forEach(node => {
      let value = node.nodeValue
      replacements.forEach(([pattern, replacement]) => {
        value = value.replace(pattern, replacement)
      })
      node.nodeValue = value
    })
  })
}

async function runScreenActions(page, screen) {
  for (const action of screen.actions || []) {
    if (action.scrollTo) {
      await page.locator(action.scrollTo).first().evaluate(element => element.scrollIntoView({ block: 'start', behavior: 'instant' }))
      await page.waitForTimeout(Number(action.afterWait || WAIT_MS))
      continue
    }
    if (action.wait) {
      await page.waitForTimeout(Number(action.wait))
      continue
    }

    if (action.clickText) {
      await page.getByText(action.clickText, { exact: Boolean(action.exact) }).first().click()
      await page.waitForTimeout(Number(action.afterWait || WAIT_MS))
      continue
    }

    if (action.clickRole) {
      await page.getByRole(action.clickRole, { name: action.name }).first().click()
      await page.waitForTimeout(Number(action.afterWait || WAIT_MS))
      continue
    }

    if (action.click) {
      await page.locator(action.click).first().click()
      await page.waitForTimeout(Number(action.afterWait || WAIT_MS))
      continue
    }
  }
}

function demoCss() {
  return `
    input,
    textarea,
    [data-sensitive],
    .cpf,
    .cnpj,
    .email,
    .telefone,
    .endereco,
    .matricula,
    .valor,
    td:nth-child(n+3) {
      filter: blur(5px) !important;
    }
  `
}

function joinUrl(baseUrl, screenPath) {
  if (!screenPath) return baseUrl
  if (/^https?:\/\//i.test(screenPath)) return screenPath
  return `${String(baseUrl).replace(/\/+$/, '')}/${String(screenPath).replace(/^\/+/, '')}`
}

function filename(index, projectName, screenName, viewportLabel) {
  return `${String(index).padStart(2, '0')}-${slug(projectName)}-${slug(screenName)}-${slug(viewportLabel)}.png`
}

function slug(value) {
  return String(value)
    .replace(/_/g, '-')
    .normalize('NFD')
    .replace(/[\u0300-\u036f]/g, '')
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-|-$/g, '')
}

function relative(outputDir, filePath) {
  return path.relative(outputDir, filePath).replace(/\\/g, '/')
}

async function writeManifest(outputDir, manifest) {
  manifest.screenshots = uniqueByPath(manifest.screenshots)
  manifest.screenshots = await existingScreenshots(outputDir, manifest.screenshots)
  manifest.errors = uniqueErrors(manifest.errors)
  await fs.writeFile(path.join(outputDir, 'manifest.json'), JSON.stringify(manifest, null, 2))
}

async function existingScreenshots(outputDir, screenshots) {
  const existing = []
  for (const screenshot of screenshots) {
    try {
      await fs.access(path.join(outputDir, screenshot.path))
      existing.push(screenshot)
    } catch (error) {
      // Ignore stale manifest entries from previous partial runs.
    }
  }
  return existing
}

async function scanScreenshots(outputDir) {
  const files = await walkPng(outputDir)
  return files.map(filePath => {
    const rel = relative(outputDir, filePath)
    const parts = rel.split('/')
    const project = parts[0] || 'geral'
    const viewport = parts[1] || 'desktop'
    const base = path.basename(filePath, '.png')
    const screen = base
      .replace(/^\d+-/, '')
      .replace(new RegExp(`^${slug(project)}-`), '')
      .replace(new RegExp(`-${slug(viewport)}$`), '')

    return {
      project,
      screen,
      viewport,
      path: rel,
      url: ''
    }
  })
}

async function walkPng(dir) {
  const entries = await fs.readdir(dir, { withFileTypes: true })
  const files = []
  for (const entry of entries) {
    const fullPath = path.join(dir, entry.name)
    if (entry.isDirectory()) {
      files.push(...await walkPng(fullPath))
    } else if (entry.isFile() && entry.name.toLowerCase().endsWith('.png')) {
      files.push(fullPath)
    }
  }
  return files.sort()
}

async function readExistingManifest(outputDir) {
  try {
    const manifest = JSON.parse(await fs.readFile(path.join(outputDir, 'manifest.json'), 'utf8'))
    return {
      generatedAt: manifest.generatedAt || new Date().toISOString(),
      demoMode: Boolean(manifest.demoMode),
      projects: Array.isArray(manifest.projects) ? manifest.projects : [],
      screenshots: Array.isArray(manifest.screenshots) ? manifest.screenshots : [],
      errors: Array.isArray(manifest.errors) ? manifest.errors : []
    }
  } catch (error) {
    return {
      generatedAt: new Date().toISOString(),
      demoMode: DEMO_MODE,
      projects: [],
      screenshots: [],
      errors: []
    }
  }
}

function uniqueByPath(items) {
  const map = new Map()
  for (const item of items) {
    map.set(item.path, item)
  }
  return Array.from(map.values()).sort((a, b) => String(a.path).localeCompare(String(b.path)))
}

function uniqueErrors(items) {
  const map = new Map()
  for (const item of items) {
    map.set(`${item.project}|${item.viewport}|${item.screen}|${item.message}`, item)
  }
  return Array.from(map.values())
}

async function writeIndex(outputDir, manifest) {
  const groups = {}
  for (const screenshot of manifest.screenshots) {
    groups[screenshot.project] ||= {}
    groups[screenshot.project][screenshot.viewport] ||= []
    groups[screenshot.project][screenshot.viewport].push(screenshot)
  }

  const body = Object.entries(groups)
    .map(([project, viewports]) => {
      const sections = Object.entries(viewports)
        .map(([viewport, shots]) => {
          const cards = shots
            .map(
              shot => `
              <article class="card">
                <a href="${shot.path}" target="_blank" rel="noopener">
                  <img src="${shot.path}" alt="${shot.project} - ${shot.screen} - ${shot.viewport}">
                </a>
                <div>
                  <strong>${shot.screen}</strong>
                  <span>${shot.viewport}</span>
                </div>
              </article>`
            )
            .join('')
          return `<h3>${viewport}</h3><div class="grid">${cards}</div>`
        })
        .join('')
      return `<section><h2>${project}</h2>${sections}</section>`
    })
    .join('')

  const errors = manifest.errors.length
    ? `<section><h2>Ocorrências</h2><ul>${manifest.errors
        .map(error => `<li><strong>${error.project}</strong> ${error.viewport} ${error.screen}: ${error.message}</li>`)
        .join('')}</ul></section>`
    : ''

  const html = `<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Portfólio - Screenshots MS Soluções em Tecnologia</title>
  <style>
    body{margin:0;font-family:Inter,Arial,sans-serif;background:#f6f8fc;color:#1f2937}
    header{padding:32px 40px;background:#111827;color:#fff}
    main{padding:32px 40px}
    h1,h2,h3{margin:0 0 16px}
    section{margin-bottom:40px}
    .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:18px}
    .card{overflow:hidden;background:#fff;border:1px solid #e5e7eb;border-radius:12px;box-shadow:0 12px 35px rgba(15,23,42,.08)}
    .card img{display:block;width:100%;height:220px;object-fit:cover;object-position:top}
    .card div{display:flex;justify-content:space-between;gap:12px;padding:14px 16px}
    .card span{color:#64748b}
    li{margin-bottom:8px}
  </style>
</head>
<body>
  <header>
    <h1>Portfólio - Screenshots</h1>
    <p>Gerado em ${manifest.generatedAt}${manifest.demoMode ? ' · modo demo ativo' : ''}</p>
  </header>
  <main>${body || '<p>Nenhuma captura gerada ainda.</p>'}${errors}</main>
</body>
</html>`

  await fs.writeFile(path.join(outputDir, 'index.html'), html)
}
