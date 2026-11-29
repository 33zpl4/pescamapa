<?php
/**
 * Translations (en, pt) of the note «Cómo pedir presupuestos de pesca en la Argentina: cuatro caminos y cuál te conviene»
 * (clave como-pedir-presupuestos-pesca-argentina; es is post #931 and is NOT touched), 29/11/2026.
 * Why: the owner decided (29/11/2026) that the note must exist in English and Portuguese: most visitors are foreigners.
 * Source text: the LIVE Spanish text = nota-cuatro-caminos-2026-11-25.php WITH the replacements of cuatro-caminos-agencias-2026-11-25.php
 * (agency card, the fourth case, the first key data line, and the agencies source). Faithful, not literal; same numbers, dates and structure.
 * Hooked and Pesqa are named, not linked. Shared fields (nota_tipo, nota_destino, nota_informativa, photo) live on the Spanish row only:
 * the siblings carry clave + idioma + their own text and read the photo from es (pm_nota). No new image.
 * The case «paquete armado por una agencia de mi país» links to the note viaje-pesca-argentina-desde-espana, which exists only in Spanish:
 * the {n:...} marker falls back to it and the link text says «(in Spanish)» / «(em espanhol)».
 * Idempotent: a language whose clave + idioma row already exists is not touched; a slug used by another note stops the run. Dry run first.
 * Run with wp-script.yml (script = nota-cuatro-caminos-traducciones-2026-11-29).
 */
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
$hoy     = '20261129';
$clave   = 'como-pedir-presupuestos-pesca-argentina';

