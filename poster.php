<?php
$title = isset($_GET['title']) ? trim($_GET['title']) : 'CinemaHub';
$genre = isset($_GET['genre']) ? trim($_GET['genre']) : 'Now Showing';
$theme = isset($_GET['theme']) ? preg_replace('/[^a-z0-9-]/i', '', $_GET['theme']) : 'teal';

$palettes = [
    'teal' => ['#0f766e', '#14b8a6', '#f8fafc'],
    'red' => ['#991b1b', '#ef4444', '#fff7ed'],
    'blue' => ['#1d4ed8', '#38bdf8', '#eff6ff'],
    'gold' => ['#92400e', '#facc15', '#fffbeb'],
    'violet' => ['#6d28d9', '#a78bfa', '#faf5ff'],
    'green' => ['#166534', '#22c55e', '#f0fdf4'],
    'pink' => ['#9d174d', '#f472b6', '#fdf2f8'],
    'slate' => ['#0f172a', '#64748b', '#f8fafc'],
];

[$dark, $accent, $paper] = $palettes[$theme] ?? $palettes['teal'];

function svg_text($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$words = preg_split('/\s+/', $title);
$lineOne = implode(' ', array_slice($words, 0, 2));
$lineTwo = implode(' ', array_slice($words, 2));
if ($lineTwo === '') {
    $lineTwo = ' ';
}

header('Content-Type: image/svg+xml');
?>
<svg xmlns="http://www.w3.org/2000/svg" width="700" height="1000" viewBox="0 0 700 1000" role="img" aria-label="<?php echo svg_text($title); ?> poster">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="<?php echo $dark; ?>"/>
      <stop offset="1" stop-color="<?php echo $accent; ?>"/>
    </linearGradient>
    <pattern id="dots" width="46" height="46" patternUnits="userSpaceOnUse">
      <circle cx="8" cy="8" r="3" fill="#ffffff" opacity=".14"/>
    </pattern>
  </defs>
  <rect width="700" height="1000" fill="url(#bg)"/>
  <rect width="700" height="1000" fill="url(#dots)"/>
  <rect x="52" y="64" width="596" height="872" rx="26" fill="none" stroke="#ffffff" stroke-width="8" opacity=".9"/>
  <rect x="96" y="122" width="210" height="52" rx="26" fill="<?php echo $paper; ?>" opacity=".95"/>
  <text x="201" y="156" text-anchor="middle" font-family="Arial, Helvetica, sans-serif" font-size="24" font-weight="800" fill="<?php echo $dark; ?>"><?php echo svg_text(strtoupper($genre)); ?></text>
  <circle cx="350" cy="365" r="122" fill="#ffffff" opacity=".18"/>
  <path d="M315 290 L315 440 L440 365 Z" fill="#ffffff" opacity=".92"/>
  <text x="350" y="650" text-anchor="middle" font-family="Arial Black, Arial, Helvetica, sans-serif" font-size="64" font-weight="900" fill="#ffffff"><?php echo svg_text(strtoupper($lineOne)); ?></text>
  <text x="350" y="725" text-anchor="middle" font-family="Arial Black, Arial, Helvetica, sans-serif" font-size="58" font-weight="900" fill="#ffffff"><?php echo svg_text(strtoupper($lineTwo)); ?></text>
  <rect x="130" y="805" width="440" height="70" rx="35" fill="#ffffff" opacity=".95"/>
  <text x="350" y="849" text-anchor="middle" font-family="Arial, Helvetica, sans-serif" font-size="26" font-weight="800" fill="<?php echo $dark; ?>">BOOK TICKETS NOW</text>
</svg>
