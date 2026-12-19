const $ = selector => document.querySelector(selector);
const tabs = [...document.querySelectorAll('[role="tab"]')];

function activateTab(tab) {
    tabs.forEach(item => {
        const selected = item === tab;
        item.setAttribute('aria-selected', String(selected));
        item.tabIndex = selected ? 0 : -1;
        document.getElementById(item.getAttribute('aria-controls')).hidden = !selected;
    });
}
tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => activateTab(tab));
    tab.addEventListener('keydown', event => {
        let next;
        if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
        else if (event.key === 'ArrowLeft') next = (index + tabs.length - 1) % tabs.length;
        else if (event.key === 'Home') next = 0;
        else if (event.key === 'End') next = tabs.length - 1;
        else return;
        event.preventDefault();
        activateTab(tabs[next]);
        tabs[next].focus();
    });
});

function parseCsv(text) {
    text = text.replace(/^\uFEFF/, '');
    const rows = [];
    let row = [], cell = '', quoted = false;
    function endRow() {
        row.push(cell.trim());
        if (row.some(Boolean)) rows.push(row);
        row = [];
        cell = '';
    }
    for (let i = 0; i < text.length; i++) {
        const char = text[i];
        if (char === '"') {
            if (quoted && text[i + 1] === '"') { cell += '"'; i++; }
            else quoted = !quoted;
        } else if (char === ',' && !quoted) { row.push(cell.trim()); cell = ''; }
        else if ((char === '\n' || char === '\r') && !quoted) {
            if (char === '\r' && text[i + 1] === '\n') i++;
            endRow();
        } else cell += char;
    }
    if (quoted) throw Error('Tanda kutip CSV belum ditutup.');
    endRow();
    const headers = rows.shift();
    if (!headers || headers.some(h => !h) || new Set(headers).size !== headers.length || rows.length < 2)
        throw Error('CSV perlu nama kolom unik dan minimal dua baris pemain.');
    return { headers, rows };
}

let csv = null;
const fileInput = $('#csvFile');
const zone = $('#uploadZone');
function options(select, values) {
    select.replaceChildren(...values.map((value, index) => new Option(value, index)));
}
function updatePlayers() {
    const column = Number($('#playerCol').value);
    const names = csv.rows.map((row, index) => (index + 1) + '. ' + (row[column] || 'Tanpa nama'));
    options($('#playerOne'), names);
    options($('#playerTwo'), names);
    $('#playerTwo').selectedIndex = 1;
}
async function loadFile(file) {
    if (!file) return;
    csv = null;
    $('#csvConfig').hidden = true;
    $('#csvError').textContent = '';
    $('#fileStatus').textContent = 'Membaca CSV…';
    try {
        if (file.size > 15 * 1024 * 1024) throw Error('Ukuran file maksimal 15 MB.');
        csv = parseCsv(await file.text());
        options($('#playerCol'), csv.headers);
        options($('#numCol'), csv.headers);
        options($('#denCol'), csv.headers);
        const name = csv.headers.findIndex(h => /name|player/i.test(h));
        const first = csv.headers.findIndex(h => /shoot/i.test(h));
        const second = csv.headers.findIndex(h => /pass/i.test(h));
        if (name >= 0) $('#playerCol').value = name;
        if (first >= 0) $('#numCol').value = first;
        $('#denCol').value = second >= 0 ? second : Math.min(1, csv.headers.length - 1);
        updatePlayers();
        $('#fileStatus').textContent = file.name + ' · ' + csv.rows.length.toLocaleString('id-ID') + ' baris';
        $('#csvConfig').hidden = false;
    } catch (error) {
        $('#fileStatus').textContent = 'Pilih file CSV untuk mencoba lagi.';
        $('#csvError').textContent = error.message;
    }
}
fileInput.addEventListener('change', () => loadFile(fileInput.files[0]));
$('#playerCol').addEventListener('change', () => { if (csv) updatePlayers(); });
['dragenter', 'dragover'].forEach(type => zone.addEventListener(type, event => {
    event.preventDefault(); zone.classList.add('drag');
}));
['dragleave', 'drop'].forEach(type => zone.addEventListener(type, event => {
    event.preventDefault(); zone.classList.remove('drag');
    if (type === 'drop') loadFile(event.dataTransfer.files[0]);
}));
$('#compareBtn').addEventListener('click', () => {
    if (!csv) return;
    const indices = [$('#playerOne').value, $('#playerTwo').value].map(Number);
    const first = Number($('#numCol').value), second = Number($('#denCol').value);
    const error = $('#csvError');
    error.textContent = '';
    if (indices[0] === indices[1] || first === second) {
        error.textContent = 'Pilih dua pemain dan dua kolom yang berbeda.'; return;
    }
    const players = indices.map(i => ({
        name: csv.rows[i][Number($('#playerCol').value)] || 'Baris ' + (i + 1),
        numerator: csv.rows[i][first], denominator: csv.rows[i][second]
    }));
    const valid = value => /^\d+$/.test(value || '') && Number.isSafeInteger(Number(value));
    if (players.some(p => !valid(p.numerator) || !valid(p.denominator))) {
        error.textContent = 'Kedua kolom harus berisi bilangan bulat nonnegatif.'; return;
    }
    const form = $('#compareForm');
    form.elements.algorithm.value = $('#csvMethod').value;
    form.elements.numerator_label.value = csv.headers[first];
    form.elements.denominator_label.value = csv.headers[second];
    const values = $('#compareValues');
    values.replaceChildren();
    players.forEach((player, i) => Object.entries(player).forEach(([key, value]) => {
        const input = document.createElement('input');
        input.type = 'hidden'; input.name = 'players[' + i + '][' + key + ']'; input.value = value;
        values.append(input);
    }));
    form.submit();
});