$N = [];
$N['en'] = [
	'titulo' => 'How to request fishing quotes in Argentina: four ways and which one suits you',
	'slug' => 'how-to-request-fishing-quotes-in-argentina',
	'seo_title' => 'How to request fishing quotes in Argentina: 4 ways',
	'seo_description' => 'Write to the lodge, book a guide on a platform (Hooked, Pesqa), use an agency or ask Pescamapa for options: which suits each trip and what to ask.',
	'bajada' => 'Four ways to get prices for a fishing trip to Argentina, side by side, and which one suits your trip.',
	'datos' => [
		'Write directly to the lodge or guide: the best if you already know which place you want to go to.',
		'Book a guide on a platform (Hooked, Pesqa): the fastest for a day with a guide, booked in minutes.',
		'An agency that puts the package together: lodge, guide, meals and transfers in a single deal; flights are extra.',
		'Pescamapa: one request to compare several places for a trip of several days, especially if you travel alone, with someone who does not fish or with dates you can move. It is free for you.',
	],
	'h_lado' => 'The four ways, side by side',
	'tarjetas' => [
		[ 'Write directly to each lodge or guide', [
			[ 'Good for', 'a place you have already chosen.' ],
			[ 'What you see before paying', 'whatever each one answers, each in their own way.' ],
			[ 'Your time', 'one message and one wait for each place.' ],
			[ 'Who sees your details', 'each place you write to.' ],
			[ 'Cost to you', 'the price of the place.' ],
		] ],
		[ 'Book a guide on a platform: Hooked and Pesqa', [
			[ 'Good for', 'a day or half a day with a guide, booked right now.' ],
			[ 'What you see before paying', 'the published price, what is included and the reviews.' ],
			[ 'Your time', 'minutes: you pick a guide and a date, and you book or send an enquiry.' ],
			[ 'Who sees your details', 'the guide you choose and the platform.' ],
			[ 'Cost to you', 'the guide\'s published price; you pay for the outing or a deposit online.' ],
		] ],
		[ 'An agency that puts the package together', [
			[ 'Good for', 'a package put together (lodge, guide, meals and transfers) in a single deal.' ],
			[ 'What you see before paying', 'the package proposal; most do not publish the price and you have to ask for it.' ],
			[ 'Your time', 'one enquiry; the agency handles the rest.' ],
			[ 'Who sees your details', 'the agency.' ],
			[ 'Cost to you', 'the price of the package, with a 20 to 50 % deposit to book. Flights are extra. Ask for the minimum number of people: some sell only to groups of four.' ],
		] ],
		[ '<a href="{p:presupuesto}">Pescamapa: one request, options compared</a>', [
			[ 'Good for', 'comparing several places for a trip of several days.' ],
			[ 'What you see before paying', 'the options side by side: total for your group, what is included and dates with space.' ],
			[ 'Your time', 'a single request; the options reach you in 24 to 48 hours.' ],
			[ 'Who sees your details', 'us; the places receive your request without your name or contact details.' ],
			[ 'Cost to you', 'free for you. You book directly with the place you choose, at the same price.' ],
		] ],
	],
	'lado_pie' => '<em>What we say about Hooked and Pesqa comes from their pages, read on 25/11/2026. Sites change: confirm it with each one before booking.</em>',
	'h_cual' => 'Which one suits your trip',
	'casos' => [
		'<strong>A day with a guide next week.</strong> A platform (Hooked or Pesqa): you pick the outing and the date, book in minutes and see the price, what is included and the reviews before paying. It is the fastest way.',
		'<strong>A week at a lodge for four.</strong> Pescamapa: one request with the dates and the four of you, and you get the group total from each place side by side, without writing to them one by one. <a href="{viaje}">Ask for options</a>, free for you. What a week looks like from the inside: <a href="{n:semana-de-pesca-en-lodge-argentina}">how a fishing week at a lodge works</a>.',
		'<strong>I am travelling alone or with someone who does not fish.</strong> Pescamapa: in the request you say how many of you fish and how many come along, and the total we send counts everyone. <a href="{viaje}">Plan the trip</a>.',
		'<strong>I want a package put together by an agency in my country.</strong> An agency: a single deal for lodge, guide, meals and transfers. Flights are extra. If you are leaving from Spain, first read <a href="{n:viaje-pesca-argentina-desde-espana}">the fishing trip to Argentina from Spain</a> (in Spanish).',
		'<strong>I already know which lodge I want.</strong> Write to them directly, which is the shortest way. With the list below, your request goes out complete in a single message.',
	],
	'h_pedir' => 'What to ask each one so you can compare',
	'pedir_p' => '<strong>Ask everyone for the same things and the answers can be laid side by side.</strong> In writing, for each option:',
	'pedir_l' => [
		'The price per person and the minimum number of people.',
		'How many nights and how many fishing days it includes.',
		'The room: double, single or shared, and the single supplement.',
		'The guide: shared or private, and how many anglers per guide.',
		'Boat, fuel and gear: what is included and what is rented.',
		'Transfers: from where to where, and whether they are included.',
		'The fishing licence: included or separate (you can work it out with the <a href="{p:licencia}">licence calculator</a>).',
		'Cancellation: what happens if you change the date or if the weather keeps you off the water.',
		'What is extra: meals, drinks, companions and excursions.',
		'The dates with space for your group.',
	],
	'pedir_p2' => 'When you ask through Pescamapa, we ask all the places the same questions. For a reference before you ask: <a href="{n:cuanto-cuesta-viaje-pesca-argentina}">how much a fishing trip to Argentina costs</a> and the <a href="{p:estimador}">cost estimator</a>; to choose the month, the <a href="{p:calendario}">fishing calendar</a>; to put all the steps in order, <a href="{n:como-preparar-viaje-pesca-argentina}">how to prepare a fishing trip to Argentina</a>.',
	'h_como' => 'How the Pescamapa way works',
	'como_l' => [
		'<strong>Tell us about your trip:</strong> where, when and how many of you. One request.',
		'<strong>We ask the places</strong> that fit your request.',
		'<strong>We send you the compared options in 24 to 48 hours.</strong> You choose and book directly, at the same price.',
	],
	'como_p' => '<strong>Free for you.</strong> <a href="{viaje}">Plan the trip in the form</a> or see <a href="{p:presupuesto}">how the quote request works</a>.',
	'faq_h' => 'Frequently asked questions',
	'cierre' => '<em>Reviewed on 25/11/2026. What we say about Hooked and Pesqa comes from their pages and terms, read on 25/11/2026; prices and conditions change: confirm them with each one before booking.</em>',
	'faq' => [
		[ 'Should I write directly to the lodge or use a platform?', 'It depends on your trip. If you already know which lodge you want, write to them directly. If you want a day with a guide, a platform is the fastest: you choose and book. If you want to compare several places for a trip of several days, ask Pescamapa for options.' ],
		[ 'Does Pescamapa charge anything?', 'It is free for you. You book and pay directly with the place you choose. Some places and guides pay us a commission for the anglers who come through Pescamapa.' ],
		[ 'Who sees my details?', 'The places receive your request without your name or contact details. Your details stay with us until you choose a place; only then do we connect you with it. On Hooked and Pesqa, your details go to the guide or place you choose and to the platform; with an agency, check its privacy policy.' ],
		[ 'Can I book on Hooked or Pesqa and also ask you for options?', 'Yes, they serve different moments: on a platform you pick a guide and book; with us you send a request and the places and guides that fit reply, so you can compare. You can book a day with a guide on a platform and, for the rest of the trip, ask us for options.' ],
		[ 'How long do you take to reply?', 'We send you the options in 24 to 48 hours. With the other ways it depends on each place, guide or agency; on a platform it is minutes if you book, and however long the guide takes if you enquire.' ],
		[ 'Can I use it if I am travelling from another country?', 'Yes. We answer in Spanish, Portuguese and English: in the request you say where you are travelling from and whether you bring your own rods. If you are leaving from Spain, first read <a href="{n:viaje-pesca-argentina-desde-espana}">the fishing trip to Argentina from Spain</a> (in Spanish).' ],
	],
];
$N['pt'] = [
	'titulo' => 'Como pedir orçamentos de pesca na Argentina: quatro caminhos e qual combina com você',
	'slug' => 'como-pedir-orcamentos-de-pesca-na-argentina',
	'seo_title' => 'Como pedir orçamentos de pesca na Argentina: 4 caminhos',
	'seo_description' => 'Escrever ao lodge, reservar um guia em uma plataforma (Hooked, Pesqa), uma agência ou pedir opções ao Pescamapa: qual serve a cada viagem e o que pedir.',
	'bajada' => 'Quatro formas de conseguir preços para uma viagem de pesca à Argentina, lado a lado, e qual combina com a sua viagem.',
	'datos' => [
		'Escrever direto ao lodge ou ao guia: o melhor se você já sabe a que lugar quer ir.',
		'Reservar um guia em uma plataforma (Hooked, Pesqa): o mais rápido para um dia com guia, reservado em minutos.',
		'Uma agência que monta o pacote: lodge, guia, refeições e traslados em um só negócio; os voos ficam à parte.',
		'Pescamapa: um único pedido para comparar vários lugares em uma viagem de vários dias, principalmente se você viaja sozinho, com alguém que não pesca ou com datas que pode mudar. É grátis para você.',
	],
	'h_lado' => 'Os quatro caminhos, lado a lado',
	'tarjetas' => [
		[ 'Escrever direto a cada lodge ou guia', [
			[ 'Serve para', 'um lugar que você já escolheu.' ],
			[ 'O que você vê antes de pagar', 'o que cada um responder, cada um a seu modo.' ],
			[ 'Seu tempo', 'uma mensagem e uma espera para cada lugar.' ],
			[ 'Quem vê seus dados', 'cada lugar a que você escreve.' ],
			[ 'Custo para você', 'o preço do lugar.' ],
		] ],
		[ 'Reservar um guia em uma plataforma: Hooked e Pesqa', [
			[ 'Serve para', 'um dia ou meio dia com guia, reservado já.' ],
			[ 'O que você vê antes de pagar', 'o preço publicado, o que está incluído e as avaliações.' ],
			[ 'Seu tempo', 'minutos: você escolhe guia e data, e reserva ou consulta.' ],
			[ 'Quem vê seus dados', 'o guia que você escolhe e a plataforma.' ],
			[ 'Custo para você', 'o preço publicado do guia; você paga on-line a saída ou um sinal.' ],
		] ],
		[ 'Uma agência que monta o pacote', [
			[ 'Serve para', 'um pacote montado (lodge, guia, refeições e traslados) em um só negócio.' ],
			[ 'O que você vê antes de pagar', 'a proposta do pacote; a maioria não publica o preço e é preciso pedi-lo.' ],
			[ 'Seu tempo', 'uma consulta; a agência cuida do resto.' ],
			[ 'Quem vê seus dados', 'a agência.' ],
			[ 'Custo para você', 'o preço do pacote, com um sinal de 20 a 50 % para reservar. Os voos ficam à parte. Pergunte o mínimo de pessoas: algumas vendem só para grupos de quatro.' ],
		] ],
		[ '<a href="{p:presupuesto}">Pescamapa: um pedido, opções comparadas</a>', [
			[ 'Serve para', 'comparar vários lugares para uma viagem de vários dias.' ],
			[ 'O que você vê antes de pagar', 'as opções lado a lado: total para o seu grupo, o que está incluído e datas com vaga.' ],
			[ 'Seu tempo', 'um único pedido; as opções chegam em 24 a 48 horas.' ],
			[ 'Quem vê seus dados', 'nós; os lugares recebem seu pedido sem o seu nome nem o seu contato.' ],
			[ 'Custo para você', 'grátis para você. Você reserva direto com o lugar que escolher, pelo mesmo preço.' ],
		] ],
	],
	'lado_pie' => '<em>O que dizemos sobre Hooked e Pesqa vem das páginas deles, lidas em 25/11/2026. Os sites mudam: confirme em cada um antes de reservar.</em>',
	'h_cual' => 'Qual combina com a sua viagem',
	'casos' => [
		'<strong>Um dia com guia na semana que vem.</strong> Uma plataforma (Hooked ou Pesqa): você escolhe a saída e a data, reserva em minutos e vê o preço, o que está incluído e as avaliações antes de pagar. É o caminho mais rápido.',
		'<strong>Uma semana em um lodge para quatro.</strong> Pescamapa: um único pedido com as datas e os quatro, e você recebe o total do grupo de cada lugar lado a lado, sem escrever a um por um. <a href="{viaje}">Pedir opções</a>, grátis para você. Como é uma semana por dentro: <a href="{n:semana-de-pesca-en-lodge-argentina}">como funciona uma semana de pesca em um lodge</a>.',
		'<strong>Vou sozinho ou com alguém que não pesca.</strong> Pescamapa: no pedido você indica quantos pescam e quantos acompanham, e o total que enviamos conta todos. <a href="{viaje}">Planejar a viagem</a>.',
		'<strong>Quero um pacote montado por uma agência do meu país.</strong> Uma agência: um só negócio para lodge, guia, refeições e traslados. Os voos ficam à parte. Se você sai da Espanha, veja antes <a href="{n:viaje-pesca-argentina-desde-espana}">a viagem de pesca à Argentina a partir da Espanha</a> (em espanhol).',
		'<strong>Já sei a que lodge quero ir.</strong> Escreva direto, que é o caminho mais curto. Com a lista abaixo, seu pedido sai completo em uma única mensagem.',
	],
	'h_pedir' => 'O que pedir a cada um para poder comparar',
	'pedir_p' => '<strong>Peça o mesmo a todos e as respostas podem ser postas lado a lado.</strong> Por escrito, para cada opção:',
	'pedir_l' => [
		'O preço por pessoa e o mínimo de pessoas.',
		'Quantas noites e quantos dias de pesca estão incluídos.',
		'O quarto: duplo, individual ou compartilhado, e o acréscimo pelo individual.',
		'O guia: compartilhado ou privativo, e quantos pescadores por guia.',
		'Barco, combustível e equipamento: o que está incluído e o que é alugado.',
		'Os traslados: de onde até onde, e se estão incluídos.',
		'A licença de pesca: incluída ou à parte (você calcula na <a href="{p:licencia}">calculadora de licença</a>).',
		'O cancelamento: o que acontece se você mudar a data ou se o clima não deixar sair.',
		'O que é extra: refeições, bebidas, acompanhantes e excursões.',
		'As datas com vaga para o seu grupo.',
	],
	'pedir_p2' => 'Se você pede pelo Pescamapa, fazemos as mesmas perguntas a todos os lugares. Para ter uma referência antes de pedir: <a href="{n:cuanto-cuesta-viaje-pesca-argentina}">quanto custa uma viagem de pesca à Argentina</a> e o <a href="{p:estimador}">estimador de custo</a>; para escolher o mês, o <a href="{p:calendario}">calendário de pesca</a>; para pôr todos os passos em ordem, <a href="{n:como-preparar-viaje-pesca-argentina}">como preparar uma viagem de pesca à Argentina</a>.',
	'h_como' => 'Como funciona o caminho do Pescamapa',
	'como_l' => [
		'<strong>Conte-nos sobre a sua viagem:</strong> onde, quando e quantos são. Um único pedido.',
		'<strong>Perguntamos aos lugares</strong> que se encaixam no seu pedido.',
		'<strong>Enviamos as opções comparadas em 24 a 48 horas.</strong> Você escolhe e reserva direto, pelo mesmo preço.',
	],
	'como_p' => '<strong>Grátis para você.</strong> <a href="{viaje}">Planejar a viagem no formulário</a> ou ver <a href="{p:presupuesto}">como é o pedido de orçamento</a>.',
	'faq_h' => 'Perguntas frequentes',
	'cierre' => '<em>Revisado em 25/11/2026. O que dizemos sobre Hooked e Pesqa vem das páginas e dos termos deles, lidos em 25/11/2026; preços e condições mudam: confirme-os com cada um antes de reservar.</em>',
	'faq' => [
		[ 'Vale mais escrever direto ao lodge ou usar uma plataforma?', 'Depende da sua viagem. Se você já sabe a que lodge quer ir, escreva direto. Se quer um dia com guia, uma plataforma é o mais rápido: você escolhe e reserva. Se quer comparar vários lugares para uma viagem de vários dias, peça opções ao Pescamapa.' ],
		[ 'O Pescamapa cobra alguma coisa?', 'É grátis para você. Você reserva e paga direto ao lugar que escolher. Alguns lugares e guias nos pagam uma comissão pelos pescadores que chegam pelo Pescamapa.' ],
		[ 'Quem vê os meus dados?', 'Os lugares recebem seu pedido sem o seu nome nem o seu contato. Seus dados ficam conosco até você escolher um lugar; só então conectamos você a ele. No Hooked e no Pesqa, seus dados vão para o guia ou o lugar que você escolhe e para a plataforma; em uma agência, veja a política de privacidade dela.' ],
		[ 'Posso reservar no Hooked ou no Pesqa e também pedir opções a vocês?', 'Sim, servem para momentos diferentes: em uma plataforma você escolhe um guia e reserva; conosco você envia um pedido e respondem os lugares e guias que se encaixam, para você comparar. Você pode reservar um dia com guia em uma plataforma e, para o resto da viagem, pedir opções a nós.' ],
		[ 'Quanto vocês demoram para responder?', 'Enviamos as opções em 24 a 48 horas. Com os outros caminhos depende de cada lugar, guia ou agência; em uma plataforma são minutos se você reserva, e o tempo que o guia levar se você consulta.' ],
		[ 'Serve se eu viajo de outro país?', 'Sim. Atendemos em espanhol, português e inglês: no pedido você indica de onde viaja e se leva suas varas. Se você sai da Espanha, veja antes <a href="{n:viaje-pesca-argentina-desde-espana}">a viagem de pesca à Argentina a partir da Espanha</a> (em espanhol).' ],
	],
];

