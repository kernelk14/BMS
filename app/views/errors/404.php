<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>404 Not Found</title></head>
<body>
<h1>404 Not Found</h1>
<p><?php echo isset($error_message) ? htmlspecialchars($error_message, ENT_QUOTES) : 'The requested page could not be found.'; ?></p>
<p><a href="<?php echo function_exists('url') ? htmlspecialchars(url('/'), ENT_QUOTES) : '/'; ?>">Home</a></p>
</body></html>
