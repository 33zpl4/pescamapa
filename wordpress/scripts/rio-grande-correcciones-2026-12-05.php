<?php
/**
 * Río Grande (Tierra del Fuego), 5/12/2026: corrections to the guide (clave rio-grande, es/en/pt) from the official reading of Resolución S.A. 259/2026
 * (docs/ushuaia-y-rio-grande-pedidos-2026-12-01.md, sections 9 and 10; text of the resolution read again on 2/12/2026).
 *
 *  1. SAPTDF is the "sistema de acceso de pesca para residentes" of Tierra del Fuego (registration by email with DNI and a valid permit; "El Tropezón" is the
 *     sector "gratuito para residentes"). It is not an access for tourists nor for a foreigner fishing on his own. The body bullet of the Río Grande, the Río Claro
 *     bullet and the "aguas" notes are reworded; a source row for saptdf.ar is added. (The 16/11/2026 script saptdf-correccion only added "it does not say what
 *     applies to a foreign visitor": that sentence is replaced too.)
 *  2. Notice of absence from a booked slot: 24 h in the resolution (general conditions, point 10) and in the ministry page; 48 h in saptdf.ar. Both are said, none chosen.
 *  3. Closing of the Río Grande and tributaries: 18/4/2027 inclusive (Anexo I, particular 12.b). The ministry page summarises 13 April. The guide said the page
 *     had "a stale 2025 date": that explanation is replaced by the plain discrepancy, with "confirm it".
 *  4. No free stretch of the Río Grande for tourists was found: said once in the SAPTDF bullet. The script also SCANS the guide for any claim of a "zona pública" /
 *     free stretch; it never deletes unknown sentences: it prints the zone and warns.
 *  5. Fees: the guide's permit amounts are checked against the resolution (pesos, as transcribed in section 10 / res text); a missing amount is a warning, nothing is rewritten.
 *
 * No new data: every fact is in the docs above. No prices of providers, no commissions, no names of people, no phone numbers or emails.
 * Each replacement needs exactly one match of the old text (live text can have been edited): otherwise it logs a warning, prints the current text of the zone
 * and does not touch it. Idempotent. Dry run first ($aplicar = false). Run with wp-script.yml (script = rio-grande-correcciones-2026-12-05).
 */

$aplicar = false;
$hoy     = '20261205';

