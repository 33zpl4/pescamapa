<?php
/**
 * Goya y Esquina, 4/12/2026: alcance de la licencia de Santa Fe en Corrientes.
 * La nota oficial del Gobierno de Santa Fe (noticia 284983, leída el 4/12/2026) dice que la licencia santafesina tiene reciprocidad desde
 * diciembre de 2025 con Entre Ríos, Chaco y Corrientes y que "en esta última, únicamente en aguas compartidas". La guía de Goya decía que la
 * licencia de Santa Fe, Entre Ríos o Chaco "te permite pescar respetando las normas de Corrientes" (sin límite), y la de Esquina mandaba a
 * "mirar el acuerdo". Qué hace este script (es/pt/en):
 *  - Goya: reemplaza esa frase del resumen del reglamento y la respuesta de la pregunta frecuente por el alcance real (solo aguas compartidas
 *    en Corrientes; para el resto, licencia correntina; Entre Ríos y Chaco: no leímos sus condiciones).
 *  - Esquina: la pregunta "¿Hace falta licencia?" incluye el mismo alcance (si el texto actual cambió en wp-admin, avisa y no toca).
 *  - Ambas: suma la fuente "Gobierno de Santa Fe: licencia de pesca deportiva, renovación digital y reciprocidad" (noticia 284983).
 * Idempotente. Simulacro primero ($aplicar = false). Run with wp-script.yml (script = licencia-santa-fe-corrientes-2026-12-04).
 */
$aplicar = false;
$hoy     = '20261204';
$url_sf  = 'https://www.santafe.gob.ar/noticias/noticia/284983/';

$alcance = [
	'es' => 'Si tenés licencia de Santa Fe, el Gobierno de Santa Fe informa que desde diciembre de 2025 tiene reciprocidad con Entre Ríos, Chaco y Corrientes, y que en Corrientes vale únicamente en aguas compartidas con otra provincia. Para el riacho Goya, los esteros del Isoró y el resto de las aguas correntinas, sacá la licencia de Corrientes. Si sos de Entre Ríos o Chaco, no leímos las condiciones de tu provincia: confirmalas antes de viajar.',
	'pt' => 'Se você tem licença de Santa Fe, o Governo de Santa Fe informa que desde dezembro de 2025 ela tem reciprocidade com Entre Ríos, Chaco e Corrientes, e que em Corrientes vale somente em águas compartilhadas com outra província. Para o riacho Goya, os esteros do Isoró e as demais águas correntinas, tire a licença de Corrientes. Se você é de Entre Ríos ou Chaco, não lemos as condições da sua província: confirme-as antes de viajar.',
	'en' => 'If you hold a Santa Fe licence, the Santa Fe government says that since December 2025 it has reciprocity with Entre Ríos, Chaco and Corrientes, and that in Corrientes it is valid only in waters shared with another province. For the Goya side channel, the Isoró wetlands and the rest of Corrientes waters, buy the Corrientes licence. If you are from Entre Ríos or Chaco, we have not read your province\'s conditions: confirm them before you travel.',
];
$fila_sf = [ 'nombre' => 'Gobierno de Santa Fe: licencia de pesca deportiva, renovación digital y reciprocidad con el Litoral', 'url' => $url_sf, 'oficial' => 1, 'consultada' => $hoy ];

