import '../css/page-loader.css';

// Alkitab Terjemahan Baru (TB), Lembaga Alkitab Indonesia.
const verses = [
    ['Mazmur 119:105', 'Firman-Mu itu pelita bagi kakiku dan terang bagi jalanku.'],
    ['1 Tesalonika 5:16', 'Bersukacitalah senantiasa.'],
    ['1 Tesalonika 5:17', 'Tetaplah berdoa.'],
    ['Filipi 4:13', 'Segala perkara dapat kutanggung di dalam Dia yang memberi kekuatan kepadaku.'],
    ['Mazmur 56:4', 'Waktu aku takut, aku ini percaya kepada-Mu'],
    ['1 Korintus 16:14', 'Lakukanlah segala pekerjaanmu dalam kasih!'],
    ['Amsal 16:3', 'Serahkanlah perbuatanmu kepada TUHAN, maka terlaksanalah segala rencanamu.'],
    ['Mazmur 121:2', 'Pertolonganku ialah dari TUHAN, yang menjadikan langit dan bumi.'],
    ['Matius 5:9', 'Berbahagialah orang yang membawa damai, karena mereka akan disebut anak-anak Allah.'],
    ['Roma 12:12', 'Bersukacitalah dalam pengharapan, sabarlah dalam kesesakan, dan bertekunlah dalam doa!'],
];

const overlay = document.getElementById('pageLoadingOverlay');
let previous = '';
try {
    previous = sessionStorage.getItem('loading-verse') ?? '';
} catch { /* Storage can be unavailable in private browsing. */ }

// Each new document owns its loader, including the final page after a redirect.
const choices = verses.filter(([reference]) => reference !== previous);
const [reference, verse] = choices[Math.floor(Math.random() * choices.length)];
try {
    sessionStorage.setItem('loading-verse', reference);
} catch { /* The loader also works without storage. */ }

overlay.querySelector('[data-verse-text]').textContent = verse;
overlay.querySelector('[data-verse-reference]').textContent = reference;
overlay.hidden = false;

function hide() {
    overlay.hidden = true;
}

// Start the display interval after a painted frame, including on fast loads.
requestAnimationFrame(() => requestAnimationFrame(() => setTimeout(hide, 1200)));
window.addEventListener('pagehide', hide);
window.addEventListener('pageshow', event => { if (event.persisted) hide(); });
window.addEventListener('keydown', event => { if (event.key === 'Escape') hide(); });
