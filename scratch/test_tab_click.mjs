import http from 'http';

// 1. Get list of targets
const res = await fetch('http://127.0.0.1:9222/json');
const targets = await res.json();
const target = targets.find(t => t.url.includes('mediumturquoise-dog-510606'));
if (!target) {
  console.error("Target not found!");
  process.exit(1);
}

console.log("Found target:", target.title, target.webSocketDebuggerUrl);

const ws = new WebSocket(target.webSocketDebuggerUrl);

let msgId = 1;
const callbacks = new Map();

ws.onmessage = (event) => {
  const data = JSON.parse(event.data);
  if (data.id && callbacks.has(data.id)) {
    callbacks.get(data.id)(data);
    callbacks.delete(data.id);
  }
  if (data.method === 'Runtime.consoleAPICalled') {
    console.log('[BROWSER CONSOLE]', data.params.type, data.params.args.map(a => a.value || a.description).join(' '));
  }
  if (data.method === 'Runtime.exceptionThrown') {
    console.error('[BROWSER EXCEPTION]', data.params.exceptionDetails.text, data.params.exceptionDetails.exception?.description);
  }
};

function send(method, params = {}) {
  return new Promise((resolve) => {
    const id = msgId++;
    callbacks.set(id, resolve);
    ws.send(JSON.stringify({ id, method, params }));
  });
}

ws.onopen = async () => {
  console.log("Connected to Chrome via WebSocket.");
  await send('Runtime.enable');
  await send('Page.enable');

  // Check initial active tab
  let evalRes = await send('Runtime.evaluate', {
    expression: `
      (() => {
        const active = document.querySelector('#examTabs .active');
        return {
          activeId: active ? active.id : null,
          activeText: active ? active.textContent : null,
          allTabs: Array.from(document.querySelectorAll('#examTabs button')).map(b => ({
            id: b.id,
            text: b.textContent,
            classes: b.className
          }))
        };
      })()
    `,
    returnByValue: true
  });
  console.log("Initial state:", JSON.stringify(evalRes.result.value, null, 2));

  // Now trigger switchExamMode('upsc')
  console.log("\nCalling switchExamMode('upsc')...");
  let clickRes = await send('Runtime.evaluate', {
    expression: `
      (() => {
        try {
          const btn = document.getElementById('tab-upsc');
          btn.click();
          const active = document.querySelector('#examTabs .active');
          const banner = document.getElementById('streamFeedbackBanner');
          return {
            success: true,
            activeId: active ? active.id : null,
            activeClasses: active ? active.className : null,
            bannerHidden: banner ? banner.classList.contains('hidden') : null,
            bannerTitle: document.getElementById('streamFeedbackTitle')?.textContent,
            headline: document.getElementById('modeHeadline')?.textContent
          };
        } catch(e) {
          return { error: e.toString(), stack: e.stack };
        }
      })()
    `,
    returnByValue: true
  });
  console.log("After clicking tab-upsc:", JSON.stringify(clickRes.result.value, null, 2));

  // Also check getComputedStyle for tab-upsc vs tab-all
  let styleRes = await send('Runtime.evaluate', {
    expression: `
      (() => {
        const upsc = document.getElementById('tab-upsc');
        const all = document.getElementById('tab-all');
        const sU = window.getComputedStyle(upsc);
        const sA = window.getComputedStyle(all);
        return {
          upsc: { bg: sU.backgroundColor, color: sU.color, border: sU.border },
          all: { bg: sA.backgroundColor, color: sA.color, border: sA.border }
        };
      })()
    `,
    returnByValue: true
  });
  console.log("Computed styles:", JSON.stringify(styleRes.result.value, null, 2));

  ws.close();
  process.exit(0);
};
