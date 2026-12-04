<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php
	$as_favicon = trim( (string) zheyan_opt( 'favicon', '' ) );
	if ( '' !== $as_favicon ) {
		echo '<link rel="icon" href="' . esc_url( zheyan_image_url( $as_favicon ) ) . '">';
	}
	?>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="wrap header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr__( 'ZheYan home', 'zheyan' ); ?>">
			<?php
			$as_logo_dark  = trim( (string) zheyan_opt( 'logo_dark', '' ) );
			$as_logo_light = trim( (string) zheyan_opt( 'logo_light', '' ) );
			if ( '' !== $as_logo_dark || '' !== $as_logo_light ) :
				if ( '' !== $as_logo_dark ) :
					?>
					<img class="site-logo logo-dark" src="<?php echo esc_url( zheyan_image_url( $as_logo_dark ) ); ?>" alt="<?php echo esc_attr( zheyan_opt( 'brand_name' ) ); ?>">
					<?php
				endif;
				if ( '' !== $as_logo_light ) :
					?>
					<img class="site-logo logo-light" src="<?php echo esc_url( zheyan_image_url( $as_logo_light ) ); ?>" alt="<?php echo esc_attr( zheyan_opt( 'brand_name' ) ); ?>">
					<?php
				endif;
			else :
				?>
				<svg class="brand-mark" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C12 2 5 9 5 15a7 7 0 0 0 14 0c0-6-7-13-7-13Z" fill="none" stroke="currentColor" stroke-width="1.4"/><circle cx="12" cy="15" r="2.4" fill="currentColor"/></svg>
				<span class="brand-name"><?php echo esc_html( zheyan_opt( 'brand_name' ) ); ?></span>
				<?php
			endif;
			?>
		</a>

		<div class="header-tools">
			<div class="as-intro-lang-wrap header-lang-wrap">
				<button type="button" class="as-intro-lang" id="lang-toggle" aria-haspopup="true" aria-expanded="false" aria-label="<?php echo esc_attr__( 'Language', 'zheyan' ); ?>" title="<?php echo esc_attr__( 'Language', 'zheyan' ); ?>">
					<span data-header-lang-current><?php echo esc_html( zheyan_opt( 'lang_label' ) ); ?></span>
					<span class="as-intro-lang-caret" aria-hidden="true"></span>
				</button>
				<div class="as-intro-lang-menu header-lang-menu" id="header-lang-menu" hidden>
					<button type="button" class="is-active" data-lang="zh" data-short="中">中文<span class="as-intro-lang-dot"></span></button>
					<button type="button" data-lang="en" data-short="EN">English<span class="as-intro-lang-dot"></span></button>
					<button type="button" data-lang="ja" data-short="日">日本語<span class="as-intro-lang-dot"></span></button>
					<button type="button" data-lang="ko" data-short="한">한국어<span class="as-intro-lang-dot"></span></button>
				</div>
			</div>
			<button type="button" class="as-intro-theme" id="theme-toggle" aria-label="<?php echo esc_attr__( 'Switch light/dark mode', 'zheyan' ); ?>" aria-pressed="false" title="<?php echo esc_attr__( 'Switch light/dark mode', 'zheyan' ); ?>">
				<span class="as-intro-theme-knob" aria-hidden="true">
					<svg class="as-intro-moon" viewBox="0 0 24 24"><path d="M20 14.5A8.5 8.5 0 0 1 9.5 4 8.5 8.5 0 1 0 20 14.5Z"></path></svg>
					<svg class="as-intro-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"></circle><g fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M19.1 4.9 17 7M7 17l-2.1 2.1"></path></g></svg>
				</span>
			</button>
			<a class="as-intro-ico" href="mailto:<?php echo esc_attr( zheyan_opt( 'contact_email' ) ); ?>" aria-label="<?php echo esc_attr__( 'Contact', 'zheyan' ); ?>" title="<?php echo esc_attr__( 'Contact', 'zheyan' ); ?>">@</a>
		</div>
	</div>
</header>

<main id="content">
