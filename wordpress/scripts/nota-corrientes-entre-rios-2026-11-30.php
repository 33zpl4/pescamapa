<?php
/**
 * Note «Corrientes o Entre Ríos para pescar dorado: diferencias, época y cuántos días» (es + en + pt siblings, clave corrientes-o-entre-rios-dorado), 30/11/2026.
 * Why (owner-approved 30/11/2026): Search Console shows the English dorado pages are the ones Google already shows and almost nothing in Portuguese; assistants also search across languages.
 * A test persona (a Brazilian angler organising an April trip for four friends) asked an assistant «Corrientes ou Entre Ríos, e quantos dias valem a pena?» and «Quanto custa um pacote de 4 dias, tudo incluso,
 * e o que não entra no preço?»; the answer came from memory with no sources, got the closed season wrong, said catch and release is «most» operations (in Corrientes it is mandatory) and said nothing about boats per
 * group, the licence cost or the Uruguay river closed season. This note answers with dated, sourced facts. Every fact and its source: docs/borradores/corrientes-o-entre-rios-2026-11-30.md.
 * Format: answer first (five key facts, the box the note template shows first), then the comparison as two cards (`regla camino` group, one list of the same seven attributes each: reads at 390 px with the
 * theme CSS), days (a card with the ladder), four friends and boats, what to check, the service and a six-question FAQ. nota_tipo = como (NOT nota_informativa: a commercial call is allowed).
 * No lodge is named in the body; the prices are those of notes already published (viaje-dorado-amigos-precios, precio-viaje-dorado-lodge), unnamed.
 * Creates the es row first and then the en and pt siblings (shared fields nota_tipo / nota_fecha / nota_origen / photo live on the es row; the siblings carry clave + idioma + their own text, as in
 * nota-cuatro-caminos-traducciones-2026-11-29). Cover photo: reuses an existing attachment (first of the notes in $foto_de that has one); no new image.
 * Idempotent: a language whose clave + idioma row exists is skipped; a slug used by another note stops the run before anything is written. Dry run first ($aplicar = false).
 * Run with wp-script.yml (script = nota-corrientes-entre-rios-2026-11-30).
 */
// --- Helpers shared by the seo-consultas-2026-11-13 scripts (copied in each file: wp-script.yml sends one file) ---
// --- Helpers shared by the seo-consultas-2026-11-13 scripts (copied in each file: wp-script.yml sends one file) ---
if ( ! function_exists( 'pm_sc_h2' ) ) {
	function pm_sc_h2( string $texto, int $nivel = 2 ): string {
		return "<!-- wp:heading" . ( 2 === $nivel ? '' : ' {"level":' . $nivel . '}' ) . " -->\n<h{$nivel} class=\"wp-block-heading\">{$texto}</h{$nivel}>\n<!-- /wp:heading -->\n\n";
	}
	function pm_sc_p( string $html ): string {
		return "<!-- wp:paragraph -->\n<p>{$html}</p>\n<!-- /wp:paragraph -->\n\n";
	}
	function pm_sc_lista( array $items ): string {
		$li = implode( '', array_map( fn( $i ) => "<!-- wp:list-item --><li>{$i}</li><!-- /wp:list-item -->", $items ) );
		return "<!-- wp:list -->\n<ul class=\"wp-block-list\">{$li}</ul>\n<!-- /wp:list -->\n\n";
	}
	/** FAQ as a group block with the class pm-faq: visible on the page and read by pm_faqs_contenido() for the FAQPage JSON-LD. */
	function pm_sc_faq( array $faqs ): string {
		$in = '';
		foreach ( $faqs as [ $q, $a ] ) {
			$in .= "<!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">{$q}</h3>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>{$a}</p>\n<!-- /wp:paragraph -->\n\n";
		}
		return "<!-- wp:group {\"className\":\"pm-faq\"} -->\n<div class=\"wp-block-group pm-faq\">" . rtrim( $in ) . "</div>\n<!-- /wp:group -->\n\n";
	}
	function pm_sc_a( string $url, string $texto ): string {
		return '<a href="' . esc_url( $url ) . '">' . $texto . '</a>';
	}
	/** Heading blocks with offset: [ [ offset, texto plano ], … ]. */
	function pm_sc_encabezados( string $c ): array {
		preg_match_all( '#<!-- wp:heading[^>]*-->\s*<h[1-6][^>]*>(.*?)</h[1-6]>\s*<!-- /wp:heading -->#su', $c, $m, PREG_OFFSET_CAPTURE );
		$out = [];
		foreach ( $m[0] as $n => $b ) {
			$out[] = [ $b[1], trim( wp_strip_all_tags( $m[1][ $n ][0] ) ), strlen( $b[0] ) ];
		}
		return $out;
	}
	/** Offset of the first heading whose text matches $regex, or null. */
	function pm_sc_pos_encabezado( string $c, string $regex ): ?int {
		foreach ( pm_sc_encabezados( $c ) as [ $pos, $texto ] ) {
			if ( preg_match( $regex, $texto ) ) {
				return $pos;
			}
		}
		return null;
	}
	/** Offset just after the first paragraph block whose plain text matches $regex, or null. */
	function pm_sc_pos_tras_parrafo( string $c, string $regex ): ?int {
		preg_match_all( '#<!-- wp:paragraph[^>]*-->\s*<p[^>]*>(.*?)</p>\s*<!-- /wp:paragraph -->\s*#su', $c, $m, PREG_OFFSET_CAPTURE );
		foreach ( $m[0] as $n => $b ) {
			if ( preg_match( $regex, wp_strip_all_tags( $m[1][ $n ][0] ) ) ) {
				return $b[1] + strlen( $b[0] );
			}
		}
		return null;
	}
	function pm_sc_insertar( string $c, int $pos, string $bloque ): string {
		return substr( $c, 0, $pos ) . $bloque . substr( $c, $pos );
	}
	/** Save post content and fail loudly when the read-back differs. */
	function pm_sc_guardar( int $id, string $nuevo, array $debe_contener, string $etiqueta ): void {
		$r = wp_update_post( [ 'ID' => $id, 'post_content' => wp_slash( $nuevo ) ], true );
		if ( is_wp_error( $r ) ) {
			WP_CLI::error( $etiqueta . ': ' . $r->get_error_message() );
		}
		$leido = get_post( $id )->post_content;
		foreach ( $debe_contener as $t ) {
			if ( false === strpos( $leido, $t ) ) {
				WP_CLI::error( "$etiqueta: la lectura de vuelta no contiene «{$t}»." );
			}
		}
	}
	function pm_sc_modo( bool $aplicar ): string {
		return $aplicar ? 'APLICA' : 'SIMULACRO';
	}
}
if ( ! function_exists( 'pm_cc_tarjeta' ) ) {
	/** One route as a card: the theme's `regla` box (cream) with a heading and a list of "Label: text" lines. $titulo may carry links. */
	function pm_cc_tarjeta( string $titulo, array $filas ): string {
		$li = '';
		foreach ( $filas as [ $rotulo, $texto ] ) {
			$li .= "<!-- wp:list-item --><li><strong>{$rotulo}:</strong> {$texto}</li><!-- /wp:list-item -->";
		}
		return "<!-- wp:group {\"className\":\"regla camino\"} -->\n<div class=\"wp-block-group regla camino\"><!-- wp:heading {\"level\":3} -->\n<h3 class=\"wp-block-heading\">{$titulo}</h3>\n<!-- /wp:heading -->\n<!-- wp:list -->\n<ul class=\"wp-block-list\">{$li}</ul>\n<!-- /wp:list --></div>\n<!-- /wp:group -->\n\n";
	}
	function pm_cc_lista_ord( array $items ): string {
		$li = implode( '', array_map( fn( $i ) => "<!-- wp:list-item --><li>{$i}</li><!-- /wp:list-item -->", $items ) );
		return "<!-- wp:list {\"ordered\":true} -->\n<ol class=\"wp-block-list\">{$li}</ol>\n<!-- /wp:list -->\n\n";
	}
}

$aplicar = false;
$hoy     = '20261130';
$clave   = 'corrientes-o-entre-rios-dorado';
$foto_de = [ 'golden-dorado-guia', 'viaje-dorado-amigos-precios', 'precio-pesca-patagonia-sur' ]; // notes whose cover photo can be reused: the first one that has a photo wins

