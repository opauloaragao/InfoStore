<?php
session_start();

/* remove apenas dados do cliente */
unset($_SESSION['cliente_id']);
unset($_SESSION['cliente_nome']);

/* se quiser garantir limpeza total */
session_destroy();

header("Location: index.php");
exit;
