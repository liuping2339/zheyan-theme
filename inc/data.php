<?php
/**
 * Portfolio data used by the front page and works page.
 * Values come from the theme settings (Appearance → Theme Settings),
 * falling back to defaults when nothing has been saved yet.
 */

/**
 * Read a work meta value for a post.
 */
function zheyan_get_meta( $post_id, $key ) {
    return get_post_meta( $post_id, $key, true );
}

/**
 * Resolve an image reference to a URL.
 * Accepts a built-in image name (e.g. "lying") or a full URL from the media library.
 */
function zheyan_image_url( $name ) {
	if ( ! $name ) {
		return '';
	}
	// Full URL or data URI.
	if ( preg_match( '#^(https?:)?//#i', $name ) || 0 === strpos( $name, 'data:' ) ) {
		return $name;
	}
	// Already has an image extension (e.g. zheyan_poster.png), use as-is.
	if ( preg_match( '/\.(jpg|jpeg|png|gif|webp)$/i', $name ) ) {
		return get_template_directory_uri() . '/assets/images/' . $name;
	}
	return get_template_directory_uri() . '/assets/images/' . $name . '.jpg';
}

/**
 * The horizontal "series shelf" shown on the home page.
 */
function zheyan_series() {
	return zheyan_opt( 'series', array() );
}

/**
 * The compact four-column photo grid on the home page.
 *
 * CSF stores the gallery as a repeater (rows with an "image" key), while
 * older saved data was a plain list of image names. Normalise both shapes.
 */
function zheyan_gallery() {
	$rows = zheyan_opt( 'gallery', array() );
	$out  = array();
	foreach ( (array) $rows as $row ) {
		if ( is_array( $row ) ) {
			$name = isset( $row['image'] ) ? $row['image'] : '';
		} else {
			$name = $row;
		}
		if ( '' !== $name && null !== $name ) {
			$out[] = $name;
		}
	}
	return $out;
}

/**
 * The works shown on the dedicated works page.
 */
function zheyan_works() {
	return zheyan_opt( 'works', array() );
}

/**
 * Resolve the link for a shelf card (or a work card).
 *
 * - A configured "link" wins: full URL (http/https or //) is used as-is,
 *   a root/path (starts with or contains "/") is used as a site path,
 *   otherwise it is treated as a tag slug and expanded to /works/#tag=<slug>.
 * - If no link is set, fall back to the item's tag -> /works/#tag=<tag>.
 * - If neither exists, link to the works page.
 */
function zheyan_work_link( $item ) {
	if ( ! empty( $item['link'] ) ) {
		$link = trim( $item['link'] );
		// Full URL.
		if ( preg_match( '#^(https?:)?//#i', $link ) ) {
			return $link;
		}
		// Site path (starts with "/", e.g. /works/#tag=film or /category/x/).
		if ( 0 === strpos( $link, '/' ) ) {
			return $link;
		}
		// Path without leading slash, e.g. works/#tag=film.
		if ( false !== strpos( $link, '/' ) ) {
			return home_url( '/' . ltrim( $link, '/' ) );
		}
		// Plain slug -> tag archive on the works page.
		return home_url( '/works/#tag=' . rawurlencode( $link ) );
	}

	$tag = isset( $item['tag'] ) ? $item['tag'] : '';
	if ( '' !== $tag ) {
		return home_url( '/works/#tag=' . rawurlencode( $tag ) );
	}

	return home_url( '/works/' );
}

/**
 * Filter chips on the works page, generated from the series shelf.
 * Each chip shows the series title and filters by its tag slug.
 */
function zheyan_filters() {
	$series = zheyan_series();
	$out    = array();
	$seen   = array();
	foreach ( (array) $series as $item ) {
		$tag   = isset( $item['tag'] ) ? $item['tag'] : '';
		$title = isset( $item['title'] ) ? $item['title'] : '';
		if ( '' === $tag || isset( $seen[ $tag ] ) ) {
			continue;
		}
		$seen[ $tag ] = true;
		$out[] = array(
			'tag'   => $tag,
			'title' => '' !== $title ? $title : $tag,
		);
	}
	return $out;
}

