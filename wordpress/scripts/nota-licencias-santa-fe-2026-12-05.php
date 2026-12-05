<?php
/**
 * Nota «Licencia de pesca en Argentina 2026–27: cuánto cuesta en cada provincia» (clave licencias-pesca-argentina-2026-27-precios, es + en + pt):
 * se suma Santa Fe con valores oficiales (5/12/2026).
 * Hechos (leídos el 4/12/2026): portal oficial de trámites de Santa Fe (licencia de pesca deportiva): Particular, residentes en Santa Fe, $ 13.000;
 * Club $ 6.500; Federación $ 3.250; Turista Nacional $ 13.000 y Turista Extranjero $ 43.330, ambos «arancel con permiso temporario de máximo 7 días
 * de duración»; vence el 31/12 de cada año; menores de 18 pueden pescar sin licencia acompañados por un mayor con licencia vigente. Nota oficial 284983
 * del Gobierno de Santa Fe: desde diciembre de 2025 la licencia santafesina tiene reciprocidad con Entre Ríos, Chaco y Corrientes (en Corrientes,
 * únicamente en aguas compartidas). Los valores se actualizan por módulo tributario: se fechan. No se publican datos bancarios.
 * Los valores salen de wordpress/plugins/pescamapa-core/data/licencias.json (filas 63 a 68, wordpress/build/licencias-2026-27/generar-datos.py).
 * Qué corrige este script en el texto de la nota ya publicada (el texto NO se lee del JSON: se guardó en el post el 20/11/2026):
 *  - la fila de Santa Fe de la tabla (antes «No leímos valores. Solo el acuerdo…»);
 *  - «no leímos fuentes oficiales de Santa Fe…» (dato del resumen y lista «Qué falta»), la fecha final de lectura (4/12/2026), la bajada y el
 *    «nota_origen»; un dato nuevo con los valores de Santa Fe en el resumen;
 *  - la pregunta «¿Sirve la licencia de una provincia en otra?» con el alcance real en Corrientes (solo en aguas compartidas);
 *  - suma las fuentes: nota oficial 284983 y portal de trámites (la del acuerdo, 287531, se queda);
 *  - reemplaza el archivo del CSV adjunto si /tmp/pm-fotos/ trae la versión nueva (wordpress/fotos/licencias-pesca-2026-27.csv).
 * Reconquista: la guía todavía no existe y NO se enlaza. Cuando exista (clave `reconquista`), poné $con_reconquista = true: agrega «(Reconquista)»
 * con enlace a la guía en la primera celda de la fila de Santa Fe (si la guía no existe en un idioma, avisa y no toca).
 * Idempotente (cada reemplazo se hace solo si encuentra el texto viejo; si ya está el nuevo lo registra; si el texto cambió en wp-admin avisa y no toca).
 * Simulacro primero ($aplicar = false). Run with wp-script.yml (script = nota-licencias-santa-fe-2026-12-05).
 */
$aplicar          = false;
$con_reconquista  = false;
$clave            = 'licencias-pesca-argentina-2026-27-precios';
$hoy              = '20261205';
$leido            = '20261204';
$carpeta          = '/tmp/pm-fotos';
$csv_nombre       = 'licencias-pesca-2026-27.csv';
$u_portal         = 'https://www.santafe.gob.ar/gestionesciudadanas/tramite/6a5a060a3f8f9163a3381f11';
$u_nota           = 'https://www.santafe.gob.ar/noticias/noticia/284983/';
$u_acuerdo        = 'https://www.santafe.gob.ar/noticias/noticia/287531/';

// Same peso convention as the 20/11 note script: es «$ 13.000», en «AR$ 13,000», pt «AR$ 13.000».
$m = function ( float $v, string $i ): string {
	return 'es' === $i ? '$ ' . number_format( $v, 0, ',', '.' ) : ( 'en' === $i ? 'AR$ ' . number_format( $v, 0, '.', ',' ) : 'AR$ ' . number_format( $v, 0, ',', '.' ) );
};

$fila = function ( string $c1, string $c2, string $c3, string $c4 ): string {
	return "<tr><td>{$c1}</td><td>{$c2}</td><td>{$c3}</td><td>{$c4}</td></tr>";
};

