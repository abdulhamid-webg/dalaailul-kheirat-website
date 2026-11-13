<?php
require_once __DIR__ . '/_helpers.php';

// Monday can be Day 1 (start of cycle) or Day 8 (closing) — use ?part=8 for the closing part
$part = isset($_GET['part']) && (int)$_GET['part'] === 8 ? 8 : 1;
$day_label = $part === 8 ? 'Monday (Closing)' : 'Monday (Opening)';
render_day($part, $day_label);