// --- TEXTS (read by the docs generator up to the END TEXTS marker) ---
$N = [];
$N['es'] = [
	'titulo' => 'Corrientes o Entre Ríos para pescar dorado: diferencias, época y cuántos días',
	'slug' => 'corrientes-o-entre-rios-para-pescar-dorado',
	'seo_title' => 'Corrientes o Entre Ríos para pescar dorado: cuántos días',
	'seo_description' => 'Corrientes o Entre Ríos para pescar dorado: río, época, veda, licencia, cómo llegar y cuántos días conviene ir, con precios fechados y fuentes.',
	'bajada' => 'Dónde pescar dorado en abril, qué cambia entre Corrientes y Entre Ríos y cuántos días vale la pena ir, con reglas y precios fechados.',
	'datos' => [
		'Dónde: Corrientes (río Paraná) tiene vuelo directo desde Buenos Aires y lodges a 30 a 45 minutos del aeropuerto; en Entre Ríos se pesca en La Zona de Concordia (río Uruguay), a unas 4 h 40 por ruta.',
		'Cuándo: abril sirve en las dos. Entre Ríos tiene veda del dorado del 1 de septiembre al 31 de diciembre; Corrientes no tiene veda por fechas (octubre a abril, según nuestro calendario).',
		'Cuántos días: planificá al menos 3 días de pesca, 4 si podés; el nivel del río o el clima pueden costarte uno.',
		'Cuánto: en Corrientes, de US$ 4.050 (3 noches, 2 días de pesca) a US$ 7.950 (7 noches, 6 días) por persona en un grupo de lodges; en esa escala la licencia y los traslados van aparte.',
		'Qué comprobar: cierres por tramo en Corrientes, licencia, pescadores por lancha (cuatro amigos son dos lanchas) y traslado.',
	],
	'intro' => '<strong>¿Querés comparar lugares sin escribirle a cada uno?</strong> Contanos una vez dónde, cuándo y con quién viajás: escribimos a los lodges y guías que encajan y en 24 a 48 horas recibís sus opciones para comparar. Es gratis para vos. <a href="{viaje}">Armar el viaje</a>.',
	'h_comp' => 'Corrientes o Entre Ríos: la comparación',
	'comp_p' => 'Los mismos siete datos para cada región. En las dos, el dorado se devuelve.',
	'tarjetas' => [
		[ 'Corrientes (río Paraná)', [
			[ 'Dónde se pesca', 'Alto Paraná (Itatí, Itá Ibaté) y Paraná medio (Esquina).' ],
			[ 'Río', 'Paraná.' ],
			[ 'Época', 'octubre a abril, según nuestro calendario. Abril está dentro; el nivel del río mueve los meses.' ],
			[ 'Veda y reglas', 'sin veda por fechas. Dorado y surubí, solo con devolución todo el año (Disposición 853/22). Puede haber cierres extraordinarios por tramo del río: consultá a Recursos Naturales antes de salir.' ],
			[ 'Licencia', 'el turista extranjero paga en litros de nafta súper: 16 litros por 1 día, 36 por 6 días. El importe cambia con la nafta.' ],
			[ 'Desde Buenos Aires', 'vuelos directos a Corrientes o a Resistencia y 30 a 45 minutos hasta los lodges de Itatí e Itá Ibaté. Esquina queda a unos 600 km por ruta.' ],
			[ 'Formato y precio', 'lodges con paquete de 3 a 7 noches, de US$ 4.050 a US$ 7.950 por persona (escala más abajo); posadas simples en Esquina, desde US$ 605 por persona por 3 noches y 2 días de pesca.' ],
		] ],
		[ 'Entre Ríos (Concordia y La Paz)', [
			[ 'Dónde se pesca', 'Concordia, en La Zona bajo la represa de Salto Grande, y La Paz.' ],
			[ 'Río', 'Uruguay (Concordia) y Paraná (La Paz).' ],
			[ 'Época', 'abril está abierto. La veda del dorado va del 1 de septiembre al 31 de diciembre de cada año.' ],
			[ 'Veda y reglas', 'veda anual del 1/9 al 31/12 (río Uruguay: CARU, Resolución 111/2023; aguas de Entre Ríos, como La Paz: Resolución 687/18). El resto del año, solo con devolución (Ley 11.174). En La Zona, solo de lunes a jueves, de día, con un número limitado de lanchas por permiso (CARU, Res. 37/2023).' ],
			[ 'Licencia', 'permiso de turista extranjero por 5 días: $ 24.251,60 (lista de octubre de 2026). Cambia: calculala en la calculadora.' ],
			[ 'Desde Buenos Aires', 'Concordia queda a unos 425 km por ruta, unas 4 h 40. No hay vuelo directo: Aeroparque a Paraná son 1 h 10 más unos 260 km por ruta, y no conviene.' ],
			[ 'Formato y precio', 'salidas en lancha de lunes a jueves en La Zona; el precio lo cotizamos lugar por lugar.' ],
		] ],
	],
	'comp_pie' => '<em>Licencias, precios y cierres cambian: confirmalos antes de reservar. Calculá la licencia en la <a href="{p:licencia}">calculadora de licencia</a> y el total en el <a href="{p:estimador}">estimador de costo</a>; para elegir el mes, mirá el <a href="{p:calendario}">calendario de pesca</a>.</em>',
	'h_dias' => 'Cuántos días conviene ir',
	'dias_p' => 'Los programas con precio publicado van de 2 a 6 días de pesca. Esta es la escala de un grupo de lodges de Corrientes, por persona, en habitación doble y con guía compartido (2026/27):',
	'dias_titulo' => 'Lodges de Corrientes: precio por persona',
	'dias_filas' => [
		[ '3 noches, 2 días de pesca', 'US$ 4.050 (US$ 2.025 por día de pesca)' ],
		[ '4 noches, 3 días de pesca', 'US$ 5.350 (US$ 1.783 por día)' ],
		[ '5 noches, 4 días de pesca', 'US$ 6.495 (US$ 1.624 por día)' ],
		[ '6 noches, 5 días de pesca', 'US$ 7.595 (US$ 1.519 por día)' ],
		[ '7 noches, 6 días de pesca', 'US$ 7.950 (US$ 1.325 por día)' ],
	],
	'dias_p2' => 'Cada día de pesca de más baja el precio por día. En esa escala la habitación individual suma 60 % y la licencia y los traslados no entran. Otro lodge del Alto Paraná publica 5 noches y 4 días de pesca a US$ 5.100 (tarifa de agencia, 2026). Más escalas: <a href="{n:cuanto-cuesta-viaje-pesca-argentina}">cuánto cuesta un viaje de pesca a la Argentina</a> y <a href="{n:viaje-dorado-amigos-precios}">el viaje de dorado con amigos</a>.',
	'dias_p3' => '<strong>Nuestra lectura:</strong> planificá al menos 3 días de pesca y, si podés, 4. El nivel del río o el clima pueden costarte una jornada; con 3, perder una todavía te deja dos.',
	'h_lanchas' => 'Cuatro amigos: cuántas lanchas',
	'lanchas' => [
		'En los programas que publican la regla van dos pescadores por lancha, y algunos aceptan tres. Cuatro amigos son, entonces, dos lanchas.',
		'<strong>Preguntá cuántos pescadores por lancha y si el precio es por persona o por lancha.</strong> En una posada de Esquina, por ejemplo, el precio es de US$ 605 por persona en un grupo de tres y de US$ 705 en uno de dos: el tamaño del grupo cambia lo que pagás.',
	],
	'h_comprobar' => 'Lo que conviene comprobar antes de reservar',
	'comprobar' => [
		'<strong>Cierres:</strong> en Entre Ríos, la veda del dorado del 1/9 al 31/12; en Corrientes, los cierres extraordinarios por tramo, que pueden cambiar en poco tiempo (en septiembre de 2026 hubo tramos cerrados y se levantaron el 29/9, según la prensa). Consultá a Recursos Naturales antes de salir.',
		'<strong>Licencia:</strong> incluida o aparte, y de qué categoría. Calculala en la <a href="{p:licencia}">calculadora de licencia</a>. Si viajás desde Brasil: <a href="{n:pesca-desde-brasil-corrientes}">pesca en Corrientes desde Brasil</a>.',
		'<strong>Pescadores por lancha</strong> y si el precio es por persona o por lancha.',
		'<strong>Traslado:</strong> desde el aeropuerto de Corrientes o de Resistencia (o hasta Concordia), incluido o aparte.',
		'<strong>Qué incluye:</strong> comidas, bebidas, guía compartido o privado, carnada, combustible y equipo; la habitación individual y los acompañantes pueden costar extra.',
		'<strong>La Zona de Concordia:</strong> solo de lunes a jueves, de día y con lanchas limitadas por permiso: preguntá con tiempo por las fechas con lugar. Detalle en <a href="{n:la-zona-salto-grande}">La Zona (Salto Grande)</a>.',
	],
	'comprobar_p' => 'La lista completa de qué pedirle a cada lugar para poder comparar: <a href="{n:como-pedir-presupuestos-pesca-argentina}">cuatro caminos para pedir presupuestos de pesca</a>.',
	'h_pedir' => 'Contanos una vez y recibí opciones, gratis',
	'pedir_l' => [
		'<strong>Contanos tu viaje:</strong> dónde, cuándo, con quién y cuántos pescan. Un solo pedido.',
		'<strong>Escribimos a los lodges y guías</strong> que encajan con tu pedido.',
		'<strong>En 24 a 48 horas recibís sus opciones</strong> para comparar. Elegís y reservás directo, al mismo precio.',
	],
	'pedir_p' => '<strong>Gratis para vos.</strong> <a href="{viaje}">Armar el viaje en el formulario</a> o ver <a href="{p:presupuesto}">cómo es el pedido de presupuesto</a>.',
	'faq_h' => 'Preguntas frecuentes',
	'faq' => [
		[ '¿Hay veda de dorado?', 'Depende de la región. En Corrientes no hay veda por fechas: el dorado y el surubí se pescan todo el año, pero solo con devolución (Disposición 853/22), y Recursos Naturales puede cerrar tramos del río por un tiempo: consultá antes de salir. En Entre Ríos hay veda del dorado del 1 de septiembre al 31 de diciembre de cada año (río Uruguay: Resolución CARU 111/2023; aguas de Entre Ríos, como La Paz: Resolución 687/18). El resto del año, con devolución (Ley 11.174).' ],
		[ '¿Cuántos días conviene ir?', 'Nuestra lectura: al menos 3 días de pesca y, si podés, 4. Los programas con precio publicado van de 2 a 6 días de pesca y cada día de más baja el precio por día. El río o el clima pueden costarte una jornada.' ],
		[ '¿Cuánto cuesta un paquete de 4 días?', 'En la escala de un grupo de lodges de Corrientes (2026/27, por persona, habitación doble, guía compartido): 4 noches y 3 días de pesca, US$ 5.350; 5 noches y 4 días de pesca, US$ 6.495. En esa escala no entran la licencia ni los traslados, y la habitación individual suma 60 %. Otro lodge del Alto Paraná publica 5 noches y 4 días a US$ 5.100 (tarifa de agencia, 2026). Qué incluye cada uno cambia: preguntalo antes de comparar.' ],
		[ '¿Puedo pescar en abril?', 'Sí, en las dos regiones. En Corrientes abril está dentro de la temporada de octubre a abril (nuestra lectura del calendario) y el nivel del río mueve los meses. En Entre Ríos abril queda fuera de la veda, que va del 1 de septiembre al 31 de diciembre.' ],
		[ '¿Hace falta licencia?', 'Sí. En Corrientes, el turista extranjero paga en litros de nafta súper: 16 litros por 1 día y 36 por 6 días. En Entre Ríos, el permiso para extranjeros por 5 días costaba $ 24.251,60 en la lista de octubre de 2026. Los valores cambian: calculalos en la <a href="{p:licencia}">calculadora de licencia</a>. Algunos paquetes la incluyen y otros no: preguntalo.' ],
		[ '¿Cuántos pescan por lancha?', 'En los programas que publican la regla, dos por lancha; algunos aceptan tres. Cuatro amigos son dos lanchas. Preguntá si el precio es por persona o por lancha.' ],
	],
	'cierre' => '<em>Revisado el 30/11/2026. Licencias, precios y cierres cambian: confirmalos antes de reservar.</em>',
];
$N['en'] = [
	'titulo' => 'Corrientes or Entre Ríos for golden dorado: differences, season and how many days',
	'slug' => 'corrientes-or-entre-rios-for-golden-dorado',
	'seo_title' => 'Corrientes or Entre Ríos for golden dorado: how many days',
	'seo_description' => 'Corrientes or Entre Ríos for golden dorado: river, season, closed season, licence, how to get there and how many days to plan, with dated prices and sources.',
	'bajada' => 'Where to fish golden dorado in April, what changes between Corrientes and Entre Ríos and how many days are worth it, with dated rules and prices.',
	'datos' => [
		'Where: Corrientes (Paraná River) has non-stop flights from Buenos Aires and lodges 30 to 45 minutes from the airport; in Entre Ríos you fish La Zona at Concordia (Uruguay River), about 4 h 40 by road.',
		'When: April works in both. Entre Ríos has a dorado closed season from 1 September to 31 December; Corrientes has no closed season by dates (October to April, by our calendar).',
		'How many days: plan at least 3 fishing days, 4 if you can; river level or weather can cost you one.',
		'How much: in Corrientes, from US$ 4,050 (3 nights, 2 fishing days) to US$ 7,950 (7 nights, 6 days) per person at one group of lodges; on that scale the licence and transfers are extra.',
		'What to check: extraordinary closures by stretch in Corrientes, the licence, anglers per boat (four friends are two boats) and the transfer.',
	],
	'intro' => '<strong>Want to compare places without writing to each one?</strong> Tell us once where, when and with whom you are travelling: we write to the lodges and guides that fit, and within 24 to 48 hours you receive their options to compare. It is free for you. <a href="{viaje}">Plan the trip</a>.',
	'h_comp' => 'Corrientes or Entre Ríos: the comparison',
	'comp_p' => 'The same seven facts for each region. In both, the dorado is released.',
	'tarjetas' => [
		[ 'Corrientes (Paraná River)', [
			[ 'Where you fish', 'Upper Paraná (Itatí, Itá Ibaté) and middle Paraná (Esquina).' ],
			[ 'River', 'Paraná.' ],
			[ 'Season', 'October to April, by our calendar. April is inside it; the river level moves the months.' ],
			[ 'Closed season and rules', 'no closed season by dates. Golden dorado and surubí are catch and release only, all year (Disposición 853/22). There can be extraordinary closures by stretch of river: ask the Natural Resources office before you go.' ],
			[ 'Licence', 'a foreign tourist pays in litres of super petrol: 16 litres for 1 day, 36 for 6 days. The amount changes with the fuel price.' ],
			[ 'From Buenos Aires', 'non-stop flights to Corrientes or Resistencia, then 30 to 45 minutes to the lodges around Itatí and Itá Ibaté. Esquina is about 600 km by road.' ],
			[ 'Format and price', 'lodge packages of 3 to 7 nights, US$ 4,050 to US$ 7,950 per person (ladder below); simple inns in Esquina from US$ 605 per person for 3 nights and 2 fishing days.' ],
		] ],
		[ 'Entre Ríos (Concordia and La Paz)', [
			[ 'Where you fish', 'Concordia, in La Zona below the Salto Grande dam, and La Paz.' ],
			[ 'River', 'Uruguay (Concordia) and Paraná (La Paz).' ],
			[ 'Season', 'April is open. The dorado closed season runs from 1 September to 31 December every year.' ],
			[ 'Closed season and rules', 'yearly closed season from 1/9 to 31/12 (Uruguay River: CARU Resolution 111/2023; Entre Ríos waters, such as La Paz: Resolution 687/18). The rest of the year, catch and release only (Law 11.174). In La Zona, only Monday to Thursday, daytime, with a limited number of boats under a permit (CARU Res. 37/2023).' ],
			[ 'Licence', 'foreign tourist permit for 5 days: ARS 24,251.60 (October 2026 price list). It changes: work it out in the calculator.' ],
			[ 'From Buenos Aires', 'Concordia is about 425 km by road, around 4 h 40. There is no direct flight: Aeroparque to Paraná is 1 h 10 plus about 260 km by road, which is not worth it.' ],
			[ 'Format and price', 'boat outings Monday to Thursday in La Zona; we quote the price place by place.' ],
		] ],
	],
	'comp_pie' => '<em>Licences, prices and closures change: confirm them before booking. Work out the licence in the <a href="{p:licencia}">licence calculator</a> and the total in the <a href="{p:estimador}">cost estimator</a>; to choose the month, see the <a href="{p:calendario}">fishing calendar</a>.</em>',
	'h_dias' => 'How many days to plan',
	'dias_p' => 'Programmes with a published price run from 2 to 6 fishing days. This is the ladder of one group of lodges in Corrientes, per person, double room and shared guide (2026/27):',
	'dias_titulo' => 'Corrientes lodges: price per person',
	'dias_filas' => [
		[ '3 nights, 2 fishing days', 'US$ 4,050 (US$ 2,025 per fishing day)' ],
		[ '4 nights, 3 fishing days', 'US$ 5,350 (US$ 1,783 per day)' ],
		[ '5 nights, 4 fishing days', 'US$ 6,495 (US$ 1,624 per day)' ],
		[ '6 nights, 5 fishing days', 'US$ 7,595 (US$ 1,519 per day)' ],
		[ '7 nights, 6 fishing days', 'US$ 7,950 (US$ 1,325 per day)' ],
	],
	'dias_p2' => 'Each extra fishing day lowers the price per day. On that ladder a single room adds 60 % and the licence and transfers are not included. Another lodge on the Upper Paraná publishes 5 nights and 4 fishing days at US$ 5,100 (agency rate, 2026). More ladders: <a href="{n:cuanto-cuesta-viaje-pesca-argentina}">how much a fishing trip to Argentina costs</a> and <a href="{n:viaje-dorado-amigos-precios}">the dorado trip with friends</a>.',
	'dias_p3' => '<strong>Our reading:</strong> plan at least 3 fishing days and, if you can, 4. River level or weather can cost you a day; with 3, losing one still leaves you two.',
	'h_lanchas' => 'Four friends: how many boats',
	'lanchas' => [
		'In the programmes that publish the rule, two anglers go in each boat, and some accept three. Four friends are, then, two boats.',
		'<strong>Ask how many anglers per boat and whether the price is per person or per boat.</strong> At an inn in Esquina, for example, the price is US$ 605 per person in a group of three and US$ 705 in a group of two: the size of the group changes what you pay.',
	],
	'h_comprobar' => 'What to check before you book',
	'comprobar' => [
		'<strong>Closures:</strong> in Entre Ríos, the dorado closed season from 1/9 to 31/12; in Corrientes, extraordinary closures by stretch, which can change within days (in September 2026 some stretches were closed and reopened on 29/9, according to the press). Ask the Natural Resources office before you go.',
		'<strong>Licence:</strong> included or separate, and which category. Work it out in the <a href="{p:licencia}">licence calculator</a>. If you travel from Brazil: <a href="{n:pesca-desde-brasil-corrientes}">fishing in Corrientes from Brazil</a>.',
		'<strong>Anglers per boat</strong> and whether the price is per person or per boat.',
		'<strong>Transfer:</strong> from Corrientes or Resistencia airport (or to Concordia), included or separate.',
		'<strong>What is included:</strong> meals, drinks, shared or private guide, bait, fuel and gear; a single room and companions can cost extra.',
		'<strong>La Zona at Concordia:</strong> Monday to Thursday only, daytime, with a limited number of boats under a permit: ask early about dates with space. Details in <a href="{n:la-zona-salto-grande}">La Zona (Salto Grande)</a>.',
	],
	'comprobar_p' => 'The full list of what to ask each place so you can compare: <a href="{n:como-pedir-presupuestos-pesca-argentina}">four ways to request fishing quotes</a>.',
	'h_pedir' => 'Tell us once and get options, free',
	'pedir_l' => [
		'<strong>Tell us about your trip:</strong> where, when, with whom and how many of you fish. One request.',
		'<strong>We write to the lodges and guides</strong> that fit your request.',
		'<strong>Within 24 to 48 hours you receive their options</strong> to compare. You choose and book directly, at the same price.',
	],
	'pedir_p' => '<strong>Free for you.</strong> <a href="{viaje}">Plan the trip in the form</a> or see <a href="{p:presupuesto}">how the quote request works</a>.',
	'faq_h' => 'Frequently asked questions',
	'faq' => [
		[ 'Is there a closed season for golden dorado?', 'It depends on the region. In Corrientes there is no closed season by dates: dorado and surubí can be fished all year, but catch and release only (Disposición 853/22), and the Natural Resources office can close stretches of the river for a while: ask before you go. In Entre Ríos the dorado is closed from 1 September to 31 December every year (Uruguay River: CARU Resolution 111/2023; Entre Ríos waters, such as La Paz: Resolution 687/18). The rest of the year, catch and release (Law 11.174).' ],
		[ 'How many days should I plan?', 'Our reading: at least 3 fishing days and, if you can, 4. Programmes with a published price run from 2 to 6 fishing days and each extra day lowers the price per day. River level or weather can cost you a day.' ],
		[ 'How much does a 4-day package cost?', 'On the ladder of one group of lodges in Corrientes (2026/27, per person, double room, shared guide): 4 nights and 3 fishing days, US$ 5,350; 5 nights and 4 fishing days, US$ 6,495. On that ladder the licence and transfers are not included, and a single room adds 60 %. Another lodge on the Upper Paraná publishes 5 nights and 4 days at US$ 5,100 (agency rate, 2026). What each one includes changes: ask before you compare.' ],
		[ 'Can I fish in April?', 'Yes, in both regions. In Corrientes April is inside the October to April season (our reading of the calendar) and the river level moves the months. In Entre Ríos April is outside the closed season, which runs from 1 September to 31 December.' ],
		[ 'Do I need a licence?', 'Yes. In Corrientes a foreign tourist pays in litres of super petrol: 16 litres for 1 day and 36 for 6 days. In Entre Ríos the foreign permit for 5 days cost ARS 24,251.60 in the October 2026 price list. The values change: work them out in the <a href="{p:licencia}">licence calculator</a>. Some packages include it and others do not: ask.' ],
		[ 'How many anglers go in each boat?', 'In the programmes that publish the rule, two per boat; some accept three. Four friends are two boats. Ask whether the price is per person or per boat.' ],
	],
	'cierre' => '<em>Reviewed on 30/11/2026. Licences, prices and closures change: confirm them before booking.</em>',
];
$N['pt'] = [
	'titulo' => 'Corrientes ou Entre Ríos para pescar dourado: diferenças, época e quantos dias',
	'slug' => 'corrientes-ou-entre-rios-para-pescar-dourado',
	'seo_title' => 'Corrientes ou Entre Ríos para pescar dourado: quantos dias',
	'seo_description' => 'Corrientes ou Entre Ríos para pescar dourado: rio, época, defeso, licença, como chegar e quantos dias vale a pena ir, com preços datados e fontes.',
	'bajada' => 'Onde pescar dourado em abril, o que muda entre Corrientes e Entre Ríos e quantos dias valem a pena, com regras e preços datados.',
	'datos' => [
		'Onde: Corrientes (rio Paraná) tem voo direto de Buenos Aires e lodges a 30 a 45 minutos do aeroporto; em Entre Ríos você pesca em La Zona, em Concordia (rio Uruguai), a cerca de 4 h 40 por estrada.',
		'Quando: abril serve nas duas. Entre Ríos tem defeso do dourado de 1º de setembro a 31 de dezembro; Corrientes não tem defeso por datas (de outubro a abril, segundo o nosso calendário).',
		'Quantos dias: planeje pelo menos 3 dias de pesca, 4 se puder; o nível do rio ou o clima podem custar um.',
		'Quanto: em Corrientes, de US$ 4.050 (3 noites, 2 dias de pesca) a US$ 7.950 (7 noites, 6 dias) por pessoa em um grupo de lodges; nessa escala a licença e os traslados ficam à parte.',
		'O que conferir: fechamentos extraordinários por trecho em Corrientes, a licença, pescadores por barco (quatro amigos são dois barcos) e o traslado.',
	],
	'intro' => '<strong>Quer comparar lugares sem escrever a cada um?</strong> Conte-nos uma vez onde, quando e com quem você viaja: escrevemos aos lodges e guias que se encaixam e, em 24 a 48 horas, você recebe as opções deles para comparar. É grátis para você. <a href="{viaje}">Planejar a viagem</a>.',
	'h_comp' => 'Corrientes ou Entre Ríos: a comparação',
	'comp_p' => 'Os mesmos sete dados para cada região. Nas duas, o dourado é solto (pesque e solte).',
	'tarjetas' => [
		[ 'Corrientes (rio Paraná)', [
			[ 'Onde se pesca', 'Alto Paraná (Itatí, Itá Ibaté) e Paraná médio (Esquina).' ],
			[ 'Rio', 'Paraná.' ],
			[ 'Época', 'de outubro a abril, segundo o nosso calendário. Abril está dentro; o nível do rio move os meses.' ],
			[ 'Defeso e regras', 'sem defeso por datas. Dourado e surubi: só pesque e solte, o ano todo (Disposición 853/22). Pode haver fechamentos extraordinários por trecho do rio: consulte a Dirección de Recursos Naturales antes de sair.' ],
			[ 'Licença', 'o turista estrangeiro paga em litros de gasolina super: 16 litros por 1 dia, 36 por 6 dias. O valor muda com o preço do combustível.' ],
			[ 'Saindo de Buenos Aires', 'voos diretos para Corrientes ou Resistencia e 30 a 45 minutos até os lodges de Itatí e Itá Ibaté. Esquina fica a cerca de 600 km por estrada.' ],
			[ 'Formato e preço', 'pacotes de lodge de 3 a 7 noites, de US$ 4.050 a US$ 7.950 por pessoa (escala abaixo); pousadas simples em Esquina, a partir de US$ 605 por pessoa por 3 noites e 2 dias de pesca.' ],
		] ],
		[ 'Entre Ríos (Concordia e La Paz)', [
			[ 'Onde se pesca', 'Concordia, em La Zona, abaixo da represa de Salto Grande, e La Paz.' ],
			[ 'Rio', 'Uruguai (Concordia) e Paraná (La Paz).' ],
			[ 'Época', 'abril está aberto. O defeso do dourado vai de 1º de setembro a 31 de dezembro de cada ano.' ],
			[ 'Defeso e regras', 'defeso anual de 1/9 a 31/12 (rio Uruguai: CARU, Resolução 111/2023; águas de Entre Ríos, como La Paz: Resolución 687/18). No resto do ano, só pesque e solte (Lei 11.174). Em La Zona, só de segunda a quinta, de dia, com um número limitado de barcos por permissão (CARU, Res. 37/2023).' ],
			[ 'Licença', 'permissão de turista estrangeiro por 5 dias: ARS 24.251,60 (lista de outubro de 2026). Muda: calcule na calculadora.' ],
			[ 'Saindo de Buenos Aires', 'Concordia fica a cerca de 425 km por estrada, uns 4 h 40. Não há voo direto: de Aeroparque a Paraná são 1 h 10 mais uns 260 km por estrada, e não compensa.' ],
			[ 'Formato e preço', 'saídas de barco de segunda a quinta em La Zona; cotamos o preço lugar por lugar.' ],
		] ],
	],
	'comp_pie' => '<em>Licenças, preços e fechamentos mudam: confirme antes de reservar. Calcule a licença na <a href="{p:licencia}">calculadora de licença</a> e o total no <a href="{p:estimador}">estimador de custo</a>; para escolher o mês, veja o <a href="{p:calendario}">calendário de pesca</a>.</em>',
	'h_dias' => 'Quantos dias vale a pena ir',
	'dias_p' => 'Os programas com preço publicado vão de 2 a 6 dias de pesca. Esta é a escala de um grupo de lodges de Corrientes, por pessoa, em quarto duplo e com guia compartilhado (2026/27):',
	'dias_titulo' => 'Lodges de Corrientes: preço por pessoa',
	'dias_filas' => [
		[ '3 noites, 2 dias de pesca', 'US$ 4.050 (US$ 2.025 por dia de pesca)' ],
		[ '4 noites, 3 dias de pesca', 'US$ 5.350 (US$ 1.783 por dia)' ],
		[ '5 noites, 4 dias de pesca', 'US$ 6.495 (US$ 1.624 por dia)' ],
		[ '6 noites, 5 dias de pesca', 'US$ 7.595 (US$ 1.519 por dia)' ],
		[ '7 noites, 6 dias de pesca', 'US$ 7.950 (US$ 1.325 por dia)' ],
	],
	'dias_p2' => 'Cada dia de pesca a mais baixa o preço por dia. Nessa escala o quarto individual soma 60 % e a licença e os traslados não entram. Outro lodge do Alto Paraná publica 5 noites e 4 dias de pesca a US$ 5.100 (tarifa de agência, 2026). Mais escalas: <a href="{n:cuanto-cuesta-viaje-pesca-argentina}">quanto custa uma viagem de pesca à Argentina</a> e <a href="{n:viaje-dorado-amigos-precios}">a viagem de dourado com amigos</a>.',
	'dias_p3' => '<strong>Nossa leitura:</strong> planeje pelo menos 3 dias de pesca e, se puder, 4. O nível do rio ou o clima podem custar um dia; com 3, perder um ainda deixa dois.',
	'h_lanchas' => 'Quatro amigos: quantos barcos',
	'lanchas' => [
		'Nos programas que publicam a regra, vão dois pescadores por barco, e alguns aceitam três. Quatro amigos são, então, dois barcos.',
		'<strong>Pergunte quantos pescadores por barco e se o preço é por pessoa ou por barco.</strong> Em uma pousada de Esquina, por exemplo, o preço é de US$ 605 por pessoa em um grupo de três e de US$ 705 em um de dois: o tamanho do grupo muda o que você paga.',
	],
	'h_comprobar' => 'O que conferir antes de reservar',
	'comprobar' => [
		'<strong>Fechamentos:</strong> em Entre Ríos, o defeso do dourado de 1/9 a 31/12; em Corrientes, os fechamentos extraordinários por trecho, que podem mudar em pouco tempo (em setembro de 2026 houve trechos fechados e reabertos em 29/9, segundo a imprensa). Consulte a Dirección de Recursos Naturales antes de sair.',
		'<strong>Licença:</strong> incluída ou à parte, e de qual categoria. Calcule na <a href="{p:licencia}">calculadora de licença</a>. Se você viaja do Brasil: <a href="{n:pesca-desde-brasil-corrientes}">pesca em Corrientes a partir do Brasil</a>.',
		'<strong>Pescadores por barco</strong> e se o preço é por pessoa ou por barco.',
		'<strong>Traslado:</strong> do aeroporto de Corrientes ou de Resistencia (ou até Concordia), incluído ou à parte.',
		'<strong>O que está incluído:</strong> refeições, bebidas, guia compartilhado ou privativo, isca, combustível e equipamento; o quarto individual e os acompanhantes podem custar extra.',
		'<strong>La Zona, em Concordia:</strong> só de segunda a quinta, de dia e com barcos limitados por permissão: pergunte com antecedência pelas datas com vaga. Detalhes em <a href="{n:la-zona-salto-grande}">La Zona (Salto Grande)</a>.',
	],
	'comprobar_p' => 'A lista completa do que pedir a cada lugar para poder comparar: <a href="{n:como-pedir-presupuestos-pesca-argentina}">quatro caminhos para pedir orçamentos de pesca</a>.',
	'h_pedir' => 'Conte-nos uma vez e receba opções, grátis',
	'pedir_l' => [
		'<strong>Conte-nos sobre a sua viagem:</strong> onde, quando, com quem e quantos pescam. Um único pedido.',
		'<strong>Escrevemos aos lodges e guias</strong> que se encaixam no seu pedido.',
		'<strong>Em 24 a 48 horas você recebe as opções deles</strong> para comparar. Você escolhe e reserva direto, pelo mesmo preço.',
	],
	'pedir_p' => '<strong>Grátis para você.</strong> <a href="{viaje}">Planejar a viagem no formulário</a> ou ver <a href="{p:presupuesto}">como é o pedido de orçamento</a>.',
	'faq_h' => 'Perguntas frequentes',
	'faq' => [
		[ 'Existe defeso do dourado?', 'Depende da região. Em Corrientes não há defeso por datas: o dourado e o surubi podem ser pescados o ano todo, mas só com pesque e solte (Disposición 853/22), e a Dirección de Recursos Naturales pode fechar trechos do rio por um tempo: consulte antes de sair. Em Entre Ríos há defeso do dourado de 1º de setembro a 31 de dezembro de cada ano (rio Uruguai: Resolução CARU 111/2023; águas de Entre Ríos, como La Paz: Resolución 687/18). No resto do ano, pesque e solte (Lei 11.174).' ],
		[ 'Quantos dias vale a pena ir?', 'Nossa leitura: pelo menos 3 dias de pesca e, se puder, 4. Os programas com preço publicado vão de 2 a 6 dias de pesca e cada dia a mais baixa o preço por dia. O rio ou o clima podem custar um dia.' ],
		[ 'Quanto custa um pacote de 4 dias?', 'Na escala de um grupo de lodges de Corrientes (2026/27, por pessoa, quarto duplo, guia compartilhado): 4 noites e 3 dias de pesca, US$ 5.350; 5 noites e 4 dias de pesca, US$ 6.495. Nessa escala não entram a licença nem os traslados, e o quarto individual soma 60 %. Outro lodge do Alto Paraná publica 5 noites e 4 dias a US$ 5.100 (tarifa de agência, 2026). O que cada um inclui muda: pergunte antes de comparar.' ],
		[ 'Posso pescar em abril?', 'Sim, nas duas regiões. Em Corrientes abril está dentro da temporada de outubro a abril (nossa leitura do calendário) e o nível do rio move os meses. Em Entre Ríos abril fica fora do defeso, que vai de 1º de setembro a 31 de dezembro.' ],
		[ 'Preciso de licença?', 'Sim. Em Corrientes o turista estrangeiro paga em litros de gasolina super: 16 litros por 1 dia e 36 por 6 dias. Em Entre Ríos a permissão para estrangeiros por 5 dias custava ARS 24.251,60 na lista de outubro de 2026. Os valores mudam: calcule-os na <a href="{p:licencia}">calculadora de licença</a>. Alguns pacotes a incluem e outros não: pergunte.' ],
		[ 'Quantos pescadores vão por barco?', 'Nos programas que publicam a regra, dois por barco; alguns aceitam três. Quatro amigos são dois barcos. Pergunte se o preço é por pessoa ou por barco.' ],
	],
	'cierre' => '<em>Revisado em 30/11/2026. Licenças, preços e fechamentos mudam: confirme antes de reservar.</em>',
];
// --- END TEXTS ---

