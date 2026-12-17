<?php
ob_start();
$app->ordini();
echo '<div class="scheda"><pre>' . h(ob_get_clean()) . "</pre></div>\n";
