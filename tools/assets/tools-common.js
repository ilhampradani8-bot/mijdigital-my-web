/**
 * MIJ Digital Client-Side Tools: Shared Utilities
 * 100% browser-side parsing, formatting, CSV/Excel export & lead unlock helper.
 */
window.MIJTools = (() => {
    const LEAD_STORAGE_KEY = 'mij_tools_unlocked_email';

    function getUnlockedEmail() {
        try {
            return localStorage.getItem(LEAD_STORAGE_KEY) || '';
        } catch {
            return '';
        }
    }

    function saveUnlockedEmail(email, toolSlug) {
        const clean = String(email || '').trim().toLowerCase();
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(clean)) return false;
        try {
            localStorage.setItem(LEAD_STORAGE_KEY, clean);
        } catch {}
        // Non-blocking lead log (never blocks user download if offline/static)
        try {
            fetch('/tools/capture-lead.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email: clean, tool: toolSlug || 'unknown', ts: new Date().toISOString() })
            }).catch(() => {});
        } catch {}
        return true;
    }

    function parseAmount(val) {
        if (typeof val === 'number') return Number.isFinite(val) ? val : 0;
        if (val === null || val === undefined) return 0;
        let s = String(val).trim();
        if (!s || s === '-' || s === '--') return 0;
        let neg = false;
        if (/^\(.*\)$/.test(s)) {
            neg = true;
            s = s.slice(1, -1);
        }
        if (/\bDR\b/i.test(s) && !/\bCR\b/i.test(s)) {
            neg = true;
        }
        s = s.replace(/RM|MYR|SGD|USD|DR|CR|\s/gi, '').replace(/,/g, '');
        const num = parseFloat(s);
        if (!Number.isFinite(num)) return 0;
        return neg ? -Math.abs(num) : num;
    }

    function formatRM(num) {
        const n = Number(num) || 0;
        return 'RM ' + n.toLocaleString('en-MY', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    const MONTHS = {
        jan: '01', feb: '02', mar: '03', apr: '04', may: '05', jun: '06',
        jul: '07', aug: '08', sep: '09', oct: '10', nov: '11', dec: '12'
    };

    function normalizeDateMY(raw) {
        if (raw === null || raw === undefined) return '';
        if (typeof raw === 'number' && raw > 25000 && raw < 80000) {
            // Excel serial date
            const utc = new Date(Math.round((raw - 25569) * 86400 * 1000));
            const dd = String(utc.getUTCDate()).padStart(2, '0');
            const mm = String(utc.getUTCMonth() + 1).padStart(2, '0');
            const yyyy = utc.getUTCFullYear();
            return `${dd}/${mm}/${yyyy}`;
        }
        const s = String(raw).trim().split(/\s+/)[0];
        if (!s) return '';
        // YYYY-MM-DD or YYYY/MM/DD
        let m = s.match(/^(\d{4})[-/](\d{1,2})[-/](\d{1,2})$/);
        if (m) return `${m[3].padStart(2, '0')}/${m[2].padStart(2, '0')}/${m[1]}`;
        // DD/MM/YYYY or DD-MM-YYYY or DD.MM.YYYY
        m = s.match(/^(\d{1,2})[-/.](\d{1,2})[-/.](\d{2,4})$/);
        if (m) {
            const yr = m[3].length === 2 ? '20' + m[3] : m[3];
            return `${m[1].padStart(2, '0')}/${m[2].padStart(2, '0')}/${yr}`;
        }
        // DD-MMM-YYYY or DD MMM YY
        m = String(raw).trim().match(/^(\d{1,2})[-/\s]([A-Za-z]{3})[-/\s](\d{2,4})/);
        if (m) {
            const mo = MONTHS[m[2].toLowerCase()];
            if (mo) {
                const yr = m[3].length === 2 ? '20' + m[3] : m[3];
                return `${m[1].padStart(2, '0')}/${mo}/${yr}`;
            }
        }
        return s;
    }

    function parseDateToTimestamp(ddmmyyyy) {
        const m = String(ddmmyyyy || '').match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
        if (!m) return null;
        return Date.UTC(Number(m[3]), Number(m[2]) - 1, Number(m[1]));
    }

    function parseCSVText(text) {
        const rows = [];
        let row = [];
        let cur = '';
        let inQuotes = false;
        const clean = String(text || '').replace(/^\uFEFF/, '');
        for (let i = 0; i < clean.length; i++) {
            const ch = clean[i];
            const next = clean[i + 1];
            if (inQuotes) {
                if (ch === '"' && next === '"') {
                    cur += '"';
                    i++;
                } else if (ch === '"') {
                    inQuotes = false;
                } else {
                    cur += ch;
                }
            } else {
                if (ch === '"') {
                    inQuotes = true;
                } else if (ch === ',') {
                    row.push(cur.trim());
                    cur = '';
                } else if (ch === '\r' && next === '\n') {
                    row.push(cur.trim());
                    rows.push(row);
                    row = [];
                    cur = '';
                    i++;
                } else if (ch === '\n' || ch === '\r') {
                    row.push(cur.trim());
                    rows.push(row);
                    row = [];
                    cur = '';
                } else {
                    cur += ch;
                }
            }
        }
        if (cur.length > 0 || row.length > 0) {
            row.push(cur.trim());
            rows.push(row);
        }
        return rows.filter(r => r.some(cell => String(cell).trim() !== ''));
    }

    async function readSpreadsheetOrCSV(file) {
        const name = (file.name || '').toLowerCase();
        if (name.endsWith('.csv') || name.endsWith('.txt')) {
            const text = await file.text();
            return parseCSVText(text);
        }
        if (typeof XLSX === 'undefined') {
            throw new Error('Library XLSX belum dimuatkan. Sila muat semula halaman.');
        }
        const buf = await file.arrayBuffer();
        const wb = XLSX.read(buf, { type: 'array' });
        const firstSheet = wb.Sheets[wb.SheetNames[0]];
        const rows = XLSX.utils.sheet_to_json(firstSheet, { header: 1, defval: '' });
        return rows.filter(r => Array.isArray(r) && r.some(c => String(c).trim() !== ''));
    }

    function downloadCSV(filename, headers, rows) {
        const escapeCell = (v) => {
            const s = String(v === null || v === undefined ? '' : v);
            return /[",\n\r]/.test(s) ? '"' + s.replace(/"/g, '""') + '"' : s;
        };
        const lines = [headers.map(escapeCell).join(',')];
        for (const r of rows) {
            lines.push(r.map(escapeCell).join(','));
        }
        const blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
        triggerDownload(blob, filename);
    }

    function downloadXLSX(filename, sheets) {
        if (typeof XLSX === 'undefined') {
            throw new Error('Library XLSX belum dimuatkan.');
        }
        const wb = XLSX.utils.book_new();
        for (const s of sheets) {
            const aoa = [s.headers, ...s.rows];
            const ws = XLSX.utils.aoa_to_sheet(aoa);
            XLSX.utils.book_append_sheet(wb, ws, (s.name || 'Sheet1').slice(0, 31));
        }
        const out = XLSX.write(wb, { bookType: 'xlsx', type: 'array' });
        const blob = new Blob([out], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
        triggerDownload(blob, filename);
    }

    function triggerDownload(blob, filename) {
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(() => URL.revokeObjectURL(url), 1500);
    }

    function waLink(message) {
        return 'https://wa.me/601155886905?text=' + encodeURIComponent(message);
    }

    return {
        getUnlockedEmail,
        saveUnlockedEmail,
        parseAmount,
        formatRM,
        normalizeDateMY,
        parseDateToTimestamp,
        parseCSVText,
        readSpreadsheetOrCSV,
        downloadCSV,
        downloadXLSX,
        triggerDownload,
        waLink
    };
})();