$fn_nota = function ( string $c ) {
	return function ( string $i ) use ( $c ) {
		$p = pm_buscar( 'pm_nota', $c, $i ) ?? pm_buscar( 'pm_nota', $c, 'es' );
		return $p ? get_permalink( $p->ID ) : '';
	};
};
$fn_destino = function ( string $c ) {
	return function ( string $i ) use ( $c ) {
		$p = pm_buscar( 'pm_destino', $c, $i ) ?? pm_buscar( 'pm_destino', $c, 'es' );
		return $p ? get_permalink( $p->ID ) : '';
	};
};
$fn_pagina = function ( string $k ) {
	return function ( string $i ) use ( $k ) {
		return pm_url( PM_SEGMENTOS[ $i ][ $k ], $i );
	};
};
// Sources: [ names by language, url (string or callable by language), official, read date ]. Official = the authority's own page; our pages carry our own dates.
$fuentes_def = [
	[ [ 'es' => 'Dirección de Recursos Naturales de Corrientes: Disposición 853/22 (20/12/2022), dorado y surubí solo con devolución, pacú 45 cm; calendario de pesca del 24/11/2026', 'en' => 'Corrientes Natural Resources office: Disposición 853/22 (20/12/2022), dorado and surubí catch and release only, pacú 45 cm; fishing calendar of 24/11/2026', 'pt' => 'Dirección de Recursos Naturales de Corrientes: Disposición 853/22 (20/12/2022), dourado e surubi só pesque e solte, pacu 45 cm; calendário de pesca de 24/11/2026' ], 'https://www.recnaturalesctes.gob.ar/', 1, '20261124' ],
	[ [ 'es' => 'CARU: Resolución 111/2023, veda del dorado en el río Uruguay del 1 de septiembre al 31 de diciembre', 'en' => 'CARU: Resolution 111/2023, dorado closed season on the Uruguay River from 1 September to 31 December', 'pt' => 'CARU: Resolução 111/2023, defeso do dourado no rio Uruguai de 1º de setembro a 31 de dezembro' ], 'https://www.caru.org.uy/web/wp-content/uploads/2023/08/RESOLUCION-N-111-23-Veda-del-Dorado.pdf', 1, '20261124' ],
	[ [ 'es' => 'Pescamapa: guía de La Paz (Entre Ríos: Resolución 687/18, veda del 1/9 al 31/12; Ley 11.174, devolución obligatoria; revisado el 24/11/2026)', 'en' => 'Pescamapa: La Paz guide (Entre Ríos: Resolution 687/18, closed season 1/9 to 31/12; Law 11.174, mandatory release; checked on 24/11/2026)', 'pt' => 'Pescamapa: guia de La Paz (Entre Ríos: Resolución 687/18, defeso de 1/9 a 31/12; Lei 11.174, soltura obrigatória; revisado em 24/11/2026)' ], $fn_destino( 'la-paz' ), 0, '20261124' ],
	[ [ 'es' => 'Gobierno de Entre Ríos: trámite 708, licencia y permiso de pesca deportiva (costos de octubre de 2026: extranjeros, 5 días)', 'en' => 'Entre Ríos Government: procedure 708, sport fishing licence and permit (October 2026 costs: foreigners, 5 days)', 'pt' => 'Governo de Entre Ríos: trâmite 708, licença e permissão de pesca esportiva (custos de outubro de 2026: estrangeiros, 5 dias)' ], 'https://portal.entrerios.gov.ar/pf/tramite/708/obtener-licencia-y-permiso-de-caza-o-pesca-deportiva', 1, '20261118' ],
	[ [ 'es' => 'Pescamapa: calculadora de licencia de pesca (Corrientes: Disposición 1144/2024, en litros de nafta súper; valores 2026/27)', 'en' => 'Pescamapa: fishing licence calculator (Corrientes: Disposición 1144/2024, in litres of super petrol; 2026/27 values)', 'pt' => 'Pescamapa: calculadora de licença de pesca (Corrientes: Disposición 1144/2024, em litros de gasolina super; valores 2026/27)' ], $fn_pagina( 'licencia' ), 0, '20261106' ],
	[ [ 'es' => 'Pescamapa: La Zona (Salto Grande): reglas del dorado y acceso (CARU, Resolución 37/2023; llamado 01-2026, lunes a jueves)', 'en' => 'Pescamapa: La Zona (Salto Grande): dorado rules and access (CARU, Resolution 37/2023; call 01-2026, Monday to Thursday)', 'pt' => 'Pescamapa: La Zona (Salto Grande): regras do dourado e acesso (CARU, Resolução 37/2023; chamado 01-2026, segunda a quinta)' ], $fn_nota( 'la-zona-salto-grande' ), 0, '20261118' ],
	[ [ 'es' => 'Pescamapa: calendario de pesca (Corrientes: octubre a abril; cierres extraordinarios por tramo)', 'en' => 'Pescamapa: fishing calendar (Corrientes: October to April; extraordinary closures by stretch)', 'pt' => 'Pescamapa: calendário de pesca (Corrientes: outubro a abril; fechamentos extraordinários por trecho)' ], $fn_pagina( 'calendario' ), 0, '20261124' ],
	[ [ 'es' => 'Pescamapa: cuánto cuesta un viaje de pesca de dorado (escala de un grupo de lodges de Corrientes, 2026/27; tarifa de agencia de otro lodge, 2026)', 'en' => 'Pescamapa: how much a dorado fishing trip costs (ladder of one group of lodges in Corrientes, 2026/27; agency rate of another lodge, 2026)', 'pt' => 'Pescamapa: quanto custa uma viagem de pesca de dourado (escala de um grupo de lodges de Corrientes, 2026/27; tarifa de agência de outro lodge, 2026)' ], $fn_nota( 'precio-viaje-dorado-lodge' ), 0, '20261105' ],
	[ [ 'es' => 'Pescamapa: viaje de dorado con amigos (posadas de Esquina, desde US$ 605 y US$ 705 por persona; publicado el 4/11/2026)', 'en' => 'Pescamapa: dorado trip with friends (inns in Esquina, from US$ 605 and US$ 705 per person; published 4/11/2026)', 'pt' => 'Pescamapa: viagem de dourado com amigos (pousadas de Esquina, a partir de US$ 605 e US$ 705 por pessoa; publicado em 4/11/2026)' ], $fn_nota( 'viaje-dorado-amigos-precios' ), 0, '20261104' ],
	[ [ 'es' => 'Pescamapa: pesca en Corrientes desde Brasil (licencia, dos o tres pescadores por lancha)', 'en' => 'Pescamapa: fishing in Corrientes from Brazil (licence, two or three anglers per boat)', 'pt' => 'Pescamapa: pesca em Corrientes a partir do Brasil (licença, dois ou três pescadores por barco)' ], $fn_nota( 'pesca-desde-brasil-corrientes' ), 0, '20261116' ],
	[ [ 'es' => 'Pescamapa: cuánto cuesta un viaje de pesca a la Argentina 2026/27', 'en' => 'Pescamapa: how much a fishing trip to Argentina costs 2026/27', 'pt' => 'Pescamapa: quanto custa uma viagem de pesca à Argentina 2026/27' ], $fn_nota( 'cuanto-cuesta-viaje-pesca-argentina' ), 0, '20261116' ],
	[ [ 'es' => 'Pescamapa: cómo pedir presupuestos de pesca en la Argentina (qué pedirle a cada lugar)', 'en' => 'Pescamapa: how to request fishing quotes in Argentina (what to ask each place)', 'pt' => 'Pescamapa: como pedir orçamentos de pesca na Argentina (o que pedir a cada lugar)' ], $fn_nota( 'como-pedir-presupuestos-pesca-argentina' ), 0, '20261125' ],
	[ [ 'es' => 'Pescamapa: pedir presupuesto a varios lodges de pesca a la vez (cómo funciona)', 'en' => 'Pescamapa: requesting quotes from several fishing lodges at once (how it works)', 'pt' => 'Pescamapa: pedir orçamento a vários lodges de pesca de uma vez (como funciona)' ], $fn_pagina( 'presupuesto' ), 0, '20261125' ],
];

