<?php
/**
 * Sitemap Dinámico - DevSprinters Landing
 * Genera sitemap.xml automáticamente
 */

header('Content-Type: application/xml; charset=utf-8');

$baseUrl = 'https://devsprinters.site';
$currentDate = date('Y-m-d');

// URLs del sitio con prioridades y frecuencias
$urls = [
  [
    'loc' => $baseUrl . '/',
    'lastmod' => $currentDate,
    'changefreq' => 'daily',
    'priority' => '1.0'
  ],
  [
    'loc' => $baseUrl . '/gracias',
    'lastmod' => $currentDate,
    'changefreq' => 'monthly',
    'priority' => '0.3'
  ],
  [
    'loc' => $baseUrl . '/offline.html',
    'lastmod' => $currentDate,
    'changefreq' => 'yearly',
    'priority' => '0.1'
  ]
];

// Generar XML
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
echo '        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

foreach ($urls as $url) {
  echo "  <url>\n";
  echo "    <loc>" . htmlspecialchars($url['loc']) . "</loc>\n";
  echo "    <lastmod>" . $url['lastmod'] . "</lastmod>\n";
  echo "    <changefreq>" . $url['changefreq'] . "</changefreq>\n";
  echo "    <priority>" . $url['priority'] . "</priority>\n";
  echo "  </url>\n";
}

echo "</urlset>\n";
?>
