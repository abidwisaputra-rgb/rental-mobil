<?php
function renderKartuMobil(array $m, string $tombolHtml = ''): string
{
    $fotoHtml = !empty($m['foto'])
        ? '<img src="' . esc($m['foto']) . '" alt="' . esc($m['nama']) . '" loading="lazy">'
        : '<svg viewBox="0 0 240 100" role="img" aria-label="Ilustrasi mobil">'
            . '<path d="M18 70 L28 48 Q32 40 42 38 L86 34 L108 18 Q112 15 118 15 L160 15 Q168 15 174 22 L190 40 L214 46 Q224 48 224 58 L224 70 Z" fill="#8aa1b1"/>'
            . '<path d="M94 36 L112 22 L158 22 L172 38 Z" fill="#fff" opacity=".55"/>'
            . '<circle cx="62" cy="72" r="15" fill="#1f2a33"/>'
            . '<circle cx="62" cy="72" r="6" fill="#c9d2d8"/>'
            . '<circle cx="176" cy="72" r="15" fill="#1f2a33"/>'
            . '<circle cx="176" cy="72" r="6" fill="#c9d2d8"/>'
          . '</svg>';

    $fotoClass = !empty($m['foto']) ? 'foto ada' : 'foto';

    return '<article class="mobil">'
        . '<div class="' . $fotoClass . '">' . $fotoHtml . '</div>'
        . '<div class="isi">'
        . '<h3>' . esc($m['nama']) . '</h3>'
        . '<div class="spek">'
        . '<span>' . (int)$m['kursi'] . ' kursi</span>'
        . '<span>' . esc($m['trans']) . '</span>'
        . '<span>' . esc($m['tipe']) . '</span>'
        . '</div>'
        . '<div class="harga">'
        . '<div><b>' . rp((int)$m['harga']) . '</b><br><small>per hari</small></div>'
        . $tombolHtml
        . '</div>'
        . '</div>'
        . '</article>';
}