$a_portal = fn( string $t ) => '<a href="' . esc_url( $u_portal ) . '" rel="noopener">' . $t . '</a>';
$a_nota   = fn( string $t ) => '<a href="' . esc_url( $u_nota ) . '" rel="noopener">' . $t . '</a>';

$T = [];
// ---- es ----
$T['es'] = [
	'fila_vieja' => $fila(
		'<strong>Santa Fe</strong>',
		'No leímos valores. Solo el acuerdo de reconocimiento recíproco de licencias con Entre Ríos, Chaco y Corrientes.',
		'<a href="' . esc_url( $u_acuerdo ) . '" rel="noopener">Gobierno de Santa Fe: el acuerdo</a>',
		'20/10/2026'
	),
	'fila_nueva' => $fila(
		'<strong>Santa Fe</strong>',
		'<strong>Residente en Santa Fe</strong> (licencia anual, vence el 31/12): particular ' . $m( 13000, 'es' ) . '; asociado a un club ' . $m( 6500, 'es' ) . '; asociado a un club afiliado a una federación ' . $m( 3250, 'es' ) . '.<br><strong>Turista nacional:</strong> ' . $m( 13000, 'es' ) . ', permiso temporario de máximo 7 días.<br><strong>Turista extranjero:</strong> ' . $m( 43330, 'es' ) . ', mismo permiso de máximo 7 días.<br>Los menores de 18 años pueden pescar sin licencia si los acompaña un mayor con licencia vigente. Reciprocidad con Entre Ríos, Chaco y Corrientes (en Corrientes, solo en aguas compartidas). Valores al 4/12/2026: se actualizan por módulo tributario.',
		$a_portal( 'Gobierno de Santa Fe: portal de trámites' ) . '; ' . $a_nota( 'nota oficial sobre la renovación y la reciprocidad' ),
		'4/12/2026'
	),
	'reconquista' => [ 'Reconquista' ],
	'reemplazos' => [
		[ 'datos', 'En la página de Buenos Aires que leímos no figura el valor de la licencia; no leímos fuentes oficiales de Santa Fe, Chaco ni Misiones.', 'En la página de Buenos Aires que leímos no figura el valor de la licencia; no leímos fuentes oficiales de Chaco ni Misiones.' ],
		[ 'datos', 'Datos leídos entre el 20/10 y el 18/11/2026; los valores cambian cada temporada.', 'Datos leídos entre el 20/10 y el 4/12/2026; los valores cambian cada temporada.' ],
		[ 'cuerpo', '<em>Datos leídos entre el 20 de octubre y el 18 de noviembre de 2026. Fuentes:', '<em>Datos leídos entre el 20 de octubre y el 4 de diciembre de 2026. Fuentes:' ],
		[ 'cuerpo', 'entre el 20 de octubre y el 18 de noviembre de 2026; la fecha de lectura', 'entre el 20 de octubre y el 4 de diciembre de 2026; la fecha de lectura' ],
		[ 'cuerpo', 'Santa Fe, Chaco y Misiones (no leímos sus fuentes oficiales; de Santa Fe, solo el acuerdo de reconocimiento recíproco)', 'Chaco y Misiones (no leímos sus fuentes oficiales)' ],
		[ 'cuerpo', 'Santa Fe publicó un acuerdo de reconocimiento recíproco con Entre Ríos, Chaco y Corrientes: confirmá su alcance antes de viajar.', 'La licencia de Santa Fe tiene reciprocidad con Entre Ríos, Chaco y Corrientes desde diciembre de 2025, según el Gobierno de Santa Fe, pero en Corrientes vale solo en aguas compartidas; en Entre Ríos y Chaco, confirmá las condiciones antes de viajar.' ],
		[ 'bajada', 'Tierra del Fuego, Corrientes y Entre Ríos, con la fuente oficial', 'Tierra del Fuego, Corrientes, Entre Ríos y Santa Fe, con la fuente oficial' ],
		[ 'nota_origen', 'Faltan: valor de Buenos Aires, residentes de Corrientes, Santa Fe, Chaco y Misiones.', 'Faltan: valor de Buenos Aires, residentes de Corrientes, Chaco y Misiones. Santa Fe se sumó el 4/12/2026 con el portal oficial de trámites y la nota oficial 284983 del Gobierno de Santa Fe.' ],
	],
	'dato_nuevo' => 'Santa Fe: la licencia de un residente cuesta ' . $m( 13000, 'es' ) . ' por año (vence el 31/12); el turista nacional paga ' . $m( 13000, 'es' ) . ' y el extranjero ' . $m( 43330, 'es' ) . ' por un permiso de máximo 7 días (4/12/2026).',
	'f_portal' => 'Gobierno de Santa Fe: portal de trámites, Licencia de Pesca Deportiva (valores y requisitos)',
	'f_nota'   => 'Gobierno de Santa Fe: licencia de pesca deportiva, renovación digital y reciprocidad con el Litoral',
];
// ---- en ----
$T['en'] = [
	'fila_vieja' => $fila(
		'<strong>Santa Fe</strong>',
		'We did not read values. Only the reciprocal recognition agreement on licences with Entre Ríos, Chaco and Corrientes.',
		'<a href="' . esc_url( $u_acuerdo ) . '" rel="noopener">Santa Fe Government: the agreement</a>',
		'20/10/2026'
	),
	'fila_nueva' => $fila(
		'<strong>Santa Fe</strong>',
		'<strong>Resident of Santa Fe</strong> (annual licence, expires 31/12): individual ' . $m( 13000, 'en' ) . '; club member ' . $m( 6500, 'en' ) . '; member of a club affiliated to a federation ' . $m( 3250, 'en' ) . '.<br><strong>National tourist:</strong> ' . $m( 13000, 'en' ) . ', temporary permit of up to 7 days.<br><strong>Foreign tourist:</strong> ' . $m( 43330, 'en' ) . ', same permit of up to 7 days.<br>Children under 18 may fish without a licence if accompanied by an adult with a valid licence. Reciprocity with Entre Ríos, Chaco and Corrientes (in Corrientes, only in shared waters). Values as of 4/12/2026: they are updated by tax unit (módulo tributario).',
		$a_portal( 'Santa Fe Government: procedures portal' ) . '; ' . $a_nota( 'official note on the renewal and reciprocity' ),
		'4/12/2026'
	),
	'reconquista' => [ 'Reconquista' ],
	'reemplazos' => [
		[ 'datos', 'The Buenos Aires page we read does not show the licence price; we did not read official sources for Santa Fe, Chaco or Misiones.', 'The Buenos Aires page we read does not show the licence price; we did not read official sources for Chaco or Misiones.' ],
		[ 'datos', 'Data read between 20/10 and 18/11/2026; values change every season.', 'Data read between 20/10 and 4/12/2026; values change every season.' ],
		[ 'cuerpo', '<em>Data read between 20 October and 18 November 2026. Sources:', '<em>Data read between 20 October and 4 December 2026. Sources:' ],
		[ 'cuerpo', 'between 20 October and 18 November 2026; the read date', 'between 20 October and 4 December 2026; the read date' ],
		[ 'cuerpo', 'Santa Fe, Chaco and Misiones (we did not read their official sources; for Santa Fe, only the reciprocal recognition agreement)', 'Chaco and Misiones (we did not read their official sources)' ],
		[ 'cuerpo', 'Santa Fe published a reciprocal recognition agreement with Entre Ríos, Chaco and Corrientes: confirm its scope before travelling.', 'Santa Fe’s licence has reciprocity with Entre Ríos, Chaco and Corrientes since December 2025, according to the Santa Fe government, but in Corrientes it is valid only in shared waters; for Entre Ríos and Chaco, confirm the conditions before travelling.' ],
		[ 'bajada', 'Tierra del Fuego, Corrientes and Entre Ríos, with the official source', 'Tierra del Fuego, Corrientes, Entre Ríos and Santa Fe, with the official source' ],
	],
	'dato_nuevo' => 'Santa Fe: a resident’s licence costs ' . $m( 13000, 'en' ) . ' a year (expires 31/12); a national tourist pays ' . $m( 13000, 'en' ) . ' and a foreign tourist ' . $m( 43330, 'en' ) . ' for a permit of up to 7 days (4/12/2026).',
	'f_portal' => 'Santa Fe Government: procedures portal, Sport Fishing Licence (values and requirements)',
	'f_nota'   => 'Santa Fe Government: sport fishing licence, digital renewal and reciprocity with the Litoral provinces',
];
// ---- pt ----
$T['pt'] = [
	'fila_vieja' => $fila(
		'<strong>Santa Fe</strong>',
		'Não lemos valores. Só o acordo de reconhecimento recíproco de licenças com Entre Ríos, Chaco e Corrientes.',
		'<a href="' . esc_url( $u_acuerdo ) . '" rel="noopener">Governo de Santa Fe: o acordo</a>',
		'20/10/2026'
	),
	'fila_nueva' => $fila(
		'<strong>Santa Fe</strong>',
		'<strong>Residente em Santa Fe</strong> (licença anual, vence em 31/12): particular ' . $m( 13000, 'pt' ) . '; associado a um clube ' . $m( 6500, 'pt' ) . '; associado a um clube filiado a uma federação ' . $m( 3250, 'pt' ) . '.<br><strong>Turista nacional:</strong> ' . $m( 13000, 'pt' ) . ', licença temporária de no máximo 7 dias.<br><strong>Turista estrangeiro:</strong> ' . $m( 43330, 'pt' ) . ', mesma licença de no máximo 7 dias.<br>Menores de 18 anos podem pescar sem licença se acompanhados por um adulto com licença vigente. Reciprocidade com Entre Ríos, Chaco e Corrientes (em Corrientes, só em águas compartilhadas). Valores em 4/12/2026: são atualizados por módulo tributário.',
		$a_portal( 'Governo de Santa Fe: portal de trâmites' ) . '; ' . $a_nota( 'nota oficial sobre a renovação e a reciprocidade' ),
		'4/12/2026'
	),
	'reconquista' => [ 'Reconquista' ],
	'reemplazos' => [
		[ 'datos', 'Na página de Buenos Aires que lemos não consta o valor da licença; não lemos fontes oficiais de Santa Fe, Chaco nem Misiones.', 'Na página de Buenos Aires que lemos não consta o valor da licença; não lemos fontes oficiais de Chaco nem Misiones.' ],
		[ 'datos', 'Dados lidos entre 20/10 e 18/11/2026; os valores mudam a cada temporada.', 'Dados lidos entre 20/10 e 4/12/2026; os valores mudam a cada temporada.' ],
		[ 'cuerpo', '<em>Dados lidos entre 20 de outubro e 18 de novembro de 2026. Fontes:', '<em>Dados lidos entre 20 de outubro e 4 de dezembro de 2026. Fontes:' ],
		[ 'cuerpo', 'entre 20 de outubro e 18 de novembro de 2026; a data de leitura', 'entre 20 de outubro e 4 de dezembro de 2026; a data de leitura' ],
		[ 'cuerpo', 'Santa Fe, Chaco e Misiones (não lemos suas fontes oficiais; de Santa Fe, só o acordo de reconhecimento recíproco)', 'Chaco e Misiones (não lemos suas fontes oficiais)' ],
		[ 'cuerpo', 'Santa Fe publicou um acordo de reconhecimento recíproco com Entre Ríos, Chaco e Corrientes: confirme o alcance antes de viajar.', 'A licença de Santa Fe tem reciprocidade com Entre Ríos, Chaco e Corrientes desde dezembro de 2025, segundo o Governo de Santa Fe, mas em Corrientes vale somente em águas compartilhadas; em Entre Ríos e Chaco, confirme as condições antes de viajar.' ],
		[ 'bajada', 'Terra do Fogo, Corrientes e Entre Ríos, com a fonte oficial', 'Terra do Fogo, Corrientes, Entre Ríos e Santa Fe, com a fonte oficial' ],
	],
	'dato_nuevo' => 'Santa Fe: a licença de um residente custa ' . $m( 13000, 'pt' ) . ' por ano (vence em 31/12); o turista nacional paga ' . $m( 13000, 'pt' ) . ' e o estrangeiro ' . $m( 43330, 'pt' ) . ' por uma licença de no máximo 7 dias (4/12/2026).',
	'f_portal' => 'Governo de Santa Fe: portal de trâmites, Licença de Pesca Esportiva (valores e requisitos)',
	'f_nota'   => 'Governo de Santa Fe: licença de pesca esportiva, renovação digital e reciprocidade com o Litoral',
];
$modo = $aplicar ? 'APLICA' : 'SIMULACRO';
$warn = 0;
$cambios = 0;