function zheyan_render_card( $item ) {
	$img  = zheyan_image_url( $item['image'] );
	$link = zheyan_work_link( $item );
	$tag  = isset( $item['tag'] ) ? $item['tag'] : '';
	?>
	<a class="card work-card" href="<?php echo esc_url( $link ); ?>" data-tag="<?php echo esc_attr( $tag ); ?>">
		<div class="card-media">
			<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy">
		</div>
		<div class="card-body">
			<h3 class="card-title"><?php echo esc_html( $item['title'] ); ?></h3>
			<?php if ( ! empty( $item['desc'] ) ) : ?>
				<p class="card-desc"><?php echo esc_html( $item['desc'] ); ?></p>
			<?php endif; ?>
			<div class="card-tag"><?php echo esc_html( $item['en'] ); ?></div>
		</div>
	</a>
	<?php
}

/* ------------------------------------------------------------------------- *
 * Posts are the single source of truth for the photo grids.
 * ------------------------------------------------------------------------- */

/** Number of posts shown in the home-page grid. */
function zheyan_home_posts_count() {
	$n = absint( zheyan_opt( 'home_posts_count', 12 ) );
	return $n > 0 ? $n : 12;
}

/** Query published posts for a photo grid. */
function zheyan_portfolio_query( $args = array() ) {
	$defaults = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => zheyan_home_posts_count(),
		'ignore_sticky_posts' => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
	);
	return new WP_Query( wp_parse_args( $args, $defaults ) );
}

/** Attachment IDs for the lightbox: featured image first, then the post gallery. */
function zheyan_post_gallery_ids( $post_id ) {
	$raw = zheyan_get_meta( $post_id, 'zheyan_gallery' );
	$ids = array();
	if ( is_array( $raw ) ) {
		$ids = $raw;
	} elseif ( is_string( $raw ) && '' !== $raw ) {
		$ids = explode( ',', $raw );
	}
	$featured = get_post_thumbnail_id( $post_id );
	if ( $featured ) {
		array_unshift( $ids, $featured );
	}
	$out  = array();
	$seen = array();
	foreach ( $ids as $id ) {
		$id = absint( $id );
		if ( ! $id || isset( $seen[ $id ] ) ) {
			continue;
		}
		if ( ! wp_get_attachment_url( $id ) ) {
			continue;
		}
		$seen[ $id ] = true;
		$out[]       = $id;
	}
	return $out;
}

/** Full + thumbnail URLs used by the lightbox. */
function zheyan_post_images( $post_id ) {
	$out = array();
	foreach ( zheyan_post_gallery_ids( $post_id ) as $id ) {
		$full = wp_get_attachment_image_url( $id, 'full' );
		if ( ! $full ) {
			$full = wp_get_attachment_url( $id );
		}
		$thumb = wp_get_attachment_image_url( $id, 'medium' );
		if ( ! $thumb ) {
			$thumb = $full;
		}
		$out[] = array( 'full' => $full, 'thumb' => $thumb );
	}
	return $out;
}

/** Series label shown next to 02 / 05 in the lightbox. */
function zheyan_post_series( $post ) {
	$custom = trim( (string) zheyan_get_meta( $post->ID, 'zheyan_series' ) );
	if ( '' !== $custom ) {
		return $custom;
	}
	$cats = get_the_category( $post->ID );
	if ( ! empty( $cats ) ) {
		foreach ( $cats as $cat ) {
			if ( 'uncategorized' !== $cat->slug && '未分类' !== $cat->name ) {
				return $cat->name;
			}
		}
		return $cats[0]->name;
	}
	return '';
}

/** Category + tag slugs used by the works-page filter chips. */
function zheyan_post_filter_slugs( $post ) {
	$slugs = array();
	$cats  = get_the_category( $post->ID );
	if ( ! empty( $cats ) ) {
		foreach ( $cats as $cat ) {
			$slugs[] = $cat->slug;
		}
	}
	$tags = get_the_tags( $post->ID );
	if ( $tags && ! is_wp_error( $tags ) ) {
		foreach ( $tags as $tag ) {
			$slugs[] = $tag->slug;
		}
	}
	return implode( ' ', array_unique( $slugs ) );
}

