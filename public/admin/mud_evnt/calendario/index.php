<?php
include "Calendario.class.php";

$mCalendario = new Calendario(5,2022);
?>
<!DOCTYPE html>
<html>
<head>
	<title>
		calendario
	</title>
<link rel="stylesheet" type="text/css" href="calendar.css" />			
</head>
<body>
<?php
/* sample usages */
echo '<h2>July 2009</h2>';
echo $mCalendario->render();
?>
</body>
</html>