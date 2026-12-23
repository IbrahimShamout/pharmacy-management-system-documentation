<?php
/**
 * @file config.php
 * @brief Database connection
 *
 * Opens the shared MySQLi connection ($conn) to database 'pharmacy' on localhost (user root, empty password). Included by every page that touches the database.
 *
 * @param Input  None.
 * @return $conn (mysqli) in the including script's scope.
 * @par Data used
 * -
 * @par Errors
 * On failure the script stops with 'Connection failed: <message>'.
 * @par Access
 * None
 */
		$conn = mysqli_connect("localhost", "root", "", "pharmacy");
		if ($conn->connect_error) {
		die("Connection failed: " . $conn->connect_error);
		}
?>