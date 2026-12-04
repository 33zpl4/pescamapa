<?php
/**
 * Reconquista (Santa Fe), foco en el río Paraná: destination guide in Spanish and English, 05/12/2026.
 * Built from docs/investigacion/reconquista.md (§1, §7, §8, §9, §10: what was read and what was not).
 * Santa Fe, not Corrientes or Entre Ríos: authority, licence and rules are those of Santa Fe.
 *
 * What is published: the cupos and sizes table of Resolución 207/2014 (BO 22/7/2014, read by the owner in the PDF on
 * 04/12/2026), always with its year and "we could not confirm it is still in force in 2026"; the licence fees of the
 * official procedures portal (text read on 04/12/2026, dated); the reciprocity of the official note 284983; the surubí
 * closure as "annual, according to the Ministry" (the exact resolution was not read); the surubí contest (39th edition
 * 8-12/10/2026, 40th 8-11/10/2027); the Ramsar site Jaaukanigás; the river reading of 04/12/2026 (dated, not live: there is
 * no Reconquista station in data/rio.json); the flight as a preliminary proposal with no start date.
 * Not published: any outfitter (existence proof by reviews and social media is still running, docs/prestadores.md), best
 * months per species (no confirmed calendar), fishing spots (areas only), phones, names of people.
 * Hidden PENDIENTE notes carry what is doubtful.
 *
 * Idempotent: a guide that exists (same clave and language) is never touched. Dry run first ($aplicar = false);
 * run with wp-script.yml (script = reconquista-2026-12-05). One wp-script at a time.
 */

$aplicar = false;
$hoy     = '20261204'; // date the sources were read, not today's

function pm_rq_p( string $html ): string {
	return "<!-- wp:paragraph -->\n<p>{$html}</p>\n<!-- /wp:paragraph -->";
}
function pm_rq_h( string $texto ): string {
	return "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">{$texto}</h2>\n<!-- /wp:heading -->";
}
function pm_rq_lista( array $items ): string {
	$li = implode( '', array_map( fn( $i ) => "<!-- wp:list-item --><li>{$i}</li><!-- /wp:list-item -->", $items ) );
	return "<!-- wp:list -->\n<ul class=\"wp-block-list\">{$li}</ul>\n<!-- /wp:list -->";
}
function pm_rq_pendiente( string $texto ): string {
	return "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>PENDIENTE: {$texto}</p>\n<!-- /wp:paragraph --></blockquote>\n<!-- /wp:quote -->";
}

$ministerio_url = 'https://www.santafe.gob.ar/ms/ambiente/';
$licencia_url   = 'https://servicios.santafe.gov.ar/formulario_pesca';
$nota_url       = 'https://www.santafe.gob.ar/noticias/noticia/284983/';
$cim_url        = 'https://cim.fich.unl.edu.ar/rios/29/historico';
$gente_url      = 'https://reconquista.gob.ar/turismo/gente-del-agua/';
$surubi_url     = 'https://surubi.com.ar/';
$c39_url        = 'https://reconquista.gob.ar/se-presento-el-cronograma-del-39-concurso-argentino-de-pesca-del-surubi/';
$llegar_url     = 'https://www.argentina.gob.ar/santafe/llegar';

// Same sources in both languages (names translated, URLs unchanged). [name, url, official]
$fuentes_es = [
	[ 'Ministerio de Ambiente y Cambio Climático de Santa Fe (autoridad de pesca)', $ministerio_url, 1 ],
	[ 'Secretaría de Medio Ambiente de Santa Fe: Resolución 207/2014 (Boletín Oficial, 22/7/2014), cupos y medidas; texto leído en el PDF oficial el 4/12/2026', $ministerio_url, 1 ],
	[ 'Gobierno de Santa Fe: nota 284983 sobre la licencia de pesca 100 % digital (vencimiento y reciprocidad)', $nota_url, 1 ],
	[ 'Gobierno de Santa Fe: portal de trámites, licencia de pesca (valores y trámite, texto leído el 4/12/2026)', $licencia_url, 1 ],
	[ 'Municipalidad de Reconquista: Gente del agua (Sitio Ramsar Jaaukanigás)', $gente_url, 1 ],
	[ 'Municipalidad de Reconquista: cronograma del 39.º Concurso Argentino de Pesca del Surubí con Devolución (septiembre de 2026)', $c39_url, 1 ],
	[ 'Concurso Argentino de Pesca del Surubí con Devolución (sitio del concurso): fecha de la 40.ª edición', $surubi_url, 0 ],
	[ 'Municipalidad de Reconquista: nota del 1/10/2026 sobre la propuesta de vuelos de Humming Airways (inicio de la web municipal)', 'https://reconquista.gob.ar/', 1 ],
	[ 'Gobierno de Santa Fe: cómo llegar a Reconquista (aeropuerto Teniente Daniel Jukic)', $llegar_url, 1 ],
	[ 'CIM-FICH (Universidad Nacional del Litoral): histórico de la estación Reconquista, río Paraná', $cim_url, 1 ],
];
$fuentes_en = [
	[ 'Santa Fe Ministry of Environment and Climate Change (fishing authority)', $ministerio_url, 1 ],
	[ 'Santa Fe Environment Secretariat: Resolution 207/2014 (Official Gazette, 22/7/2014), bag limits and sizes; text read in the official PDF on 4/12/2026', $ministerio_url, 1 ],
	[ 'Government of Santa Fe: note 284983 on the 100% digital fishing licence (expiry and reciprocity)', $nota_url, 1 ],
	[ 'Government of Santa Fe: procedures portal, fishing licence (fees and procedure, text read on 4/12/2026)', $licencia_url, 1 ],
	[ 'Municipality of Reconquista: Gente del agua (Jaaukanigás Ramsar Site)', $gente_url, 1 ],
	[ 'Municipality of Reconquista: schedule of the 39th Argentine Surubí Catch-and-Release Fishing Contest (September 2026)', $c39_url, 1 ],
	[ 'Argentine Surubí Catch-and-Release Fishing Contest (contest website): date of the 40th edition', $surubi_url, 0 ],
	[ 'Municipality of Reconquista: 1/10/2026 note on the Humming Airways flight proposal (municipal website home)', 'https://reconquista.gob.ar/', 1 ],
	[ 'Government of Santa Fe: how to get to Reconquista (Teniente Daniel Jukic airport)', $llegar_url, 1 ],
	[ 'CIM-FICH (Universidad Nacional del Litoral): history of the Reconquista station, Paraná River', $cim_url, 1 ],
];
$filas = fn( array $f ) => array_map( fn( $x ) => [ 'nombre' => $x[0], 'url' => $x[1], 'oficial' => $x[2], 'consultada' => $hoy ], $f );