$fn_nota = function ( string $c ) {
	return function ( string $i ) use ( $c ) {
		$p = pm_buscar( 'pm_nota', $c, $i ) ?? pm_buscar( 'pm_nota', $c, 'es' );
		return $p ? get_permalink( $p->ID ) : '';
	};
};
$fn_pagina = function ( string $k ) {
	return function ( string $i ) use ( $k ) {
		return pm_url( PM_SEGMENTOS[ $i ][ $k ], $i );
	};
};
// Sources: same list and dates as the Spanish note (incl. the agencies source added on 25/11/2026, which has no URL); own pages resolve per language.
$fuentes_def = [
	[ 'en' => 'Pescamapa: requesting quotes from several fishing lodges at once (how it works, who sees your details, what it costs)', 'pt' => 'Pescamapa: pedir orçamento a vários lodges de pesca de uma vez (como funciona, quem vê seus dados, quanto custa)', 'url' => $fn_pagina( 'presupuesto' ), 'f' => '20261125' ],
	[ 'en' => 'Hooked: fishing guides in Argentina (how to book, published prices, what is included; read on 25/11/2026)', 'pt' => 'Hooked: guias de pesca na Argentina (como reservar, preços publicados, o que está incluído; lido em 25/11/2026)', 'url' => 'https://hooked.com.ar/', 'f' => '20261125' ],
	[ 'en' => 'Hooked: terms and conditions (commission to the guide, data, cancellation; read on 25/11/2026)', 'pt' => 'Hooked: termos e condições (comissão ao guia, dados, cancelamento; lido em 25/11/2026)', 'url' => 'https://hooked.com.ar/legal/terms', 'f' => '20261125' ],
	[ 'en' => 'Pesqa: platform to plan a fishing outing (booking with a deposit, prices, reviews; read on 25/11/2026)', 'pt' => 'Pesqa: plataforma para planejar a saída de pesca (reserva com sinal, preços, avaliações; lido em 25/11/2026)', 'url' => 'https://pesqa.ar/', 'f' => '20261125' ],
	[ 'en' => 'Pesqa: terms and conditions (commission to the provider, data; read on 25/11/2026)', 'pt' => 'Pesqa: termos e condições (comissão ao fornecedor, dados; lido em 25/11/2026)', 'url' => 'https://pesqa.ar/terminos', 'f' => '20261125' ],
	[ 'en' => 'Pesqa: cancellation policy (flexible, moderate, strict; read on 25/11/2026)', 'pt' => 'Pesqa: política de cancelamento (flexível, moderada, rigorosa; lido em 25/11/2026)', 'url' => 'https://pesqa.ar/cancelaciones', 'f' => '20261125' ],
	[ 'en' => 'Pescamapa: how much a fishing trip to Argentina costs 2026/27 (prices by type of trip)', 'pt' => 'Pescamapa: quanto custa uma viagem de pesca à Argentina 2026/27 (preços por tipo de viagem)', 'url' => $fn_nota( 'cuanto-cuesta-viaje-pesca-argentina' ), 'f' => '20261116' ],
	[ 'en' => 'Pescamapa: how to prepare a fishing trip to Argentina (the steps in order)', 'pt' => 'Pescamapa: como preparar uma viagem de pesca à Argentina (os passos em ordem)', 'url' => $fn_nota( 'como-preparar-viaje-pesca-argentina' ), 'f' => '20261116' ],
	[ 'en' => 'Pages of six fishing travel agencies in Spain, the United States and Brazil (what the package includes, minimum group size, published price, deposit; read on 25/11/2026)', 'pt' => 'Páginas de seis agências de viagens de pesca da Espanha, dos Estados Unidos e do Brasil (o que inclui o pacote, mínimo de pessoas, preço publicado, sinal; lidas em 25/11/2026)', 'url' => '', 'f' => '20261125' ],
];

