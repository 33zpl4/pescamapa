<?php
/**
 * Goya (5/12/2026): dos fichas de «información pública» de alojamientos con pesca que pasan el criterio de existencia del 4/12/2026
 * (reseñas y redes, no listado oficial; docs/prestadores.md, «Prueba de que el prestador existe y está activo»; evidencia en
 * docs/investigacion/goya-alojamientos-2026-12-04.md, rondas 1 y 2): Posada del Sauce y Cabañas El Minguito.
 *
 * Qué se publica: tipo de servicio (alojamiento), localidad y una descripción corta con nuestras palabras, atribuida a la página del propio lugar,
 * y «a consultar» para todo lo que no se sabe (guía y lancha propios, qué incluye, equipo, idiomas, precio). Sin teléfonos, correos, cuentas,
 * enlaces a los sitios de los lugares, fotos, precios, comisiones ni nombres de personas. SIN marca de listado oficial (no se usa como señal).
 * Puntaje y cantidad de reseñas: el esquema no tiene campo público para eso; van solo al campo interno «Referencias» y a las notas, con fecha y
 * procedencia. `prest_fuente` (interno, tipo URL) queda vacío: la evidencia es de plataformas (Maps, redes), no una página citable.
 * No toca fichas existentes: si el nombre (o su alias) ya está en un prestador, no crea nada. Campamento La Amistad no se lista (en revisión).
 * Idempotente. Simulacro primero ($aplicar = false: imprime las dos fichas y todos sus campos).
 * Correr con wp-script.yml (script = listado-goya-2026-12-05; aplicar=true para el real).
 */

$aplicar = false;
$hoy     = '20261204'; // day the evidence was read (Google Maps, social profile, own site)

