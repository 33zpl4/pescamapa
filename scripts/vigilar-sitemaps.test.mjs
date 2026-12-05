import assert from 'node:assert/strict';
import { extraerLocs, comparar } from './vigilar-sitemaps.mjs';
const idx = '<sitemapindex><sitemap><loc>https://x.com/a.xml</loc></sitemap><sitemap><loc><![CDATA[https://x.com/b.xml?p=1&amp;q=2]]></loc></sitemap></sitemapindex>';
assert.deepEqual(extraerLocs(idx).sitemaps, ['https://x.com/a.xml', 'https://x.com/b.xml?p=1&q=2']);
const set = '<urlset><url><loc>https://x.com/1</loc><lastmod>2026-11-01</lastmod></url><url><loc>https://x.com/2</loc></url></urlset>';
assert.deepEqual(extraerLocs(set).urls, [{ loc: 'https://x.com/1', lastmod: '2026-11-01' }, { loc: 'https://x.com/2', lastmod: '' }]);
const d = comparar({ a: '1', b: '', c: '3' }, { a: '2', b: '', d: '' });
assert.deepEqual(d, { nuevas: ['d'], quitadas: ['c'], cambiadas: ['a'] });
console.log('vigilar-sitemaps: ok');
