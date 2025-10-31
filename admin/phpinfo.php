<?php
echo "<h2>PHP Upload Ayarları</h2>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Ayar</th><th>Değer</th></tr>";
echo "<tr><td>upload_max_filesize</td><td>" . ini_get('upload_max_filesize') . "</td></tr>";
echo "<tr><td>post_max_size</td><td>" . ini_get('post_max_size') . "</td></tr>";
echo "<tr><td>memory_limit</td><td>" . ini_get('memory_limit') . "</td></tr>";
echo "<tr><td>max_execution_time</td><td>" . ini_get('max_execution_time') . "</td></tr>";
echo "<tr><td>file_uploads</td><td>" . (ini_get('file_uploads') ? 'Açık' : 'Kapalı') . "</td></tr>";
echo "</table>";

echo "<h3>Tam phpinfo:</h3>";
phpinfo();
?>