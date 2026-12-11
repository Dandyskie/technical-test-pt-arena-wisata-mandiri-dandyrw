<?php
/**
 * Data contoh dan halaman bawaan (dibuat sekali, otomatis).
 *
 * - Pelatihan contoh   : opsi fc_seeded_v1
 * - Halaman & artikel  : opsi fc_seeded_pages_v2
 *
 * Dijalankan di hook `init` (tanpa perlu login admin) dan saat tema diaktifkan.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function fc_seed_trainings() {
	if ( get_option( 'fc_seeded_v1' ) ) {
		return;
	}

	$titles = array(
		'Sertifikasi'     => array(
			'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
			'Pelatihan Ahli K3 Umum',
			'Pelatihan Ahli K3 Listrik',
			'Pelatihan Ahli K3 Konstruksi',
			'Pelatihan Ahli K3 Kimia',
			'Pelatihan Operator Forklift',
			'Pelatihan Operator Crane',
			'Pelatihan Petugas Pemadam Kebakaran Kelas C',
			'Pelatihan Auditor SMK3',
			'Pelatihan Teknisi Lift',
			'Pelatihan Juru Las',
			'Pelatihan Ahli K3 Pesawat Angkat',
			'Pelatihan Ahli K3 Pesawat Uap',
		),
		'Non Sertifikasi' => array(
			'Pelatihan Dasar Keselamatan Kerja',
			'Pelatihan P3K di Tempat Kerja',
			'Pelatihan Identifikasi Bahaya dan Penilaian Risiko',
			'Pelatihan Ergonomi Perkantoran',
			'Pelatihan Tanggap Darurat',
			'Pelatihan Penggunaan APAR',
			'Pelatihan Safety Induction',
			'Pelatihan Budaya K3',
			'Pelatihan Investigasi Kecelakaan Kerja',
			'Pelatihan Manajemen Risiko',
		),
	);

	$kota  = array( 'Yogyakarta', 'Jakarta', 'Surabaya', 'Bandung' );
	$modes = array( 'Online', 'Offline' );
	$i     = 0;

	foreach ( $titles as $jenis => $list ) {
		foreach ( $list as $title ) {
			$i++;
			$loc = $kota[ $i % 4 ];
			$id  = wp_insert_post(
				array(
					'post_type'    => 'pelatihan',
					'post_status'  => 'publish',
					'post_title'   => $title,
					'post_excerpt' => 'Program pelatihan profesional untuk meningkatkan kompetensi dan kepatuhan K3 di tempat kerja.',
					'post_content' => 'Pelatihan ini dirancang untuk membekali peserta dengan pengetahuan dan keterampilan praktis sesuai standar dan regulasi yang berlaku. Materi disampaikan oleh instruktur berpengalaman melalui kombinasi teori, studi kasus, dan praktik langsung.',
				)
			);
			wp_set_object_terms( $id, $jenis, 'jenis_pelatihan' );
			update_post_meta( $id, 'fc_mode', $modes[ $i % 2 ] );
			update_post_meta( $id, 'fc_tanggal', ( 10 + $i ) . ' Januari 2027' );
			update_post_meta( $id, 'fc_lokasi', $loc );
			update_post_meta( $id, 'fc_durasi', '3 hari' );
			update_post_meta( $id, 'fc_modul', "Dasar-dasar dan regulasi terkait\nIdentifikasi bahaya dan pengendalian risiko\nProsedur kerja aman\nStudi kasus dan diskusi\nPraktik lapangan\nEvaluasi dan ujian akhir" );
			update_post_meta( $id, 'fc_persyaratan', "Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat" );
			update_post_meta( $id, 'fc_fasilitas', "Sertifikat resmi\nMateri pelatihan\nSnack dan makan siang\nInstruktur berpengalaman" );
			update_post_meta( $id, 'fc_metode', "Teori dan presentasi\nDiskusi kelompok\nStudi kasus\nPraktik langsung" );
			update_post_meta( $id, 'fc_jadwal', ( 10 + $i ) . " Januari 2027 | $loc | 20 peserta\n" . ( 24 + $i ) . " Februari 2027 | $loc | 20 peserta" );
		}
	}

	update_option( 'fc_seeded_v1', 1 );
}

function fc_seed_pages() {
	if ( get_option( 'fc_seeded_pages_v3' ) ) {
		return;
	}

	$pages = array(
		'beranda'      => array( 'Beranda', 'Beranda situs.', '' ),
		'tentang-kami' => array(
			'Tentang Kami',
			"PT Fresh Galang Mandiri adalah penyedia jasa pelatihan, sertifikasi, dan konsultasi Keselamatan dan Kesehatan Kerja (K3) yang berlokasi di Yogyakarta.\n\nKami membantu perusahaan membangun budaya kerja yang aman, sesuai regulasi, dan berkelanjutan, melalui program pelatihan yang dibawakan instruktur berpengalaman dan tersertifikasi.\n\n<h3>Visi</h3>Menjadi mitra terpercaya dalam peningkatan kompetensi dan budaya K3 di Indonesia.\n\n<h3>Misi</h3><ul><li>Menyelenggarakan pelatihan dan sertifikasi yang berkualitas.</li><li>Memberikan layanan konsultasi K3 yang praktis dan tepat sasaran.</li><li>Menjaga kepatuhan terhadap regulasi dan standar yang berlaku.</li></ul>",
			'',
		),
		'artikel'      => array( 'Artikel', 'Artikel dan informasi seputar K3.', '' ),
		'aktivitas'    => array( 'Aktivitas', 'Dokumentasi kegiatan pelatihan dan sertifikasi kami.', 'page-templates/aktivitas.php' ),
		'kontak'       => array( 'Kontak', 'Hubungi kami untuk konsultasi kebutuhan pelatihan Anda.', 'page-templates/kontak.php' ),
		'pendaftaran'  => array( 'Pendaftaran Pelatihan', '', 'page-templates/pendaftaran.php' ),
	);

	$ids = array();
	foreach ( $pages as $slug => $def ) {
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			if ( $def[2] ) {
				update_post_meta( $existing->ID, '_wp_page_template', $def[2] );
			}
			continue;
		}
		$ids[ $slug ] = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $def[0],
				'post_name'    => $slug,
				'post_content' => wpautop( $def[1] ),
			)
		);
		if ( $def[2] ) {
			update_post_meta( $ids[ $slug ], '_wp_page_template', $def[2] );
		}
	}

	// Beranda statis + Artikel sebagai halaman blog.
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['beranda'] );
	update_option( 'page_for_posts', $ids['artikel'] );
	update_option( 'permalink_structure', '/%postname%/' );

	// Artikel contoh (flag fc_seeded_pages_v2 = artikel sudah pernah dibuat).
	if ( ! get_option( 'fc_seeded_pages_v2' ) ) {
		fc_seed_articles();
		update_option( 'fc_seeded_pages_v2', 1 );
	}

	update_option( 'fc_seeded_pages_v3', 1 );
	flush_rewrite_rules();
}

function fc_seed_articles() {
	$articles = array(
		'Mengenal Sertifikasi Ahli K3 Umum dan Manfaatnya bagi Perusahaan' => 'Sertifikasi Ahli K3 Umum menjadi salah satu syarat penting bagi perusahaan yang ingin memastikan penerapan keselamatan kerja berjalan sesuai regulasi. Artikel ini membahas siapa yang perlu mengikuti, alur pelatihan, dan manfaat yang diperoleh.',
		'5 Langkah Identifikasi Bahaya di Area Kerja'                      => 'Identifikasi bahaya adalah langkah awal manajemen risiko. Mulai dari inspeksi area, mengumpulkan masukan pekerja, menilai tingkat risiko, menentukan pengendalian, hingga melakukan peninjauan berkala.',
		'Pentingnya Pelatihan Safety Induction bagi Karyawan Baru'        => 'Safety induction memastikan karyawan baru memahami potensi bahaya, prosedur darurat, dan aturan keselamatan sejak hari pertama bekerja.',
		'Persiapan Audit SMK3: Dokumen yang Perlu Disiapkan'              => 'Audit SMK3 membutuhkan kesiapan dokumen dan bukti penerapan. Berikut daftar dokumen utama yang perlu disiapkan perusahaan.',
		'Tips Memilih Penyedia Pelatihan K3 yang Terpercaya'              => 'Pastikan penyedia pelatihan memiliki izin resmi, instruktur bersertifikat, materi sesuai regulasi, dan rekam jejak yang jelas.',
		'Peran APAR dalam Pencegahan Kebakaran di Tempat Kerja'           => 'Alat Pemadam Api Ringan (APAR) perlu ditempatkan, diperiksa, dan digunakan dengan benar. Pelajari dasar-dasar penggunaannya.',
	);
	$day = 0;
	foreach ( $articles as $title => $body ) {
		$day++;
		wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_excerpt' => wp_trim_words( $body, 24 ),
				'post_content' => wpautop( $body . "\n\n" . 'Konsultasikan kebutuhan pelatihan perusahaan Anda bersama tim kami.' ),
				'post_date'    => gmdate( 'Y-m-d H:i:s', strtotime( "-{$day} days" ) ),
			)
		);
	}
}

function fc_seed_all() {
	// Tipe konten harus terdaftar dulu (hook init prioritas 10 & 20 di post-types.php).
	fc_seed_trainings();
	fc_seed_pages();
}
add_action( 'init', 'fc_seed_all', 30 );
add_action( 'after_switch_theme', function () {
	delete_option( 'fc_seeded_pages_v3' );
} );