$nota_tipo = 'como';
$origen    = 'Corrientes o Entre Ríos para pescar dorado, 30/11/2026 (aprobado por el dueño: Search Console muestra que Google ya muestra las páginas en inglés del dorado y casi nada en portugués; los asistentes de IA buscan entre idiomas. Una persona de prueba, un pescador brasileño que organiza un viaje de abril para cuatro amigos, le preguntó a un asistente «Corrientes ou Entre Ríos, e quantos dias valem a pena?» y «Quanto custa um pacote de 4 dias, tudo incluso, e o que não entra no preço?»; la respuesta salió de memoria, sin fuentes, con la veda mal, la devolución como «la mayoría» y nada sobre lanchas por grupo, licencia ni veda del río Uruguay). Todo dato y su fuente: docs/borradores/corrientes-o-entre-rios-2026-11-30.md. Traslados desde Buenos Aires: comprobaciones del dueño (25/11/2026, docs/alternativas-dorado-2026-11-28.md, sección 3). Escala de precios y posadas: nuestras notas ya publicadas, sin nombrar lugares. Lo que no se pudo respaldar y quedó afuera (cupos agotados con meses de anticipación en La Zona, precios de paquetes de Entre Ríos, tallas y promedios): ver el borrador. Portada: foto ya cargada de otra nota (la primera con foto de golden-dorado-guia, viaje-dorado-amigos-precios, precio-pesca-patagonia-sur).';

