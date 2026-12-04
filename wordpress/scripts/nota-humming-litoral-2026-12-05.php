<?php
/**
 * Note «Vuelo a Goya: lo que abre la ruta aérea para pescar en el Litoral» (clave humming-goya-litoral-pesca-2026, es + en + pt), 5/12/2026,
 * and the "how do I get to Goya" answer of the Goya guide (es/pt/en), 5/12/2026.
 *
 * Angle (owner, 4/12/2026, not negotiable): the OPPORTUNITY the Buenos Aires–Goya route opens for fishing in the Litoral, not a flights or
 * capacity note. The airline itself presents Goya as «Litoral correntino, pesca deportiva y río Paraná» (its web, read 4/12/2026).
 * Every fact comes from docs/investigacion/humming-airways-litoral-2026-12-04.md (reading of 4/12/2026, run 47322933323 of leer-vivo) and
 * docs/investigacion/reconquista.md §10. Only two things are conditional: the start date (none published) and the frequency (preliminary).
 * The surubí closed season of Santa Fe (1/11–31/12) comes from reports that cite noticia 287736 of the Santa Fe government, which was NOT
 * read directly: the note says so and tells the reader to confirm it. The overlap with the Reconquista route is labelled as our own reading.
 *
 * PART 1 creates the note (type "guia", destination goya, species surubi; NOT a pieza informativa: it leads, softly, to /armar-viaje/).
 *   Cover photo: reuses the attachment already loaded as cover of the note «cuando-pescar-surubi» (else «cuando-pescar-dorado»); the credit
 *   and alt live on the attachment. No new image. Idempotent: a note with the same clave + language, or the same slug, is never touched.
 * PART 2 replaces, in the guide of Goya (es/pt/en), the sentence of the FAQ «¿Cómo llego a Goya?» that says there are no scheduled flights
 *   (text published from src/content/destinos/<idioma>/goya.md) with the true one, links the note from it (the guide's FAQ allows <a href>),
 *   and adds the airline page as a source of the guide. If the old sentence is not there (edited in wp-admin) or the new one already is, it
 *   warns / says "ya" and does NOT touch that guide.
 * Sources without an exact article URL (Impacto Corrientes, Radio Kiss, Aviación News, Municipalidad de Reconquista): the row carries
 * name + date and no link; fill $URL below from the leer-vivo log if you want the link.
 * Simulacro por defecto ($aplicar = false): prints what it would create/change and ends with a VERIFICADO line (dry run: checks of the plan;
 * live: read-back). Run with wp-script.yml (script = nota-humming-litoral-2026-12-05; aplicar=true for the real run).
 */
if ( ! function_exists( 'pm_hv_p' ) ) {
	function pm_hv_h2( string $t ): string {
		return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">{$t}</h2>\n<!-- /wp:heading -->\n\n";
	}
	function pm_hv_p( string $html ): string {
		return "<!-- wp:paragraph -->\n<p>{$html}</p>\n<!-- /wp:paragraph -->\n\n";
	}
	function pm_hv_lista( array $items ): string {
		$li = implode( '', array_map( fn( $i ) => "<!-- wp:list-item --><li>{$i}</li><!-- /wp:list-item -->", $items ) );
		return "<!-- wp:list -->\n<ul class=\"wp-block-list\">{$li}</ul>\n<!-- /wp:list -->\n\n";
	}
	/** FAQ as a group block with the class pm-faq (visible and read by pm_faqs_contenido() for the FAQPage JSON-LD). */
	function pm_hv_faq( array $faqs ): string {
		$in = '';
		foreach ( $faqs as [ $q, $a ] ) {
			$in .= "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">{$q}</h3>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>{$a}</p>\n<!-- /wp:paragraph -->\n\n";
		}
		return "<!-- wp:group {\"className\":\"pm-faq\"} -->\n<div class=\"wp-block-group pm-faq\">" . rtrim( $in ) . "</div>\n<!-- /wp:group -->\n\n";
	}
	function pm_hv_modo( bool $aplicar ): string {
		return $aplicar ? 'APLICA' : 'SIMULACRO';
	}
	function pm_hv_marcar( int $id, string $i ): void {
		update_post_meta( $id, 'es' === $i ? '_pm_es_editado' : '_pm_traducido', time() + ( 'es' === $i ? 0 : 1 ) );
	}
	/** The published/any-status note row of a clave in a language, or null. */
	function pm_hv_nota( string $clave, string $i ): ?WP_Post {
		foreach ( get_posts( [ 'post_type' => 'pm_nota', 'post_status' => 'any', 'meta_key' => 'clave', 'meta_value' => $clave, 'numberposts' => -1 ] ) as $p ) {
			if ( pm_idioma_de( $p->ID ) === $i ) {
				return $p;
			}
		}
		return null;
	}
}

$aplicar = false;
$hoy     = '20261205';
$lectura = '20261204'; // day the sources were read
$clave   = 'humming-goya-litoral-pesca-2026';

// Exact article URLs, when known (not in the repo: fill from the leer-vivo log, run 47322933323). Empty = the source row has no link.
$URL = [
	'aerolinea' => 'https://hummingairways.com/vuelos-a/goya/',
	'impacto'   => '',
	'kiss'      => '',
	'aviacion'  => '',
	'reconquista' => '',
	'sf_licencia' => 'https://www.santafe.gob.ar/noticias/noticia/284983/',
	'sf_veda'   => 'https://www.santafe.gob.ar/noticias/noticia/287736/',
];

