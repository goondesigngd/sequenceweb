<html>
	<body>
		<?php

		try {

			$conn = new PDO("pgsql:dbname=goondesign1;host=179.188.16.145;port=5432", 'goondesign1', 'puxeiro1423');

			$conn -> setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

			$stmt = $conn -> prepare("SELECT  'ok' as teste ");

			$stmt -> execute();

			$ob = $stmt -> fetch(PDO::FETCH_OBJ);
			echo $ob -> teste;
			
		} catch(PDOException $e) {
			throw new SequenceException($e -> getMessage());
		}

		//  $db = pg_connect('host=179.188.16.145 dbname=goondesign1 user=goondesign1 password=puxeiro1423');
		//$db = pg_connect('host=179.168.1.3 dbname=drsupri1 user=drsupri1 password=drsupribg');
		/*
		 $firstname = pg_escape_string($_POST['firstname']);
		 $surname = pg_escape_string($_POST['surname']);
		 $emailaddress = pg_escape_string($_POST['emailaddress']);

		 $query = "INSERT INTO friends(firstname, surname, emailaddress) VALUES('" . $firstname . "', '" . $surname . "', '" . $emailaddress . "')";
		 $result = pg_query($query);
		 if (!$result) {
		 $errormessage = pg_last_error();
		 echo "Error with query: " . $errormessage;
		 exit();
		 }
		 printf("These values were inserted into the database - %s %s %s", $firstname, $surname, $emailaddress);
		 // printf(pg_query('SELECT * FROM friends;'));
		 pg_close();
		 * /*
		 */
		?>
	</body>
</html>