$armar = function ( array $n ): string {
	// The five 'datos' (stored as nota_datos) are the short answer: the note template shows them first in the «Datos clave» box, followed by its own «Pedir opciones» button.
	$c = pm_sc_p( $n['intro'] )
		. pm_sc_h2( $n['h_comp'] ) . pm_sc_p( $n['comp_p'] );
	foreach ( $n['tarjetas'] as [ $titulo, $filas ] ) {
		$c .= pm_cc_tarjeta( $titulo, $filas );
	}
	$c .= pm_sc_p( $n['comp_pie'] )
		. pm_sc_h2( $n['h_dias'] ) . pm_sc_p( $n['dias_p'] ) . pm_cc_tarjeta( $n['dias_titulo'], $n['dias_filas'] ) . pm_sc_p( $n['dias_p2'] ) . pm_sc_p( $n['dias_p3'] )
		. pm_sc_h2( $n['h_lanchas'] ) . implode( '', array_map( 'pm_sc_p', $n['lanchas'] ) )
		. pm_sc_h2( $n['h_comprobar'] ) . pm_cc_lista_ord( $n['comprobar'] ) . pm_sc_p( $n['comprobar_p'] )
		. pm_sc_h2( $n['h_pedir'] ) . pm_cc_lista_ord( $n['pedir_l'] ) . pm_sc_p( $n['pedir_p'] )
		. pm_sc_h2( $n['faq_h'] ) . pm_sc_faq( $n['faq'] )
		. pm_sc_p( $n['cierre'] );
	return $c;
};

