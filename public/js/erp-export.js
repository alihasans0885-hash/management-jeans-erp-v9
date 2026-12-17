// Branded Excel (.xlsx with CSV fallback) and Executive PDF (print) exports for every data table.
document.addEventListener('DOMContentLoaded', () => {
  const company = 'Jeans Manufacturing Company Ltd.';
  const tagline = document.querySelector('header p')?.textContent.trim() || 'Industrial Denim Manufacturing & Export ERP';
  const logoSrc = document.querySelector('.erp-brand-logo')?.src || '';

  const loadExcel = () => window.ExcelJS ? Promise.resolve() : new Promise((ok, fail) => {
    const s = document.createElement('script');
    s.src = 'https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.4.0/exceljs.min.js';
    s.onload = ok;
    s.onerror = () => { s.remove(); fail(); };
    document.head.append(s);
  });

  const parseCell = text => {
    const clean = text.replace(/\s+/g, ' ').trim();
    const isCurrency = /^(৳|BDT|\$)\s*/.test(clean);
    const n = clean.replace(/^(৳|BDT|\$)\s*/, '');
    if (/^-?(0|[1-9][\d,]{0,14})(\.\d+)?$/.test(n)) {
      return { val: Number(n.replace(/,/g, '')), isCurrency, raw: clean };
    }
    return { val: clean, isCurrency: false, raw: clean };
  };

  const isSummableCol = header => !/(id|code|sku|no\.?|#|phone|mobile|year|date|time|barcode|lot|batch|status|rate|%)/i.test(header);

  document.querySelectorAll('main table').forEach(table => {
    if (table.closest('form') || !table.tHead) return;
    const title = document.title.split(' – ')[0].split(' - ')[0].trim();

    const extract = () => {
      const head = [...table.tHead.rows[table.tHead.rows.length - 1].cells].map(c => c.innerText.trim());
      const keep = head.map((h, i) => /^(actions?|manage)$/i.test(h) ? -1 : i).filter(i => i >= 0);
      const keptHead = keep.map(i => head[i]);
      const parsedRows = [...table.tBodies]
        .flatMap(b => [...b.rows])
        .filter(r => r.cells.length > 1)
        .map(r => keep.map(i => parseCell(r.cells[i]?.innerText || '')));

      const totals = keptHead.map((h, colIdx) => {
        if (colIdx === 0) return { val: 'TOTAL', isTotal: true };
        if (!isSummableCol(h)) return { val: '', isTotal: true };
        const nums = parsedRows.map(r => r[colIdx]).filter(c => typeof c.val === 'number');
        if (nums.length === 0) return { val: '', isTotal: true };
        const sum = nums.reduce((acc, c) => acc + c.val, 0);
        return { val: Math.round(sum * 100) / 100, isCurrency: nums.some(c => c.isCurrency), isTotal: true };
      });

      return { head: keptHead, rows: parsedRows, totals };
    };

    const downloadCsvFallback = ({ head, rows, totals }) => {
      const esc = v => '"' + String(v ?? '').replace(/"/g, '""') + '"';
      const lines = [
        [company + ' - ' + title].map(esc).join(','),
        ['Generated: ' + new Date().toLocaleString('en-GB')].map(esc).join(','),
        head.map(esc).join(','),
        ...rows.map(r => r.map(c => esc(c.raw)).join(',')),
        totals.map(t => esc(t.val)).join(',')
      ];
      const blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
      const a = document.createElement('a');
      a.href = URL.createObjectURL(blob);
      a.download = title.replace(/[\\/:*?"<>|]+/g, '-') + '.csv';
      a.click();
      setTimeout(() => URL.revokeObjectURL(a.href), 1000);
    };

    const excel = async () => {
      const dataset = extract();
      try {
        await loadExcel();
      } catch {
        downloadCsvFallback(dataset);
        return;
      }

      const { head, rows, totals } = dataset;
      const book = new ExcelJS.Workbook();
      book.creator = company;
      book.created = new Date();

      const sheet = book.addWorksheet('Report', {
        views: [{ state: 'frozen', ySplit: 4 }],
        pageSetup: { orientation: 'landscape', fitToPage: true, fitToWidth: 1, fitToHeight: 0 }
      });

      const r1 = sheet.addRow([company + ' — ' + tagline]);
      r1.font = { size: 15, bold: true, color: { argb: 'FF172A4A' } };
      const r2 = sheet.addRow([title]);
      r2.font = { size: 12, bold: true, color: { argb: 'FF254B85' } };
      const r3 = sheet.addRow(['Generated: ' + new Date().toLocaleString('en-GB') + '   |   Records: ' + rows.length]);
      r3.font = { size: 9, italic: true, color: { argb: 'FF5B6B85' } };

      const header = sheet.addRow(head);
      header.height = 24;
      header.eachCell(c => {
        c.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF172A4A' } };
        c.font = { bold: true, size: 10, color: { argb: 'FFFFFFFF' } };
        c.alignment = { vertical: 'middle', horizontal: 'left' };
        c.border = { bottom: { style: 'medium', color: { argb: 'FFD9902F' } } };
      });
      sheet.autoFilter = { from: { row: 4, column: 1 }, to: { row: 4, column: head.length } };

      rows.forEach((r, n) => {
        const row = sheet.addRow(r.map(c => c.val));
        row.eachCell((c, colNum) => {
          const meta = r[colNum - 1];
          c.border = { bottom: { style: 'thin', color: { argb: 'FFE2E8F0' } } };
          c.alignment = { vertical: 'middle', horizontal: typeof c.value === 'number' ? 'right' : 'left' };
          if (n % 2) c.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFF8FAFC' } };
          if (typeof c.value === 'number') {
            c.numFmt = meta?.isCurrency ? '"৳"#,##0.00' : (Number.isInteger(c.value) ? '#,##0' : '#,##0.00');
          }
        });
      });

      if (rows.length > 0 && totals.some((t, idx) => idx > 0 && t.val !== '')) {
        const totRow = sheet.addRow(totals.map(t => t.val));
        totRow.height = 22;
        totRow.eachCell((c, colNum) => {
          const meta = totals[colNum - 1];
          c.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFEAF0F8' } };
          c.font = { bold: true, color: { argb: 'FF172A4A' } };
          c.border = { top: { style: 'thin', color: { argb: 'FF172A4A' } }, bottom: { style: 'double', color: { argb: 'FF172A4A' } } };
          if (typeof c.value === 'number') {
            c.alignment = { vertical: 'middle', horizontal: 'right' };
            c.numFmt = meta?.isCurrency ? '"৳"#,##0.00' : (Number.isInteger(c.value) ? '#,##0' : '#,##0.00');
          }
        });
      }

      head.forEach((h, i) => {
        const maxLen = Math.max(h.length + 4, ...rows.map(r => String(r[i]?.raw || '').length + 3), String(totals[i]?.val || '').length + 4);
        sheet.getColumn(i + 1).width = Math.min(46, Math.max(12, maxLen));
      });

      const a = document.createElement('a');
      a.href = URL.createObjectURL(new Blob([await book.xlsx.writeBuffer()]));
      a.download = title.replace(/[\\/:*?"<>|]+/g, '-') + '.xlsx';
      a.click();
      setTimeout(() => URL.revokeObjectURL(a.href), 1000);
    };

    const pdf = () => {
      const { head, rows, totals } = extract();
      const sheet = document.createElement('div');
      const el = (tag, text, parent) => { const e = document.createElement(tag); e.textContent = text; parent.append(e); return e; };
      sheet.id = 'erp-report';
      if (logoSrc) {
        const hdr = document.createElement('div');
        hdr.style.cssText = 'display:flex;align-items:center;gap:12px;margin-bottom:6px;';
        const img = document.createElement('img');
        img.src = logoSrc;
        img.style.cssText = 'max-height:42px;width:auto;object-fit:contain;';
        const txt = document.createElement('div');
        el('h1', company, txt);
        el('div', tagline, txt).style.cssText = 'font-size:9pt;color:#475569;';
        hdr.append(img, txt);
        sheet.append(hdr);
      } else {
        el('h1', company + ' — ' + tagline, sheet);
      }
      el('h2', title, sheet);
      el('p', 'Generated: ' + new Date().toLocaleString('en-GB') + '  •  Total Records: ' + rows.length, sheet);

      const t = el('table', '', sheet);
      const top = el('tr', '', el('thead', '', t));
      const body = el('tbody', '', t);
      head.forEach(h => el('th', h, top));

      rows.forEach(r => {
        const tr = el('tr', '', body);
        r.forEach(cell => {
          const td = el('td', cell.raw, tr);
          if (typeof cell.val === 'number') td.style.textAlign = 'right';
        });
      });

      if (rows.length > 0 && totals.some((tot, idx) => idx > 0 && tot.val !== '')) {
        const tfoot = el('tfoot', '', t);
        const tr = el('tr', '', tfoot);
        totals.forEach(tot => {
          const txt = typeof tot.val === 'number'
            ? (tot.isCurrency ? '৳' : '') + tot.val.toLocaleString('en-US', { minimumFractionDigits: Number.isInteger(tot.val) ? 0 : 2, maximumFractionDigits: 2 })
            : tot.val;
          const td = el('td', txt, tr);
          td.style.fontWeight = '700';
          td.style.background = '#EAF0F8';
          if (typeof tot.val === 'number') td.style.textAlign = 'right';
        });
      }

      const sign = el('footer', '', sheet);
      ['Prepared by', 'Checked by', 'Approved by'].forEach(x => el('span', x, sign));
      document.body.append(sheet);
      document.body.classList.add('erp-printing');
      window.addEventListener('afterprint', () => { sheet.remove(); document.body.classList.remove('erp-printing'); }, { once: true });
      window.print();
    };

    const bar = document.createElement('div');
    bar.className = 'erp-tools';
    [['Export Excel (.xlsx)', excel], ['Print / Save PDF', pdf]].forEach(([label, fn]) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.textContent = label;
      b.onclick = fn;
      bar.append(b);
    });
    table.parentElement.before(bar);
  });
});