// ---- Attachment: CSV of the note (uploaded on 20/11 with the Santa Fe row «sin valor») ----
$ruta_nueva = "$carpeta/$csv_nombre";
$ya = get_posts( [ 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_pm_archivo_origen', 'meta_value' => $csv_nombre, 'numberposts' => 1, 'fields' => 'ids' ] );
if ( ! $ya ) {
	WP_CLI::warning( "CSV: no encuentro el adjunto $csv_nombre en la biblioteca; no lo toco" );
	$warn++;
} elseif ( ! is_file( $ruta_nueva ) ) {
	WP_CLI::warning( "CSV: falta $csv_nombre en $carpeta (copiá build/licencias-2026-27/licencias.csv a wordpress/fotos/); no lo toco" );
	$warn++;
} elseif ( false === strpos( (string) file_get_contents( $ruta_nueva ), '43330' ) ) {
	WP_CLI::warning( "CSV: el archivo de $carpeta no trae los valores de Santa Fe (¿wordpress/fotos/ sin actualizar?); no lo toco" );
	$warn++;
} else {
	$actual = get_attached_file( (int) $ya[0] );
	if ( $actual && is_file( $actual ) && md5_file( $actual ) === md5_file( $ruta_nueva ) ) {
		WP_CLI::log( "· CSV #{$ya[0]}: ya tiene los valores de Santa Fe" );
	} else {
		WP_CLI::log( "$modo: CSV #{$ya[0]}: se reemplaza el archivo por la versión con Santa Fe (" . size_format( filesize( $ruta_nueva ) ) . ')' );
		$cambios++;
		if ( $aplicar ) {
			$actual || WP_CLI::error( 'CSV: el adjunto no tiene archivo en disco.' );
			copy( $ruta_nueva, $actual ) || WP_CLI::error( 'CSV: no pude copiar el archivo.' );
		}
	}
}

// ---- The notes ----
$verif = [];
foreach ( [ 'es', 'en', 'pt' ] as $i ) {
	$t     = $T[ $i ];
	$notas = array_values( array_filter( get_posts( [ 'post_type' => 'pm_nota', 'post_status' => 'any', 'meta_key' => 'clave', 'meta_value' => $clave, 'numberposts' => -1 ] ), fn( $p ) => pm_idioma_de( $p->ID ) === $i ) );
	if ( ! $notas ) {
		WP_CLI::warning( "$clave ($i): la nota no existe; no hay nada que corregir" );
		$warn++;
		continue;
	}
	$id        = $notas[0]->ID;
	$cuerpo    = (string) $notas[0]->post_content;
	$orig      = $cuerpo;
	$campos    = [ 'bajada' => (string) get_post_meta( $id, 'bajada', true ), 'nota_origen' => (string) get_post_meta( $id, 'nota_origen', true ) ];
	$campos0   = $campos;
	$hechos    = [];

	// 1. Santa Fe row of the table.
	if ( str_contains( $cuerpo, $t['fila_vieja'] ) ) {
		$cuerpo   = str_replace( $t['fila_vieja'], $t['fila_nueva'], $cuerpo );
		$hechos[] = 'fila de Santa Fe de la tabla';
	} elseif ( str_contains( $cuerpo, $t['fila_nueva'] ) || ( str_contains( $cuerpo, '<td><strong>Santa Fe</strong>' ) && str_contains( $cuerpo, esc_url( $u_portal ) ) ) ) {
		WP_CLI::log( "· $clave ($i) #$id: la fila de Santa Fe ya estaba" );
	} else {
		WP_CLI::warning( "$clave ($i) #$id: no encuentro la fila vieja de Santa Fe (¿editada en wp-admin?); no la toco" );
		$warn++;
	}

	// 2. Reconquista link (only when the owner flips the flag after the guide exists).
	if ( $con_reconquista ) {
		$g = pm_buscar( 'pm_destino', 'reconquista', $i );
		if ( ! $g ) {
			WP_CLI::warning( "reconquista ($i): la guía no existe en este idioma; no agrego el enlace" );
			$warn++;
		} elseif ( str_contains( $cuerpo, get_permalink( $g->ID ) ) ) {
			WP_CLI::log( "· $clave ($i): el enlace a Reconquista ya estaba" );
		} elseif ( str_contains( $cuerpo, '<td><strong>Santa Fe</strong></td>' ) ) {
			$cuerpo   = str_replace( '<td><strong>Santa Fe</strong></td>', '<td><strong>Santa Fe</strong> (<a href="' . esc_url( get_permalink( $g->ID ) ) . '">' . esc_html( $t['reconquista'][0] ) . '</a>)</td>', $cuerpo );
			$hechos[] = 'enlace a la guía de Reconquista';
		} else {
			WP_CLI::warning( "$clave ($i): no encuentro la celda de Santa Fe para el enlace a Reconquista; no lo toco" );
			$warn++;
		}
	}

	// 3. Text replacements: body, summary data (repeater), subtitle and origin fields.
	$datos = array_values( array_filter( pm_filas( 'nota_datos', $id ), 'is_array' ) );
	$datos0 = $datos;
	foreach ( $t['reemplazos'] as [ $donde, $viejo, $nuevo ] ) {
		$etq = mb_substr( $viejo, 0, 48 ) . '…';
		if ( 'cuerpo' === $donde ) {
			if ( str_contains( $cuerpo, $viejo ) ) {
				$cuerpo   = str_replace( $viejo, $nuevo, $cuerpo );
				$hechos[] = "cuerpo: $etq";
			} elseif ( str_contains( $cuerpo, $nuevo ) ) {
				WP_CLI::log( "· $clave ($i): «$etq» ya estaba corregido" );
			} else {
				WP_CLI::warning( "$clave ($i) #$id: no encuentro en el cuerpo «$etq» (¿editado?); no lo toco" );
				$warn++;
			}
		} elseif ( 'datos' === $donde ) {
			$ok = null;
			foreach ( $datos as $k => $d ) {
				if ( isset( $d['dato'] ) && str_contains( (string) $d['dato'], $viejo ) ) {
					$datos[ $k ]['dato'] = str_replace( $viejo, $nuevo, (string) $d['dato'] );
					$ok = 'nuevo';
				} elseif ( isset( $d['dato'] ) && str_contains( (string) $d['dato'], $nuevo ) ) {
					$ok = $ok ?? 'ya';
				}
			}
			if ( 'nuevo' === $ok ) {
				$hechos[] = "datos: $etq";
			} elseif ( 'ya' === $ok ) {
				WP_CLI::log( "· $clave ($i): dato «$etq» ya estaba corregido" );
			} else {
				WP_CLI::warning( "$clave ($i) #$id: no encuentro entre los datos «$etq» (¿editado?); no lo toco" );
				$warn++;
			}
		} else { // bajada, nota_origen (nota_origen only exists on the Spanish row)
			if ( 'nota_origen' === $donde && 'es' !== $i ) {
				continue;
			}
			if ( str_contains( $campos[ $donde ], $viejo ) ) {
				$campos[ $donde ] = str_replace( $viejo, $nuevo, $campos[ $donde ] );
				$hechos[]         = "$donde: $etq";
			} elseif ( str_contains( $campos[ $donde ], $nuevo ) ) {
				WP_CLI::log( "· $clave ($i): $donde ya estaba corregido" );
			} else {
				WP_CLI::warning( "$clave ($i) #$id: no encuentro en $donde «$etq» (¿editado?); no lo toco" );
				$warn++;
			}
		}
	}

	// 4. New summary datum with the Santa Fe values (before the closing «Datos leídos…» line).
	$tiene = false;
	foreach ( $datos as $d ) {
		if ( isset( $d['dato'] ) && ( str_contains( (string) $d['dato'], '43.330' ) || str_contains( (string) $d['dato'], '43,330' ) ) ) {
			$tiene = true;
		}
	}
	if ( $tiene ) {
		WP_CLI::log( "· $clave ($i): el dato con los valores de Santa Fe ya estaba" );
	} elseif ( $datos ) {
		array_splice( $datos, count( $datos ) - 1, 0, [ [ 'dato' => $t['dato_nuevo'] ] ] );
		$hechos[] = 'dato nuevo con los valores de Santa Fe';
	} else {
		WP_CLI::warning( "$clave ($i): la nota no tiene datos del resumen; no agrego el de Santa Fe" );
		$warn++;
	}

	// 5. Sources: official note 284983 and procedures portal (the agreement, 287531, stays).
	$fuentes = array_values( array_filter( pm_filas( 'fuentes', $id ), 'is_array' ) );
	$fuentes0 = $fuentes;
	foreach ( [ [ $u_portal, $t['f_portal'] ], [ $u_nota, $t['f_nota'] ] ] as [ $url, $nombre ] ) {
		if ( array_filter( $fuentes, fn( $f ) => ( $f['url'] ?? '' ) === $url ) ) {
			WP_CLI::log( "· $clave ($i): la fuente $url ya estaba" );
			continue;
		}
		$fuentes[] = [ 'nombre' => $nombre, 'url' => $url, 'oficial' => 1, 'consultada' => $leido ];
		$hechos[]  = "fuente: $nombre";
	}

	if ( ! $hechos ) {
		WP_CLI::log( "$clave ($i) #$id: nada que cambiar" );
		continue;
	}
	foreach ( $hechos as $h ) {
		WP_CLI::log( "$modo: $clave ($i) #$id · $h" );
	}
	$cambios += count( $hechos );
	if ( ! $aplicar ) {
		continue;
	}
	if ( $cuerpo !== $orig ) {
		wp_update_post( [ 'ID' => $id, 'post_content' => wp_slash( $cuerpo ) ] );
	}
	foreach ( $campos as $k => $v ) {
		if ( $v !== $campos0[ $k ] ) {
			update_field( $k, $v, $id );
		}
	}
	if ( $datos !== $datos0 ) {
		update_field( 'nota_datos', $datos, $id );
	}
	if ( $fuentes !== $fuentes0 ) {
		update_field( 'fuentes', $fuentes, $id );
	}
	update_field( 'actualizado', $hoy, $id );
	update_post_meta( $id, 'es' === $i ? '_pm_es_editado' : '_pm_traducido', time() + ( 'es' === $i ? 0 : 1 ) );
	clean_post_cache( $id );
	$verif[ $i ] = $id;
}

// ---- Read back (only after applying) ----
$ok_todo = true;
foreach ( $verif as $i => $id ) {
	$c    = (string) get_post_field( 'post_content', $id );
	$num  = 'en' === $i ? '43,330' : '43.330';
	$mal  = [ 'no leímos fuentes oficiales de Santa Fe', 'não lemos fontes oficiais de Santa Fe', 'did not read official sources for Santa Fe', 'solo el acuerdo de reconocimiento recíproco', 'only the reciprocal recognition agreement', 'só o acordo de reconhecimento recíproco' ];
	$sobra = array_values( array_filter( $mal, fn( $s ) => str_contains( $c, $s ) ) );
	$f    = array_column( array_filter( pm_filas( 'fuentes', $id ), 'is_array' ), 'url' );
	$ok   = str_contains( $c, $num ) && ! $sobra && 1 === substr_count( $c, '<table>' ) && 7 === substr_count( $c, '<tr><td>' ) && 4 === count( pm_faqs_contenido( $c ) )
		&& str_contains( $c, esc_url( $u_portal ) ) && in_array( $u_portal, $f, true ) && in_array( $u_nota, $f, true ) && in_array( $u_acuerdo, $f, true )
		&& (bool) array_filter( pm_filas( 'nota_datos', $id ), fn( $d ) => str_contains( (string) ( $d['dato'] ?? '' ), $num ) );
	$ok_todo = $ok_todo && $ok;
	WP_CLI::log( ( $ok ? 'VERIFICADO' : 'FALLÓ' ) . ": nota ($i) #$id leída de vuelta: valores de Santa Fe " . ( str_contains( $c, $num ) ? 'sí' : 'NO' ) . ', textos viejos que quedan: ' . ( $sobra ? implode( ' | ', $sobra ) : 'ninguno' ) . ', fuentes ' . count( $f ) );
}
if ( $aplicar && ! $ok_todo ) {
	WP_CLI::error( 'la lectura de vuelta no coincide en alguna nota.' );
}
if ( $aplicar && ! $verif ) {
	WP_CLI::log( 'Nada que verificar: ninguna nota cambió.' );
}
WP_CLI::success( ( $aplicar ? ( $ok_todo ? 'VERIFICADO. Aplicado' : 'Aplicado' ) : 'Simulacro terminado (sin VERIFICADO: no se escribió nada)' ) . ": $cambios cambios, $warn advertencias." );