// Goya: frase vieja del resumen y de la pregunta frecuente (es/pt/en), tal como las publicó goya-2026-10-20.php.
$goya_resumen = [
	'es' => 'Si tenés licencia vigente como residente de Santa Fe, Entre Ríos o Chaco, el acuerdo regional de reconocimiento recíproco te permite pescar respetando las normas de Corrientes; confirmá el alcance antes de viajar.',
	'pt' => 'Quem tem licença vigente como residente de Santa Fe, Entre Ríos ou Chaco pode pescar em Corrientes pelo acordo regional de reconhecimento recíproco, respeitando as regras locais; confirme o alcance antes de viajar.',
	'en' => 'Residents of Santa Fe, Entre Ríos or Chaco with a valid licence can fish in Corrientes under the regional mutual-recognition agreement, following local rules; check its scope before you travel.',
];
$goya_faq = [
	'es' => 'Si sos residente de una de esas provincias y tu licencia está vigente, el acuerdo regional de reconocimiento recíproco te permite pescar en Corrientes respetando sus normas. Si no, sacá la licencia correntina online en Recursos Naturales. Confirmá el alcance antes de viajar.',
	'pt' => 'Se você é residente de uma dessas províncias e a licença está vigente, o acordo regional de reconhecimento recíproco permite pescar em Corrientes respeitando as regras locais. Caso contrário, tire a licença de Corrientes online em Recursos Naturales. Confirme o alcance antes de viajar.',
	'en' => 'If you are a resident of one of those provinces and your licence is valid, the regional mutual-recognition agreement lets you fish in Corrientes under its rules. Otherwise, buy the Corrientes licence online from the Recursos Naturales portal. Check its scope before you travel.',
];
// Esquina: frase de la pregunta frecuente (puede variar en wp-admin; si no se encuentra, avisa).
// Respaldo si la respuesta de Goya cambió después de la primera publicación: se reemplaza solo la primera oración.
$goya_faq_corta = [
	'es' => 'Si sos residente de una de esas provincias y tu licencia está vigente, el acuerdo regional de reconocimiento recíproco te permite pescar en Corrientes respetando sus normas.',
	'pt' => 'Se você é residente de uma dessas províncias e a licença está vigente, o acordo regional de reconhecimento recíproco permite pescar em Corrientes respeitando as regras locais.',
	'en' => 'If you are a resident of one of those provinces and your licence is valid, the regional mutual-recognition agreement lets you fish in Corrientes under its rules.',
];
$esq_faq = [
	'es' => 'Si sos de Santa Fe, Entre Ríos o Chaco, mirá el acuerdo regional de reconocimiento recíproco',
	'en' => 'If you are from Santa Fe, Entre Ríos or Chaco, see the regional reciprocal recognition agreement',
	'pt' => 'Se você é de Santa Fe, Entre Ríos ou Chaco, veja o acordo regional de reconhecimento recíproco',
];

function pm_ls_modo( bool $aplicar ): string {
	return $aplicar ? 'APLICA' : 'SIMULACRO';
}
function pm_ls_marcar( int $id, string $i ): void {
	update_post_meta( $id, 'es' === $i ? '_pm_es_editado' : '_pm_traducido', time() + ( 'es' === $i ? 0 : 1 ) );
}
function pm_ls_fuente( int $id, array $fila, bool $aplicar, string $etq ): void {
	$filas = array_values( array_filter( pm_filas( 'fuentes', $id ), 'is_array' ) );
	foreach ( $filas as $f ) {
		if ( ( $f['url'] ?? '' ) === $fila['url'] ) {
			WP_CLI::log( "· $etq: la fuente de Santa Fe ya estaba" );
			return;
		}
	}
	$filas[] = $fila;
	WP_CLI::log( pm_ls_modo( $aplicar ) . ": $etq fuentes: se suma «{$fila['nombre']}»" );
	$aplicar && update_field( 'fuentes', $filas, $id );
}

