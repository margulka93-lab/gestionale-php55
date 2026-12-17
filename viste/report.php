<?php
ob_start();
$app->report();
echo '<div class="scheda"><pre>' . h(ob_get_clean()) . "</pre></div>\n";
