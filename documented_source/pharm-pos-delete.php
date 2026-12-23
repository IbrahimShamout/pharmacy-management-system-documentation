<?php
/**
 * @file pharm-pos-delete.php
 * @brief Remove invoice item
 *
 * Deletes one item from a sale after the admin check, then returns to the invoice page.
 *
 * @param Input  GET: slid (sale id), mid (medicine id), both positive integers. Session: user.
 * @return Redirect to pharm-pos2.php; redirect to mainpage.php if the admin check fails.
 * @par Data used
 * Tables admin (check), sales_items (DELETE). Prepared statements.
 * @par Errors
 * Invalid ids: redirect without deleting.
 * @par Access
 * Admin check
 */
	session_start();
	if (!isset($_SESSION['user']) || !is_string($_SESSION['user']) || $_SESSION['user'] === '') {
		header("location:mainpage.php");
		exit();
	}

	include "config.php";

	$authStmt = $conn->prepare("SELECT 1 FROM admin WHERE a_username = ? LIMIT 1");
	if (!$authStmt) {
		header("location:mainpage.php");
		exit();
	}
	$authStmt->bind_param("s", $_SESSION['user']);
	$authStmt->execute();
	$authStmt->store_result();
	if ($authStmt->num_rows !== 1) {
		$authStmt->close();
		header("location:mainpage.php");
		exit();
	}
	$authStmt->close();

	$saleId = filter_input(INPUT_GET, 'slid', FILTER_VALIDATE_INT);
	$medicineId = filter_input(INPUT_GET, 'mid', FILTER_VALIDATE_INT);
	if ($saleId === false || $saleId === null || $saleId <= 0 || $medicineId === false || $medicineId === null || $medicineId <= 0) {
		header("location:pharm-pos2.php");
		exit();
	}

	$stmt = $conn->prepare("DELETE FROM sales_items WHERE sale_id = ? AND med_id = ?");
	if ($stmt) {
		$stmt->bind_param("ii", $saleId, $medicineId);
		$stmt->execute();
		$stmt->close();
	}

	header("location:pharm-pos2.php");
	exit();
?>