/** Featured image URL (falls back to the first gallery image). */
function zheyan_post_photo_url( $post ) {
	if ( has_post_thumbnail( $post ) ) {
		$url = get_the_post_thumbnail_url( $post, 'large' );
		if ( $url ) {
			return $url;
		}
	}
	$images = zheyan_post_images( $post->ID );
	return isset( $images[0]['full'] ) ? $images[0]['full'] : '';
}

/**
 * Resolve a post's prompt from the "生成提示词" field.
 * Used by home cards, the lightbox and the single page so all three read
 * exactly the same value. The post body/excerpt is never used as a prompt.
 */
function zheyan_post_prompt( $post_id ) {
    return trim( (string) zheyan_get_meta( $post_id, 'zheyan_prompt' ) );
}

/** Short prompt excerpt shown under a featured image. */
function zheyan_prompt_excerpt( $post_id, $length = 80 ) {
    $text = trim( zheyan_post_prompt( $post_id ) );
    if ( '' === $text ) {
        return '';
    }
    $cleaned = preg_replace( '/\s+/u', ' ', $text );
    if ( null !== $cleaned ) {
        $text = $cleaned;
    }
    $length = absint( $length ) ? absint( $length ) : 80;
    if ( function_exists( 'mb_strlen' ) && function_exists( 'mb_substr' ) ) {
        $limit = max( 1, (int) floor( $length / 2 ) );
        return mb_strlen( $text, 'UTF-8' ) > $limit
            ? mb_substr( $text, 0, $limit, 'UTF-8' ) . '…'
            : $text;
    }
    return strlen( $text ) > $length ? substr( $text, 0, $length ) . '…' : $text;
}

/**
 * Render a photo grid from posts. Each image opens the centred lightbox.
 * When no posts with images exist, the legacy theme-setting gallery is used.
 */
function zheyan_render_photo_grid( $query = null, $filterable = false, $show_prompt = false, $prompt_length = 80 ) {
	if ( null === $query ) {
		$query = zheyan_portfolio_query();
	}

	$html = '';
	$has  = false;
	if ( $query && $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$post = get_post();
			$url  = zheyan_post_photo_url( $post );
			if ( ! $url ) {
				continue;
			}
			$has    = true;
			$attrs  = $filterable ? ' data-tag="' . esc_attr( zheyan_post_filter_slugs( $post ) ) . '"' : '';
			$title  = get_the_title( $post );
			$html  .= '<a class="photo' . ( $show_prompt ? ' has-excerpt' : '' ) . '" href="' . esc_url( get_permalink( $post ) ) . '" data-modal-id="' . esc_attr( $post->ID ) . '"' . $attrs . ' aria-label="' . esc_attr( $title ) . '">';
			$html  .= '<span class="photo-media"><img src="' . esc_url( $url ) . '" alt="' . esc_attr( $title ) . '" loading="lazy"></span>';
			if ( $show_prompt ) {
				$excerpt = zheyan_prompt_excerpt( $post->ID, $prompt_length );
				$html   .= '<span class="photo-caption"><span class="photo-title">' . esc_html( $title ) . '</span>';
				if ( '' !== $excerpt ) {
					$html .= '<span class="photo-excerpt is-caption">' . esc_html( $excerpt ) . '</span>';
				}
				$html .= '</span>';
			} else {
				$html .= '<span class="photo-label">' . esc_html( $title ) . '</span>';
			}
			$html  .= '</a>';
		}
		wp_reset_postdata();
	}

	if ( ! $has ) {
		foreach ( zheyan_gallery() as $name ) {
			$html .= '<a class="photo" href="' . esc_url( home_url( '/works/' ) ) . '"><img src="' . esc_url( zheyan_image_url( $name ) ) . '" alt="' . esc_attr__( 'Work by ZheYan', 'zheyan' ) . '" loading="lazy"></a>';
		}
	}

	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Mix a custom light background with the dark page colour so a section
 * keeps a hint of the chosen tone when the visitor switches themes.
 */