$N = [];
$N['es'] = [
	'titulo' => 'Vuelo a Goya: lo que abre la ruta aérea para pescar en el Litoral',
	'slug' => 'vuelo-a-goya-pesca-litoral',
	'bajada' => 'Humming Airways abrió la preventa de Aeroparque–Goya y presenta el destino como «Litoral correntino, pesca deportiva y río Paraná». Qué abre para la pesca, qué tiene que pasar y cómo organizar el viaje hoy.',
	'seo_title' => 'Vuelo a Goya para pescar: qué abre la ruta al Litoral',
	'seo_description' => 'Humming Airways abrió la preventa Aeroparque–Goya (desde US$ 209 por tramo), sin fecha de inicio. Qué abre para el dorado y el surubí y cómo ir hoy.',
	'datos' => [
		'Preventa abierta de Aeroparque–Goya: tarifas desde US$ 209 por tramo desde Goya y US$ 149 desde Mercedes (Impacto Corrientes, 6/11/2026).',
		'Sin fecha de inicio publicada: la web de la aerolínea marca la ruta de Goya como «próximamente» (leída el 4/12/2026).',
		'La aerolínea presenta Goya como «Litoral correntino, pesca deportiva y río Paraná» (su web, 4/12/2026).',
		'Días y duración que se difundieron: lunes y viernes, con escala en Mercedes, unas 2 h 15; horarios sin confirmar (Radio Kiss, 2/10/2026).',
		'Equipaje: carry on de 10 kg incluido y sin despacho (web de la aerolínea, 4/12/2026).',
		'Reconquista: propuesta preliminar de tres frecuencias semanales, unas 1 h 30, sin fecha de inicio (Municipalidad de Reconquista, 1/10/2026).',
	],
	'p0' => '<strong>Hoy no hay vuelos a Goya: hay una ruta en preventa.</strong> Humming Airways abrió la preventa de Aeroparque–Goya y su web la marca «próximamente disponible», sin fecha de inicio. Para quien pesca, lo que importa es otra cosa: la aerolínea presenta el destino como «Litoral correntino, pesca deportiva y río Paraná».',
	'fecha' => '<em>Lectura del 4 de diciembre de 2026. Fuentes: web de Humming Airways, Impacto Corrientes, Radio Kiss, Aviación News y Municipalidad de Reconquista (detalle y fechas al final). Elaboración: Pescamapa.</em>',
	'h1' => 'Qué se abre: el Litoral a un vuelo de Aeroparque',
	'p1' => 'La ruta de Goya es la primera de un mapa más grande. Radio Kiss (2/10/2026) cuenta que la empresa busca captar también Esquina, Bella Vista, Curuzú Cuatiá, Santa Lucía y Colonia Carlos Pellegrini, en los Esteros del Iberá, y la tarifa de preventa desde Mercedes apunta a esa misma zona. Reconquista, en Santa Fe, tiene su propia propuesta. Cuando las rutas empiecen, el Litoral de pesca queda conectado a Aeroparque: {g:goya|Goya}, {g:esquina|Esquina}, la zona de Mercedes y {g:esteros-del-ibera|los Esteros del Iberá}, y Reconquista.',
	'p1b' => 'Quién podría venir y hoy no viene (lectura nuestra, no un servicio anunciado):',
	'l1' => [
		'<strong>El fin de semana largo desde Buenos Aires.</strong> Con vuelos los lunes y los viernes, que son los días que se difundieron, la forma natural del viaje es de viernes a lunes.',
		'<strong>El pescador extranjero que ya está en Buenos Aires.</strong> El Litoral pasa a ser una escala de pesca más dentro de un viaje por la Argentina.',
		'<strong>El grupo chico que hoy descarta el Litoral por la distancia.</strong> Dos o tres amigos con pocos días y ganas de dorado o surubí.',
	],
	'h2' => 'Qué pesca está esperando: dorado y surubí',
	'p2' => 'Goya es la sede de la Fiesta Nacional del Surubí: la 50.ª edición está anunciada del 28 de abril al 2 de mayo de 2027 (nuestra guía de Goya). Fuera de la fiesta, la guía lo describe como un destino de las cuatro estaciones: el resultado cambia con la altura del Paraná, el clima y las vedas, y no hay un «mejor mes» garantizado.',
	'p2b' => 'Como referencia regional, la guía de {g:esquina|Esquina} da dorado de octubre a abril, surubí de marzo a agosto y pacú de diciembre a marzo. Son épocas orientativas que cambian con el río: confirmalas con tu guía antes de elegir fechas.',
	'p2c' => '<strong>Una lectura nuestra, no un dato de la aerolínea:</strong> en Santa Fe la veda anual del surubí va del 1/11 al 31/12 según el Ministerio de Ambiente de Santa Fe (la fecha la tomamos de informes que citan la noticia 287736 del Gobierno de Santa Fe; confirmala antes de salir). Si la ruta de Reconquista empieza en enero o después, llegaría con esa veda ya terminada. En Corrientes las vedas las dispone la provincia por tramo y por fecha: consultalas antes de cada salida.',
	'h3' => 'Qué tiene que pasar para que funcione',
	'p3' => 'Una ruta aérea no llena un lugar de pesca por sí sola. Según Aviación News (5/10/2026, actualizada el 5/11), la empresa necesitaba unos 280 tramos mensuales para arrancar: la demanda es parte de lo que decide la fecha. Del lado de la pesca hacen falta tres cosas:',
	'l3' => [
		'<strong>Alojamiento de pesca pensado para quien llega en avión</strong>, con traslado y equipo resueltos. En las páginas de alojamientos de pesca de Goya que leímos el 4/12/2026 no encontramos publicados precios con fecha, equipo en alquiler ni idiomas de atención.',
		'<strong>Guías con fechas y lancha disponibles</strong>, que confirmen qué se pesca en cada fecha.',
		'<strong>Información clara de licencia y reglamento.</strong> Un ejemplo ya resuelto en nuestras guías: si tenés licencia de Santa Fe, el Gobierno de Santa Fe informa que desde diciembre de 2025 tiene reciprocidad con Entre Ríos, Chaco y Corrientes, y que en Corrientes vale únicamente en aguas compartidas con otra provincia; para el riacho Goya y los esteros del Isoró hace falta la licencia de Corrientes (nota leída el 4/12/2026). Calculá la tuya con la {lic|calculadora de licencia}.',
	],
	'h4' => 'Cómo organizar el viaje hoy',
	'p4' => 'Hoy se llega a Goya por tierra (RN 12 y RP 27, según nuestra guía): verificá ómnibus y conexiones antes de viajar. Si la ruta aérea abre, el viaje se arma igual: fechas, guía, alojamiento y licencia no cambian; cambia cómo llegás.',
	'p4b' => 'Si ya sabés cuándo y con cuántos, {viaje|contanos tu viaje en un solo pedido}: dónde, fechas y cuántos pescan. Te mandamos opciones comparadas de los lugares que relevamos y que encajan con tu pedido, en 24 a 48 horas y gratis. Para ver cada lugar antes: las guías de {g:goya|Goya} y de {g:esquina|Esquina}.',
	'p4c' => '<strong>Equipaje.</strong> La aerolínea publica carry on de 10 kg incluido y sin despacho. Viajá liviano y confirmá el equipo con el alojamiento o con el guía: muchos lugares prestan o alquilan equipo de pesca, así que preguntalo antes de armar el bolso.',
	'h5' => 'Qué está confirmado y qué no (al 4/12/2026)',
	'l5' => [
		'<strong>Confirmado:</strong> preventa abierta de Aeroparque–Goya, con tarifas desde US$ 209 por tramo desde Goya y US$ 149 desde Mercedes (Impacto Corrientes, 6/11/2026); la web de la aerolínea muestra «Preventa activa».',
		'<strong>Confirmado:</strong> avión Metro 23 de 19 pasajeros, con carry on de 10 kg incluido y sin despacho (web de la aerolínea, 4/12/2026; Aviación News, 5/10/2026).',
		'<strong>Difundido, a confirmar por la aerolínea:</strong> lunes y viernes, con escala en Mercedes y unas 2 h 15 (Radio Kiss, 2/10/2026). La ficha de la web dice «directo, con escala posible según vuelo».',
		'<strong>Sin confirmar:</strong> la fecha de inicio. La web marca la ruta de Goya como «próximamente» y no publica fecha.',
		'<strong>Reconquista:</strong> propuesta preliminar de tres frecuencias semanales (lunes por la mañana, martes y miércoles por la tarde), unas 1 h 30, con horarios sujetos a confirmación (Municipalidad de Reconquista, 1/10/2026). La web de la aerolínea la marca «ruta próximamente disponible», con tarifa «Consultar» y sin fecha.',
	],
	'faq_h' => 'Preguntas frecuentes',
	'faq' => [
		[ '¿Hay vuelo a Goya?', 'Todavía no: Humming Airways abrió la preventa de Aeroparque–Goya y su web marca la ruta como «próximamente disponible», sin fecha de inicio (leída el 4/12/2026). Hoy se llega por tierra: verificá ómnibus y conexiones.' ],
		[ '¿Cuánto sale el pasaje a Goya?', 'En la preventa, desde US$ 209 por tramo desde Goya y US$ 149 desde Mercedes (Impacto Corrientes, 6/11/2026). Es tarifa de preventa: confirmala en la web de la aerolínea antes de comprar.' ],
		[ '¿Qué días y cuánto dura el vuelo a Goya?', 'Se difundieron lunes y viernes, con escala en Mercedes y unas 2 h 15 de viaje (Radio Kiss, 2/10/2026). La aerolínea no confirmó los horarios y la ruta no tiene fecha de inicio publicada.' ],
		[ '¿Puedo llevar mi equipo de pesca en el vuelo?', 'La aerolínea publica carry on de 10 kg incluido y sin despacho (su web, 4/12/2026). Viajá liviano y confirmá el equipo con el alojamiento o con el guía: muchos lugares prestan o alquilan equipo.' ],
		[ '¿Cuándo se pesca dorado y surubí en el Litoral?', 'Depende del río, la temperatura del agua y las vedas. Como referencia regional, nuestra guía de Esquina da dorado de octubre a abril y surubí de marzo a agosto; Goya se pesca las cuatro estaciones y su Fiesta Nacional del Surubí está anunciada del 28 de abril al 2 de mayo de 2027. Confirmá cada fecha con tu guía.' ],
		[ '¿Sirve mi licencia de Santa Fe en Corrientes?', 'Solo en aguas compartidas con otra provincia, según el Gobierno de Santa Fe (nota leída el 4/12/2026). Para el riacho Goya, los esteros del Isoró y el resto de las aguas correntinas, sacá la licencia de Corrientes.' ],
		[ '¿Hay vuelo a Reconquista?', 'Hay una propuesta preliminar de Humming Airways de tres frecuencias semanales (lunes por la mañana, martes y miércoles por la tarde), de unas 1 h 30, con horarios sujetos a confirmación (Municipalidad de Reconquista, 1/10/2026). La web de la aerolínea la marca «próximamente disponible» y no publica fecha.' ],
	],
	'orig' => 'Nota de pedido del dueño (4/12/2026): la oportunidad que abre la ruta Buenos Aires–Goya para la pesca del Litoral. Hechos de docs/investigacion/humming-airways-litoral-2026-12-04.md (lectura con leer-vivo, run 47322933323) y docs/investigacion/reconquista.md §10. Veda del surubí de Santa Fe (1/11–31/12): tomada de informes que citan la noticia 287736 de santafe.gob.ar, que no se pudo leer; la nota lo dice y manda a confirmar. Superposición con Reconquista: lectura nuestra, rotulada. No se da fecha de inicio ni tiempo por tierra desde Buenos Aires; no se enfatiza capacidad; Reconquista «enero de 2027» no se usa (viene de una nota que no se abrió).',
];
$N['en'] = [
	'titulo' => 'Flights to Goya: what the new air route opens up for fishing in the Litoral',
	'slug' => 'flights-to-goya-fishing-litoral',
	'bajada' => 'Humming Airways opened pre-sale for Aeroparque–Goya and presents the destination as “Litoral correntino, pesca deportiva y río Paraná” (Corrientes Litoral, sport fishing and the Paraná River). What it opens up for fishing, what has to happen and how to plan the trip today.',
	'seo_title' => 'Flights to Goya for fishing: what the route opens up',
	'seo_description' => 'Humming Airways opened pre-sale for Aeroparque–Goya (from US$ 209 a leg), with no start date. What it opens up for dorado and surubí, and how to go today.',
	'datos' => [
		'Pre-sale is open for Aeroparque–Goya: fares from US$ 209 a leg from Goya and US$ 149 from Mercedes (Impacto Corrientes, 6/11/2026).',
		'No start date published: the airline’s website marks the Goya route as “coming soon” (read on 4/12/2026).',
		'The airline presents Goya as “Litoral correntino, pesca deportiva y río Paraná” (Corrientes Litoral, sport fishing and the Paraná River; its website, 4/12/2026).',
		'Days and duration that were reported: Monday and Friday, with a stop at Mercedes, about 2 h 15; times not confirmed (Radio Kiss, 2/10/2026).',
		'Baggage: 10 kg carry-on included, no checked bags (airline website, 4/12/2026).',
		'Reconquista: a preliminary proposal of three weekly flights, about 1 h 30, no start date (Municipalidad de Reconquista, 1/10/2026).',
	],
	'p0' => '<strong>There are no flights to Goya today: there is a route on pre-sale.</strong> Humming Airways opened pre-sale for Aeroparque–Goya and its website marks it “coming soon”, with no start date. For anyone who fishes, what matters is something else: the airline presents the destination as “Litoral correntino, pesca deportiva y río Paraná”, that is, Corrientes Litoral, sport fishing and the Paraná River.',
	'fecha' => '<em>Reading of 4 December 2026. Sources: Humming Airways website, Impacto Corrientes, Radio Kiss, Aviación News and the Municipalidad de Reconquista (details and dates at the end). Prepared by Pescamapa.</em>',
	'h1' => 'What opens up: the Litoral, one flight from Aeroparque',
	'p1' => 'The Goya route is the first of a bigger map. Radio Kiss (2/10/2026) reports that the company also wants to reach Esquina, Bella Vista, Curuzú Cuatiá, Santa Lucía and Colonia Carlos Pellegrini, in the Esteros del Iberá, and the pre-sale fare from Mercedes points at that same area. Reconquista, in Santa Fe, has its own proposal. Once the routes start, the fishing Litoral is connected to Aeroparque: {g:goya|Goya}, {g:esquina|Esquina}, the Mercedes area and {g:esteros-del-ibera|the Esteros del Iberá}, and Reconquista.',
	'p1b' => 'Who could come and does not come today (our reading, not an announced service):',
	'l1' => [
		'<strong>The long weekend from Buenos Aires.</strong> With flights on Mondays and Fridays, the days that were reported, the natural shape of the trip is Friday to Monday.',
		'<strong>The foreign angler who is already in Buenos Aires.</strong> The Litoral becomes one more fishing stop inside a trip around Argentina.',
		'<strong>The small group that rules out the Litoral today because of the distance.</strong> Two or three friends with a few days and a wish for dorado or surubí.',
	],
	'h2' => 'The fishing that is waiting: dorado and surubí',
	'p2' => 'Goya hosts the Fiesta Nacional del Surubí: the 50th edition is announced for 28 April to 2 May 2027 (our Goya guide). Outside the festival, the guide describes it as a four-season destination: results change with the Paraná level, the weather and closed seasons, and there is no guaranteed “best month”.',
	'p2b' => 'As a regional reference, the {g:esquina|Esquina} guide gives dorado from October to April, surubí from March to August and pacú from December to March. These are indicative periods that change with the river: confirm them with your guide before choosing dates.',
	'p2c' => '<strong>Our own reading, not something from the airline:</strong> in Santa Fe the annual surubí closed season runs from 1 November to 31 December according to the Santa Fe Ministry of Environment (we took the date from reports that cite news item 287736 of the Santa Fe government; confirm it before you go). If the Reconquista route starts in January or later, it would arrive with that closed season already over. In Corrientes the province sets closed seasons by stretch and by date: check them before every outing.',
	'h3' => 'What has to happen for it to work',
	'p3' => 'An air route does not fill a fishing destination by itself. According to Aviación News (5/10/2026, updated 5/11), the company needed about 280 monthly legs to start: demand is part of what decides the date. On the fishing side three things are needed:',
	'l3' => [
		'<strong>Fishing lodging designed for people who arrive by plane</strong>, with transfers and gear sorted out. On the pages of Goya fishing lodgings we read on 4/12/2026 we did not find dated prices, rental gear or languages of service published.',
		'<strong>Guides with dates and a boat available</strong>, who confirm what is being caught on each date.',
		'<strong>Clear licence and regulation information.</strong> One example already solved in our guides: if you hold a Santa Fe licence, the Santa Fe government says that since December 2025 it has reciprocity with Entre Ríos, Chaco and Corrientes, and that in Corrientes it is valid only in waters shared with another province; for the Goya side channel and the Isoró wetlands you need the Corrientes licence (item read on 4/12/2026). Work out yours with the {lic|licence calculator}.',
	],
	'h4' => 'How to plan the trip today',
	'p4' => 'Today you reach Goya by land (RN 12 and RP 27, according to our guide): check buses and connections before you travel. If the air route opens, the trip is planned the same way: dates, guide, lodging and licence do not change; how you get there does.',
	'p4b' => 'If you already know when and with how many, {viaje|tell us about your trip in a single request}: where, dates and how many will fish. We send you compared options from the places we surveyed that fit your request, within 24 to 48 hours and free of charge. To look at each place first: the guides to {g:goya|Goya} and {g:esquina|Esquina}.',
	'p4c' => '<strong>Baggage.</strong> The airline publishes a 10 kg carry-on included and no checked bags. Travel light and confirm the gear with the lodging or the guide: many places lend or rent fishing gear, so ask before you pack.',
	'h5' => 'What is confirmed and what is not (as of 4/12/2026)',
	'l5' => [
		'<strong>Confirmed:</strong> pre-sale is open for Aeroparque–Goya, with fares from US$ 209 a leg from Goya and US$ 149 from Mercedes (Impacto Corrientes, 6/11/2026); the airline’s website shows “Preventa activa” (pre-sale active).',
		'<strong>Confirmed:</strong> a Metro 23 aircraft carrying 19 passengers, with a 10 kg carry-on included and no checked bags (airline website, 4/12/2026; Aviación News, 5/10/2026).',
		'<strong>Reported, to be confirmed by the airline:</strong> Monday and Friday, with a stop at Mercedes and about 2 h 15 (Radio Kiss, 2/10/2026). The website’s fact sheet says “direct, with a possible stop depending on the flight”.',
		'<strong>Not confirmed:</strong> the start date. The website marks the Goya route as “coming soon” and publishes no date.',
		'<strong>Reconquista:</strong> a preliminary proposal of three weekly flights (Monday morning, Tuesday and Wednesday afternoon), about 1 h 30, with times subject to confirmation (Municipalidad de Reconquista, 1/10/2026). The airline’s website marks it “route coming soon”, with the fare as “Consultar” (ask) and no date.',
	],
	'faq_h' => 'Frequently asked questions',
	'faq' => [
		[ 'Is there a flight to Goya?', 'Not yet: Humming Airways opened pre-sale for Aeroparque–Goya and its website marks the route “coming soon”, with no start date (read on 4/12/2026). For now you get there by land: check buses and connections.' ],
		[ 'How much is a ticket to Goya?', 'In the pre-sale, from US$ 209 a leg from Goya and US$ 149 from Mercedes (Impacto Corrientes, 6/11/2026). It is a pre-sale fare: confirm it on the airline’s website before you buy.' ],
		[ 'Which days and how long is the flight to Goya?', 'Monday and Friday were reported, with a stop at Mercedes and about 2 h 15 of travel (Radio Kiss, 2/10/2026). The airline has not confirmed the times and the route has no published start date.' ],
		[ 'Can I take my fishing gear on the flight?', 'The airline publishes a 10 kg carry-on included and no checked bags (its website, 4/12/2026). Travel light and confirm the gear with the lodging or the guide: many places lend or rent gear.' ],
		[ 'When do you fish dorado and surubí in the Litoral?', 'It depends on the river, the water temperature and closed seasons. As a regional reference, our Esquina guide gives dorado from October to April and surubí from March to August; Goya is fished in all four seasons and its Fiesta Nacional del Surubí is announced for 28 April to 2 May 2027. Confirm each date with your guide.' ],
		[ 'Is my Santa Fe licence valid in Corrientes?', 'Only in waters shared with another province, according to the Santa Fe government (item read on 4/12/2026). For the Goya side channel, the Isoró wetlands and the rest of Corrientes waters, buy the Corrientes licence.' ],
		[ 'Is there a flight to Reconquista?', 'There is a preliminary Humming Airways proposal of three weekly flights (Monday morning, Tuesday and Wednesday afternoon), of about 1 h 30, with times subject to confirmation (Municipalidad de Reconquista, 1/10/2026). The airline’s website marks it “coming soon” and publishes no date.' ],
	],
];
$N['pt'] = [
	'titulo' => 'Voo para Goya: o que a rota aérea abre para a pesca no Litoral',
	'slug' => 'voo-para-goya-pesca-litoral',
	'bajada' => 'A Humming Airways abriu a pré-venda de Aeroparque–Goya e apresenta o destino como «Litoral correntino, pesca deportiva y río Paraná» (Litoral de Corrientes, pesca esportiva e rio Paraná). O que abre para a pesca, o que precisa acontecer e como organizar a viagem hoje.',
	'seo_title' => 'Voo para Goya para pescar: o que a rota abre ao Litoral',
	'seo_description' => 'A Humming Airways abriu a pré-venda Aeroparque–Goya (desde US$ 209 por trecho), sem data de início. O que abre para o dourado e o surubi e como ir hoje.',
	'datos' => [
		'Pré-venda aberta de Aeroparque–Goya: tarifas a partir de US$ 209 por trecho saindo de Goya e US$ 149 saindo de Mercedes (Impacto Corrientes, 6/11/2026).',
		'Sem data de início publicada: o site da companhia marca a rota de Goya como «em breve» (lido em 4/12/2026).',
		'A companhia apresenta Goya como «Litoral correntino, pesca deportiva y río Paraná» (Litoral de Corrientes, pesca esportiva e rio Paraná; seu site, 4/12/2026).',
		'Dias e duração divulgados: segunda e sexta, com escala em Mercedes, cerca de 2 h 15; horários sem confirmar (Radio Kiss, 2/10/2026).',
		'Bagagem: bagagem de mão de 10 kg incluída e sem despacho (site da companhia, 4/12/2026).',
		'Reconquista: proposta preliminar de três frequências semanais, cerca de 1 h 30, sem data de início (Municipalidad de Reconquista, 1/10/2026).',
	],
	'p0' => '<strong>Hoje não há voos para Goya: há uma rota em pré-venda.</strong> A Humming Airways abriu a pré-venda de Aeroparque–Goya e o site a marca como «em breve», sem data de início. Para quem pesca, o que importa é outra coisa: a companhia apresenta o destino como «Litoral correntino, pesca deportiva y río Paraná», ou seja, Litoral de Corrientes, pesca esportiva e rio Paraná.',
	'fecha' => '<em>Leitura de 4 de dezembro de 2026. Fontes: site da Humming Airways, Impacto Corrientes, Radio Kiss, Aviación News e Municipalidad de Reconquista (detalhe e datas no final). Elaboração: Pescamapa.</em>',
	'h1' => 'O que se abre: o Litoral a um voo de Aeroparque',
	'p1' => 'A rota de Goya é a primeira de um mapa maior. A Radio Kiss (2/10/2026) conta que a empresa busca atender também Esquina, Bella Vista, Curuzú Cuatiá, Santa Lucía e Colonia Carlos Pellegrini, nos Esteros del Iberá, e a tarifa de pré-venda saindo de Mercedes aponta para essa mesma zona. Reconquista, em Santa Fe, tem sua própria proposta. Quando as rotas começarem, o Litoral da pesca fica conectado a Aeroparque: {g:goya|Goya}, {g:esquina|Esquina}, a zona de Mercedes e {g:esteros-del-ibera|os Esteros del Iberá}, e Reconquista.',
	'p1b' => 'Quem poderia vir e hoje não vem (leitura nossa, não um serviço anunciado):',
	'l1' => [
		'<strong>O fim de semana prolongado saindo de Buenos Aires.</strong> Com voos às segundas e sextas, que são os dias divulgados, a forma natural da viagem é de sexta a segunda.',
		'<strong>O pescador estrangeiro que já está em Buenos Aires.</strong> O Litoral passa a ser mais uma parada de pesca dentro de uma viagem pela Argentina.',
		'<strong>O grupo pequeno que hoje descarta o Litoral pela distância.</strong> Dois ou três amigos com poucos dias e vontade de dourado ou surubi.',
	],
	'h2' => 'Que pesca está esperando: dourado e surubi',
	'p2' => 'Goya é a sede da Fiesta Nacional del Surubí: a 50.ª edição está anunciada de 28 de abril a 2 de maio de 2027 (nosso guia de Goya). Fora da festa, o guia a descreve como um destino das quatro estações: o resultado muda com o nível do Paraná, o clima e os defesos, e não há um «melhor mês» garantido.',
	'p2b' => 'Como referência regional, o guia de {g:esquina|Esquina} traz dourado de outubro a abril, surubi de março a agosto e pacu de dezembro a março. São épocas orientativas que mudam com o rio: confirme-as com seu guia antes de escolher as datas.',
	'p2c' => '<strong>Uma leitura nossa, não um dado da companhia:</strong> em Santa Fe o defeso anual do surubi vai de 1/11 a 31/12 segundo o Ministério do Ambiente de Santa Fe (tomamos a data de informes que citam a notícia 287736 do Governo de Santa Fe; confirme antes de sair). Se a rota de Reconquista começar em janeiro ou depois, chegaria com esse defeso já terminado. Em Corrientes os defesos são definidos pela província por trecho e por data: consulte-os antes de cada saída.',
	'h3' => 'O que precisa acontecer para funcionar',
	'p3' => 'Uma rota aérea não enche um lugar de pesca sozinha. Segundo a Aviación News (5/10/2026, atualizada em 5/11), a empresa precisava de cerca de 280 trechos mensais para começar: a demanda é parte do que decide a data. Do lado da pesca, são necessárias três coisas:',
	'l3' => [
		'<strong>Hospedagem de pesca pensada para quem chega de avião</strong>, com traslado e equipamento resolvidos. Nas páginas de hospedagens de pesca de Goya que lemos em 4/12/2026 não encontramos publicados preços com data, equipamento para alugar nem idiomas de atendimento.',
		'<strong>Guias com datas e barco disponíveis</strong>, que confirmem o que se pesca em cada data.',
		'<strong>Informação clara de licença e regulamento.</strong> Um exemplo já resolvido em nossos guias: se você tem licença de Santa Fe, o Governo de Santa Fe informa que desde dezembro de 2025 ela tem reciprocidade com Entre Ríos, Chaco e Corrientes, e que em Corrientes vale somente em águas compartilhadas com outra província; para o riacho Goya e os esteros do Isoró é preciso a licença de Corrientes (nota lida em 4/12/2026). Calcule a sua com a {lic|calculadora de licença}.',
	],
	'h4' => 'Como organizar a viagem hoje',
	'p4' => 'Hoje se chega a Goya por terra (RN 12 e RP 27, segundo nosso guia): verifique ônibus e conexões antes de viajar. Se a rota aérea abrir, a viagem se organiza do mesmo jeito: datas, guia, hospedagem e licença não mudam; muda como você chega.',
	'p4b' => 'Se você já sabe quando e com quantos, {viaje|conte sua viagem em um único pedido}: onde, datas e quantos pescam. Enviamos opções comparadas dos lugares que levantamos e que combinam com seu pedido, em 24 a 48 horas e de graça. Para conhecer cada lugar antes: os guias de {g:goya|Goya} e de {g:esquina|Esquina}.',
	'p4c' => '<strong>Bagagem.</strong> A companhia publica bagagem de mão de 10 kg incluída e sem despacho. Viaje leve e confirme o equipamento com a hospedagem ou com o guia: muitos lugares emprestam ou alugam equipamento de pesca, então pergunte antes de fazer a mala.',
	'h5' => 'O que está confirmado e o que não está (em 4/12/2026)',
	'l5' => [
		'<strong>Confirmado:</strong> pré-venda aberta de Aeroparque–Goya, com tarifas a partir de US$ 209 por trecho saindo de Goya e US$ 149 saindo de Mercedes (Impacto Corrientes, 6/11/2026); o site da companhia mostra «Preventa activa» (pré-venda ativa).',
		'<strong>Confirmado:</strong> avião Metro 23 de 19 passageiros, com bagagem de mão de 10 kg incluída e sem despacho (site da companhia, 4/12/2026; Aviación News, 5/10/2026).',
		'<strong>Divulgado, a confirmar pela companhia:</strong> segunda e sexta, com escala em Mercedes e cerca de 2 h 15 (Radio Kiss, 2/10/2026). A ficha do site diz «direto, com escala possível conforme o voo».',
		'<strong>Sem confirmar:</strong> a data de início. O site marca a rota de Goya como «em breve» e não publica data.',
		'<strong>Reconquista:</strong> proposta preliminar de três frequências semanais (segunda de manhã, terça e quarta à tarde), cerca de 1 h 30, com horários sujeitos a confirmação (Municipalidad de Reconquista, 1/10/2026). O site da companhia a marca «rota em breve», com tarifa «Consultar» e sem data.',
	],
	'faq_h' => 'Perguntas frequentes',
	'faq' => [
		[ 'Há voo para Goya?', 'Ainda não: a Humming Airways abriu a pré-venda de Aeroparque–Goya e o site marca a rota como «em breve», sem data de início (lido em 4/12/2026). Hoje se chega por terra: verifique ônibus e conexões.' ],
		[ 'Quanto custa a passagem para Goya?', 'Na pré-venda, a partir de US$ 209 por trecho saindo de Goya e US$ 149 saindo de Mercedes (Impacto Corrientes, 6/11/2026). É tarifa de pré-venda: confirme no site da companhia antes de comprar.' ],
		[ 'Que dias e quanto dura o voo para Goya?', 'Foram divulgados segunda e sexta, com escala em Mercedes e cerca de 2 h 15 de viagem (Radio Kiss, 2/10/2026). A companhia não confirmou os horários e a rota não tem data de início publicada.' ],
		[ 'Posso levar meu equipamento de pesca no voo?', 'A companhia publica bagagem de mão de 10 kg incluída e sem despacho (seu site, 4/12/2026). Viaje leve e confirme o equipamento com a hospedagem ou com o guia: muitos lugares emprestam ou alugam equipamento.' ],
		[ 'Quando se pesca dourado e surubi no Litoral?', 'Depende do rio, da temperatura da água e dos defesos. Como referência regional, nosso guia de Esquina traz dourado de outubro a abril e surubi de março a agosto; em Goya se pesca nas quatro estações e a Fiesta Nacional del Surubí está anunciada de 28 de abril a 2 de maio de 2027. Confirme cada data com seu guia.' ],
		[ 'Minha licença de Santa Fe vale em Corrientes?', 'Somente em águas compartilhadas com outra província, segundo o Governo de Santa Fe (nota lida em 4/12/2026). Para o riacho Goya, os esteros do Isoró e as demais águas correntinas, tire a licença de Corrientes.' ],
		[ 'Há voo para Reconquista?', 'Há uma proposta preliminar da Humming Airways de três frequências semanais (segunda de manhã, terça e quarta à tarde), de cerca de 1 h 30, com horários sujeitos a confirmação (Municipalidad de Reconquista, 1/10/2026). O site da companhia a marca «em breve» e não publica data.' ],
	],
];

