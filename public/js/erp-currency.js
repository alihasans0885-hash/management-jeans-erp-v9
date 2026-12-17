// Global Live Currency Converter: BDT (৳) <-> USD ($) across all ERP pages
(() => {
  const KEY_CUR = 'jmcl_currency';
  const KEY_RATE = 'jmcl_usd_rate';
  const origText = new WeakMap();
  const splitOrigText = new WeakMap();

  const getCurrency = () => localStorage.getItem(KEY_CUR) || 'BDT';
  const getRate = () => {
    const r = parseFloat(localStorage.getItem(KEY_RATE) || '120');
    return Number.isFinite(r) && r > 0 ? r : 120;
  };

  window.jmclGetCurrency = getCurrency;
  window.jmclGetRate = getRate;
  window.jmclCurrencySymbol = () => (getCurrency() === 'USD' ? '$' : '৳');

  const formatMoney = (bdtAmount) => {
    if (getCurrency() === 'USD') {
      const usd = bdtAmount / getRate();
      return '$' + usd.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
    const isInt = Math.abs(bdtAmount - Math.round(bdtAmount)) < 0.001;
    return '৳' + bdtAmount.toLocaleString('en-US', {
      minimumFractionDigits: isInt ? 0 : 2,
      maximumFractionDigits: 2,
    });
  };

  const pattern = /(?:৳|BDT\s*)\s*(-?\d[\d,]*(?:\.\d+)?)/g;

  const convertNode = (node) => {
    if (!origText.has(node)) {
      if (!pattern.test(node.nodeValue)) return;
      pattern.lastIndex = 0;
      origText.set(node, node.nodeValue);
    }
    const base = origText.get(node);
    if (getCurrency() === 'BDT') {
      if (node.nodeValue !== base) node.nodeValue = base;
      return;
    }
    const rate = getRate();
    node.nodeValue = base.replace(pattern, (_, numStr) => {
      const bdt = parseFloat(numStr.replace(/,/g, ''));
      if (!Number.isFinite(bdt)) return _;
      const usd = bdt / rate;
      return '$' + usd.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    });
  };

  const applyAll = () => {
    const root = document.querySelector('main') || document.body;
    if (!root) return;

    // 1. Handle split currency spans like <span x-text="currencySymbol">৳</span>45,000.00
    root.querySelectorAll('[x-text="currencySymbol"]').forEach((symEl) => {
      const next = symEl.nextSibling;
      if (!next || next.nodeType !== Node.TEXT_NODE) return;
      if (!splitOrigText.has(next)) {
        const m = next.nodeValue.match(/^\s*(-?\d[\d,]*(?:\.\d+)?)/);
        if (!m) return;
        splitOrigText.set(next, next.nodeValue);
      }
      const base = splitOrigText.get(next);
      if (getCurrency() === 'BDT') {
        symEl.textContent = '৳';
        if (next.nodeValue !== base) next.nodeValue = base;
      } else {
        symEl.textContent = '$';
        const rate = getRate();
        next.nodeValue = base.replace(/(-?\d[\d,]*(?:\.\d+)?)/, (_, numStr) => {
          const bdt = parseFloat(numStr.replace(/,/g, ''));
          if (!Number.isFinite(bdt)) return _;
          return (bdt / rate).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        });
      }
    });

    // 2. Handle inline "৳12,345.00" or "BDT 12,345" text nodes
    const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
      acceptNode(n) {
        const tag = n.parentElement?.tagName;
        if (!tag || /^(SCRIPT|STYLE|INPUT|TEXTAREA|SELECT|OPTION|CODE|PRE)$/i.test(tag)) {
          return NodeFilter.FILTER_REJECT;
        }
        return NodeFilter.FILTER_ACCEPT;
      },
    });
    let n;
    while ((n = walker.nextNode())) {
      convertNode(n);
    }
  };

  window.jmclApplyCurrency = () => {
    applyAll();
    window.dispatchEvent(new CustomEvent('currency-changed', {
      detail: { currency: getCurrency(), rate: getRate(), symbol: window.jmclCurrencySymbol() },
    }));
  };

  window.jmclSetCurrency = (cur, rate) => {
    if (cur === 'BDT' || cur === 'USD') localStorage.setItem(KEY_CUR, cur);
    if (rate && parseFloat(rate) > 0) localStorage.setItem(KEY_RATE, String(parseFloat(rate)));
    window.jmclApplyCurrency();
  };

  document.addEventListener('DOMContentLoaded', () => {
    applyAll();
    const root = document.querySelector('main');
    if (root && window.MutationObserver) {
      let timer;
      new MutationObserver(() => {
        clearTimeout(timer);
        timer = setTimeout(applyAll, 60);
      }).observe(root, { childList: true, subtree: true });
    }
  });
})();