$comun = [
	'clave'                => 'reconquista',
	'autor'                => 'Equipo Pescamapa',
	'actualizado'          => $hoy,
	'reglamento_autoridad' => 'Ministerio de Ambiente y Cambio Climático de Santa Fe',
	'reglamento_url'       => $ministerio_url,
];

$guias = [];

// --- Español ---------------------------------------------------------------
$guias['es'] = [
	'titulo'  => 'Reconquista',
	'slug'    => 'pesca-en-reconquista',
	'fuentes' => $filas( $fuentes_es ),
	'cuerpo'  => implode( "\n\n", [
		pm_rq_p( 'Reconquista está en el departamento General Obligado, en el norte de <strong>Santa Fe</strong>, sobre el río <strong>Paraná</strong>. Es otra provincia que Corrientes y Entre Ríos: las reglas y la licencia son las de Santa Fe. La ciudad está dentro del <strong>Sitio Ramsar Jaaukanigás</strong>, declarado el 10 de octubre de 2001, unas 492.000 hectáreas de humedales con riachos, islas y bañados alrededor del Paraná (<a href="' . $gente_url . '" rel="noopener">Municipalidad de Reconquista</a>, leído el 4/12/2026). Las fuentes que leímos confirman, entre otras especies de la Resolución 207/2014, el <strong>dorado</strong>, el <strong>surubí</strong> (pintado y atigrado), la <strong>boga</strong>, el <strong>armado</strong> y el <strong>patí</strong>.' ),
		pm_rq_pendiente( 'confirmar con una fuente abierta qué zonas del Jaaukanigás se pescan desde Reconquista y qué habilitaciones piden; no publicar puntos de pesca.' ),
		pm_rq_h( 'Licencia de pesca en Santa Fe' ),
		pm_rq_p( 'Para pescar en Santa Fe hace falta licencia. Se tramita en forma digital en el <a href="' . $licencia_url . '" rel="noopener">portal de trámites del Gobierno de Santa Fe</a> y el carnet digital llega por correo. <strong>Vence el 31 de diciembre de cada año</strong>, sin importar la fecha del alta (nota oficial del Gobierno de Santa Fe). Valores del portal de trámites, leídos el <strong>4/12/2026</strong>:' ),
		pm_rq_lista( [
			'Licencia Particular (residentes): <strong>$13.000</strong>.',
			'Licencia Club: <strong>$6.500</strong>. Licencia Federación: <strong>$3.250</strong>.',
			'Turista Nacional: <strong>$13.000</strong>, permiso temporario de máximo 7 días.',
			'Turista Extranjero: <strong>$43.330</strong>, permiso temporario de máximo 7 días.',
		] ),
		pm_rq_p( 'Los valores se actualizan, así que confirmalos al tramitar. Los menores de 18 años pueden pescar sin licencia si los acompaña un mayor con licencia vigente.' ),
		pm_rq_h( '¿Sirve la licencia de otras provincias?' ),
		pm_rq_p( 'La nota oficial del Gobierno de Santa Fe dice que, desde diciembre de 2025, la licencia santafesina tiene <strong>reciprocidad con Entre Ríos, Chaco y Corrientes</strong> (en Corrientes, únicamente en aguas compartidas). Lo que no pudimos confirmar es la inversa: qué licencias de otras provincias valen para pescar en Santa Fe. Si no vivís en Santa Fe, el permiso de turista de hasta 7 días es la opción que figura en el portal; ante la duda, preguntale al Ministerio de Ambiente.' ),
		pm_rq_h( 'Qué te podés llevar: cupos y medidas (Resolución 207/2014)' ),
		pm_rq_p( 'Esta tabla es la de la <strong>Resolución 207/2014</strong> de la Secretaría de Medio Ambiente de Santa Fe (Boletín Oficial del 22/7/2014, que derogó la 0201/2006), leída en el PDF oficial el 4/12/2026. Es una resolución de 2014: <strong>no pudimos confirmar que siga vigente en 2026, confirmá con el Ministerio</strong> antes de salir. La medida es la longitud total, del hocico a la punta de la cola. Cupo por pescador con licencia:' ),
		pm_rq_lista( [
			'<strong>Dorado:</strong> devolución obligatoria, cupo 0 (Ley 12.722). Solo pesca deportiva con devolución.',
			'<strong>Pacú y manguruyú:</strong> prohibidos (Res. 162/05). Si salen, se devuelven.',
			'<strong>Surubí pintado y atigrado</strong> (en conjunto): entre 85 y 120 cm, cupo <strong>1</strong> por pescador; en una embarcación o vehículo con dos o más pescadores, <strong>2 surubíes en total</strong>.',
			'Armado común (gallego): mínimo 40 cm, cupo 5. Armado chancho: 45 cm, cupo 1.',
			'Boga: 42 cm, cupo 3. Patí: 45 cm, cupo 3.',
			'Tararira: 35 cm, cupo 5. Amarillo: 30 cm, cupo 5. Moncholo: 35 cm, cupo 5.',
			'Mandubé cabezón y fino: 35 cm, cupo 3 cada uno. Mandubé cucharón: 40 cm, cupo 3. Mandubé o tres puntos: 40 cm, cupo 1.',
			'Salmón o pirá-pitá: 45 cm, cupo 1. Tape o bagre sapo: 45 cm, cupo 1.',
			'Corvina de río: 30 cm, cupo 3. Sanpedro: 30 cm, cupo 2.',
			'Pejerrey: 20 cm, cupo 5 (30 en el departamento General López).',
		] ),
		pm_rq_p( 'Además, según esa resolución: <strong>10 ejemplares en total</strong> para especies variadas, respetando el cupo de cada una; el pez que te llevás se transporta <strong>entero</strong>; la licencia no ampara la pesca del sábalo; para cobrar la pieza se usa copo, bonete o camilla (no gancho ni bicho); y no se pesca a menos de 500 m de un dique, represa o azud. Los concursos son con devolución obligatoria.' ),
		pm_rq_p( 'Según informes que consultamos (no leímos la norma, así que confirmalo), se permiten hasta <strong>3 anzuelos por aparejo</strong> y <strong>2 artes de pesca simultáneas</strong>.' ),
		pm_rq_pendiente( 'vigencia de la Res. 207/2014 en 2026 (buscar norma posterior); texto exacto del límite de anzuelos y artes (art. 26 del decreto reglamentario, según informes y un municipio, no leído).' ),
		pm_rq_h( 'Veda del surubí' ),
		pm_rq_p( 'Hay una <strong>veda anual del 1 de noviembre al 31 de diciembre</strong> para el surubí (pintado y atigrado), según el Ministerio de Ambiente de Santa Fe; alcanza a la pesca deportiva, la comercial, el transporte y la comercialización. No leímos la resolución exacta, así que confirmá las fechas del año con el <a href="' . $ministerio_url . '" rel="noopener">Ministerio</a> antes de salir.' ),
		pm_rq_pendiente( 'resolución exacta de la veda del surubí (los informes dicen 168/05 o no la citan).' ),
		pm_rq_h( 'Cuándo ir' ),
		pm_rq_p( 'No hay un calendario local confirmado de los mejores meses por especie, y por eso no lo publicamos: depende de la especie, de la altura del río y de las vedas. La veda del surubí y la altura del Paraná son lo primero que conviene mirar.' ),
		pm_rq_h( 'La altura del río' ),
		pm_rq_p( 'La referencia es la estación Reconquista del río Paraná (<a href="' . $cim_url . '" rel="noopener">CIM-FICH, Universidad Nacional del Litoral</a>). El nivel de alerta es de <strong>5,10 m</strong> y el de evacuación, de <strong>5,30 m</strong>. La lectura del <strong>4/12/2026 a las 06:08</strong> fue de <strong>5,15 m</strong>, apenas por encima del nivel de alerta. Es una lectura fechada, no se actualiza sola: mirá el histórico antes de salir. No existe una relación oficial entre la altura del río y el pique.' ),
		pm_rq_pendiente( 'sumar la estación Reconquista (CIM-FICH 29 / INA) a wordpress/plugins/pescamapa-core/data/rio.json cuando se confirme su id de serie del INA.' ),
		pm_rq_h( 'Concurso y encuentros' ),
		pm_rq_p( 'Reconquista destaca su <strong>Concurso Argentino de Pesca del Surubí con Devolución</strong>, organizado por la Municipalidad y la Asociación Civil Paraná Vivo. La 39.ª edición fue del 8 al 12 de octubre de 2026, con más de $300.000.000 en premios y por primera vez con modalidad nocturna. Según el sitio del concurso, la <strong>40.ª edición</strong> será el 8, 9, 10 y 11 de octubre de 2027. La ciudad tiene además otros encuentros, como el 18.º Encuentro de Pesca Variada Embarcada para Niños (12/9/2026, Puerto Reconquista). Las fechas de otros eventos las anuncia la Municipalidad.' ),
		pm_rq_h( 'Guías y alojamientos' ),
		pm_rq_p( 'Todavía no confirmamos prestadores en Reconquista: estamos verificando que existan y estén activos con reseñas y redes, y no listamos ninguno sin esa prueba. Si sos guía o tenés un alojamiento de pesca en la zona y querés aparecer, escribinos a info@pescamapa.com.' ),
		pm_rq_h( 'Cómo llegar' ),
		pm_rq_p( 'Reconquista está sobre la <strong>ruta nacional 11</strong>. Distancias por ruta, aproximadas y distintas según la fuente: Santa Fe capital, unos 320 km; Rosario, unos 500 km; Buenos Aires, unos 800 km (según la fuente, entre 770 y 850). El aeropuerto es el <strong>Teniente Daniel Jukic</strong> (ruta nacional 11, km 781), según el <a href="' . $llegar_url . '" rel="noopener">Gobierno de Santa Fe</a>.' ),
		pm_rq_p( '<strong>Vuelo:</strong> una nota de la Municipalidad del 1/10/2026 habla de una propuesta preliminar de Humming Airways, con tres frecuencias semanales a Aeroparque (lunes por la mañana, martes y miércoles por la tarde, de 1 h 30 aproximadamente) y horarios sujetos a confirmación. La web de la aerolínea dice «ruta próximamente disponible» (consultada el 4/12/2026), sin fecha de inicio, y los vuelos son solo con equipaje de mano, sin despacho. Hoy no podemos afirmar que haya vuelos.' ),
		pm_rq_pendiente( 'distancias por ruta con Google Maps (las pasa el dueño); fecha de inicio de los vuelos si la aerolínea la publica.' ),
		pm_rq_h( 'Dónde preguntar' ),
		pm_rq_p( 'La autoridad de pesca es el <a href="' . $ministerio_url . '" rel="noopener">Ministerio de Ambiente y Cambio Climático de Santa Fe</a>.' ),
	] ),
	'campos' => [
		'h1'          => 'Pesca en Reconquista, Santa Fe: el Paraná, la licencia y lo que podés llevarte',
		'bajada'      => 'Reconquista, sobre el Paraná y dentro del Sitio Ramsar Jaaukanigás: licencia de Santa Fe con valores al 4/12/2026, cupos y medidas de la Res. 207/2014, veda del surubí y concurso.',
		'modalidades' => "Embarcada\nPesca variada\nPesca con devolución",
		'epoca'       => 'Depende de la especie, de la altura del río y de las vedas. No hay un calendario local confirmado.',
		'seo_title'   => 'Pesca en Reconquista, Santa Fe: licencia, cupos y reglas',
		'seo_description' => 'Guía de pesca en Reconquista, Santa Fe: Paraná y Jaaukanigás, licencia con valores al 4/12/2026, cupos y medidas, veda del surubí, concurso y cómo llegar.',
		'temporada'   => [
			[ 'meses' => '1 de noviembre al 31 de diciembre', 'que' => 'Veda anual del surubí según el Ministerio de Ambiente de Santa Fe. Confirmá las fechas del año.' ],
			[ 'meses' => 'Octubre', 'que' => 'Concurso Argentino de Pesca del Surubí con Devolución: 39.ª edición del 8 al 12 de octubre de 2026; 40.ª, el 8, 9, 10 y 11 de octubre de 2027 (según el sitio del concurso).' ],
			[ 'meses' => 'Antes de cada salida', 'que' => 'Mirá la altura del Paraná (estación Reconquista: alerta 5,10 m, evacuación 5,30 m) y confirmá cupos y vedas con el Ministerio de Ambiente de Santa Fe.' ],
		],
		'reglamento_resumen' => 'En Santa Fe hace falta licencia de pesca (digital, vence el 31 de diciembre). Valores del portal de trámites al 4/12/2026: residentes $13.000; club $6.500; federación $3.250; turista nacional $13.000 y extranjero $43.330 (permiso de hasta 7 días). Dorado: devolución obligatoria. Surubí: 1 por pescador entre 85 y 120 cm, 2 por vehículo o embarcación; veda anual del 1 de noviembre al 31 de diciembre según el Ministerio (no leímos la resolución exacta). Cupos y medidas de la Res. 207/2014: no pudimos confirmar que sigan vigentes en 2026; confirmá con el Ministerio.',
		'aguas' => [
			[ 'nombre' => 'Río Paraná frente a Reconquista', 'nota' => 'Estación Reconquista: alerta 5,10 m, evacuación 5,30 m. Lectura del 4/12/2026: 5,15 m. Zona general, no un punto de pesca.', 'lat' => '', 'lon' => '' ],
			[ 'nombre' => 'Riachos, islas y bañados del Jaaukanigás', 'nota' => 'Humedales del Sitio Ramsar alrededor de Reconquista. Zona general; confirmá accesos y reglas antes de salir.', 'lat' => '', 'lon' => '' ],
		],
		'faqs' => [
			[ 'pregunta' => '¿Hace falta licencia para pescar en Reconquista?', 'respuesta' => 'Sí, la licencia de pesca de Santa Fe. Se tramita en forma digital en servicios.santafe.gov.ar/formulario_pesca y el carnet llega por correo. Vence el 31 de diciembre de cada año. Los menores de 18 pueden pescar sin licencia si los acompaña un mayor con licencia vigente.' ],
			[ 'pregunta' => '¿Cuánto cuesta la licencia?', 'respuesta' => 'Según el portal de trámites de Santa Fe (leído el 4/12/2026): residentes $13.000; club $6.500; federación $3.250; turista nacional $13.000 y turista extranjero $43.330, ambos con permiso temporario de máximo 7 días. Los valores se actualizan: confirmalos al tramitar.' ],
			[ 'pregunta' => '¿Qué puedo llevarme?', 'respuesta' => 'Según la Resolución 207/2014 de Santa Fe (leída el 4/12/2026; no pudimos confirmar que siga vigente en 2026): hasta 10 ejemplares en total, respetando el cupo de cada especie. Por ejemplo, boga 3 (mínimo 42 cm), patí 3 (45 cm), armado común 5 (40 cm) y surubí 1 por pescador (entre 85 y 120 cm), con 2 en total por vehículo o embarcación. El dorado se devuelve siempre; el pacú y el manguruyú están prohibidos. El pez se transporta entero. Confirmalo con el Ministerio.' ],
			[ 'pregunta' => '¿Hay veda?', 'respuesta' => 'Para el surubí hay una veda anual del 1 de noviembre al 31 de diciembre, según el Ministerio de Ambiente de Santa Fe. No leímos la resolución exacta: confirmá las fechas con el Ministerio. Para otras especies no tenemos fechas confirmadas.' ],
			[ 'pregunta' => '¿Me sirve mi licencia de otra provincia?', 'respuesta' => 'Lo que confirma una nota oficial del Gobierno de Santa Fe es que, desde diciembre de 2025, la licencia santafesina vale en Entre Ríos, Chaco y Corrientes (en Corrientes, solo en aguas compartidas). Qué licencias de otras provincias valen en Santa Fe no lo pudimos confirmar: preguntale al Ministerio de Ambiente. Como turista podés sacar el permiso temporario de hasta 7 días.' ],
			[ 'pregunta' => '¿Cómo llego a Reconquista?', 'respuesta' => 'Por la ruta nacional 11: unos 320 km desde Santa Fe capital, unos 500 km desde Rosario y unos 800 km desde Buenos Aires (aproximados, varían según la fuente). El aeropuerto Teniente Daniel Jukic está en la ruta 11, km 781. Una propuesta preliminar de Humming Airways a Aeroparque (tres frecuencias semanales) figura como «ruta próximamente disponible», sin fecha de inicio.' ],
			[ 'pregunta' => '¿Cuándo es el concurso de surubí?', 'respuesta' => 'La 39.ª edición del Concurso Argentino de Pesca del Surubí con Devolución fue del 8 al 12 de octubre de 2026. Según el sitio del concurso, la 40.ª será el 8, 9, 10 y 11 de octubre de 2027.' ],
			[ 'pregunta' => '¿Hay guías en Reconquista?', 'respuesta' => 'Todavía no confirmamos prestadores: estamos verificando que existan y estén activos. Si sos guía o tenés un alojamiento de pesca y querés aparecer, escribinos a info@pescamapa.com.' ],
		],
	],
];

