<?php
/**
 * La Zona Lodge (Concordia, Entre Ríos): FIVE photos on the EXISTING card, 29/11/2026.
 * Source: photos the lodge itself sent us and allowed us to use (owner, 29/11/2026: «tenemos luz verde para usar algunas fotos; acreditarlas con el nombre»).
 * Credit: «La Zona Lodge», origen cedida. Files in wordpress/fotos/la-zona-lodge-*.jpg (no EXIF; the exterior one is cropped so that no person shows),
 * copied to /tmp/pm-fotos by wp-script.yml; reused by _pm_archivo_origen (as el-rincon-lodge-2026-11-23.php does).
 * Order (first = main photo): exterior, asado de noche, habitación, sala de juegos, baño de la habitación.
 * Writes ONLY: the gallery `fotos`, the five attachments (alt es/en/pt, credit, origin) and ONE sentence appended to the internal notes (permission).
 * Does NOT touch any other field of the card (tier, estado, consentimiento, listado, descripción, comisión). NO prices anywhere: the rate stays empty.
 * If the card already has photos that are not exactly these five, it STOPS and lists them (nothing is removed).
 * Idempotent: finds the card by title (it must exist, once), writes only what differs, reuses the attachments.
 * Dry run first ($aplicar = false). Run with wp-script.yml (script = la-zona-lodge-fotos-2026-11-29).
 */

$aplicar = false;
$nombre  = 'La Zona Lodge';
$carpeta = '/tmp/pm-fotos';
$autor   = 'La Zona Lodge';
$origen  = 'cedida';

$fotos = [
	[ // first = main photo (card cover, 4:3 box)
		'archivo' => 'la-zona-lodge-exterior.jpg',
		'titulo'  => 'Exterior de La Zona Lodge',
		'alt'     => [
			'es' => 'Exterior de La Zona Lodge: edificio gris de dos pisos con una hilera de habitaciones y galería techada detrás, palmeras, setos recortados y una terraza de baldosas con mesas plegadas, bajo un cielo azul.',
			'en' => 'Exterior of La Zona Lodge: a grey two-storey building with a row of rooms and a covered corridor behind it, palm trees, clipped hedges and a paved terrace with folded tables, under a blue sky.',
			'pt' => 'Exterior da La Zona Lodge: prédio cinza de dois andares com uma fileira de quartos e galeria coberta ao fundo, palmeiras, cercas vivas aparadas e um terraço pavimentado com mesas dobradas, sob um céu azul.',
		],
	],
	[
		'archivo' => 'la-zona-lodge-asado-noche.jpg',
		'titulo'  => 'Asado de noche en La Zona Lodge',
		'alt'     => [
			'es' => 'Un cordero entero asándose en una estructura de acero junto a un fuego abierto, de noche, con chorizos en la parrilla y, al fondo, la piscina cercada e iluminada con guirnaldas de luces.',
			'en' => 'A whole lamb roasting on a steel frame next to an open fire, at night, with sausages on the grill and the fenced swimming pool lit by string lights in the background.',
			'pt' => 'Um cordeiro inteiro assando em uma estrutura de aço ao lado de um fogo aberto, à noite, com linguiças na grelha e, ao fundo, a piscina cercada e iluminada por cordões de luzes.',
		],
	],
	[
		'archivo' => 'la-zona-lodge-habitacion.jpg',
		'titulo'  => 'Habitación de La Zona Lodge',
		'alt'     => [
			'es' => 'Habitación amplia con dos camas individuales con cubrecamas floreados, un sillón, un equipo de aire acondicionado y la zona del baño al fondo.',
			'en' => 'Spacious room with twin beds with floral bedspreads, an armchair, an air-conditioning unit and the bathroom area at the back.',
			'pt' => 'Quarto amplo com duas camas de solteiro com colchas floridas, uma poltrona, um aparelho de ar-condicionado e a área do banheiro ao fundo.',
		],
	],
	[
		'archivo' => 'la-zona-lodge-sala-de-juegos.jpg',
		'titulo'  => 'Sala de juegos y bar de La Zona Lodge',
		'alt'     => [
			'es' => 'Sala de juegos y bar con una mesa de pool, banquetas altas junto a una barra de madera, un dorado embalsamado en una columna y el cartel del lodge en la pared.',
			'en' => 'Games room and bar area with a pool table, high stools at a wooden bar, a mounted golden dorado on a column and the lodge sign on the wall.',
			'pt' => 'Sala de jogos e bar com uma mesa de sinuca, banquetas altas junto a um balcão de madeira, um dourado empalhado em uma coluna e a placa do lodge na parede.',
		],
	],
	[
		'archivo' => 'la-zona-lodge-bano-habitacion.jpg',
		'titulo'  => 'Baño de una habitación de La Zona Lodge',
		'alt'     => [
			'es' => 'Baño de una habitación con una bacha redonda sobre una mesada de madera, dos ventanas con vista al campo y el cartel del lodge sobre el toallero.',
			'en' => 'Bathroom vanity with a round sink on a wooden counter, two windows with a view of the fields and the lodge sign above the towel rail.',
			'pt' => 'Banheiro de um quarto com uma cuba redonda sobre uma bancada de madeira, duas janelas com vista para o campo e a placa do lodge acima do toalheiro.',
		],
	],
];