function pm_gy_norm( string $t ): string {
	$t = mb_strtolower( remove_accents( html_entity_decode( $t, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );
	return trim( preg_replace( '/\s+/u', ' ', preg_replace( '/[^a-z0-9]+/u', ' ', $t ) ) );
}
/** Id of an existing prestador (any status) whose normalized title equals one of the aliases; 0 if none. -1 if ambiguous. */
function pm_gy_id( array $alias ): int {
	$alias = array_map( 'pm_gy_norm', $alias );
	$hits  = [];
	foreach ( get_posts( [ 'post_type' => 'pm_prestador', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ] ) as $id ) {
		if ( in_array( pm_gy_norm( (string) get_the_title( $id ) ), $alias, true ) ) {
			$hits[] = (int) $id;
		}
	}
	return 1 === count( $hits ) ? $hits[0] : ( $hits ? -1 : 0 );
}
function pm_gy_ver( $v ): string {
	return is_array( $v ) ? implode( ',', array_map( 'strval', $v ) ) : (string) $v;
}
function pm_gy_norm_campo( string $k, $v ): string {
	if ( in_array( $k, [ 'precio_fecha', 'verificado' ], true ) ) {
		return preg_replace( '/\D/', '', (string) $v );
	}
	if ( in_array( $k, [ 'prest_consentimiento', 'prest_publico', 'datos_ejemplo' ], true ) ) {
		return (string) (int) $v;
	}
	if ( is_array( $v ) ) {
		$v = array_map( 'strval', $v );
		sort( $v );
		return implode( ',', $v );
	}
	return trim( (string) $v );
}

$comun = [
	'prest_publico' => 1, 'prest_consentimiento' => 0, 'datos_ejemplo' => 0, 'estado' => 'relevado',
	'tipo' => [ 'alojamiento' ],
	'prest_destino' => 'goya', 'localidad' => 'Goya (Corrientes)',
	'precio' => '', 'precio_fecha' => '', 'verificado' => $hoy,
];

$fichas = [
	[
		'nombre' => 'Posada del Sauce',
		'alias'  => [ 'Posada del Sauce', 'La Posada del Sauce' ],
		'campos' => $comun + [
			'descripcion'    => 'Posada en Goya que, según su propia página, ofrece pesca de costa y excursiones de pesca. Si tiene guía y lancha propios, qué incluye cada salida, si alquila equipo, en qué idiomas atiende y a cuánto: a consultar.',
			'descripcion_pt' => 'Pousada em Goya que, segundo a própria página, oferece pesca de margem e excursões de pesca. Se tem guia e barco próprios, o que inclui cada saída, se aluga equipamento, em que idiomas atende e quanto custa: a consultar.',
			'descripcion_en' => 'Guesthouse in Goya that, according to its own page, offers shore fishing and fishing excursions. Whether it has its own guide and boat, what each trip includes, whether it rents tackle, which languages it speaks and the price: to be asked.',
			'referencias'    => 'Google Maps: 4,8 con 232 reseñas (leído el 4/12/2026). Redes: perfil con unos 5.900 seguidores, última publicación el 18/10/2026 (leído el 4/12/2026). Sitio propio y WhatsApp visibles. Ninguna reseña leída habla de pescadores.',
			'notas'          => 'Listado con información pública (5/12/2026). Existencia y actividad según docs/investigacion/goya-alojamientos-2026-12-04.md (rondas 1 y 2): alojamiento en Goya con pesca de costa y «excursiones» con guías externos (según su sitio, leído por un agente el 4/12/2026). NO confirmado: guía y lancha propios, qué incluye, equipo en alquiler, idiomas, atención a extranjeros, precio con fecha. Sin teléfono, correo ni cuenta en el repo. Sin marca de listado oficial a propósito (regla del 4/12/2026). Pendiente: escribirle por WhatsApp, preguntar esas siete cosas y a qué guías recomienda, y si acepta figurar con información propia.',
		],
	],
	[
		'nombre' => 'Cabañas El Minguito',
		'alias'  => [ 'Cabañas El Minguito', 'Cabanas El Minguito', 'El Minguito' ],
		'campos' => $comun + [
			'prest_especies' => [ 'dorado' ],
			'descripcion'    => 'Cabañas en Goya, a orillas del Paraná, según su propia página. Tiene rampas para bajar botes y está orientado a la pesca del dorado. Si tiene guía y lancha propios, qué incluye, si alquila equipo, en qué idiomas atiende y a cuánto: a consultar.',
			'descripcion_pt' => 'Cabanas em Goya, às margens do Paraná, segundo a própria página. Tem rampas para descer barcos e é voltado à pesca do dourado. Se tem guia e barco próprios, o que inclui, se aluga equipamento, em que idiomas atende e quanto custa: a consultar.',
			'descripcion_en' => 'Cabins in Goya, on the banks of the Paraná, according to its own page. It has ramps for launching boats and is geared to dorado fishing. Whether it has its own guide and boat, what is included, whether it rents tackle, which languages it speaks and the price: to be asked.',
			'referencias'    => 'Google Maps: 4,7 con 47 reseñas, una de hace 7 meses (leído el 4/12/2026). Sitio propio con copyright 2026; la reserva es por WhatsApp (visible). La galería de su sitio es «ilustrativa»: no sirve como prueba de pesca real.',
			'notas'          => 'Listado con información pública (5/12/2026). Existencia y actividad según docs/investigacion/goya-alojamientos-2026-12-04.md (rondas 1 y 2): cabañas a orillas del Paraná con rampas para botes, orientadas al dorado (según su sitio, leído por un agente el 4/12/2026). Actividad: «real y activo probable» (reseñas y sitio 2026; sin publicaciones de redes vistas). La especie dorado es la orientación que dice el lugar, no una garantía de captura. NO confirmado: guía y lancha propios, qué incluye, equipo en alquiler, idiomas, atención a extranjeros, precio con fecha. Sin teléfono, correo ni cuenta en el repo. Sin marca de listado oficial a propósito (regla del 4/12/2026). Pendiente: escribirle por WhatsApp, preguntar esas cosas y si acepta figurar con información propia.',
		],
	],
];

// Nothing public may carry a contact, an account, a link, a price, a commission, a "best"/record claim, the word "operador" or a plain-listing claim.
$prohibido = '/@|https?:\/\/|www\.|instagram|facebook|whatsapp|tel[eé]fono|\+\d{2}|\d{6,}|\boperador|\bmejor(es)?\b|r[eé]cord|habilitad|registro|listado oficial|directorio|comisi[oó]n|rese[nñ]as?|\d[.,]\d\b|[$€]|us\$/iu';
foreach ( $fichas as $f ) {
	foreach ( [ 'descripcion', 'descripcion_pt', 'descripcion_en', 'localidad' ] as $k ) {
		if ( isset( $f['campos'][ $k ] ) && preg_match( $prohibido, $f['campos'][ $k ], $m ) ) {
			WP_CLI::error( "texto público de «{$f['nombre']}» ($k) lleva algo que no se publica: «{$m[0]}»" );
		}
	}
}
WP_CLI::log( 'OK: texto público sin contactos, enlaces, cuentas, precios, comisiones, reseñas, superlativos, «operador» ni «listado oficial».' );

// ---- plan ---------------------------------------------------------------------------------------------------------------------------------
$plan = [];
foreach ( $fichas as $f ) {
	$pid = pm_gy_id( $f['alias'] );
	if ( -1 === $pid ) {
		WP_CLI::error( "«{$f['nombre']}»: hay más de una ficha con ese nombre o alias; revisar a mano" );
	}
	WP_CLI::log( ( $pid ? "EXISTE #$pid (no se toca)" : 'NUEVA' ) . " «{$f['nombre']}» (goya)" );
	if ( ! $pid ) {
		foreach ( $f['campos'] as $k => $v ) {
			if ( '' !== $v ) {
				WP_CLI::log( "      $k = " . pm_gy_ver( $v ) );
			}
		}
		WP_CLI::log( '      (vacíos a propósito: precio, precio_fecha, prest_fuente, web, contacto, fotos, equipo, lancha, motor, idiomas, programa, temporada, incluye, prest_listado_*)' );
	}
	$plan[] = [ $f, $pid ];
}
$nuevas = count( array_filter( $plan, fn( $p ) => ! $p[1] ) );
WP_CLI::log( ( $aplicar ? 'APLICA' : 'SIMULACRO' ) . ": $nuevas fichas nuevas de " . count( $plan ) );
if ( ! $aplicar ) {
	WP_CLI::log( 'SIMULACRO: no se escribió nada' );
	WP_CLI::log( 'VERIFICADO: simulacro (' . count( $plan ) . ' fichas leídas, ' . $nuevas . ' a crear; nada escrito)' );
	return;
}

// ---- apply --------------------------------------------------------------------------------------------------------------------------------
$ids = [];
foreach ( $plan as [ $f, $pid ] ) {
	if ( ! $pid ) {
		$pid = wp_insert_post( [ 'post_type' => 'pm_prestador', 'post_status' => 'publish', 'post_title' => $f['nombre'] ], true );
		is_wp_error( $pid ) && WP_CLI::error( $pid->get_error_message() );
		foreach ( $f['campos'] as $k => $v ) {
			'' !== $v && update_field( $k, $v, $pid );
		}
		WP_CLI::log( "✓ ficha «{$f['nombre']}» creada #$pid" );
		$ids[ $f['nombre'] ] = [ (int) $pid, true ];
	} else {
		WP_CLI::log( "= ficha «{$f['nombre']}» #$pid ya existía: no se toca" );
		$ids[ $f['nombre'] ] = [ (int) $pid, false ];
	}
}
wp_cache_flush();

// ---- read back ----------------------------------------------------------------------------------------------------------------------------
$bien     = true;
$en_lista = array_map( fn( $r ) => (int) $r['id'], pm_prestadores_destino( 'goya' ) );
foreach ( $plan as [ $f, ] ) {
	[ $pid, $nueva ] = $ids[ $f['nombre'] ];
	if ( ! $nueva ) {
		continue; // existing cards are never judged here
	}
	foreach ( $f['campos'] as $k => $v ) {
		if ( '' === $v ) {
			continue;
		}
		$b = pm_gy_norm_campo( $k, pm_campo( $k, $pid ) ) === pm_gy_norm_campo( $k, $v );
		WP_CLI::log( ( $b ? 'VERIFIED' : 'FALLÓ' ) . ": «{$f['nombre']}» #$pid $k" . ( in_array( $k, [ 'notas', 'referencias' ], true ) ? '' : ' = ' . mb_substr( pm_gy_ver( pm_campo( $k, $pid ) ), 0, 90 ) ) );
		$bien = $bien && $b;
	}
	$ficha  = pm_prestador( $pid );
	$pub    = wp_json_encode( [ $ficha['descripcion'], $ficha['localidad'], $ficha['precio'] ], JSON_UNESCAPED_UNICODE );
	$limpio = ! preg_match( $prohibido, $pub ) && '' === $ficha['precio'] && '' === $ficha['precio_fecha'] && ! $ficha['consentimiento'] && ! $ficha['ejemplo'] && ! $ficha['fotos'] && ! pm_prestador_listado_datos( $pid );
	$sale   = in_array( $pid, $en_lista, true );
	WP_CLI::log( ( $sale && $limpio ? 'VERIFIED' : 'FALLÓ' ) . ": «{$f['nombre']}» #$pid sale en la lista de goya como información pública (publico=" . (int) $ficha['publico'] . ' consentimiento=' . (int) $ficha['consentimiento'] . ' fotos=' . count( $ficha['fotos'] ) . '), texto sin contactos, precio vacío (a consultar), sin marca de listado oficial' );
	$bien = $bien && $sale && $limpio;
}
WP_CLI::log( $bien ? 'VERIFICADO: todo leído de vuelta' : 'FALLÓ: hay campos que no coinciden (ver arriba)' );