// --- English ---------------------------------------------------------------
$guias['en'] = [
	'titulo'  => 'Reconquista',
	'slug'    => 'fishing-in-reconquista',
	'fuentes' => $filas( $fuentes_en ),
	'cuerpo'  => implode( "\n\n", [
		pm_rq_p( 'Reconquista is in General Obligado department, in northern <strong>Santa Fe</strong>, on the <strong>Paraná River</strong>. It is a different province from Corrientes and Entre Ríos: the rules and the licence are those of Santa Fe. The city lies inside the <strong>Jaaukanigás Ramsar Site</strong>, declared on 10 October 2001, about 492,000 hectares of wetlands with side channels, islands and marshes around the Paraná (<a href="' . $gente_url . '" rel="noopener">Municipality of Reconquista</a>, read on 4/12/2026). The sources we read confirm, among other species of Resolution 207/2014, the <strong>golden dorado</strong>, the <strong>surubí</strong> (pintado and atigrado catfish), the <strong>boga</strong>, the <strong>armado</strong> and the <strong>patí</strong>.' ),
		pm_rq_pendiente( 'confirm with an open source which Jaaukanigás areas are fished from Reconquista and what permits they need; do not publish fishing spots.' ),
		pm_rq_h( 'Fishing licence in Santa Fe' ),
		pm_rq_p( 'You need a licence to fish in Santa Fe. It is processed online on the <a href="' . $licencia_url . '" rel="noopener">Government of Santa Fe procedures portal</a>, and the digital card arrives by email. <strong>It expires on 31 December every year</strong>, whatever the date you bought it (official note of the Government of Santa Fe). Fees on the procedures portal, read on <strong>4/12/2026</strong>:' ),
		pm_rq_lista( [
			'Particular licence (residents): <strong>$13,000</strong> (Argentine pesos).',
			'Club licence: <strong>$6,500</strong>. Federation licence: <strong>$3,250</strong>.',
			'National Tourist: <strong>$13,000</strong>, temporary permit of up to 7 days.',
			'Foreign Tourist: <strong>$43,330</strong>, temporary permit of up to 7 days.',
		] ),
		pm_rq_p( 'Fees are updated, so confirm them when you apply. Under-18s may fish without a licence if accompanied by an adult holding a valid one.' ),
		pm_rq_h( 'Is a licence from another province valid?' ),
		pm_rq_p( 'The official note of the Government of Santa Fe says that, since December 2025, the Santa Fe licence has <strong>reciprocity with Entre Ríos, Chaco and Corrientes</strong> (in Corrientes, only in shared waters). What we could not confirm is the reverse: which licences from other provinces are valid for fishing in Santa Fe. If you do not live in Santa Fe, the tourist permit of up to 7 days is the option listed on the portal; if in doubt, ask the Ministry of Environment.' ),
		pm_rq_h( 'What you can keep: bag limits and sizes (Resolution 207/2014)' ),
		pm_rq_p( 'This table is from <strong>Resolution 207/2014</strong> of the Santa Fe Environment Secretariat (Official Gazette of 22/7/2014, which repealed 0201/2006), read in the official PDF on 4/12/2026. It is a 2014 resolution: <strong>we could not confirm it is still in force in 2026, so confirm with the Ministry</strong> before you go. Length is total length, snout to tail tip. Limit per angler with a licence:' ),
		pm_rq_lista( [
			'<strong>Golden dorado:</strong> release is mandatory, limit 0 (Law 12,722). Sport fishing with release only.',
			'<strong>Pacú and manguruyú:</strong> prohibited (Res. 162/05). Release them if you hook one.',
			'<strong>Surubí, pintado and atigrado</strong> (together): between 85 and 120 cm, limit <strong>1</strong> per angler; on a boat or vehicle with two or more anglers, <strong>2 surubí in total</strong>.',
			'Armado common (gallego): minimum 40 cm, limit 5. Armado chancho: 45 cm, limit 1.',
			'Boga: 42 cm, limit 3. Patí: 45 cm, limit 3.',
			'Tararira: 35 cm, limit 5. Amarillo: 30 cm, limit 5. Moncholo: 35 cm, limit 5.',
			'Mandubé cabezón and fino: 35 cm, limit 3 each. Mandubé cucharón: 40 cm, limit 3. Mandubé or tres puntos: 40 cm, limit 1.',
			'Salmón or pirá-pitá: 45 cm, limit 1. Tape or bagre sapo: 45 cm, limit 1.',
			'River corvina: 30 cm, limit 3. Sanpedro: 30 cm, limit 2.',
			'Pejerrey: 20 cm, limit 5 (30 in General López department).',
		] ),
		pm_rq_p( 'Also, under that resolution: <strong>10 fish in total</strong> across mixed species, respecting each limit; a fish you keep is transported <strong>whole</strong>; the licence does not cover fishing for sábalo; use a landing net, bonete or cradle to land the fish (no gaff or hook); and no fishing within 500 m of a dam, weir or barrage. Contests are catch-and-release only.' ),
		pm_rq_p( 'According to reports we consulted (we did not read the rule, so confirm it), up to <strong>3 hooks per rig</strong> and <strong>2 fishing methods at the same time</strong> are allowed.' ),
		pm_rq_pendiente( 'is Res. 207/2014 still in force in 2026 (look for a later rule); exact text of the hooks and gear limit (art. 26 of the regulatory decree, per reports and a municipality, not read).' ),
		pm_rq_h( 'Surubí closed season' ),
		pm_rq_p( 'There is an <strong>annual closed season from 1 November to 31 December</strong> for surubí (pintado and atigrado), according to the Santa Fe Ministry of Environment; it covers sport and commercial fishing, transport and sale. We did not read the exact resolution, so confirm the dates for the year with the <a href="' . $ministerio_url . '" rel="noopener">Ministry</a> before you go.' ),
		pm_rq_pendiente( 'exact resolution of the surubí closed season (reports say 168/05 or do not cite it).' ),
		pm_rq_h( 'When to go' ),
		pm_rq_p( 'There is no confirmed local calendar of the best months per species, so we do not publish one: it depends on the species, the river level and the closed seasons. The surubí closed season and the Paraná level are the first things to check.' ),
		pm_rq_h( 'River level' ),
		pm_rq_p( 'The reference is the Reconquista station on the Paraná (<a href="' . $cim_url . '" rel="noopener">CIM-FICH, Universidad Nacional del Litoral</a>). The alert level is <strong>5.10 m</strong> and the evacuation level is <strong>5.30 m</strong>. The reading of <strong>4/12/2026 at 06:08</strong> was <strong>5.15 m</strong>, just above the alert level. It is a dated reading and does not update by itself: check the history before you go. There is no official relationship between river level and fishing.' ),
		pm_rq_pendiente( 'add the Reconquista station (CIM-FICH 29 / INA) to wordpress/plugins/pescamapa-core/data/rio.json once its INA series id is confirmed.' ),
		pm_rq_h( 'Contest and meets' ),
		pm_rq_p( 'Reconquista stands out for its <strong>Argentine Surubí Catch-and-Release Fishing Contest</strong>, organised by the Municipality and the Asociación Civil Paraná Vivo. The 39th edition ran from 8 to 12 October 2026, with more than $300,000,000 in prizes and, for the first time, a night category. According to the contest website, the <strong>40th edition</strong> is on 8, 9, 10 and 11 October 2027. The city also has other meets, such as the 18th Boat Mixed-Species Fishing Meet for Children (12/9/2026, Puerto Reconquista). The Municipality announces the dates of other events.' ),
		pm_rq_h( 'Guides and lodging' ),
		pm_rq_p( 'We have not confirmed any outfitter in Reconquista yet: we are checking that they exist and are active through reviews and social media, and we list none without that proof. If you are a guide or run a fishing lodge here and want to be listed, write to info@pescamapa.com.' ),
		pm_rq_h( 'Getting there' ),
		pm_rq_p( 'Reconquista is on <strong>national route 11</strong>. Road distances, approximate and different depending on the source: Santa Fe city, about 320 km; Rosario, about 500 km; Buenos Aires, about 800 km (between 770 and 850 depending on the source). The airport is <strong>Teniente Daniel Jukic</strong> (national route 11, km 781), according to the <a href="' . $llegar_url . '" rel="noopener">Government of Santa Fe</a>.' ),
		pm_rq_p( '<strong>Flights:</strong> a Municipality note of 1/10/2026 describes a preliminary Humming Airways proposal, with three weekly flights to Aeroparque (Monday morning, Tuesday and Wednesday afternoon, roughly 1 h 30) and schedules subject to confirmation. The airline website says «route coming soon» (checked on 4/12/2026), with no start date, and flights are carry-on only, no checked baggage. We cannot say today that there are flights.' ),
		pm_rq_pendiente( 'road distances with Google Maps (the owner provides them); flight start date if the airline publishes one.' ),
		pm_rq_h( 'Where to ask' ),
		pm_rq_p( 'The fishing authority is the <a href="' . $ministerio_url . '" rel="noopener">Santa Fe Ministry of Environment and Climate Change</a>.' ),
	] ),
	'campos' => [
		'h1'          => 'Fishing in Reconquista, Santa Fe: the Paraná, licence and what you can keep',
		'bajada'      => 'Reconquista, on the Paraná and inside the Jaaukanigás Ramsar Site: Santa Fe licence with fees as of 4/12/2026, bag limits and sizes from Res. 207/2014, surubí closed season and contest.',
		'modalidades' => "Boat fishing\nMixed-species fishing\nCatch and release",
		'epoca'       => 'Depends on the species, the river level and the closed seasons. There is no confirmed local calendar.',
		'seo_title'   => 'Fishing in Reconquista, Santa Fe: licence, limits and rules',
		'seo_description' => 'Fishing guide to Reconquista, Santa Fe: Paraná and Jaaukanigás, licence fees as of 4/12/2026, bag limits, surubí closed season, contest and how to get there.',
		'temporada'   => [
			[ 'meses' => '1 November to 31 December', 'que' => 'Annual surubí closed season according to the Santa Fe Ministry of Environment. Confirm the dates for the year.' ],
			[ 'meses' => 'October', 'que' => 'Argentine Surubí Catch-and-Release Fishing Contest: 39th edition on 8 to 12 October 2026; 40th on 8, 9, 10 and 11 October 2027 (according to the contest website).' ],
			[ 'meses' => 'Before every trip', 'que' => 'Check the Paraná level (Reconquista station: alert 5.10 m, evacuation 5.30 m) and confirm limits and closed seasons with the Santa Fe Ministry of Environment.' ],
		],
		'reglamento_resumen' => 'You need a fishing licence in Santa Fe (digital, expires on 31 December). Fees on the procedures portal as of 4/12/2026: residents $13,000; club $6,500; federation $3,250; National Tourist $13,000 and Foreign Tourist $43,330 (permit of up to 7 days). Golden dorado: release is mandatory. Surubí: 1 per angler between 85 and 120 cm, 2 per vehicle or boat; annual closed season from 1 November to 31 December according to the Ministry (we did not read the exact resolution). Bag limits and sizes of Res. 207/2014: we could not confirm they are still in force in 2026; confirm with the Ministry.',
		'aguas' => [
			[ 'nombre' => 'Paraná River off Reconquista', 'nota' => 'Reconquista station: alert 5.10 m, evacuation 5.30 m. Reading of 4/12/2026: 5.15 m. General area, not a fishing spot.', 'lat' => '', 'lon' => '' ],
			[ 'nombre' => 'Side channels, islands and marshes of the Jaaukanigás', 'nota' => 'Ramsar Site wetlands around Reconquista. General area; confirm access and rules before you go.', 'lat' => '', 'lon' => '' ],
		],
		'faqs' => [
			[ 'pregunta' => 'Do I need a licence to fish in Reconquista?', 'respuesta' => 'Yes, the Santa Fe fishing licence. It is processed online at servicios.santafe.gov.ar/formulario_pesca and the card arrives by email. It expires on 31 December every year. Under-18s may fish without a licence if accompanied by an adult holding a valid one.' ],
			[ 'pregunta' => 'How much does the licence cost?', 'respuesta' => 'According to the Santa Fe procedures portal (read on 4/12/2026): residents $13,000; club $6,500; federation $3,250; National Tourist $13,000 and Foreign Tourist $43,330, both a temporary permit of up to 7 days. Fees are updated: confirm them when you apply.' ],
			[ 'pregunta' => 'What can I keep?', 'respuesta' => 'Under Santa Fe Resolution 207/2014 (read on 4/12/2026; we could not confirm it is still in force in 2026): up to 10 fish in total, respecting each species limit. For example, boga 3 (minimum 42 cm), patí 3 (45 cm), armado common 5 (40 cm) and surubí 1 per angler (between 85 and 120 cm), with 2 in total per vehicle or boat. Golden dorado must always be released; pacú and manguruyú are prohibited. A fish is transported whole. Confirm with the Ministry.' ],
			[ 'pregunta' => 'Is there a closed season?', 'respuesta' => 'For surubí there is an annual closed season from 1 November to 31 December, according to the Santa Fe Ministry of Environment. We did not read the exact resolution: confirm the dates with the Ministry. We have no confirmed dates for other species.' ],
			[ 'pregunta' => 'Is my licence from another province valid?', 'respuesta' => 'What an official note of the Government of Santa Fe confirms is that, since December 2025, the Santa Fe licence is valid in Entre Ríos, Chaco and Corrientes (in Corrientes, only in shared waters). Which licences from other provinces are valid in Santa Fe we could not confirm: ask the Ministry of Environment. As a tourist you can buy the temporary permit of up to 7 days.' ],
			[ 'pregunta' => 'How do I get to Reconquista?', 'respuesta' => 'By national route 11: about 320 km from Santa Fe city, about 500 km from Rosario and about 800 km from Buenos Aires (approximate, they vary by source). Teniente Daniel Jukic airport is on route 11, km 781. A preliminary Humming Airways proposal to Aeroparque (three weekly flights) is listed as «route coming soon», with no start date.' ],
			[ 'pregunta' => 'When is the surubí contest?', 'respuesta' => 'The 39th Argentine Surubí Catch-and-Release Fishing Contest ran from 8 to 12 October 2026. According to the contest website, the 40th is on 8, 9, 10 and 11 October 2027.' ],
			[ 'pregunta' => 'Are there fishing guides in Reconquista?', 'respuesta' => 'We have not confirmed any outfitter yet: we are checking that they exist and are active. If you are a guide or run a fishing lodge and want to be listed, write to info@pescamapa.com.' ],
		],
	],
];

