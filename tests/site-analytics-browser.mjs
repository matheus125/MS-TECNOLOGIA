import { chromium } from 'playwright'
import { createServer } from 'node:http'
import { readFile } from 'node:fs/promises'
import { resolve, extname } from 'node:path'
import assert from 'node:assert/strict'
import { execFile } from 'node:child_process'
import { promisify } from 'node:util'
const exec = promisify(execFile)

const root = resolve(import.meta.dirname, '..')
const types = { '.html': 'text/html', '.js': 'text/javascript', '.css': 'text/css', '.svg': 'image/svg+xml', '.png': 'image/png', '.woff2': 'font/woff2', '.ico': 'image/x-icon' }
async function serve(directory) {
  const server = createServer(async (req, res) => {
    try {
      const path = resolve(directory, '.' + new URL(req.url, 'http://localhost').pathname.replace(/\/$/, '/index.html'))
      if (!path.startsWith(directory + '/')) throw new Error('Invalid path')
      const body = extname(path) === '.php' ? (await exec('php', [path], { maxBuffer: 2 * 1024 * 1024 })).stdout : await readFile(path)
      res.writeHead(200, { 'Content-Type': (extname(path) === '.php' ? 'text/html' : types[extname(path)]) || 'application/octet-stream' }); res.end(body)
    } catch { res.writeHead(404); res.end() }
  })
  await new Promise(r => server.listen(0, '127.0.0.1', r))
  return { server, url: `http://127.0.0.1:${server.address().port}` }
}
const publicServer = await serve(resolve(root, 'public-site'))
const adminServer = await serve(resolve(root, 'frontend/quasar/dist/spa'))
let browser
let passed = 0
async function check(name, fn) { await fn(); passed++; console.log(`PASS ${name}`) }
try {
  browser = await chromium.launch({ headless: true })
  await check('public: no collection/storage before consent, reject, grant, service, CTA, UTM, revoke', async () => {
    const context = await browser.newContext()
    await context.route('**/*', r => new URL(r.request().url()).hostname === '127.0.0.1' ? r.continue() : r.abort())
    const page = await context.newPage()
    const events = []
    page.on('pageerror', e => console.error('PAGE ERROR', e.message))
    await page.route('**/googletagmanager.com/**', r => r.abort())
    await page.route('**/api/public/analytics/config', r => r.fulfill({ json: { data: { enabled: true, session_timeout: 30, visitor_ttl_days: 90 } } }))
    await page.route('**/api/public/analytics/events', async r => { events.push(r.request().postDataJSON()); await r.fulfill({ status: 202 }) })
    await page.goto(publicServer.url + '/index.html?utm_campaign=lancamento&email=private%40example.com&token=secret', { waitUntil: 'domcontentloaded' })
    await page.waitForSelector('[data-cookie-action="reject"]')
    assert.equal(events.length, 0)
    assert.equal(await page.evaluate(() => localStorage.getItem('ms_analytics_visitor')), null)
    await page.locator('#ms-cookie-banner [data-cookie-action="reject"]').click()
    assert.equal(events.length, 0)
    await page.evaluate(() => window.MSCookies.openPreferences())
    await page.locator('#ms-cookie-modal [data-cookie-action="accept-all"]').click()
    await page.waitForFunction(() => localStorage.getItem('ms_analytics_visitor') !== null)
    await page.waitForTimeout(150)
    assert.equal(events.filter(e => e.event_type === 'page_view').length, 1)
    assert.equal(events[0].utm_campaign, 'lancamento')
    assert.equal(events[0].path, '/index.php')
    assert.ok(!JSON.stringify(events).includes('private@example.com'))
    await page.locator('[data-analytics-service="consultoria"]').scrollIntoViewIfNeeded()
    await page.waitForTimeout(1200)
    assert.ok(events.some(e => e.event_type === 'service_view' && e.service_slug === 'consultoria'))
    await page.evaluate(() => document.querySelector('[data-analytics-cta]').dispatchEvent(new MouseEvent('click', { bubbles: true })))
    await page.waitForTimeout(100)
    assert.ok(events.some(e => e.event_type === 'cta_click'))
    await page.evaluate(() => window.MSAnalytics.track('search', { search_term: 'private@example.com', results_count: 0 }))
    assert.ok(!events.some(e => e.event_type === 'search'))
    await page.evaluate(() => window.MSCookies.openPreferences())
    await page.locator('#ms-cookie-modal [data-cookie-action="reject"]').click()
    assert.equal(await page.evaluate(() => localStorage.getItem('ms_analytics_visitor')), null)
    const count = events.length
    await page.evaluate(() => window.MSAnalytics.track('page_view'))
    assert.equal(events.length, count)
    await context.close()
  })
  await check('public: attribution reaches real form request; browser never submits a conversion event', async () => {
    const context = await browser.newContext()
    await context.route('**/*', r => new URL(r.request().url()).hostname === '127.0.0.1' ? r.continue() : r.abort())
    const page = await context.newPage()
    let body
    const events = []
    await page.route('**/googletagmanager.com/**', r => r.abort())
    await page.route('**/api/public/analytics/config', r => r.fulfill({ json: { data: { enabled: true, session_timeout: 30, visitor_ttl_days: 90 } } }))
    await page.route('**/api/public/analytics/events', r => { events.push(r.request().postDataJSON()); return r.fulfill({ status: 202 }) })
    await page.route('**/api/public/quote-request', r => { body = r.request().postDataJSON(); return r.fulfill({ status: 201, json: { message: 'Recebido', data: { received: true } } }) })
    await page.goto(publicServer.url + '/index.html', { waitUntil: 'domcontentloaded' })
    await page.locator('#ms-cookie-banner [data-cookie-action="accept-all"]').click()
    await page.waitForFunction(() => window.MSAnalytics.context() !== null)
    const form = page.locator('form[data-endpoint="quote-request"]')
    await form.locator('[name="name"]').fill('Visitante Teste')
    await form.locator('[name="email"]').fill('test@example.com')
    await form.locator('[name="interest"]').fill('Consultoria')
    await form.locator('[name="message"]').fill('Preciso de orçamento')
    await form.locator('button[type="submit"]').click()
    await page.waitForTimeout(300)
    assert.ok(body && JSON.parse(body.analytics).consent)
    assert.ok(events.some(e => e.event_type === 'quote_start'))
    assert.ok(!events.some(e => e.event_type.endsWith('_submit')))
    await context.close()
  })
  await check('public: analytics outage does not prevent form submission', async () => {
    const context = await browser.newContext()
    await context.route('**/*', r => new URL(r.request().url()).hostname === '127.0.0.1' ? r.continue() : r.abort())
    const page = await context.newPage()
    let submitted = false
    await page.route('**/googletagmanager.com/**', r => r.abort())
    await page.route('**/api/public/analytics/**', r => r.abort())
    await page.route('**/api/public/quote-request', r => { submitted = true; return r.fulfill({ status: 201, json: { message: 'Recebido' } }) })
    await page.goto(publicServer.url + '/index.html', { waitUntil: 'domcontentloaded' })
    await page.locator('#ms-cookie-banner [data-cookie-action="accept-all"]').click()
    const form = page.locator('form[data-endpoint="quote-request"]')
    await form.locator('[name="name"]').fill('Visitante')
    await form.locator('[name="email"]').fill('test@example.com')
    await form.locator('[name="interest"]').fill('Consultoria')
    await form.locator('[name="message"]').fill('Orçamento')
    await form.locator('button[type="submit"]').click()
    await page.waitForTimeout(200)
    assert.ok(submitted)
    await context.close()
  })
  // Test-only API fixtures exercise frontend states, never shipped to the dashboard.
  const fixture = { overview: { visitors: 2, sessions: 3, views: 5, conversions: 1, conversion_rate: 33.33 }, previous: null, change: {}, traffic: [{ date: '2026-09-21', visitors: 2, sessions: 3 }], pages: [{ path: '/', views: 5, sessions: 3, contacts: 1, quotes: 0, support: 0, conversion_rate: 33.33 }], services: [], sources: [], campaigns: [], devices: [], ctas: [], searches: [], exits: [], funnel: [], journeys: [], insights: [], enabled: true, timezone: 'UTC', generated_at: '2026-09-21T12:00:00Z' }
  await check('admin: dashboard, filters, periods, chart, empty/error/loading, CSV, mobile', async () => {
    const context = await browser.newContext()
    await context.route('**/*', r => new URL(r.request().url()).hostname === '127.0.0.1' ? r.continue() : r.abort())
    const page = await context.newPage()
    let empty = false, fail = false, latestQuery, delay = 0
    const user = { role: 'admin', name: 'Admin Teste', permissions: ['site_analytics.view', 'site_analytics.export'] }
    await page.addInitScript(user => { localStorage.setItem('ms_tecnologia_token', 'test'); localStorage.setItem('ms_tecnologia_user', JSON.stringify(user)) }, user)
    await page.route('**/api/**', async r => {
      const url = new URL(r.request().url())
      if (url.pathname.endsWith('/auth/me')) return r.fulfill({ json: { user, data: user } })
      if (url.pathname.endsWith('/site-analytics/report')) {
        latestQuery = url.searchParams
        if (delay) await new Promise(resolve => setTimeout(resolve, delay))
        if (fail) return r.fulfill({ status: 500, json: { message: 'Falha controlada' } })
        return r.fulfill({ json: { data: empty ? { ...fixture, overview: { visitors: 0, sessions: 0, views: 0, conversions: 0, conversion_rate: null }, pages: [], traffic: [] } : fixture } })
      }
      if (url.pathname.endsWith('/site-analytics/export')) return r.fulfill({ contentType: 'text/csv', body: 'pagina;visualizacoes\n/;5\n' })
      return r.fulfill({ json: { data: [], unread_count: 0 } })
    })
    await page.goto(adminServer.url + '/#/gestao/site-analytics')
    await page.getByText('Visitantes e sessões por dia', { exact: true }).waitFor()
    assert.equal(await page.locator('a[href="#/gestao/site-analytics"]').count(), 1)
    assert.equal(await page.locator('.chart-day').count(), 1)
    await page.locator('.chart-day').hover()
    await page.getByText('2026-09-21: 2 visitantes · 3 sessões').waitFor()
    await page.getByLabel('Período', { exact: true }).click()
    await page.getByRole('option', { name: '7 dias', exact: true }).click()
    await page.getByRole('button', { name: 'Consultar', exact: true }).click()
    await page.waitForTimeout(200)
    assert.equal((new Date(latestQuery.get('to')) - new Date(latestQuery.get('from'))) / 86400000, 6)
    await page.getByLabel('Página (caminho exato)', { exact: true }).fill('/planos.html')
    await page.getByRole('button', { name: 'Consultar', exact: true }).click()
    await page.waitForTimeout(150)
    assert.equal(latestQuery.get('path'), '/planos.html')
    const download = page.waitForEvent('download')
    await page.getByRole('button', { name: 'Exportar páginas (CSV)' }).click()
    assert.equal((await download).suggestedFilename(), 'site-analytics.csv')
    fail = true
    await page.getByRole('button', { name: 'Consultar', exact: true }).click()
    await page.getByRole('alert').waitFor()
    fail = false; empty = true; delay = 500
    await page.getByRole('button', { name: 'Tentar novamente' }).click()
    await page.getByText('Consultando métricas…').waitFor()
    await page.getByText('Ainda não há dados suficientes para este período.', { exact: true }).first().waitFor()
    await page.setViewportSize({ width: 390, height: 844 })
    await page.waitForTimeout(600)
    await page.screenshot({ path: '/tmp/ms-site-analytics-mobile.png' })
    const dimensions = await page.evaluate(() => ({ width: innerWidth, scroll: document.documentElement.scrollWidth, over: [...document.querySelectorAll('main *')].filter(e => e.getBoundingClientRect().right > innerWidth + 1).slice(0, 8).map(e => e.className) }))
    assert.ok(dimensions.scroll <= dimensions.width + 1, JSON.stringify(dimensions))
    await context.close()
  })
  await check('admin: ordinary users and admins without permission have no menu and cannot open route', async () => {
    for (const role of ['cliente', 'funcionario', 'comercial', 'suporte', 'rh', 'admin']) {
      const context = await browser.newContext()
    await context.route('**/*', r => new URL(r.request().url()).hostname === '127.0.0.1' ? r.continue() : r.abort())
      const page = await context.newPage()
      const user = { role, name: 'Restrito', permissions: [] }
      await page.addInitScript(user => { localStorage.setItem('ms_tecnologia_token', 'test'); localStorage.setItem('ms_tecnologia_user', JSON.stringify(user)) }, user)
      await page.route('**/api/**', r => r.fulfill({ json: { user, data: user } }))
      await page.goto(adminServer.url + '/#/gestao/site-analytics')
      await page.waitForURL('**/#/403**')
      assert.equal(await page.locator('a[href="#/gestao/site-analytics"]').count(), 0)
      await context.close()
    }
  })
  console.log(`${passed} browser scenarios passed`)
} finally {
  await browser?.close()
  await Promise.all([new Promise(r => publicServer.server.close(r)), new Promise(r => adminServer.server.close(r))])
}