// Sources: [ es, en, pt, url key, oficial ]. The sources without exact article URL carry name + date and no link.
$fuentes_def = [
	[ 'Humming Airways: vuelos a Goya desde Aeroparque (web de la aerolínea)', 'Humming Airways: flights to Goya from Aeroparque (airline website)', 'Humming Airways: voos para Goya saindo de Aeroparque (site da companhia)', 'aerolinea', 0 ],
	[ 'Impacto Corrientes: preventa de pasajes Aeroparque–Goya, 6/11/2026', 'Impacto Corrientes: Aeroparque–Goya pre-sale tickets, 6/11/2026', 'Impacto Corrientes: pré-venda de passagens Aeroparque–Goya, 6/11/2026', 'impacto', 0 ],
	[ 'Radio Kiss: la ruta Aeroparque–Goya, días y escala en Mercedes, 2/10/2026', 'Radio Kiss: the Aeroparque–Goya route, days and stop at Mercedes, 2/10/2026', 'Radio Kiss: a rota Aeroparque–Goya, dias e escala em Mercedes, 2/10/2026', 'kiss', 0 ],
	[ 'Aviación News: Humming Airways, Metro 23 y condición de arranque, 5/10/2026 (actualizada el 5/11/2026)', 'Aviación News: Humming Airways, Metro 23 and start condition, 5/10/2026 (updated 5/11/2026)', 'Aviación News: Humming Airways, Metro 23 e condição de início, 5/10/2026 (atualizada em 5/11/2026)', 'aviacion', 0 ],
	[ 'Municipalidad de Reconquista: propuesta preliminar de frecuencias Aeroparque–Reconquista, 1/10/2026', 'Municipalidad de Reconquista: preliminary proposal of Aeroparque–Reconquista flights, 1/10/2026', 'Municipalidad de Reconquista: proposta preliminar de frequências Aeroparque–Reconquista, 1/10/2026', 'reconquista', 0 ],
	[ 'Gobierno de Santa Fe: licencia de pesca deportiva, renovación digital y reciprocidad con el Litoral (noticia 284983)', 'Santa Fe government: sport fishing licence, digital renewal and reciprocity with the Litoral (news item 284983)', 'Governo de Santa Fe: licença de pesca esportiva, renovação digital e reciprocidade com o Litoral (notícia 284983)', 'sf_licencia', 1 ],
	[ 'Gobierno de Santa Fe: veda anual del surubí, 1/11 al 31/12 (noticia 287736; fecha tomada de informes que la citan, a confirmar)', 'Santa Fe government: annual surubí closed season, 1/11 to 31/12 (news item 287736; date taken from reports that cite it, to be confirmed)', 'Governo de Santa Fe: defeso anual do surubi, 1/11 a 31/12 (notícia 287736; data tomada de informes que a citam, a confirmar)', 'sf_veda', 1 ],
];
$idx = [ 'es' => 0, 'en' => 1, 'pt' => 2 ];