$armar = function ( array $n ): string {
	$c = pm_sc_h2( $n['h_cual'] ) . implode( '', array_map( 'pm_sc_p', $n['casos'] ) ) . pm_sc_h2( $n['h_lado'] );
	foreach ( $n['tarjetas'] as [ $titulo, $filas ] ) {
		$c .= pm_cc_tarjeta( $titulo, $filas );
	}
	return $c . pm_sc_p( $n['lado_pie'] )
		. pm_sc_h2( $n['h_pedir'] ) . pm_sc_p( $n['pedir_p'] ) . pm_cc_lista_ord( $n['pedir_l'] ) . pm_sc_p( $n['pedir_p2'] )
		. pm_sc_h2( $n['h_como'] ) . pm_cc_lista_ord( $n['como_l'] ) . pm_sc_p( $n['como_p'] )
		. pm_sc_h2( $n['faq_h'] ) . pm_sc_faq( $n['faq'] )
		. pm_sc_p( $n['cierre'] );
};

/** Resolve {n:clave}, {n:clave|texto}, {p:pagina} and {viaje}; a note with no sibling in the language falls back to es (logged); fails on anything left over. */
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

$nota_es = pm_buscar( 'pm_nota', $clave, 'es' );
$nota_es || WP_CLI::error( "No encuentro la nota $clave (es): las traducciones cuelgan de ella." );
$att = (int) get_post_thumbnail_id( $nota_es->ID );
$att || WP_CLI::error( "la nota $clave (es) no tiene foto de portada." );