function pm_rg5_modo( bool $aplicar ): string {
	return $aplicar ? 'APLICA' : 'SIMULACRO';
}
/** Prints up to $max windows of ±$ancho characters around each match of $regex (plain text of HTML kept as is). */
function pm_rg5_zona( string $texto, string $regex, string $etiqueta, int $ancho = 260, int $max = 4 ): void {
	if ( ! preg_match_all( $regex, $texto, $m, PREG_OFFSET_CAPTURE ) ) {
		WP_CLI::log( "      [$etiqueta] (sin coincidencias de $regex)" );
		return;
	}
	$n = 0;
	foreach ( $m[0] as [ $frag, $pos ] ) {
		if ( ++$n > $max ) {
			break;
		}
		$ini = max( 0, $pos - $ancho );
		WP_CLI::log( "      [$etiqueta] TEXTO ACTUAL: …" . str_replace( "\n", ' ', mb_strcut( $texto, $ini, $ancho * 2 + strlen( $frag ) ) ) . '…' );
	}
}
/** Replaces one of the old texts (candidates) by $nuevo. Returns [ 'cambia'|'hecho'|'falta'|'ambigua', texto ]. */
function pm_rg5_cambiar( string $texto, array $viejos, string $nuevo ): array {
	if ( '' !== $nuevo && false !== strpos( $texto, $nuevo ) ) {
		return [ 'hecho', $texto ];
	}
	foreach ( $viejos as $v ) {
		$n = substr_count( $texto, $v );
		if ( 1 === $n ) {
			return [ 'cambia', str_replace( $v, $nuevo, $texto ) ];
		}
		if ( $n > 1 ) {
			return [ 'ambigua', $texto ];
		}
	}
	return [ 'falta', $texto ];
}
function pm_rg5_marcar( int $id, string $i ): void {
	update_post_meta( $id, 'es' === $i ? '_pm_es_editado' : '_pm_traducido', time() + ( 'es' === $i ? 0 : 1 ) );
}
/** Plain text of every place of the guide where a claim could live (for the scans). */
function pm_rg5_todo( WP_Post $p ): string {
	$t = $p->post_content;
	foreach ( [ 'h1', 'bajada', 'epoca', 'seo_title', 'seo_description', 'temporada_nota', 'reglamento_resumen' ] as $c ) {
		$t .= "\n" . (string) pm_campo( $c, $p->ID );
	}
	foreach ( [ 'faqs', 'aguas', 'temporada' ] as $c ) {
		$t .= "\n" . wp_json_encode( pm_filas( $c, $p->ID ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	}
	return $t;
}

// ---------------------------------------------------------------------------------------------------------------------------------------------
// Texts. $v1 = body bullet as published on 4/11/2026; $v2 = the same with the sentence added by saptdf-correccion-2026-11-16 (if it was run).
// ---------------------------------------------------------------------------------------------------------------------------------------------
$sap_viejo = [
	'es' => [
		'v1' => 'Los pescadores registrados en el <strong>Sistema de Accesos de Pesca de Tierra del Fuego (SAPTDF)</strong> y con <strong>reserva previa</strong> acceden al sector "El Tropezón" y a los demás accesos habilitados. Quien reserva y no avisa con 24 horas de anticipación puede ser suspendido del sistema.',
		'add' => ' La página del sistema (saptdf.ar, leída el 16/11/2026) lo presenta como el sistema de acceso de pesca para residentes de Tierra del Fuego, con alta por DNI, y no dice qué corresponde a un visitante extranjero: preguntalo a quien te guíe.',
	],
	'en' => [
		'v1' => 'Anglers registered in the <strong>Tierra del Fuego Fishing Access System (SAPTDF)</strong> with a <strong>prior booking</strong> can reach the "El Tropezón" sector and the other open accesses. Booking and not cancelling 24 hours ahead can get you suspended from the system.',
		'add' => ' The system’s page (saptdf.ar, read on 16/11/2026) presents it as the fishing access system for residents of Tierra del Fuego, with registration by national ID, and does not say what applies to a foreign visitor: ask whoever guides you.',
	],
	'pt' => [
		'v1' => 'Os pescadores registrados no <strong>Sistema de Acessos de Pesca da Terra do Fogo (SAPTDF)</strong> e com <strong>reserva prévia</strong> acessam o setor "El Tropezón" e os demais acessos habilitados. Quem reserva e não avisa com 24 horas de antecedência pode ser suspenso do sistema.',
		'add' => ' A página do sistema (saptdf.ar, lida em 16/11/2026) o apresenta como o sistema de acesso de pesca para residentes da Terra do Fogo, com cadastro por DNI, e não diz o que vale para um visitante estrangeiro: pergunte a quem for guiar você.',
	],
];
$sap_nuevo = [
	'es' => 'El <strong>Sistema de Accesos de Pesca de Tierra del Fuego (SAPTDF)</strong> es un <strong>sistema de acceso de pesca para residentes</strong> de Tierra del Fuego: se registra por correo con DNI y permiso vigente, y su reserva previa da entrada al sector "El Tropezón", gratuito para residentes, y a otros accesos habilitados (Resolución S.A. 259/2026). <strong>No es para turistas ni para pescar por cuenta propia siendo extranjero</strong>; si venís de afuera, consultá con un guía o un lodge cómo entrar. En la resolución no encontramos ningún tramo libre del río Grande para turistas. Quien reserva y no justifica la inasistencia con 24 horas de antelación puede ser suspendido del sistema, según la resolución y la página del Ministerio; saptdf.ar dice 48 horas. Las dos fuentes son oficiales y no coinciden: confirmalo con la Secretaría de Ambiente.',
	'en' => 'The <strong>Tierra del Fuego Fishing Access System (SAPTDF)</strong> is a <strong>fishing access system for residents</strong> of Tierra del Fuego: you register by email with a national ID and a valid permit, and its prior booking gives entry to the "El Tropezón" sector, free for residents, and to other open accesses (Resolución S.A. 259/2026). <strong>It is not for tourists, nor for a foreigner fishing on his own</strong>; if you come from abroad, ask a guide or a lodge how to get in. We found no free stretch of the Río Grande for tourists in the resolution. Anyone who books and does not justify an absence 24 hours ahead can be suspended from the system, according to the resolution and the ministry page; saptdf.ar says 48 hours. Both sources are official and they do not match: confirm it with the Environment Secretariat.',
	'pt' => 'O <strong>Sistema de Acessos de Pesca da Terra do Fogo (SAPTDF)</strong> é um <strong>sistema de acesso de pesca para residentes</strong> da Terra do Fogo: o cadastro é feito por e-mail com DNI e licença vigente, e a sua reserva prévia dá entrada ao setor "El Tropezón", gratuito para residentes, e a outros acessos habilitados (Resolução S.A. 259/2026). <strong>Não é para turistas nem para pescar por conta própria sendo estrangeiro</strong>; se você vem de fora, consulte um guia ou um lodge sobre como entrar. Na resolução não encontramos nenhum trecho livre do rio Grande para turistas. Quem reserva e não justifica a ausência com 24 horas de antecedência pode ser suspenso do sistema, segundo a resolução e a página do Ministério; o saptdf.ar diz 48 horas. As duas fontes são oficiais e não coincidem: confirme com a Secretaria de Meio Ambiente.',
];
// Río Claro bullet: appended sentence.
$claro = [
	'es' => [ 'con reserva en el SAPTDF y un cupo de 10 cañas por día.', 'con reserva en el SAPTDF y un cupo de 10 cañas por día. El SAPTDF es un sistema para residentes: no está confirmado que un extranjero pueda reservar ahí.' ],
	'en' => [ 'booked through SAPTDF, with a quota of 10 rods a day.', 'booked through SAPTDF, with a quota of 10 rods a day. SAPTDF is a system for residents: it is not confirmed that a foreigner can book there.' ],
	'pt' => [ 'com reserva no SAPTDF e uma cota de 10 varas por dia.', 'com reserva no SAPTDF e uma cota de 10 varas por dia. O SAPTDF é um sistema para residentes: não está confirmado que um estrangeiro possa reservar ali.' ],
];
// Body paragraph on the closing date.
$cierre_p = [
	'es' => [
		'Una aclaración para que no te confundas: la página del Ministerio todavía dice, para el río Grande, "hasta el 13 de abril de 2025", una fecha de la temporada pasada que quedó sin actualizar. Seguimos la resolución, que es el texto que firma la norma, y por eso publicamos el 18 de abril de 2027.',
		'Una aclaración para que no te confundas: la página del Ministerio resume el cierre del río Grande el 13 de abril, y la resolución dice el 18 de abril de 2027 inclusive (Anexo I, punto 12.b). Las dos fuentes son oficiales y no coinciden. Publicamos la fecha de la resolución, que es el texto firmado de la norma, pero confirmalo con la Secretaría de Ambiente antes de armar tu último día de pesca.',
	],
	'en' => [
		'A note so you are not confused: the ministry page still says, for the Río Grande, "until 13 April 2025", a date from last season that was never updated. We follow the resolution, which is the signed text, so we publish 18 April 2027.',
		'A note so you are not confused: the ministry page summarises the Río Grande closing as 13 April, and the resolution says 18 April 2027 inclusive (Annex I, point 12.b). Both sources are official and they do not match. We publish the date of the resolution, which is the signed text of the rule, but confirm it with the Environment Secretariat before you plan your last fishing day.',
	],
	'pt' => [
		'Um esclarecimento para você não se confundir: a página do Ministério ainda diz, para o rio Grande, "até 13 de abril de 2025", uma data da temporada passada que ficou sem atualizar. Seguimos a resolução, que é o texto assinado da norma, e por isso publicamos 18 de abril de 2027.',
		'Um esclarecimento para você não se confundir: a página do Ministério resume o fechamento do rio Grande em 13 de abril, e a resolução diz 18 de abril de 2027, inclusive (Anexo I, ponto 12.b). As duas fontes são oficiais e não coincidem. Publicamos a data da resolução, que é o texto assinado da norma, mas confirme com a Secretaria de Meio Ambiente antes de planejar o seu último dia de pesca.',
	],
];
// FAQ 1 (season), answer sentence.
$cierre_faq = [
	'es' => [ 'La página del Ministerio todavía muestra la fecha de la temporada pasada, pero la resolución dice 2027.', 'La página del Ministerio resume el cierre del río Grande el 13 de abril; la resolución dice el 18 de abril de 2027 inclusive. Las dos son oficiales y no coinciden: seguimos el texto firmado, pero confirmalo con la Secretaría de Ambiente.' ],
	'en' => [ 'The ministry page still shows last season\'s date, but the resolution says 2027.', 'The ministry page summarises the Río Grande closing as 13 April; the resolution says 18 April 2027 inclusive. Both are official and they do not match: we follow the signed text, but confirm it with the Environment Secretariat.' ],
	'pt' => [ 'A página do Ministério ainda mostra a data da temporada passada, mas a resolução diz 2027.', 'A página do Ministério resume o fechamento do rio Grande em 13 de abril; a resolução diz 18 de abril de 2027, inclusive. As duas são oficiais e não coincidem: seguimos o texto assinado, mas confirme com a Secretaria de Meio Ambiente.' ],
];
// Temporada row "18 de abril" (field `temporada`, key `que`).
$cierre_fila = [
	'es' => [ 'Cierra la pesca en el río Grande y sus afluentes (2027). El resto de la provincia cierra el 2 de mayo de 2027.', 'Cierra la pesca en el río Grande y sus afluentes (2027). El resto de la provincia cierra el 2 de mayo de 2027. La página del Ministerio resume el 13 de abril: confirmalo.' ],
	'en' => [ 'Fishing closes on the Río Grande and its tributaries (2027). The rest of the province closes on 2 May 2027.', 'Fishing closes on the Río Grande and its tributaries (2027). The rest of the province closes on 2 May 2027. The ministry page summarises 13 April: confirm it.' ],
	'pt' => [ 'Fecha a pesca no rio Grande e seus afluentes (2027). O resto da província fecha em 2 de maio de 2027.', 'Fecha a pesca no rio Grande e seus afluentes (2027). O resto da província fecha em 2 de maio de 2027. A página do Ministério resume 13 de abril: confirme.' ],
];
// reglamento_resumen: one sentence.
$cierre_resumen = [
	'es' => [ 'hasta el 18/4/2027. Los valores de permiso', 'hasta el 18/4/2027 (la página del Ministerio resume el 13/4: confirmalo). Los valores de permiso' ],
	'en' => [ 'until 18 April 2027. Permit values', 'until 18 April 2027 (the ministry page summarises 13 April: confirm it). Permit values' ],
	'pt' => [ 'até 18/4/2027. Os valores de licença', 'até 18/4/2027 (a página do Ministério resume 13/4: confirme). Os valores de licença' ],
];
// aguas: Río Grande note (two old variants: 4/11 and 16/11) and Río Claro note.
$aguas_rg = [
	'es' => [
		[ 'Devolución obligatoria de todos los salmónidos; acceso con reserva en el SAPTDF; hasta el 18 de abril de 2027.',
		  'Devolución obligatoria de todos los salmónidos; hasta el 18 de abril de 2027. Acceso a El Tropezón y a otros accesos habilitados con registro y reserva en el SAPTDF, sistema para residentes.' ],
		'Devolución obligatoria de todos los salmónidos; hasta el 18 de abril de 2027 (la página del Ministerio resume el 13/4: confirmalo). El SAPTDF es un sistema de acceso para residentes: no es para turistas, y en la resolución no encontramos ningún tramo libre para ellos.',
	],
	'en' => [
		[ 'Mandatory release of all salmonids; access by booking on SAPTDF; until 18 April 2027.',
		  'Mandatory release of all salmonids; until 18 April 2027. El Tropezón and other open accesses by registration and booking on SAPTDF, a system for residents.' ],
		'Mandatory release of all salmonids; until 18 April 2027 (the ministry page summarises 13 April: confirm it). SAPTDF is an access system for residents: it is not for tourists, and we found no free stretch for them in the resolution.',
	],
	'pt' => [
		[ 'Devolução obrigatória de todos os salmonídeos; acesso com reserva no SAPTDF; até 18 de abril de 2027.',
		  'Devolução obrigatória de todos os salmonídeos; até 18 de abril de 2027. Acesso a El Tropezón e a outros acessos habilitados com cadastro e reserva no SAPTDF, sistema para residentes.' ],
		'Devolução obrigatória de todos os salmonídeos; até 18 de abril de 2027 (a página do Ministério resume 13 de abril: confirme). O SAPTDF é um sistema de acesso para residentes: não é para turistas, e na resolução não encontramos nenhum trecho livre para eles.',
	],
];
$aguas_claro = [
	'es' => [ 'Solo un tramo, a pie, con reserva en el SAPTDF y 10 cañas por día.', 'Solo un tramo, a pie, con reserva en el SAPTDF y 10 cañas por día. El SAPTDF es un sistema para residentes: no está confirmado que un extranjero pueda reservar ahí.' ],
	'en' => [ 'One stretch only, on foot, booked on SAPTDF, 10 rods a day.', 'One stretch only, on foot, booked on SAPTDF, 10 rods a day. SAPTDF is a system for residents: it is not confirmed that a foreigner can book there.' ],
	'pt' => [ 'Só um trecho, a pé, com reserva no SAPTDF e 10 varas por dia.', 'Só um trecho, a pé, com reserva no SAPTDF e 10 varas por dia. O SAPTDF é um sistema para residentes: não está confirmado que um estrangeiro possa reservar ali.' ],
];
// Source row for saptdf.ar (read on 2/12/2026 per docs section 10).
$saptdf_url   = 'https://saptdf.ar/saptdf/';
$saptdf_fuente = [
	'es' => 'SAPTDF: sistema de acceso de pesca para residentes de Tierra del Fuego (página oficial, leída el 2/12/2026)',
	'en' => 'SAPTDF: fishing access system for residents of Tierra del Fuego (official page, read on 2 December 2026)',
	'pt' => 'SAPTDF: sistema de acesso de pesca para residentes da Terra do Fogo (página oficial, lida em 2/12/2026)',
];
// Amounts of the resolution (pesos), for the check-only step.
$importes = [
	'ordinario extranjero' => [ 78000, 117000, 195000, 260000 ],
	'adicional ríos Grande y Menéndez' => [ 59000, 163000, 260000, 390000 ],
	'adicional limítrofes' => [ 65000, 78000, 130000, 175000 ],
	'residentes en el país' => [ 26000, 39000, 65000, 90000, 20000 ],
];
$fmt_importe = function ( int $n, string $i ): string {
	return 'es' === $i ? '$' . number_format( $n, 0, ',', '.' ) : 'AR$ ' . number_format( $n, 0, ',', 'en' === $i ? ',' : '.' );
};
// Phrases of the old text that must be gone afterwards, and claims that must not exist.
$viejas = [
	'13 de abril de 2025', '13 April 2025', 'quedó sin actualizar', 'never updated', 'ficou sem atualizar',
	'todavía muestra la fecha de la temporada pasada', 'still shows last season', 'ainda mostra a data da temporada passada',
	'no dice qué corresponde a un visitante extranjero', 'does not say what applies to a foreign visitor', 'não diz o que vale para um visitante estrangeiro',
	'preguntalo a quien te guíe', 'ask whoever guides you', 'pergunte a quem for guiar você',
];
$re_publica = '/zona\s+p[úu]blica|tramo\s+libre|tramo\s+de\s+acceso\s+libre|acceso\s+libre|libre\s+de\s+turistas|sin\s+gu[ií]a\s+y\s+sin\s+reserva|public\s+(?:zone|stretch|water|access)|free\s+(?:stretch|access)|without\s+a\s+guide\s+(?:and|or)\s+(?:a\s+)?(?:booking|reservation)|trecho\s+livre|acesso\s+livre|zona\s+p[úu]blica|sem\s+guia\s+e\s+sem\s+reserva/iu';
// Our own negations contain "tramo libre" / "free stretch" / "trecho livre": removed before scanning.
$negaciones = [
	'no encontramos ningún tramo libre del río Grande para turistas', 'en la resolución no encontramos ningún tramo libre para ellos',
	'we found no free stretch of the Río Grande for tourists', 'we found no free stretch for them',
	'não encontramos nenhum trecho livre do rio Grande para turistas', 'não encontramos nenhum trecho livre para eles',
];

$avisos = 0;
$cambios = 0;
foreach ( [ 'es', 'en', 'pt' ] as $i ) {
	$p = pm_buscar( 'pm_destino', 'rio-grande', $i );
	if ( ! $p ) {
		WP_CLI::warning( "rio-grande ($i): no existe la guía; no hay nada que corregir" );
		$avisos++;
		continue;
	}
	$id      = $p->ID;
	$cuerpo  = $p->post_content;
	$tocado  = false;
	WP_CLI::log( "=== rio-grande ($i) #$id " . get_permalink( $id ) . ' ===' );

	// ---- 1 + 2. SAPTDF bullet (residents; 24 h / 48 h) ----
	[ $e, $cuerpo ] = pm_rg5_cambiar( $cuerpo, [ $sap_viejo[ $i ]['v1'] . $sap_viejo[ $i ]['add'], $sap_viejo[ $i ]['v1'] ], $sap_nuevo[ $i ] );
	if ( 'cambia' === $e ) {
		WP_CLI::log( pm_rg5_modo( $aplicar ) . ": ($i) cuerpo, viñeta del SAPTDF\n      ANTES:   {$sap_viejo[$i]['v1']}[+ frase del 16/11 si estaba]\n      DESPUÉS: {$sap_nuevo[$i]}" );
		$tocado = true;
		$cambios++;
	} elseif ( 'hecho' === $e ) {
		WP_CLI::log( "· ($i) viñeta del SAPTDF: ya corregida" );
	} else {
		WP_CLI::warning( "($i) viñeta del SAPTDF: " . ( 'ambigua' === $e ? 'el texto viejo aparece más de una vez' : 'no encontré el texto viejo (¿editado en wp-admin?)' ) . '; no la toco. Ajustala a mano o pasame el texto.' );
		pm_rg5_zona( $cuerpo, '/SAPTDF/u', "$i SAPTDF" );
		$avisos++;
	}

	// ---- Río Claro bullet ----
	[ $e, $cuerpo ] = pm_rg5_cambiar( $cuerpo, [ $claro[ $i ][0] ], $claro[ $i ][1] );
	if ( 'cambia' === $e ) {
		WP_CLI::log( pm_rg5_modo( $aplicar ) . ": ($i) cuerpo, viñeta del río Claro: «{$claro[$i][0]}» → «{$claro[$i][1]}»" );
		$tocado = true;
		$cambios++;
	} elseif ( 'hecho' === $e ) {
		WP_CLI::log( "· ($i) viñeta del río Claro: ya corregida" );
	} else {
		WP_CLI::warning( "($i) viñeta del río Claro: no encontré la frase «{$claro[$i][0]}» (o aparece más de una vez); no la toco" );
		pm_rg5_zona( $cuerpo, '/Claro/u', "$i Río Claro", 200, 3 );
		$avisos++;
	}

	// ---- 3. Closing date: body paragraph ----
	[ $e, $cuerpo ] = pm_rg5_cambiar( $cuerpo, [ $cierre_p[ $i ][0] ], $cierre_p[ $i ][1] );
	if ( 'cambia' === $e ) {
		WP_CLI::log( pm_rg5_modo( $aplicar ) . ": ($i) cuerpo, aclaración del cierre\n      ANTES:   {$cierre_p[$i][0]}\n      DESPUÉS: {$cierre_p[$i][1]}" );
		$tocado = true;
		$cambios++;
	} elseif ( 'hecho' === $e ) {
		WP_CLI::log( "· ($i) aclaración del cierre: ya corregida" );
	} else {
		WP_CLI::warning( "($i) aclaración del cierre: no encontré el párrafo viejo (o aparece más de una vez); no lo toco" );
		pm_rg5_zona( $cuerpo, '/13\s+(?:de\s+)?abril|13\s+April|18\s+(?:de\s+)?abril|18\s+April/iu', "$i fecha", 200, 4 );
		$avisos++;
	}
	if ( $aplicar && $cuerpo !== $p->post_content ) {
		$r = wp_update_post( [ 'ID' => $id, 'post_content' => wp_slash( $cuerpo ) ], true );
		is_wp_error( $r ) && WP_CLI::error( "($i) no se pudo guardar el cuerpo: " . $r->get_error_message() );
	}

	// ---- 3. Closing date: FAQ 1 ----
	$faqs = pm_filas( 'faqs', $id );
	$hubo = false;
	$vio  = false;
	foreach ( $faqs as $k => $f ) {
		$r = (string) ( $f['respuesta'] ?? '' );
		if ( false !== strpos( $r, $cierre_faq[ $i ][1] ) ) {
			$vio = true;
			continue;
		}
		if ( 1 === substr_count( $r, $cierre_faq[ $i ][0] ) ) {
			WP_CLI::log( pm_rg5_modo( $aplicar ) . ": ($i) FAQ «" . mb_substr( (string) $f['pregunta'], 0, 50 ) . "»\n      ANTES:   {$cierre_faq[$i][0]}\n      DESPUÉS: {$cierre_faq[$i][1]}" );
			$faqs[ $k ]['respuesta'] = str_replace( $cierre_faq[ $i ][0], $cierre_faq[ $i ][1], $r );
			$hubo = $vio = true;
		}
	}
	if ( $hubo ) {
		$tocado = true;
		$cambios++;
		$aplicar && update_field( 'faqs', $faqs, $id );
	} elseif ( $vio ) {
		WP_CLI::log( "· ($i) FAQ de la temporada: ya corregida" );
	} else {
		WP_CLI::warning( "($i) FAQ de la temporada: no encontré «{$cierre_faq[$i][0]}»; no la toco" );
		foreach ( $faqs as $f ) {
			if ( preg_match( '/18\s+(?:de\s+)?abril|18\s+April/iu', (string) $f['respuesta'] ) ) {
				WP_CLI::log( '      [' . $i . ' FAQ] TEXTO ACTUAL: ' . $f['pregunta'] . ' → ' . $f['respuesta'] );
			}
		}
		$avisos++;
	}

	// ---- 3. Closing date: temporada row ----
	$filas = pm_filas( 'temporada', $id );
	$hubo  = false;
	$vio   = false;
	foreach ( $filas as $k => $f ) {
		$q = (string) ( $f['que'] ?? '' );
		if ( false !== strpos( $q, $cierre_fila[ $i ][1] ) ) {
			$vio = true;
		} elseif ( 1 === substr_count( $q, $cierre_fila[ $i ][0] ) ) {
			WP_CLI::log( pm_rg5_modo( $aplicar ) . ": ($i) temporada «{$f['meses']}»\n      ANTES:   $q\n      DESPUÉS: " . str_replace( $cierre_fila[ $i ][0], $cierre_fila[ $i ][1], $q ) );
			$filas[ $k ]['que'] = str_replace( $cierre_fila[ $i ][0], $cierre_fila[ $i ][1], $q );
			$hubo = $vio = true;
		}
	}
	if ( $hubo ) {
		$tocado = true;
		$cambios++;
		$aplicar && update_field( 'temporada', $filas, $id );
	} elseif ( $vio ) {
		WP_CLI::log( "· ($i) fila de temporada del cierre: ya corregida" );
	} else {
		WP_CLI::warning( "($i) fila de temporada del cierre: no encontré el texto viejo; no la toco. Filas actuales:" );
		foreach ( $filas as $f ) {
			WP_CLI::log( '      [' . $i . ' temporada] TEXTO ACTUAL: ' . ( $f['meses'] ?? '' ) . ' → ' . ( $f['que'] ?? '' ) );
		}
		$avisos++;
	}

	// ---- 3. Closing date: reglamento_resumen ----
	$res = (string) pm_campo( 'reglamento_resumen', $id );
	[ $e, $res2 ] = pm_rg5_cambiar( $res, [ $cierre_resumen[ $i ][0] ], $cierre_resumen[ $i ][1] );
	if ( 'cambia' === $e ) {
		WP_CLI::log( pm_rg5_modo( $aplicar ) . ": ($i) reglamento_resumen: «{$cierre_resumen[$i][0]}» → «{$cierre_resumen[$i][1]}»" );
		$aplicar && update_field( 'reglamento_resumen', $res2, $id );
		$tocado = true;
		$cambios++;
	} elseif ( 'hecho' === $e ) {
		WP_CLI::log( "· ($i) reglamento_resumen: ya corregido" );
	} else {
		WP_CLI::warning( "($i) reglamento_resumen: no encontré «{$cierre_resumen[$i][0]}»; no lo toco. Texto actual: $res" );
		$avisos++;
	}

	// ---- 1 + 3. aguas: Río Grande and Río Claro notes ----
	$aguas = pm_filas( 'aguas', $id );
	$hubo  = false;
	$rg_ok = false;
	$cl_ok = false;
	foreach ( $aguas as $k => $f ) {
		$nota = (string) ( $f['nota'] ?? '' );
		if ( $nota === $aguas_rg[ $i ][1] ) {
			$rg_ok = true;
		} elseif ( in_array( $nota, $aguas_rg[ $i ][0], true ) ) {
			WP_CLI::log( pm_rg5_modo( $aplicar ) . ": ($i) aguas «{$f['nombre']}»\n      ANTES:   $nota\n      DESPUÉS: {$aguas_rg[$i][1]}" );
			$aguas[ $k ]['nota'] = $aguas_rg[ $i ][1];
			$hubo = $rg_ok = true;
		} elseif ( $nota === $aguas_claro[ $i ][1] ) {
			$cl_ok = true;
		} elseif ( $nota === $aguas_claro[ $i ][0] ) {
			WP_CLI::log( pm_rg5_modo( $aplicar ) . ": ($i) aguas «{$f['nombre']}»\n      ANTES:   $nota\n      DESPUÉS: {$aguas_claro[$i][1]}" );
			$aguas[ $k ]['nota'] = $aguas_claro[ $i ][1];
			$hubo = $cl_ok = true;
		}
	}
	if ( $hubo ) {
		$tocado = true;
		$cambios++;
		$aplicar && update_field( 'aguas', $aguas, $id );
	}
	if ( ! $rg_ok || ! $cl_ok ) {
		WP_CLI::warning( "($i) aguas: no reconocí la nota de " . ( ! $rg_ok ? 'Río Grande' : '' ) . ( ! $rg_ok && ! $cl_ok ? ' ni la de ' : '' ) . ( ! $cl_ok ? 'Río Claro' : '' ) . '; no las toco. Notas actuales:' );
		foreach ( $aguas as $f ) {
			WP_CLI::log( '      [' . $i . ' aguas] TEXTO ACTUAL: ' . ( $f['nombre'] ?? '' ) . ' → ' . ( $f['nota'] ?? '' ) );
		}
		$avisos++;
	} elseif ( ! $hubo ) {
		WP_CLI::log( "· ($i) notas de aguas: ya corregidas" );
	}

	// ---- source row saptdf.ar ----
	$fuentes = array_map( function ( $f ) {
		$f['consultada'] = str_replace( '-', '', (string) ( $f['consultada'] ?? '' ) );
		$f['oficial']    = empty( $f['oficial'] ) ? 0 : 1;
		return $f;
	}, array_values( array_filter( pm_filas( 'fuentes', $id ), 'is_array' ) ) );
	if ( in_array( $saptdf_url, array_column( $fuentes, 'url' ), true ) ) {
		WP_CLI::log( "· ($i) fuentes: saptdf.ar ya estaba" );
	} else {
		WP_CLI::log( pm_rg5_modo( $aplicar ) . ": ($i) fuentes: se agrega «{$saptdf_fuente[$i]}»" );
		$fuentes[] = [ 'nombre' => $saptdf_fuente[ $i ], 'url' => $saptdf_url, 'oficial' => 1, 'consultada' => '20261202' ];
		$aplicar && update_field( 'fuentes', $fuentes, $id );
		$tocado = true;
		$cambios++;
	}

	if ( $aplicar && $tocado ) {
		update_field( 'actualizado', $hoy, $id );
		pm_rg5_marcar( $id, $i );
	}

	// ---- 4. scan: claims of a public / free stretch (never auto-deleted) ----
	$todo  = pm_rg5_todo( get_post( $id ) );
	$limpio = str_ireplace( $negaciones, '', $todo );
	if ( preg_match( $re_publica, $limpio ) ) {
		WP_CLI::warning( "($i) hay una afirmación de «zona pública / tramo libre» (o parecida) en la guía: ELIMINARLA a mano (el script no borra frases que no conoce). Zonas:" );
		pm_rg5_zona( $limpio, $re_publica, "$i zona pública" );
		$avisos++;
	} else {
		WP_CLI::log( "· ($i) no hay afirmaciones de zona pública / tramo libre en la guía (cuerpo, campos, FAQ, aguas, temporada)" );
	}

	// ---- 5. check only: fee amounts against the resolution ----
	$faltan = [];
	foreach ( $importes as $grupo => $lista ) {
		foreach ( $lista as $n ) {
			if ( false === strpos( $todo, $fmt_importe( $n, $i ) ) ) {
				$faltan[] = "$grupo " . $fmt_importe( $n, $i );
			}
		}
	}
	if ( $faltan ) {
		WP_CLI::warning( "($i) tarifas: no encontré con el formato esperado: " . implode( '; ', $faltan ) . '. No se toca nada; revisalo contra la Res. 259/2026.' );
		pm_rg5_zona( $todo, '/(?:AR)?\$\s?\d{2,3}[.,]\d{3}/u', "$i importes", 60, 6 );
		$avisos++;
	} else {
		WP_CLI::log( "· ($i) tarifas: los 17 importes de la resolución (ordinario, adicional, limítrofes, residentes) aparecen tal cual; no se tocan" );
	}
}

// ---------------------------------------------------------------------------------------------------------------------------------------------
// Read back
// ---------------------------------------------------------------------------------------------------------------------------------------------
$mal = 0;
foreach ( [ 'es', 'en', 'pt' ] as $i ) {
	$p = pm_buscar( 'pm_destino', 'rio-grande', $i );
	if ( ! $p ) {
		continue;
	}
	$todo   = pm_rg5_todo( $p );
	$restos = array_values( array_filter( $viejas, fn( $v ) => false !== stripos( $todo, $v ) ) );
	$limpio = str_ireplace( $negaciones, '', $todo );
	$publica = (bool) preg_match( $re_publica, $limpio );
	$nuevas_ok = false !== strpos( $p->post_content, $sap_nuevo[ $i ] ) && false !== strpos( $p->post_content, $cierre_p[ $i ][1] );
	// Every mention of SAPTDF in the body must sit next to the word "residentes"/"residents" (within 700 bytes), except the Río Claro bullet, which carries its own sentence.
	$sin_aclarar = 0;
	if ( preg_match_all( '/SAPTDF/u', $p->post_content, $m, PREG_OFFSET_CAPTURE ) ) {
		foreach ( $m[0] as [ , $pos ] ) {
			$ventana = substr( $p->post_content, max( 0, $pos - 700 ), 1400 );
			if ( ! preg_match( '/residente|resident|residentes/iu', $ventana ) ) {
				$sin_aclarar++;
			}
		}
	}
	$ok = ! $restos && ! $publica && $nuevas_ok && 0 === $sin_aclarar;
	$msg = "rio-grande ($i) #{$p->ID}: frases viejas que quedan: " . ( $restos ? implode( ' | ', $restos ) : 'ninguna' )
		. '; zona pública: ' . ( $publica ? 'SÍ (revisar)' : 'no' )
		. '; textos nuevos en el cuerpo: ' . ( $nuevas_ok ? 'sí' : 'no' )
		. "; menciones del SAPTDF sin «residentes» cerca: $sin_aclarar";
	if ( $aplicar ) {
		WP_CLI::log( ( $ok ? 'VERIFICADO' : 'FALLÓ' ) . ': ' . $msg );
		$ok || $mal++;
	} else {
		WP_CLI::log( 'SIMULACRO (lectura actual, antes de aplicar) ' . ( $ok ? 'ya cumple' : 'todavía no cumple' ) . ': ' . $msg );
	}
}
$aplicar && $mal && WP_CLI::error( "$mal guías no pasaron la lectura de vuelta; ver líneas FALLÓ y los avisos." );
WP_CLI::success( ( $aplicar ? 'Aplicado' : 'Simulacro terminado' ) . ": $cambios cambios" . ( $avisos ? ", $avisos avisos (frases que no encontré o que hay que tocar a mano)" : '' ) . '.' );