/** Resolve {n:clave}, {n:clave|texto}, {p:pagina} (segment of the site) and {viaje}; a note with no sibling in the language falls back to es (logged); fails on anything left over. */
$resolver = function ( string $html, string $i ): string {
	$nota = function ( string $c ) use ( $i ): string {
		$por = [];
		foreach ( get_posts( [ 'post_type' => 'pm_nota', 'post_status' => 'publish', 'meta_key' => 'clave', 'meta_value' => $c, 'numberposts' => -1, 'fields' => 'ids' ] ) as $id ) {
			$por[ pm_idioma_de( (int) $id ) ] = (int) $id;
		}
		if ( ! isset( $por[ $i ] ) ) {
			WP_CLI::log( "  aviso ($i): la nota $c no existe en $i, el enlace va a la página en español." );
		}
		$id = $por[ $i ] ?? ( $por['es'] ?? 0 );
		$id || WP_CLI::error( "No encuentro la nota {$c} (ni en español)." );
		return get_permalink( $id );
	};
	$html = preg_replace_callback( '/\{n:([a-z0-9-]+)\|([^}]+)\}/', fn( $m ) => '<a href="' . esc_url( $nota( $m[1] ) ) . '">' . $m[2] . '</a>', $html );
	$html = preg_replace_callback( '/\{n:([a-z0-9-]+)\}/', fn( $m ) => esc_url( $nota( $m[1] ) ), $html );
	$html = preg_replace_callback( '/\{p:([a-z]+)\}/', function ( $m ) use ( $i ) {
		isset( PM_SEGMENTOS[ $i ][ $m[1] ] ) || WP_CLI::error( "segmento desconocido {$m[1]}" );
		return esc_url( pm_url( PM_SEGMENTOS[ $i ][ $m[1] ], $i ) );
	}, $html );
	$html = str_replace( '{viaje}', esc_url( pm_url_viaje( $i ) ), $html );
	if ( preg_match( '/\{(n:|g:|p:|viaje)[^}]*\}?/', $html, $m ) ) {
		WP_CLI::error( "queda un marcador sin resolver: {$m[0]}" );
	}
	return $html;
};

