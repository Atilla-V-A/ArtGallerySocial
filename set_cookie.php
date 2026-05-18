<?php
setcookie("cookie_approved", "1", time() + (86400 * 30), "/");
header("Content-Type: text/plain");
echo "success";
exit;
?>