let measurements = [];
function drawChart() {
    if (!measurements.length || $('#chartArea').hidden) return;
    const canvas = $('#benchChart'), ctx = canvas.getContext('2d');
    const width = canvas.clientWidth, height = canvas.clientHeight, scale = window.devicePixelRatio || 1;
    if (!width) return;
    canvas.width = width * scale; canvas.height = height * scale;
    ctx.scale(scale, scale);
    const left = 57, right = 12, top = 15, bottom = 27;
    const w = width - left - right, h = height - top - bottom;
    const max = Math.max(...measurements.flatMap(r => [r.iterative_ms, r.recursive_ms])) * 1.1 || 1;
    ctx.font = '11px system-ui'; ctx.fillStyle = '#485d50'; ctx.strokeStyle = '#cbd2c4';
    for (let i = 0; i <= 4; i++) {
        const y = top + h * i / 4;
        ctx.beginPath(); ctx.moveTo(left, y); ctx.lineTo(width - right, y); ctx.stroke();
        ctx.fillText((max * (1 - i / 4)).toExponential(1), 2, y + 4);
    }
    const x = i => left + w * i / Math.max(1, measurements.length - 1);
    measurements.forEach((row, i) => {
        if (i % Math.max(1, Math.ceil(measurements.length / 8)) === 0)
            ctx.fillText(String(row.n), x(i) - 4, height - 7);
    });
    [['iterative_ms', '#245340'], ['recursive_ms', '#ad6428']].forEach(([key, color]) => {
        ctx.beginPath(); ctx.strokeStyle = color; ctx.lineWidth = 2.5;
        measurements.forEach((row, i) => {
            const y = top + h * (1 - row[key] / max);
            if (i) ctx.lineTo(x(i), y); else ctx.moveTo(x(i), y);
        });
        ctx.stroke();
    });
}
$('#runBenchmark').addEventListener('click', async () => {
    const button = $('#runBenchmark'), status = $('#benchStatus'), n = Number($('#maxN').value);
    if (!Number.isInteger(n) || n < 8 || n > 40) {
        status.textContent = 'Masukkan indeks bulat antara 8 dan 40.'; return;
    }
    button.disabled = true;
    status.textContent = 'Mengukur waktu di server lokal…';
    try {
        const response = await fetch(button.dataset.url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').content },
            body: JSON.stringify({ max_n: n })
        });
        if (!response.ok) throw Error('Pengukuran gagal. Muat ulang halaman dan coba lagi.');
        measurements = (await response.json()).results;
        $('#benchRows').replaceChildren(...measurements.map(row => {
            const tr = document.createElement('tr');
            [row.n, row.iterative_ms.toFixed(6), row.recursive_ms.toFixed(6)].forEach(value => {
                const td = document.createElement('td'); td.textContent = value; tr.append(td);
            });
            return tr;
        }));
        $('#chartArea').hidden = false;
        drawChart();
        status.textContent = 'Selesai. ' + measurements.length + ' ukuran diuji.';
        button.textContent = 'Ukur lagi';
    } catch (error) { status.textContent = error.message; }
    finally { button.disabled = false; }
});
window.addEventListener('resize', drawChart);