// ---- Goya guide: the sentence to replace, the new one (with the note link as {nota}) ----
$vieja = [
	'es' => 'No encontramos un servicio aéreo regular a Goya: verificá ómnibus y conexiones antes de viajar.',
	'en' => 'We found no scheduled flights to Goya: check buses and connections before you travel.',
	'pt' => 'Não encontramos voos regulares para Goya: verifique ônibus e conexões antes de viajar.',
];
$nueva = [
	'es' => 'Humming Airways abrió la preventa de una ruta Aeroparque–Goya (tarifas desde US$ 209 por tramo, según la prensa); la web de la aerolínea la marca «próximamente disponible» y no publica fecha de inicio (leída el 4/12/2026). Hoy se llega por tierra: verificá ómnibus y conexiones. Qué abre esa ruta para la pesca: <a href="{nota}">leé la nota</a>.',
	'en' => 'Humming Airways opened pre-sale for an Aeroparque–Goya route (fares from US$ 209 a leg, according to the press); the airline’s website marks it “coming soon” and publishes no start date (read on 4/12/2026). For now you get there by land: check buses and connections. What that route could open up for fishing: <a href="{nota}">read the note</a>.',
	'pt' => 'A Humming Airways abriu a pré-venda de uma rota Aeroparque–Goya (tarifas a partir de US$ 209 por trecho, segundo a imprensa); o site da companhia a marca como «em breve» e não publica data de início (lido em 4/12/2026). Hoje se chega por terra: verifique ônibus e conexões. O que essa rota pode abrir para a pesca: <a href="{nota}">leia a nota</a>.',
];
$fuente_guia = [
	'es' => 'Humming Airways: vuelos a Goya desde Aeroparque (web de la aerolínea)',
	'en' => 'Humming Airways: flights to Goya from Aeroparque (airline website)',
	'pt' => 'Humming Airways: voos para Goya saindo de Aeroparque (site da companhia)',
];

