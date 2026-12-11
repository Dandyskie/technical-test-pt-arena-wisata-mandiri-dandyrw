<?php
/**
 * Kartu pelatihan (dipakai di arsip, beranda, dan rekomendasi).
 */
$pid   = get_the_ID();
$mode  = get_post_meta( $pid, 'fc_mode', true );
$lokasi = get_post_meta( $pid, 'fc_lokasi', true );
$tgl   = get_post_meta( $pid, 'fc_tanggal', true );
?>
<a class="card reveal" href="<?php the_permalink(); ?>">
	<span class="chip chip-<?php echo esc_attr( strtolower( $mode ? $mode : 'online' ) ); ?>"><?php echo esc_html( $mode ? $mode : 'Online' ); ?></span>
	<h3><?php the_title(); ?></h3>
	<ul class="card-meta">
		<?php if ( $lokasi ) : ?><li><span aria-hidden="true">&#9906;</span> <?php echo esc_html( $lokasi ); ?></li><?php endif; ?>
		<?php if ( $tgl ) : ?><li><span aria-hidden="true">&#9719;</span> <?php echo esc_html( $tgl ); ?></li><?php endif; ?>
	</ul>
</a>