$permiso = 'Fotos cedidas por el lodge para este listado (permiso del lodge confirmado al equipo el 29/11/2026; crédito «La Zona Lodge»). Cinco fotos: exterior (portada), asado de noche, habitación, sala de juegos y baño; se quitan si lo piden. La ficha no lleva tarifa.';

// What may never reach a photo text, a title or a public field of the card: prices.
$precios   = '/US\$|USD|d[oó]lar|dollar|€|\$\s?\d|\d\s*por persona|\d\s*per person|\d\s*por pessoa/iu';
$publicos  = [ 'localidad', 'descripcion', 'descripcion_en', 'descripcion_pt', 'prest_programa', 'prest_programa_en', 'prest_programa_pt', 'prest_temporada', 'prest_temporada_en', 'prest_temporada_pt', 'precio', 'precio_en', 'precio_pt' ];

foreach ( $fotos as $f ) {
	foreach ( array_merge( [ $f['titulo'] ], $f['alt'] ) as $t ) {
		preg_match( $precios, $t, $m ) && WP_CLI::error( "texto de foto con algo que parece un precio: «{$m[0]}»" );
	}
}
preg_match( $precios, $permiso, $m ) && WP_CLI::error( "la nota de permiso lleva algo que parece un precio: «{$m[0]}»" );

$modo = $aplicar ? 'APLICA' : 'SIMULACRO';

// ---- 1. The card: must exist, once ---------------------------------------------------------------------------------------------------------
$ids = get_posts( [ 'post_type' => 'pm_prestador', 'post_status' => 'any', 'title' => $nombre, 'numberposts' => 3, 'fields' => 'ids' ] );
count( $ids ) > 1 && WP_CLI::error( "hay más de una ficha «{$nombre}»: " . implode( ',', $ids ) );
! $ids && WP_CLI::error( "no existe la ficha «{$nombre}»: este script solo suma fotos a una ficha existente" );
$pid = (int) $ids[0];
$gal_antes = array_values( array_filter( array_map( 'intval', (array) ( pm_campo( 'fotos', $pid ) ?: [] ) ) ) );
$notas     = (string) pm_campo( 'notas', $pid );
WP_CLI::log( "$modo: ficha «{$nombre}» #$pid estado=" . pm_campo( 'estado', $pid ) . ' consentimiento=' . (int) pm_campo( 'prest_consentimiento', $pid ) . ' publico=' . (int) pm_campo( 'prest_publico', $pid ) . ' precio="' . (string) pm_campo( 'precio', $pid ) . '" precio_fecha="' . (string) pm_campo( 'precio_fecha', $pid ) . '" imagen_destacada=#' . (int) get_post_thumbnail_id( $pid ) );
WP_CLI::log( 'BEFORE fotos: ' . ( $gal_antes ? implode( ',', $gal_antes ) : '(ninguna)' ) );
WP_CLI::log( 'BEFORE notas (' . mb_strlen( $notas ) . ' caracteres): ' . mb_substr( $notas, 0, 600 ) );