$falla = 0;

// ==================== PART 1: the note ====================
// Cover photo: the attachment already loaded for another note (credit and alt live on the attachment).
$att = 0;
foreach ( [ 'cuando-pescar-surubi', 'cuando-pescar-dorado' ] as $foto_de ) {
	$nf  = pm_buscar( 'pm_nota', $foto_de, 'es' );
	$att = $nf ? (int) get_post_thumbnail_id( $nf->ID ) : 0;
	if ( $att ) {
		break;
	}
}
$att || WP_CLI::error( 'Ninguna de las notas cuando-pescar-surubi / cuando-pescar-dorado (es) tiene foto de portada: la foto es obligatoria.' );
WP_CLI::log( "Portada: adjunto #$att (de la nota $foto_de)" );

// Link resolver: {g:clave|texto} guide (plain text if the guide does not exist), {lic|texto} licence calculator, {viaje|texto} trip form (preselects Goya + Esquina).
$resolver = function ( string $html, string $i ): string {
	return preg_replace_callback( '/\{(g:[a-z0-9-]+|lic|viaje)\|([^}]+)\}/u', function ( $m ) use ( $i ) {
		[ , $tipo, $txt ] = $m;
		if ( 'lic' === $tipo ) {
			return '<a href="' . esc_url( pm_url_licencia( $i ) ) . '">' . $txt . '</a>';
		}
		if ( 'viaje' === $tipo ) {
			return '<a href="' . esc_url( add_query_arg( [ 'destino' => 'goya', 'tambien' => 'esquina' ], pm_url_viaje( $i ) ) ) . '">' . $txt . '</a>';
		}
		$g = pm_buscar( 'pm_destino', substr( $tipo, 2 ), $i ) ?? pm_buscar( 'pm_destino', substr( $tipo, 2 ), 'es' );
		if ( ! $g ) {
			WP_CLI::warning( 'no existe la guía ' . substr( $tipo, 2 ) . ': el texto «' . $txt . '» queda sin enlace' );
			return $txt;
		}
		return '<a href="' . esc_url( get_permalink( $g->ID ) ) . '">' . $txt . '</a>';
	}, $html );
};