$existe  = fn( string $i ) => array_values( array_filter( get_posts( [ 'post_type' => 'pm_nota', 'post_status' => 'any', 'meta_key' => 'clave', 'meta_value' => $clave, 'numberposts' => -1 ] ), fn( $p ) => pm_idioma_de( $p->ID ) === $i ) );
$cambios = 0;
foreach ( [ 'en', 'pt' ] as $i ) {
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
	$cuerpo = $resolver( $armar( $n ), $i );
	$plano  = wp_strip_all_tags( $cuerpo . ' ' . implode( ' ', $n['datos'] ) . ' ' . $n['titulo'] . ' ' . $n['bajada'] );
	if ( preg_match( '/PENDIENTE|operator|operador|outfitter|prestador|comparador|comparison site/iu', $plano, $mm ) ) {
		WP_CLI::error( "$i: el texto tiene una palabra prohibida: {$mm[0]}." );
	}
	if ( preg_match( '#<a [^>]*href="[^"]*(hooked|pesqa)[^"]*"#i', $cuerpo ) ) {
		WP_CLI::error( "$i: el texto enlaza a Hooked o Pesqa; solo se nombran." );
	}
	$datos   = array_map( fn( $d ) => [ 'dato' => $d ], $n['datos'] );
	$fuentes = [];
	foreach ( $fuentes_def as $f ) {
		$url = is_callable( $f['url'] ) ? ( $f['url'] )( $i ) : $f['url'];
		$fuentes[] = [ 'nombre' => $f[ $i ], 'url' => $url, 'oficial' => 0, 'consultada' => $f['f'] ];
	}
	foreach ( $fuentes as $f ) {
		( $f['url'] || 0 === strpos( $f['nombre'], 'Pages of six' ) || 0 === strpos( $f['nombre'], 'Páginas de seis' ) ) || WP_CLI::error( "fuente sin URL: {$f['nombre']}" );
	}
	WP_CLI::log( pm_sc_modo( $aplicar ) . ": $clave ($i) «{$n['titulo']}» (" . mb_strlen( $n['titulo'] ) . " car.) /{$n['slug']}/ — " . str_word_count( $plano ) . ' palabras, ' . count( $n['datos'] ) . ' datos, ' . count( $fuentes ) . ' fuentes, ' . count( $n['faq'] ) . " FAQ; title $tl / description $dl; portada de es #$att" );
	if ( ! $aplicar ) {
		WP_CLI::log( "  fuentes ($i): " . implode( ' | ', array_map( fn( $f ) => ( $f['url'] ?: '(sin URL)' ), $fuentes ) ) );
	}
	$cambios++;
	if ( ! $aplicar ) {
		continue;
	}
	$id = wp_insert_post( [ 'post_type' => 'pm_nota', 'post_status' => 'publish', 'post_title' => $n['titulo'], 'post_name' => $n['slug'], 'post_content' => wp_slash( $cuerpo ) ], true );
	is_wp_error( $id ) && WP_CLI::error( $id->get_error_message() );
	$campos = [ 'clave' => $clave, 'idioma' => $i, 'autor' => 'Equipo Pescamapa', 'actualizado' => $hoy, 'bajada' => $n['bajada'], 'nota_datos' => $datos, 'fuentes' => $fuentes, 'seo_title' => $n['seo_title'], 'seo_description' => $n['seo_description'] ];
	foreach ( $campos as $k => $v ) {
		update_field( $k, $v, $id );
	}
	update_post_meta( $id, '_pm_traducido', time() + 1 );
	flush_rewrite_rules( false );
	wp_cache_flush();
	$cont = get_post_field( 'post_content', $id );
	$ok   = get_post( $id )->post_name === $n['slug'] && pm_clave_de( $id ) === $clave && pm_idioma_de( $id ) === $i
		&& count( pm_filas( 'fuentes', $id ) ) === count( $fuentes ) && count( pm_filas( 'nota_datos', $id ) ) === count( $datos )
		&& false !== strpos( $cont, 'pm-faq' ) && count( pm_faqs_contenido( $cont ) ) === count( $n['faq'] )
		&& ! preg_match( '/\{(n|g|p):|\{viaje\}/', $cont )
		&& get_field( 'seo_title', $id ) === $n['seo_title'] && get_field( 'seo_description', $id ) === $n['seo_description'] && get_field( 'bajada', $id ) === $n['bajada'];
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
if ( $aplicar ) {
	$e  = pm_nota( $nota_es->ID );
	$ok = $e && $e['fecha'] && (int) $e['foto'] === $att;
	foreach ( [ 'en', 'pt' ] as $i ) {
		$x  = $existe( $i )[0] ?? null;
		$ok = $ok && $x && ( $r = pm_nota( $x->ID ) ) && (int) $r['foto'] === $att;
	}
	WP_CLI::log( ( $ok ? 'VERIFIED' : 'FALLÓ' ) . ': es, en y pt leen la misma foto de portada #' . $att );
	$ok || WP_CLI::error( 'las notas no leen la foto como se esperaba.' );
}
WP_CLI::success( ( $aplicar ? 'Aplicado' : 'Simulacro terminado' ) . ": $cambios cambios." );