// SEO limits the site uses: title <= 60, description 70-160.
foreach ( $guias as $i => $g ) {
	$t = mb_strlen( $g['campos']['seo_title'] );
	$d = mb_strlen( $g['campos']['seo_description'] );
	if ( $t > 60 || $d > 160 || $d < 70 ) {
		WP_CLI::error( "SEO fuera de rango ($i): title $t, description $d" );
	}
}

// --- Create ---------------------------------------------------------------------
foreach ( [ 'es', 'en' ] as $i ) {
	$g  = $guias[ $i ];
	$ya = get_posts( [ 'post_type' => 'pm_destino', 'post_status' => 'any', 'meta_key' => 'clave', 'meta_value' => 'reconquista', 'numberposts' => -1 ] );
	$existe = array_filter( $ya, fn( $p ) => pm_idioma_de( $p->ID ) === $i );
	if ( $existe ) {
		WP_CLI::log( "reconquista ($i) ya existe: no toco nada." );
		continue;
	}
	if ( 'en' === $i && ! array_filter( $ya, fn( $p ) => pm_idioma_de( $p->ID ) === 'es' ) && $aplicar ) {
		WP_CLI::error( 'No encontré la guía en español: no creo la inglesa sola.' );
	}
	WP_CLI::log( "reconquista ($i): " . ( $aplicar ? 'se crea' : 'se crearía' ) . " «{$g['titulo']}» /{$g['slug']}/ con " . count( $g['campos']['faqs'] ) . ' preguntas y ' . count( $g['fuentes'] ) . ' fuentes; title ' . mb_strlen( $g['campos']['seo_title'] ) . ', description ' . mb_strlen( $g['campos']['seo_description'] ) );
	if ( ! $aplicar ) {
		continue;
	}
	$id = wp_insert_post( [
		'post_type'    => 'pm_destino',
		'post_status'  => 'publish',
		'post_title'   => $g['titulo'],
		'post_name'    => $g['slug'],
		'post_content' => wp_slash( $g['cuerpo'] ),
	], true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id->get_error_message() );
	}
	$campos = $g['campos'] + $comun + [ 'idioma' => $i, 'fuentes' => $g['fuentes'] ];
	if ( 'es' === $i ) {
		$campos += [ 'region' => 'litoral', 'provincia' => 'santa-fe', 'lat' => -29.1447, 'lon' => -59.6502, 'especies' => [ 'dorado', 'surubi' ] ];
	}
	foreach ( $campos as $k => $v ) {
		update_field( $k, $v, $id );
	}
	update_post_meta( $id, 'es' === $i ? '_pm_es_editado' : '_pm_traducido', time() + ( 'es' === $i ? 0 : 1 ) );
	if ( 'es' === $i ) {
		$proximo = get_page_by_path( 'reconquista', OBJECT, 'pm_proximo' );
		if ( $proximo && get_post_thumbnail_id( $proximo->ID ) ) {
			set_post_thumbnail( $id, get_post_thumbnail_id( $proximo->ID ) );
			WP_CLI::log( 'foto: la de la tarjeta "próximamente"' );
		} else {
			WP_CLI::warning( 'sin foto: cargala desde el panel (Imagen destacada, con su crédito)' );
		}
	}
	WP_CLI::log( "✓ reconquista ($i) publicada #$id: " . get_permalink( $id ) );
	// Read back what was saved.
	$cuerpo_leido = (string) get_post_field( 'post_content', $id );
	WP_CLI::log( "  VERIFICADO ($i): " . count( pm_filas( 'faqs', $id ) ) . ' preguntas, ' . count( pm_filas( 'fuentes', $id ) ) . ' fuentes, ' . count( pm_filas( 'temporada', $id ) ) . ' filas de temporada leídas de vuelta; sin PENDIENTE visible en campos: ' . ( false === stripos( wp_json_encode( [ $campos['faqs'], $campos['temporada'], $campos['reglamento_resumen'], $campos['aguas'] ] ), 'PENDIENTE' ) ? 'sí' : 'NO' ) . '; cuerpo ' . strlen( $cuerpo_leido ) . ' bytes' );
}

if ( $aplicar ) {
	flush_rewrite_rules( false );
	$es = array_filter( get_posts( [ 'post_type' => 'pm_destino', 'post_status' => 'any', 'meta_key' => 'clave', 'meta_value' => 'reconquista', 'numberposts' => -1 ] ), fn( $p ) => pm_idioma_de( $p->ID ) === 'es' );
	$e  = reset( $es );
	WP_CLI::log( '  VERIFICADO: provincia=' . ( $e ? get_post_meta( $e->ID, 'provincia', true ) : '?' ) . ' region=' . ( $e ? get_post_meta( $e->ID, 'region', true ) : '?' ) . ' lat=' . ( $e ? get_post_meta( $e->ID, 'lat', true ) : '?' ) );
}
WP_CLI::log( $aplicar ? 'APLICADO' : 'SIMULACRO: no se escribió nada' );
