<?php
ob_start();
$app->fatture();
echo '<div class="scheda"><pre>' . h(ob_get_clean()) . "</pre></div>\n";