// Existing rows of this clave, by language (any status).
$existe = fn( string $i ) => array_values( array_filter( get_posts( [ 'post_type' => 'pm_nota', 'post_status' => 'any', 'meta_key' => 'clave', 'meta_value' => $clave, 'numberposts' => -1 ] ), fn( $p ) => pm_idioma_de( $p->ID ) === $i ) );

// Cover photo: the es row of this note if it exists (siblings read the photo from it); else the first note of $foto_de that has one.
$att    = 0;
$att_de = '';
if ( $ya_es = $existe( 'es' ) ) {
	$att    = (int) get_post_thumbnail_id( $ya_es[0]->ID );
	$att_de = "$clave (es) #{$ya_es[0]->ID}";
} else {
	foreach ( $foto_de as $c ) {
		$p = pm_buscar( 'pm_nota', $c, 'es' ) ?? pm_buscar( 'pm_nota', $c, 'en' );
		if ( $p && ( $a = (int) get_post_thumbnail_id( $p->ID ) ) ) {
			$att    = $a;
			$att_de = "$c #{$p->ID}";
			break;
		}
	}
}
$att || WP_CLI::error( 'ninguna nota de portada candidata tiene foto: la foto es obligatoria.' );
WP_CLI::log( "portada: #$att (de $att_de)" );