function zheyan_dark_section_color( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
		return '#141417';
	}
	$base = array( 13, 13, 15 ); // matches --bg in dark mode
	$out  = '#';
	for ( $i = 0; $i < 3; $i++ ) {
		$value = hexdec( substr( $hex, $i * 2, 2 ) );
		$mix   = (int) round( $value * 0.22 + $base[ $i ] * 0.78 );
		$out  .= str_pad( dechex( max( 0, min( 255, $mix ) ) ), 2, '0', STR_PAD_LEFT );
	}
	return $out;
}

/**
 * Build a safe inline background style for a home section.
 * A custom colour is emitted as a light variable plus a dark-mode variant;
 * otherwise sections alternate between the page and section backgrounds.
 */
function zheyan_section_bg( $color = '', $index = 0 ) {
	$color = trim( (string) $color );
	if ( '' !== $color && preg_match( '/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $color ) ) {
		return ' style="--as-bg:' . esc_attr( $color ) . ';--as-bg-dark:' . esc_attr( zheyan_dark_section_color( $color ) ) . '"';
	}
	$bg = ( absint( $index ) % 2 === 0 ) ? 'var(--bg)' : 'var(--bg-alt)';
	return ' style="--as-bg:' . $bg . '"';
}

/** Build a safe CSS grid-template value from column count / item width. */
function zheyan_grid_template( $columns, $width = '' ) {
    $width = trim( (string) $width );
    if ( preg_match( '/^(\d+(?:\.\d+)?)(px|%|rem|em|vw)$/i', $width, $matches ) ) {
        return 'repeat(auto-fill,minmax(' . $matches[1] . $matches[2] . ',1fr))';
    }
    $columns = absint( $columns );
    return 'repeat(' . ( $columns > 0 ? $columns : 4 ) . ',minmax(0,1fr))';
}

/** Render posts as a horizontal list. Images still open the lightbox. */
function zheyan_render_post_list( $query = null, $show_prompt = false, $prompt_length = 120 ) {
    if ( null === $query ) {
        $query = zheyan_portfolio_query();
    }
    $html = '';
    if ( $query && $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $post = get_post();
            $url  = zheyan_post_photo_url( $post );
            if ( ! $url ) {
                continue;
            }
            $html .= '<a class="as-list-item" href="' . esc_url( get_permalink( $post ) ) . '" data-modal-id="' . esc_attr( $post->ID ) . '">';
            $html .= '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( get_the_title( $post ) ) . '" loading="lazy">';
            $html .= '<div class="as-list-body">';
            $html .= '<h3>' . esc_html( get_the_title( $post ) ) . '</h3>';
            $html .= '<span class="as-list-meta">' . esc_html( zheyan_post_series( $post ) ) . ' · ' . esc_html( get_the_date( 'Y.m.d', $post ) ) . '</span>';
            if ( $show_prompt ) {
                $excerpt = zheyan_prompt_excerpt( $post->ID, $prompt_length );
                if ( '' !== $excerpt ) {
                    $html .= '<p class="as-list-excerpt">' . esc_html( $excerpt ) . '</p>';
                }
            }
            $html .= '</div></a>';
        }
        wp_reset_postdata();
    }
    echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * JSON payload for every post that can be opened in the lightbox.
 * Keyed by post ID so archive/search grids work too.
 */
function zheyan_modal_payload() {
	$query = new WP_Query( array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 200,
		'ignore_sticky_posts' => true,
		'orderby'             => 'date',
		'order'               => 'DESC',
		'fields'              => 'ids',
	) );

	$items = array();
	foreach ( $query->posts as $post_id ) {
		$images = zheyan_post_images( $post_id );
		if ( empty( $images ) ) {
			continue;
		}
		$items[ (string) $post_id ] = array(
			'title'  => get_the_title( $post_id ),
			'images' => $images,
			'prompt' => zheyan_post_prompt( $post_id ),
			'x'      => (string) zheyan_get_meta( $post_id, 'zheyan_x_url' ),
			'link'   => get_permalink( $post_id ),
		);
	}
	wp_reset_postdata();

	$total = count( $items );
	$i     = 0;
	foreach ( $items as $id => $item ) {
		$i++;
		$items[ $id ]['num']    = sprintf( '%02d', $i );
		$items[ $id ]['total']  = sprintf( '%02d', $total );
		$items[ $id ]['series'] = zheyan_post_series( get_post( (int) $id ) );
	}
	return $items;
}
