<?php
$dir = __DIR__;
$jsFile = $cssFile = '';
$files = scandir($dir);
usort($files, function ($a, $b) use ($dir) {
    return filemtime($dir . '/' . $b) - filemtime($dir . '/' . $a);
});
foreach ($files as $f) {
    if (!is_file($dir . '/' . $f)) continue;
    if (preg_match('/^index-[a-zA-Z0-9_-]+\.js$/', $f) && !$jsFile) $jsFile = $f;
    if (preg_match('/^index-[a-zA-Z0-9_-]+\.css$/', $f) && !$cssFile) $cssFile = $f;
}
?>
<div id="root"></div>
<?php if ($cssFile): ?>
<link rel="stylesheet" href="assets/lightfall/<?= htmlspecialchars($cssFile) ?>">
<?php endif; ?>
<?php if ($jsFile): ?>
<script type="module" src="assets/lightfall/<?= htmlspecialchars($jsFile) ?>"></script>
<?php endif; ?>
