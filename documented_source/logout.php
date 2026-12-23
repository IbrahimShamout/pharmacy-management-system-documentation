<?php
/**
 * @file logout.php
 * @brief Admin logout
 *
 * Ends the admin session and returns to the admin login page.
 *
 * @param Input  Session.
 * @return Redirect to mainpage.php.
 * @par Data used
 * -
 * @par Errors
 * None.
 * @par Access
 * Signed-in user
 */
	include "config.php";
	session_start();
	unset($_SESSION["user"]);
	if(session_destroy()) {
	header("Location:mainpage.php");
	}
?>