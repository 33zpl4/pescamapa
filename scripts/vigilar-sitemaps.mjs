// Weekly diff of competitors' sitemaps (vigilancia/competencia.json).
//   node scripts/vigilar-sitemaps.mjs <competencia.json> <estado-competencia.json> <salida.md>
// No model, no tokens, nothing copied but public URLs and sitemap dates. Per site it reports URLs that
// appeared, disappeared, and (when the sitemap has <lastmod>) pages whose date moved. The first time a
// site is seen it is only recorded (baseline), never flagged. A site that does not answer is reported as
// such and its previous snapshot is kept.

import { readFileSync, writeFileSync, existsSync } from 'node:fs';
import { gunzipSync } from 'node:zlib';

const MAX_URLS = 20000;
const MAX_SITEMAPS = 40;
const dormir = (ms) => new Promise((r) => setTimeout(r, ms));

export function extraerLocs(xml) {
	// Returns { sitemaps: [url], urls: [{loc, lastmod}] } for a <sitemapindex> or a <urlset>.
	const bloques = (tag) => [...xml.matchAll(new RegExp(`<${tag}\\b[^>]*>([\\s\\S]*?)</${tag}>`, 'gi'))].map((m) => m[1]);
	const dato = (b, t) => {
		const m = b.match(new RegExp(`<${t}\\b[^>]*>\\s*(?:<!\\[CDATA\\[)?\\s*([\\s\\S]*?)\\s*(?:\\]\\]>)?\\s*</${t}>`, 'i'));
		return m ? m[1].replace(/&amp;/g, '&').trim() : '';
	};
	return {
		sitemaps: bloques('sitemap').map((b) => dato(b, 'loc')).filter(Boolean),
		urls: bloques('url').map((b) => ({ loc: dato(b, 'loc'), lastmod: dato(b, 'lastmod') })).filter((u) => u.loc),
	};
}

export function comparar(antes, ahora) {
	// antes/ahora: { url: lastmod }
	const nuevas = Object.keys(ahora).filter((u) => !(u in antes));
	const quitadas = Object.keys(antes).filter((u) => !(u in ahora));
	const cambiadas = Object.keys(ahora).filter((u) => u in antes && ahora[u] && antes[u] && ahora[u] !== antes[u]);
	return { nuevas, quitadas, cambiadas };
}

async function bajar(url) {
	const r = await fetch(url, { headers: { 'user-agent': 'PescamapaVigilancia/1.0 (+https://pescamapa.com)' }, redirect: 'follow', signal: AbortSignal.timeout(30000) });
	if (!r.ok) throw new Error(`HTTP ${r.status}`);
	const buf = Buffer.from(await r.arrayBuffer());
	return url.endsWith('.gz') || (buf[0] === 0x1f && buf[1] === 0x8b) ? gunzipSync(buf).toString('utf8') : buf.toString('utf8');
}

async function candidatos(sitio) {
	if (sitio.sitemap) return [sitio.sitemap];
	const base = `https://${sitio.dominio}`;
	try {
		const robots = await bajar(`${base}/robots.txt`);
		const l = [...robots.matchAll(/^\s*sitemap:\s*(\S+)/gim)].map((m) => m[1]);
		if (l.length) return l;
	} catch { /* fall through */ }
	return ['/sitemap.xml', '/sitemap_index.xml', '/wp-sitemap.xml'].map((p) => base + p);
}

async function leerSitio(sitio) {
	const cola = await candidatos(sitio);
	const vistos = new Set();
	const urls = {};
	let ok = false;
	let ultimoError = '';
	while (cola.length && vistos.size < MAX_SITEMAPS) {
		const s = cola.shift();
		if (vistos.has(s)) continue;
		vistos.add(s);
		try {
			const { sitemaps, urls: us } = extraerLocs(await bajar(s));
			ok = true;
			for (const x of sitemaps) cola.push(x);
			for (const u of us) if (Object.keys(urls).length < MAX_URLS) urls[u.loc] = u.lastmod;
		} catch (e) {
			ultimoError = `${s}: ${e.message}`;
		}
		await dormir(400);
	}
	return ok ? { urls } : { error: ultimoError || 'sin sitemap' };
}

function carpeta(u) {
	try { const p = new URL(u).pathname.split('/').filter(Boolean); return '/' + (p[0] || ''); } catch { return '/'; }
}

async function main() {
	const [rutaConf, rutaEstado, rutaSalida] = process.argv.slice(2);
	const conf = JSON.parse(readFileSync(rutaConf, 'utf8'));
	const estado = existsSync(rutaEstado) ? JSON.parse(readFileSync(rutaEstado, 'utf8')) : {};
	const hoy = new Date().toISOString().slice(0, 10);
	const md = ['## Competencia: sitemaps', ''];
	let hayNovedad = false;
	for (const sitio of conf.sitios) {
		const r = await leerSitio(sitio);
		if (r.error) {
			md.push(`- **${sitio.nombre}** (${sitio.dominio}): no se pudo leer el sitemap (${r.error}). Se conserva la copia anterior.`);
			continue;
		}
		const ahora = r.urls;
		const total = Object.keys(ahora).length;
		const previo = estado[sitio.id];
		estado[sitio.id] = { fecha: hoy, urls: ahora };
		if (!previo) {
			md.push(`- **${sitio.nombre}** (${sitio.dominio}): primera lectura, ${total} URLs registradas (base de comparación, sin novedades).`);
			continue;
		}
		const d = comparar(previo.urls, ahora);
		md.push(`- **${sitio.nombre}** (${sitio.dominio}): ${total} URLs (antes ${Object.keys(previo.urls).length}, lectura del ${previo.fecha}). Nuevas: ${d.nuevas.length}; quitadas: ${d.quitadas.length}; con fecha cambiada: ${d.cambiadas.length}.`);
		if (d.nuevas.length || d.quitadas.length || d.cambiadas.length) hayNovedad = true;
		if (d.nuevas.length) {
			const por = {};
			for (const u of d.nuevas) por[carpeta(u)] = (por[carpeta(u)] || 0) + 1;
			md.push(`  - Nuevas por sección: ${Object.entries(por).sort((a, b) => b[1] - a[1]).map(([k, v]) => `${k} ${v}`).join(', ')}`);
			for (const u of d.nuevas.slice(0, 25)) md.push(`  - nueva: ${u}`);
			if (d.nuevas.length > 25) md.push(`  - … y ${d.nuevas.length - 25} más`);
		}
		for (const u of d.cambiadas.slice(0, 15)) md.push(`  - modificada: ${u} (${previo.urls[u]} → ${ahora[u]})`);
		if (d.cambiadas.length > 15) md.push(`  - … y ${d.cambiadas.length - 15} más con fecha cambiada`);
		for (const u of d.quitadas.slice(0, 10)) md.push(`  - quitada: ${u}`);
	}
	md.push('', hayNovedad ? 'NOVEDADES: sí' : 'NOVEDADES: no');
	writeFileSync(rutaEstado, JSON.stringify(estado));
	writeFileSync(rutaSalida, md.join('\n') + '\n');
	console.log(md.join('\n'));
}

if (import.meta.url === `file://${process.argv[1]}`) main().catch((e) => { console.error(e); process.exit(1); });
