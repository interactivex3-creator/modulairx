const fs = require('fs');
const { chromium } = require('/opt/node-tools/node_modules/playwright');
const D = '/home/user/modulairx/drawings/';
(async () => {
  const b = await chromium.launch();
  for (const [svg, png, w] of [['albi-1500-lh-spec.svg','albi-1500-lh-spec.png',3360],
                               ['albi-1500-lh-views.svg','albi-1500-lh-views.png',2400]]) {
    const src = fs.readFileSync(D + svg, 'utf8');
    const p = await b.newPage({ viewport: { width: 1200, height: 900 } });
    await p.setContent(`<html><body style="margin:0;background:#fff">
      <div id="w" style="width:${w}px">${src.replace('<svg ','<svg style="display:block;width:100%;height:auto" ')}</div>
      </body></html>`, { waitUntil: 'load' });
    await p.waitForTimeout(400);
    await p.locator('#w').screenshot({ path: D + png });
    await p.close();
  }
  // PDF: inline the SVG, sized to the A3 sheet. An <img src="file://..."> is
  // blocked inside a setContent page and silently prints a blank sheet.
  const spec = fs.readFileSync(D + 'albi-1500-lh-spec.svg', 'utf8')
      .replace('<svg ', '<svg style="display:block;width:420mm;height:297mm" ');
  const p2 = await b.newPage();
  await p2.setContent(`<html><head><style>@page{size:420mm 297mm;margin:0}
    html,body{margin:0;padding:0;background:#fff}</style></head><body>${spec}</body></html>`,
    { waitUntil: 'load' });
  await p2.waitForTimeout(500);
  await p2.pdf({ path: D + 'albi-1500-lh-spec.pdf', width: '420mm', height: '297mm',
                 printBackground: true, pageRanges: '1' });
  await b.close();
})();