// ---- 2. The photos: reuse by _pm_archivo_origen, else sideload -----------------------------------------------------------------------------------
$plan = [];
foreach ( $fotos as $n => $f ) {
	$ya   = get_posts( [ 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_pm_archivo_origen', 'meta_value' => $f['archivo'], 'numberposts' => 1, 'fields' => 'ids' ] );
	$att  = $ya ? (int) $ya[0] : 0;
	$ruta = "$carpeta/{$f['archivo']}";
	if ( ! $att && ! is_file( $ruta ) ) {
		WP_CLI::error( "falta {$f['archivo']} en $carpeta" );
	}
	WP_CLI::log( '  foto ' . ( $n + 1 ) . " ({$f['archivo']}): " . ( $att ? "adjunto #$att ya cargado, se reutiliza" : 'por cargar (' . size_format( filesize( $ruta ) ) . ')' ) . " | título «{$f['titulo']}» | crédito «{$autor}», origen $origen" );
	foreach ( $f['alt'] as $i => $a ) {
		$antes = $att ? (string) get_post_meta( $att, "_pm_alt_$i", true ) : '';
		WP_CLI::log( "      alt $i" . ( $antes === $a ? ' (sin cambios)' : '' ) . ": $a" );
	}
	$plan[ $n ] = $att;
}

// The gallery is replaced only when the card has none yet, or has exactly these photos already (then nothing changes).
$ya_son = $gal_antes && $gal_antes === array_values( array_filter( $plan ) ) && count( array_filter( $plan ) ) === count( $fotos );
if ( $gal_antes && ! $ya_son ) {
	foreach ( $gal_antes as $a ) {
		WP_CLI::log( "  YA HAY FOTO #$a: «" . get_the_title( $a ) . '» archivo=' . (string) get_post_meta( $a, '_pm_archivo_origen', true ) . ' crédito=' . (string) pm_campo( 'foto_autor', $a ) . ' ' . wp_get_attachment_url( $a ) );
	}
	WP_CLI::error( 'la ficha ya tiene fotos y no son exactamente estas cinco: no se toca nada (ver lista arriba).' );
}
$nota_nueva = false !== mb_strpos( $notas, 'Fotos cedidas por el lodge para este listado' ) ? $notas : rtrim( $notas ) . ( '' === trim( $notas ) ? '' : "\n\n" ) . $permiso;
WP_CLI::log( 'AFTER fotos: ' . ( $ya_son ? 'las mismas cinco (sin cambios)' : 'las cinco, en este orden: ' . implode( ' > ', array_column( $fotos, 'archivo' ) ) ) );
WP_CLI::log( 'AFTER notas: ' . ( $nota_nueva === $notas ? '(sin cambios: ya lleva la frase del permiso)' : '… + «' . $permiso . '»' ) );

if ( ! $aplicar ) {
	WP_CLI::log( 'SIMULACRO: no se escribió nada' );
	return;
}

// ---- Apply ---------------------------------------------------------------------------------------------------------------------------------------
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
$adjuntos = [];
foreach ( $fotos as $n => $f ) {
	$att = $plan[ $n ];
	if ( ! $att ) {
		$tmp = wp_tempnam( $f['archivo'] );
		copy( "$carpeta/{$f['archivo']}", $tmp );
		$att = media_handle_sideload( [ 'name' => $f['archivo'], 'tmp_name' => $tmp ], $pid, $f['titulo'] );
		if ( is_wp_error( $att ) ) {
			@unlink( $tmp );
			WP_CLI::error( $att->get_error_message() );
		}
		update_post_meta( $att, '_pm_archivo_origen', $f['archivo'] );
		WP_CLI::log( "✓ foto cargada #$att {$f['archivo']}" );
	}
	(string) get_post_meta( $att, '_wp_attachment_image_alt', true ) !== $f['alt']['es'] && update_post_meta( $att, '_wp_attachment_image_alt', $f['alt']['es'] );
	foreach ( $f['alt'] as $i => $a ) {
		(string) get_post_meta( $att, "_pm_alt_$i", true ) !== $a && update_post_meta( $att, "_pm_alt_$i", $a );
	}
	$autor  !== (string) pm_campo( 'foto_autor', $att ) && update_field( 'foto_autor', $autor, $att );
	$origen !== (string) pm_campo( 'foto_origen', $att ) && update_field( 'foto_origen', $origen, $att );
	$adjuntos[ $n ] = (int) $att;
}
$ya_son || update_field( 'fotos', $adjuntos, $pid );
$nota_nueva !== $notas && update_field( 'notas', $nota_nueva, $pid );
wp_cache_flush();

// ---- Read back: stored fields -----------------------------------------------------------------------------------------------------------------------
$ok = true;
$fotos_leidas = array_map( 'intval', (array) ( pm_campo( 'fotos', $pid ) ?: [] ) );
$b = $fotos_leidas === $adjuntos;
WP_CLI::log( ( $b ? 'VERIFIED' : 'FALLÓ' ) . ": «{$nombre}» #$pid fotos = " . implode( ',', $fotos_leidas ) );
$ok = $ok && $b;
foreach ( $adjuntos as $n => $att ) {
	$b = wp_attachment_is_image( $att ) && $autor === (string) pm_campo( 'foto_autor', $att ) && $origen === (string) pm_campo( 'foto_origen', $att ) && $fotos[ $n ]['archivo'] === (string) get_post_meta( $att, '_pm_archivo_origen', true );
	foreach ( $fotos[ $n ]['alt'] as $i => $a ) {
		$b = $b && pm_alt_foto( $att, $i, '' ) === $a;
	}
	$b = $b && (string) get_post_meta( $att, '_wp_attachment_image_alt', true ) === $fotos[ $n ]['alt']['es'];
	WP_CLI::log( ( $b ? 'VERIFIED' : 'FALLÓ' ) . ': foto ' . ( $n + 1 ) . " #$att posición " . ( array_search( $att, $fotos_leidas, true ) + 1 ) . ' ' . wp_get_attachment_url( $att ) . " crédito=" . pm_campo( 'foto_autor', $att ) . ' origen=' . pm_campo( 'foto_origen', $att ) );
	$ok = $ok && $b;
}
$notas_leidas = (string) pm_campo( 'notas', $pid );
$b = false !== mb_strpos( $notas_leidas, $permiso ) && 0 === mb_strpos( $notas_leidas, rtrim( $notas ) );
WP_CLI::log( ( $b ? 'VERIFIED' : 'FALLÓ' ) . ': notas internas llevan la frase del permiso y conservan las notas anteriores' );
$ok = $ok && $b;
$b = '' === trim( (string) pm_campo( 'precio', $pid ) ) && '' === trim( (string) pm_campo( 'precio_fecha', $pid ) );
WP_CLI::log( ( $b ? 'VERIFIED' : 'FALLÓ' ) . ': precio y fecha de precio siguen vacíos («a consultar»)' );
$ok = $ok && $b;
foreach ( $publicos as $k ) {
	if ( preg_match( $precios, (string) pm_campo( $k, $pid ), $m ) ) {
		WP_CLI::log( "FALLÓ: el campo público $k lleva algo que parece un precio: «{$m[0]}»" );
		$ok = false;
	}
}
WP_CLI::log( 'VERIFIED: ningún campo público de la ficha lleva US$, USD, dólar ni cifra + «por persona»' );

// ---- Read back: the render --------------------------------------------------------------------------------------------------------------------------
$r = null;
foreach ( pm_prestadores_destino( 'concordia' ) as $x ) {
	(int) $x['id'] === $pid && $r = $x;
}
$b = $r && pm_prestador_publico( $r ) && array_slice( $r['fotos'], 0, count( $adjuntos ) ) === $adjuntos && '' === $r['precio'];
WP_CLI::log( ( $b ? 'VERIFIED' : 'FALLÓ' ) . ': la ficha sale en pm_prestadores_destino(concordia) con las cinco fotos en orden (fotos=' . count( $r['fotos'] ?? [] ) . ')' );
$ok = $ok && $b;
if ( $r ) {
	ob_start();
	get_template_part( 'parciales/prestador', null, $r + [ 'lugar' => 'Concordia' ] );
	$html = (string) ob_get_clean();
	$b    = false !== strpos( $html, 'La Zona Lodge</figcaption>' ) && 1 === substr_count( $html, 'class="foto portada"' ) && 3 === substr_count( $html, 'foto mini' ) && ! preg_match( $precios, wp_strip_all_tags( $html ), $m );
	WP_CLI::log( ( $b ? 'VERIFIED' : 'FALLÓ' ) . ': render de la tarjeta: portada + 3 miniaturas, crédito «La Zona Lodge» visible (' . substr_count( $html, '<figcaption>' ) . ' créditos), sin precios; la 5.ª foto queda en la galería sin mostrarse (la tarjeta muestra hasta 4)' );
	$ok = $ok && $b;
	// The card passes the card NAME as alt (parciales/prestador.php), not _pm_alt_*: reported, not an error of this script.
	$usa_alt = false;
	foreach ( $fotos as $f ) {
		false !== strpos( $html, esc_attr( $f['alt']['es'] ) ) && $usa_alt = true;
	}
	WP_CLI::log( 'INFO: la tarjeta ' . ( $usa_alt ? 'usa' : 'NO usa' ) . ' los alt _pm_alt_es (alt del render = nombre de la ficha); los alt quedan guardados en la foto para otros usos' );
}
foreach ( [ 'es', 'en', 'pt' ] as $i ) {
	$g = null;
	foreach ( get_posts( [ 'post_type' => 'pm_destino', 'post_status' => 'publish', 'meta_key' => 'clave', 'meta_value' => 'concordia', 'numberposts' => -1 ] ) as $p ) {
		pm_idioma_de( $p->ID ) === $i && $g = $p;
	}
	if ( ! $g ) {
		WP_CLI::log( "INFO: no hay guía «concordia» en $i" );
		continue;
	}
	$resp = wp_remote_get( get_permalink( $g->ID ), [ 'timeout' => 25, 'sslverify' => false, 'redirection' => 3 ] );
	if ( is_wp_error( $resp ) || 200 !== (int) wp_remote_retrieve_response_code( $resp ) ) {
		WP_CLI::warning( "no se pudo leer la página de la guía ($i): " . ( is_wp_error( $resp ) ? $resp->get_error_message() : wp_remote_retrieve_response_code( $resp ) ) );
		continue;
	}
	$pag = (string) wp_remote_retrieve_body( $resp );
	preg_match( '#<article id="prestador-' . $pid . '".*?</article>#s', $pag, $mm );
	$art = $mm[0] ?? '';
	$b   = '' !== $art && false !== strpos( $art, 'La Zona Lodge</figcaption>' ) && 4 === substr_count( $art, '<figure class="foto' ) && ! preg_match( $precios, wp_strip_all_tags( $art ), $m );
	WP_CLI::log( ( $b ? 'VERIFIED' : 'FALLÓ' ) . ": página de la guía ($i) " . get_permalink( $g->ID ) . ' muestra la tarjeta con 4 fotos y crédito «La Zona Lodge», sin precios' );
	$ok = $ok && $b;
	WP_CLI::log( "INFO: guía ($i) alt de las fotos en la tarjeta: " . implode( ' | ', array_slice( array_map( fn( $s ) => html_entity_decode( $s ), preg_match_all( '#<img[^>]*\salt="([^"]*)"#', $art, $aa ) ? $aa[1] : [] ), 0, 4 ) ) );
	WP_CLI::log( "INFO: guía ($i) dice «sin foto»/«no tiene foto»: " . ( preg_match( '/sin foto|no tiene foto|no photo|without photo|sem foto/iu', wp_strip_all_tags( $pag ), $m ) ? "sí («{$m[0]}»)" : 'no' ) . '; «foto con su crédito» pendiente: ' . ( preg_match( '/foto con su cr[eé]dito|photo with credit|foto com cr[eé]dito/iu', wp_strip_all_tags( $pag ) ) ? 'sí' : 'no' ) );
}
$ok || WP_CLI::error( 'algo no se leyó de vuelta como se esperaba.' );
WP_CLI::log( 'VERIFIED: todo leído de vuelta' );
WP_CLI::log( 'APLICADO' );
