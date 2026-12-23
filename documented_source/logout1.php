<?php
/**
 * @file logout1.php
 * @brief Pharmacist logout
 *
 * Ends the pharmacist session and returns to the pharmacist login page.
 *
 * @param Input  Session.
 * @return Redirect to mainpage1.php.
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
	header("Location:mainpage1.php");
	}
?>