// Everything is validated for the three languages BEFORE anything is written.
$listos  = [];
$cambios = 0;
foreach ( [ 'es', 'en', 'pt' ] as $i ) {
	$n = $N[ $i ];
	if ( $ya = $existe( $i ) ) {
		WP_CLI::log( "$clave ($i) #{$ya[0]->ID} ya existe: no toco nada." );
		continue;
	}
	$ya_slug = get_posts( [ 'post_type' => 'pm_nota', 'post_status' => 'any', 'name' => $n['slug'], 'numberposts' => 1 ] );
	$ya_slug && WP_CLI::error( "el slug {$n['slug']} ya lo usa #{$ya_slug[0]->ID} con otra clave: no creo la nota ($i)." );
	$tl = mb_strlen( $n['seo_title'] );
	$dl = mb_strlen( $n['seo_description'] );
	( $tl <= 60 && $dl >= 70 && $dl <= 160 ) || WP_CLI::error( "$i: SEO fuera de rango: title $tl / description $dl" );
	count( $n['faq'] ) === 6 || WP_CLI::error( "$i: la FAQ debe tener 6 preguntas." );
	count( $n['datos'] ) === 5 || WP_CLI::error( "$i: debe haber 5 datos clave." );
	foreach ( $n['tarjetas'] as [ $t, $filas ] ) {
		count( $filas ) === 7 || WP_CLI::error( "$i: la tarjeta «$t» debe tener 7 filas." );
	}
	$cuerpo = $resolver( $armar( $n ), $i );
	$plano  = wp_strip_all_tags( $cuerpo . ' ' . implode( ' ', $n['datos'] ) . ' ' . $n['titulo'] . ' ' . $n['bajada'] . ' ' . $n['seo_title'] . ' ' . $n['seo_description'] );
	if ( preg_match( '/PENDIENTE|operador|operator|outfitter|prestador|comparador|comparison site|reembols|refund|reembolso|garant|guarantee|descuento|discount/iu', $plano, $mm ) ) {
		WP_CLI::error( "$i: el texto tiene una palabra prohibida: {$mm[0]}." );
	}
	if ( preg_match( '/\b(free design|design is always free|diseño gratis|projeto grátis)\b/iu', $plano, $mm ) ) {
		WP_CLI::error( "$i: «{$mm[0]}» sin quién ni cuándo." );
	}
	// "free / gratis / grátis" must be visible in the text and the 24–48 h promise too.
	preg_match( '/gratis|free|grátis/iu', $plano ) || WP_CLI::error( "$i: falta «gratis» visible." );
	preg_match( '/24 (a|to) 48/u', $plano ) || WP_CLI::error( "$i: falta «24 a 48 horas»." );
	$datos   = array_map( fn( $d ) => [ 'dato' => $d ], $n['datos'] );
	$fuentes = [];
	foreach ( $fuentes_def as [ $nombres, $url, $oficial, $consultada ] ) {
		$fuentes[] = [ 'nombre' => $nombres[ $i ], 'url' => is_callable( $url ) ? $url( $i ) : $url, 'oficial' => $oficial, 'consultada' => $consultada ];
	}
	foreach ( $fuentes as $f ) {
		$f['url'] || WP_CLI::error( "fuente sin URL: {$f['nombre']}" );
	}
	WP_CLI::log( pm_sc_modo( $aplicar ) . ": $clave ($i) «{$n['titulo']}» (" . mb_strlen( $n['titulo'] ) . " car.) /{$n['slug']}/ — " . str_word_count( $plano ) . ' palabras, ' . count( $n['datos'] ) . ' datos, ' . count( $fuentes ) . ' fuentes, ' . count( $n['faq'] ) . " FAQ; title $tl / description $dl; portada #$att" );
	if ( ! $aplicar ) {
		WP_CLI::log( "  fuentes ($i): " . implode( ' | ', array_map( fn( $f ) => $f['url'], $fuentes ) ) );
	}
	$listos[ $i ] = compact( 'n', 'cuerpo', 'datos', 'fuentes' );
	$cambios++;
}

if ( $aplicar ) {
	foreach ( $listos as $i => [ 'n' => $n, 'cuerpo' => $cuerpo, 'datos' => $datos, 'fuentes' => $fuentes ] ) {
		$id = wp_insert_post( [ 'post_type' => 'pm_nota', 'post_status' => 'publish', 'post_title' => $n['titulo'], 'post_name' => $n['slug'], 'post_content' => wp_slash( $cuerpo ) ], true );
		is_wp_error( $id ) && WP_CLI::error( $id->get_error_message() );
		$campos = [ 'clave' => $clave, 'idioma' => $i, 'autor' => 'Equipo Pescamapa', 'actualizado' => $hoy, 'bajada' => $n['bajada'], 'nota_datos' => $datos, 'fuentes' => $fuentes, 'seo_title' => $n['seo_title'], 'seo_description' => $n['seo_description'] ];
		if ( 'es' === $i ) {
			$campos += [ 'nota_tipo' => $nota_tipo, 'nota_fecha' => $hoy, 'nota_origen' => $origen ];
		}
		foreach ( $campos as $k => $v ) {
			update_field( $k, $v, $id );
		}
		if ( 'es' === $i ) {
			set_post_thumbnail( $id, $att );
			update_post_meta( $id, '_pm_es_editado', time() );
		} else {
			update_post_meta( $id, '_pm_traducido', time() + 1 );
		}
		flush_rewrite_rules( false );
		wp_cache_flush();
		$cont = get_post_field( 'post_content', $id );
		$ok   = get_post( $id )->post_name === $n['slug'] && pm_clave_de( $id ) === $clave && pm_idioma_de( $id ) === $i
			&& count( pm_filas( 'fuentes', $id ) ) === count( $fuentes ) && count( pm_filas( 'nota_datos', $id ) ) === count( $datos )
			&& false !== strpos( $cont, 'pm-faq' ) && count( pm_faqs_contenido( $cont ) ) === count( $n['faq'] )
			&& ! preg_match( '/\{(n|g|p):|\{viaje\}/', $cont )
			&& get_field( 'seo_title', $id ) === $n['seo_title'] && get_field( 'seo_description', $id ) === $n['seo_description'] && get_field( 'bajada', $id ) === $n['bajada']
			&& ( 'es' !== $i || ( get_field( 'nota_tipo', $id ) === $nota_tipo && get_field( 'nota_fecha', $id ) === $hoy ) );
		WP_CLI::log( ( $ok ? 'VERIFIED' : 'FALLÓ' ) . ": $clave ($i) #$id contenido, campos y FAQ (" . count( pm_faqs_contenido( $cont ) ) . ') ' . get_permalink( $id ) );
		$ok || WP_CLI::error( "$clave ($i): la lectura de vuelta no coincide." );
		$resp = wp_remote_get( add_query_arg( 'pm_v', time(), get_permalink( $id ) ), [ 'timeout' => 25 ] );
		$raw  = is_wp_error( $resp ) ? '' : (string) wp_remote_retrieve_body( $resp );
		$html = wp_strip_all_tags( html_entity_decode( $raw, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		$cta  = substr_count( $raw, 'cta-nota' );
		$ok   = 200 === (int) wp_remote_retrieve_response_code( $resp ) && false !== strpos( $html, $n['titulo'] ) && $cta >= 1 && false !== strpos( $html, wp_strip_all_tags( $n['datos'][0] ) );
		WP_CLI::log( ( $ok ? 'VERIFIED' : 'FALLÓ' ) . ": render ($i) con título, datos clave y cta-nota (x$cta)" );
		$ok || WP_CLI::error( "$clave ($i): el render no coincide." );
	}
	$nota_es = $existe( 'es' )[0] ?? null;
	$e       = $nota_es ? pm_nota( $nota_es->ID ) : null;
	$ok      = $e && $e['fecha'] && (int) $e['foto'] === $att;
	foreach ( [ 'en', 'pt' ] as $i ) {
		$x  = $existe( $i )[0] ?? null;
		$ok = $ok && $x && ( $r = pm_nota( $x->ID ) ) && (int) $r['foto'] === $att;
	}
	WP_CLI::log( ( $ok ? 'VERIFIED' : 'FALLÓ' ) . ': es, en y pt leen la misma foto de portada #' . $att );
	$ok || WP_CLI::error( 'las notas no leen la foto como se esperaba.' );
}
WP_CLI::success( ( $aplicar ? 'Aplicado' : 'Simulacro terminado' ) . ": $cambios cambios." );