$ids = [];
foreach ( [ 'es', 'en', 'pt' ] as $i ) {
	$n = $N[ $i ];
	if ( $ya = pm_hv_nota( $clave, $i ) ) {
		WP_CLI::log( "$clave ($i) #{$ya->ID} ya existe: no toco la nota." );
		$ids[ $i ] = $ya->ID;
		continue;
	}
	$ya_slug = get_posts( [ 'post_type' => 'pm_nota', 'post_status' => 'any', 'name' => $n['slug'], 'numberposts' => 1 ] );
	$ya_slug && WP_CLI::error( "el slug {$n['slug']} ya lo usa #{$ya_slug[0]->ID} con otra clave: no creo la nota ($i)." );
	$tl = mb_strlen( $n['seo_title'] );
	$dl = mb_strlen( $n['seo_description'] );
	( $tl <= 60 && $dl >= 70 && $dl <= 160 ) || WP_CLI::error( "$i: SEO fuera de rango: title $tl / description $dl" );
	( count( $n['faq'] ) >= 5 && count( $n['faq'] ) <= 10 ) || WP_CLI::error( "$i: la FAQ debe tener entre 5 y 10 preguntas." );
	( count( $n['datos'] ) >= 3 && count( $n['datos'] ) <= 6 ) || WP_CLI::error( "$i: los datos clave deben ser de 3 a 6." );
	$cuerpo = pm_hv_p( $resolver( $n['p0'], $i ) ) . pm_hv_p( $n['fecha'] )
		. pm_hv_h2( $n['h1'] ) . pm_hv_p( $resolver( $n['p1'], $i ) ) . pm_hv_p( $n['p1b'] ) . pm_hv_lista( $n['l1'] )
		. pm_hv_h2( $n['h2'] ) . pm_hv_p( $n['p2'] ) . pm_hv_p( $resolver( $n['p2b'], $i ) ) . pm_hv_p( $n['p2c'] )
		. pm_hv_h2( $n['h3'] ) . pm_hv_p( $n['p3'] ) . pm_hv_lista( array_map( fn( $x ) => $resolver( $x, $i ), $n['l3'] ) )
		. pm_hv_h2( $n['h4'] ) . pm_hv_p( $n['p4'] ) . pm_hv_p( $resolver( $n['p4b'], $i ) ) . pm_hv_p( $n['p4c'] )
		. pm_hv_h2( $n['h5'] ) . pm_hv_lista( $n['l5'] )
		. pm_hv_h2( $n['faq_h'] ) . pm_hv_faq( $n['faq'] );
	if ( preg_match( '/\{(g:|lic|viaje)[^}]*\}?/', $cuerpo, $m ) ) {
		WP_CLI::error( "$i: queda un marcador sin resolver: {$m[0]}" );
	}
	$texto = wp_strip_all_tags( $cuerpo . ' ' . implode( ' ', $n['datos'] ) . ' ' . $n['bajada'] );
	if ( preg_match( '/PENDIENTE|no pudimos|could not|n[aã]o pudemos|operador|operator|prestador|vosotros|oficial|official/iu', $texto, $mm ) ) {
		WP_CLI::error( "$i: el texto tiene una palabra no permitida: «{$mm[0]}»." );
	}
	$fuentes = [];
	foreach ( $fuentes_def as $f ) {
		$fuentes[] = [ 'nombre' => $f[ $idx[ $i ] ], 'url' => $URL[ $f[3] ], 'oficial' => $f[4], 'consultada' => $lectura ];
	}
	$sin_url = array_column( array_filter( $fuentes, fn( $f ) => '' === $f['url'] ), 'nombre' );
	foreach ( $sin_url as $s ) {
		WP_CLI::log( "  · fuente sin enlace (solo nombre y fecha): $s" );
	}
	WP_CLI::log( pm_hv_modo( $aplicar ) . ": $clave ($i) «{$n['titulo']}» (" . mb_strlen( $n['titulo'] ) . " car.) /{$n['slug']}/ — " . str_word_count( wp_strip_all_tags( $cuerpo ) ) . ' palabras, ' . count( $n['datos'] ) . ' datos, ' . count( $fuentes ) . ' fuentes, ' . count( $n['faq'] ) . " FAQ; title $tl / description $dl; portada #$att" );
	if ( ! $aplicar ) {
		continue;
	}
	$id = wp_insert_post( [ 'post_type' => 'pm_nota', 'post_status' => 'publish', 'post_title' => $n['titulo'], 'post_name' => $n['slug'], 'post_content' => wp_slash( $cuerpo ) ], true );
	is_wp_error( $id ) && WP_CLI::error( $id->get_error_message() );
	$campos = [ 'clave' => $clave, 'idioma' => $i, 'autor' => 'Equipo Pescamapa', 'actualizado' => $hoy, 'bajada' => $n['bajada'], 'nota_datos' => array_map( fn( $d ) => [ 'dato' => $d ], $n['datos'] ), 'fuentes' => $fuentes, 'seo_title' => $n['seo_title'], 'seo_description' => $n['seo_description'] ];
	if ( 'es' === $i ) {
		$campos += [ 'nota_tipo' => 'guia', 'nota_fecha' => $hoy, 'nota_destino' => 'goya', 'nota_especie' => 'surubi', 'nota_origen' => $N['es']['orig'] ];
	}
	foreach ( $campos as $k => $v ) {
		update_field( $k, $v, $id );
	}
	if ( 'es' === $i ) {
		set_post_thumbnail( $id, $att );
	}
	pm_hv_marcar( $id, $i );
	$cont = get_post_field( 'post_content', $id );
	$ok   = get_post( $id )->post_name === $n['slug'] && pm_clave_de( $id ) === $clave && count( pm_filas( 'fuentes', $id ) ) === count( $fuentes ) && count( pm_filas( 'nota_datos', $id ) ) === count( $n['datos'] )
		&& count( pm_faqs_contenido( $cont ) ) === count( $n['faq'] ) && ! preg_match( '/\{(g:|lic|viaje)/', $cont ) && false !== strpos( $cont, 'US$ 209' ) && false !== strpos( $cont, pm_url_viaje( $i ) );
	WP_CLI::log( ( $ok ? 'VERIFIED' : 'FALLÓ' ) . ": $clave ($i) #$id " . get_permalink( $id ) );
	$ok || WP_CLI::error( "$clave ($i): la lectura de vuelta no coincide." );
	$ids[ $i ] = $id;
}
if ( $aplicar && isset( $ids['es'] ) ) {
	$e = pm_nota( $ids['es'] );
	$ok = 'goya' === $e['destino'] && 'guia' === $e['tipo'] && 'surubi' === $e['especie'] && (int) $e['foto'] === $att && ! $e['informativa'] && $e['fecha'];
	WP_CLI::log( ( $ok ? 'VERIFIED' : 'FALLÓ' ) . ": nota es lee destino {$e['destino']}, tipo {$e['tipo']}, especie {$e['especie']}, fecha {$e['fecha']}, foto #{$e['foto']}, informativa " . ( $e['informativa'] ? 'sí (NO debería)' : 'no' ) );
	$ok || $falla++;
	flush_rewrite_rules( false );
}

