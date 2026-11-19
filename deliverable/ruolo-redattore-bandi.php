<?php
/**
 * Plugin Name: Finimpresa – Ruolo "Redattore bandi"
 * Description: Ruolo che può creare, modificare e pubblicare solo i bandi e caricare media. Nessun accesso a pagine, Elementor, plugin, utenti, impostazioni.
 * Version: 1.0
 *
 * NON TESTATO: preparato il 19/11/2026 senza poter creare il ruolo sullo staging (nessuno strumento per ruoli/utenti
 * e nessun plugin per snippet attivo). Installare come file in wp-content/mu-plugins/ (via FTP/hosting) oppure
 * incollare il contenuto, senza la riga "<?php" iniziale, in Code Snippets o WPCode, poi provare con "Passa a utente".
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const FI_ROLE = 'redattore_bandi';

/* 1. Crea il ruolo una sola volta. */
add_action( 'init', function () {
	if ( get_role( FI_ROLE ) ) {
		return;
	}
	add_role( FI_ROLE, 'Redattore bandi', array(
		'read'                   => true,
		'upload_files'           => true,
		'edit_posts'             => true,
		'edit_others_posts'      => true,
		'edit_published_posts'   => true,
		'publish_posts'          => true,
		'delete_posts'           => true,
		'delete_published_posts' => true,
	) );
} );

/* 2. Limita le capacità ai soli contenuti "bando" e "attachment" (media).
 *    Qualsiasi altra pagina o articolo risulta non modificabile. */
add_filter( 'map_meta_cap', function ( $caps, $cap, $user_id, $args ) {
	if ( ! in_array( $cap, array( 'edit_post', 'delete_post', 'publish_post', 'read_post' ), true ) || empty( $args[0] ) ) {
		return $caps;
	}
	$user = get_userdata( $user_id );
	if ( ! $user || ! in_array( FI_ROLE, (array) $user->roles, true ) ) {
		return $caps;
	}
	$type = get_post_type( $args[0] );
	if ( ! in_array( $type, array( 'bando', 'attachment' ), true ) ) {
		$caps[] = 'do_not_allow';
	}
	return $caps;
}, 10, 4 );

/* 3. Bacheca pulita: solo Bandi e Media (+ Profilo). */
add_action( 'admin_menu', function () {
	$user = wp_get_current_user();
	if ( ! in_array( FI_ROLE, (array) $user->roles, true ) ) {
		return;
	}
	foreach ( array( 'index.php', 'edit.php', 'edit-comments.php', 'tools.php', 'edit.php?post_type=page', 'edit.php?post_type=elementor_library' ) as $slug ) {
		remove_menu_page( $slug );
	}
}, 999 );

add_action( 'admin_init', function () {
	$user = wp_get_current_user();
	if ( ! in_array( FI_ROLE, (array) $user->roles, true ) || wp_doing_ajax() ) {
		return;
	}
	global $pagenow;
	$post_type = isset( $_GET['post_type'] ) ? sanitize_key( $_GET['post_type'] ) : '';
	if ( in_array( $pagenow, array( 'index.php', 'edit-comments.php', 'tools.php' ), true )
		|| ( 'edit.php' === $pagenow && 'bando' !== $post_type ) ) {
		wp_safe_redirect( admin_url( 'edit.php?post_type=bando' ) );
		exit;
	}
} );

/* 4. Nessuna barra superiore del front-end con link a Elementor/personalizza. */
add_action( 'admin_bar_menu', function ( $bar ) {
	$user = wp_get_current_user();
	if ( in_array( FI_ROLE, (array) $user->roles, true ) ) {
		foreach ( array( 'new-content', 'comments', 'customize', 'edit-with-elementor', 'elementor_edit_page' ) as $id ) {
			$bar->remove_node( $id );
		}
	}
}, 999 );
