const { chromium } = require('playwright-core');
const assert = require('node:assert/strict');

(async () => {
    const browser = await chromium.launch({ channel: 'chrome' });
    try {
        for (const width of [375, 820, 1440]) {
            const page = await browser.newPage({ viewport: { width, height: 900 }, baseURL: 'http://127.0.0.1:8000' });
            for (const path of ['/', '/blogs', '/resume']) {
                const response = await page.goto(path, { waitUntil: 'domcontentloaded' });
                assert.equal(response.status(), 200);
                await page.screenshot({path: 'previews/' + width + (path.slice(1) || 'home') + '.png', fullPage: true});
                assert.ok(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), path + ' overflows at ' + width);
                if (path === '/' && width === 375) {
                    await page.locator('.menu-toggle').click();
                    assert.ok(await page.locator('#navlinks').isVisible());
                    await page.locator('#navlinks a[href="#projects"]').click();
                    assert.ok(await page.locator('#navlinks').isHidden());
                }
                if (path === '/blogs') {
                    await page.locator('#blog-search').fill('authorization');
                    assert.equal(await page.locator('[data-blog-card]:visible').count(), 1);
                    await page.locator('[data-blog-card]:visible a').first().click();
                    await page.waitForURL('**/blogs/*');
                    assert.match(await page.locator('h1').innerText(), /authorization/i);
                }
            }
            await page.close();
        }
    } finally {
        await browser.close();
    }
})().catch(error => { console.error(error); process.exitCode = 1; });