// ==================== PART 2: the Goya guide, «¿Cómo llego a Goya?» ====================
$guias = [];
foreach ( [ 'es', 'pt', 'en' ] as $i ) {
	$p = pm_buscar( 'pm_destino', 'goya', $i );
	if ( ! $p ) {
		WP_CLI::warning( "goya ($i): no existe la guía; no toco nada." );
		$falla++;
		continue;
	}
	$id   = $p->ID;
	$nota = $ids[ $i ] ?? 0;
	$url  = $nota ? get_permalink( $nota ) : '(URL de la nota nueva)';
	$tx   = str_replace( '{nota}', esc_url( $url ), $nueva[ $i ] );
	$faqs = pm_filas( 'faqs', $id );
	$hubo = false; // true = will replace, 'ya' = already there
	foreach ( $faqs as &$f ) {
		$r = (string) ( $f['respuesta'] ?? '' );
		if ( str_contains( $r, $vieja[ $i ] ) ) {
			$f['respuesta'] = str_replace( $vieja[ $i ], $tx, $r );
			$hubo           = true;
			WP_CLI::log( pm_hv_modo( $aplicar ) . ": goya ($i) #$id «" . ( $f['pregunta'] ?? '' ) . "»: reemplaza «{$vieja[ $i ]}» por «" . wp_strip_all_tags( $tx ) . '»' );
		} elseif ( str_contains( $r, mb_substr( $nueva[ $i ], 0, 60 ) ) ) {
			WP_CLI::log( "· goya ($i): la respuesta ya trae el texto nuevo" );
			$hubo = 'ya';
		}
	}
	unset( $f );
	if ( true === $hubo ) {
		$guias[ $i ] = [ 'id' => $id, 'faqs' => array_map( fn( $f ) => [ 'pregunta' => (string) ( $f['pregunta'] ?? '' ), 'respuesta' => (string) ( $f['respuesta'] ?? '' ) ], $faqs ) ];
	} elseif ( 'ya' !== $hubo ) {
		WP_CLI::warning( "goya ($i): no encontré la oración «{$vieja[ $i ]}» en la FAQ (¿editada en wp-admin?); no toco esta guía." );
		foreach ( $faqs as $f ) {
			if ( isset( $f['pregunta'] ) && preg_match( '/llego|llegar|get to|chego|chegar/iu', (string) $f['pregunta'] ) ) {
				WP_CLI::log( "    texto actual de «{$f['pregunta']}»: «" . mb_substr( (string) ( $f['respuesta'] ?? '' ), 0, 600 ) . '»' );
			}
		}
		$falla++;
	}
	if ( str_contains( (string) $p->post_content, $vieja[ $i ] ) ) {
		WP_CLI::warning( "goya ($i): la oración vieja también está en el cuerpo de la guía; este script solo toca la FAQ." );
	}
	// The airline page as a source of the guide.
	$tiene = false;
	foreach ( pm_filas( 'fuentes', $id ) as $fu ) {
		$tiene = $tiene || ( ( $fu['url'] ?? '' ) === $URL['aerolinea'] );
	}
	WP_CLI::log( ( $tiene ? '· ' : pm_hv_modo( $aplicar ) . ': ' ) . "goya ($i) fuentes: " . ( $tiene ? 'la web de la aerolínea ya estaba' : 'se suma «' . $fuente_guia[ $i ] . '»' ) );
	$guias[ $i ]['fuente'] = $tiene ? null : [ 'nombre' => $fuente_guia[ $i ], 'url' => $URL['aerolinea'], 'oficial' => 0, 'consultada' => $lectura ];
	$guias[ $i ]['id']     = $id;
	$guias[ $i ]['nota']   = $nota;
}
if ( $aplicar ) {
	foreach ( $guias as $i => $g ) {
		if ( isset( $g['faqs'] ) ) {
			update_field( 'faqs', $g['faqs'], $g['id'] );
			update_field( 'actualizado', $hoy, $g['id'] );
			pm_hv_marcar( $g['id'], $i );
		}
		if ( ! empty( $g['fuente'] ) ) {
			$filas = array_values( array_filter( pm_filas( 'fuentes', $g['id'] ), 'is_array' ) );
			update_field( 'fuentes', array_merge( $filas, [ $g['fuente'] ] ), $g['id'] );
		}
	}
}