$falla = 0;
foreach ( [ 'es', 'pt', 'en' ] as $i ) {
	// ---------------- Goya ----------------
	$p = pm_buscar( 'pm_destino', 'goya', $i );
	if ( ! $p ) {
		WP_CLI::warning( "goya ($i) no existe" );
		$falla++;
	} else {
		$id      = $p->ID;
		$resumen = (string) get_post_meta( $id, 'reglamento_resumen', true );
		if ( str_contains( $resumen, $goya_resumen[ $i ] ) ) {
			WP_CLI::log( pm_ls_modo( $aplicar ) . ": goya ($i) #$id resumen: se reemplaza la frase de reciprocidad por el alcance real" );
			$aplicar && update_field( 'reglamento_resumen', str_replace( $goya_resumen[ $i ], $alcance[ $i ], $resumen ), $id );
		} elseif ( str_contains( $resumen, $alcance[ $i ] ) ) {
			WP_CLI::log( "· goya ($i): el resumen ya estaba corregido" );
		} else {
			WP_CLI::warning( "goya ($i): el resumen no trae la frase esperada (¿editado en wp-admin?); no lo toco. Texto actual de la zona: " . mb_substr( $resumen, (int) max( 0, mb_strpos( $resumen, 'Santa Fe' ) - 80 ), 400 ) );
			$falla++;
		}
		$faqs = pm_filas( 'faqs', $id );
		$hubo = false;
		foreach ( $faqs as &$f ) {
			if ( isset( $f['respuesta'] ) && str_contains( (string) $f['respuesta'], $goya_faq[ $i ] ) ) {
				$f['respuesta'] = str_replace( $goya_faq[ $i ], $alcance[ $i ], (string) $f['respuesta'] );
				$hubo           = true;
			} elseif ( isset( $f['respuesta'] ) && str_contains( (string) $f['respuesta'], $goya_faq_corta[ $i ] ) ) {
				$f['respuesta'] = str_replace( $goya_faq_corta[ $i ], $alcance[ $i ], (string) $f['respuesta'] );
				$hubo           = true;
			} elseif ( isset( $f['respuesta'] ) && str_contains( (string) $f['respuesta'], $alcance[ $i ] ) ) {
				WP_CLI::log( "· goya ($i): la pregunta frecuente ya estaba corregida" );
				$hubo = true;
			}
		}
		unset( $f );
		if ( $hubo && $faqs ) {
			WP_CLI::log( pm_ls_modo( $aplicar ) . ": goya ($i) #$id pregunta «¿Sirve mi licencia de Santa Fe, Entre Ríos o Chaco?»: respuesta con el alcance real" );
			$aplicar && update_field( 'faqs', $faqs, $id );
		} elseif ( ! $hubo ) {
			WP_CLI::warning( "goya ($i): no encontré la respuesta de la pregunta frecuente (¿editada?); no la toco" );
			$falla++;
		}
		pm_ls_fuente( $id, $fila_sf, $aplicar, "goya ($i)" );
		if ( $aplicar ) {
			update_field( 'actualizado', $hoy, $id );
			pm_ls_marcar( $id, $i );
		}
	}

	// ---------------- Esquina (es, pt y en) ----------------
	$p = pm_buscar( 'pm_destino', 'esquina', $i );
	if ( ! $p ) {
		WP_CLI::warning( "esquina ($i) no existe" );
		$falla++;
		continue;
	}
	$id    = $p->ID;
	$faqs  = pm_filas( 'faqs', $id );
	$vieja = $esq_faq[ $i ] ?? '';
	$hubo  = false;
	foreach ( $faqs as &$f ) {
		$r = (string) ( $f['respuesta'] ?? '' );
		if ( '' !== $vieja && str_contains( $r, $vieja ) ) {
			$cola = ( 'es' === $i ) ? ' y confirmá su alcance' : '';
			$f['respuesta'] = str_replace( $vieja . $cola . '.', $alcance[ $i ], $r );
			if ( $f['respuesta'] === $r ) {
				$f['respuesta'] = str_replace( $vieja . '.', $alcance[ $i ], $r );
			}
			if ( $f['respuesta'] === $r ) {
				$f['respuesta'] = str_replace( $vieja, rtrim( $alcance[ $i ], '.' ), $r );
			}
			$hubo = true;
		} elseif ( str_contains( $r, mb_substr( $alcance[ $i ], 0, 60 ) ) ) {
			WP_CLI::log( "· esquina ($i): la pregunta frecuente ya estaba corregida" );
			$hubo = 'ya';
		}
	}
	unset( $f );
	if ( true === $hubo ) {
		WP_CLI::log( pm_ls_modo( $aplicar ) . ": esquina ($i) #$id pregunta «¿Hace falta licencia?»: se agrega el alcance de Santa Fe en Corrientes" );
		$aplicar && update_field( 'faqs', $faqs, $id );
		pm_ls_fuente( $id, $fila_sf, $aplicar, "esquina ($i)" );
		if ( $aplicar ) {
			update_field( 'actualizado', $hoy, $id );
			pm_ls_marcar( $id, $i );
		}
	} elseif ( 'ya' !== $hubo ) {
		$aviso = 'no encontré la frase de reciprocidad (¿editada?)';
		WP_CLI::warning( "esquina ($i): $aviso; no lo toco" );
		foreach ( $faqs as $f ) {
			if ( isset( $f['respuesta'] ) && false !== mb_stripos( (string) $f['respuesta'], 'Santa Fe' ) ) {
				WP_CLI::log( "    texto actual: «" . mb_substr( (string) $f['respuesta'], 0, 700 ) . '»' );
			}
		}
	}
}

// ---------------- Lectura de vuelta ----------------
foreach ( [ 'goya', 'esquina' ] as $c ) {
	foreach ( [ 'es', 'pt', 'en' ] as $i ) {
		$p = pm_buscar( 'pm_destino', $c, $i );
		if ( ! $p ) {
			continue;
		}
		$todo  = (string) get_post_meta( $p->ID, 'reglamento_resumen', true ) . wp_json_encode( pm_filas( 'faqs', $p->ID ), JSON_UNESCAPED_UNICODE );
		$ok    = str_contains( $todo, mb_substr( $alcance[ $i ], 0, 60 ) ) || str_contains( $todo, $alcance[ $i ] );
		$viejo = 'goya' === $c && str_contains( $todo, mb_substr( $goya_resumen[ $i ], 0, 60 ) );
		WP_CLI::log( "VERIFICADO $c ($i): alcance " . ( $ok ? 'presente' : 'ausente' ) . '; frase vieja ' . ( $viejo ? 'sigue' : 'fuera' ) );
	}
}
if ( $falla ) {
	WP_CLI::warning( "$falla avisos: revisalos antes de aplicar." );
}
