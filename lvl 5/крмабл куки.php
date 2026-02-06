<?php
setcookie('login', 'admin', time () +20, '/');
setcookie('password', 'p@SsW0rd', 0, '/');
echo 'Cookie установлены';