// ==================== Lectura de vuelta ====================
$ok_todo = 0 === $falla;
foreach ( [ 'es', 'pt', 'en' ] as $i ) {
	$p = pm_buscar( 'pm_destino', 'goya', $i );
	if ( ! $p ) {
		continue;
	}
	$todo   = wp_json_encode( pm_filas( 'faqs', $p->ID ), JSON_UNESCAPED_UNICODE );
	$nuevo  = str_contains( $todo, 'Humming Airways' );
	$viejo  = str_contains( $todo, mb_substr( $vieja[ $i ], 0, 40 ) );
	$esperado = $aplicar ? ( $nuevo && ! $viejo ) : ( ! $nuevo && $viejo || ( $nuevo && ! $viejo ) ); // dry run: either still the old one (to change) or already new
	WP_CLI::log( ( $aplicar ? 'VERIFICADO' : 'SIMULACRO' ) . " goya ($i): FAQ con el texto nuevo " . ( $nuevo ? 'sí' : 'no' ) . '; frase vieja ' . ( $viejo ? 'sigue' : 'fuera' ) );
	$ok_todo = $ok_todo && $esperado;
}
foreach ( [ 'es', 'en', 'pt' ] as $i ) {
	$r = pm_hv_nota( $clave, $i );
	if ( $aplicar ) {
		$ok_todo = $ok_todo && (bool) $r;
		WP_CLI::log( ( $r ? 'VERIFICADO' : 'FALLÓ' ) . ": nota ($i) " . ( $r ? get_permalink( $r->ID ) : 'no existe' ) );
	}
}
if ( $falla ) {
	WP_CLI::warning( "$falla avisos: revisalos antes de aplicar." );
}
WP_CLI::log( ( $ok_todo ? 'VERIFICADO' : 'FALLÓ' ) . ( $aplicar ? ': nota en es/en/pt y FAQ de Goya leídas de vuelta' : ' (simulacro): plan válido, no se escribió nada' ) . " ($clave)" );
WP_CLI::success( ( $aplicar ? 'Aplicado' : 'Simulacro terminado' ) . '.' );
