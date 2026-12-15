<?php
session_start();
require_once '../config.php';
require_once '../init.php';
require_once 'admin-functions.php';

if (empty($_SESSION['username']) || !USER_ADMIN) {
	http_response_code(403);
	header('Content-Type: application/json');
	echo json_encode(['error' => 'forbidden']);
	exit;
}

header('Content-Type: application/json');

$range = (isset($_GET['range']) && $_GET['range'] === 'month') ? 30 : 7;
$start = date('Y-m-d', strtotime('-'.($range - 1).' days'));

function stats_counts($conn, $sql, $start, $labels) {
	$st = $conn->prepare($sql);
	$st->execute([':start' => $start]);
	$map = [];
	foreach ($st->fetchAll(PDO::FETCH_ASSOC) as $row) {
		$map[$row['d']] = (int)$row['c'];
	}
	$out = [];
	foreach ($labels as $label) {
		$out[] = isset($map[$label]) ? $map[$label] : 0;
	}
	return $out;
}

$days = [];
for ($i = $range - 1; $i >= 0; $i--) {
	$days[] = date('Y-m-d', strtotime('-'.$i.' days'));
}

$conn = open_connection();
$users = stats_counts($conn, 'SELECT DATE(join_date) AS d, COUNT(*) AS c FROM users WHERE join_date >= :start GROUP BY DATE(join_date)', $start, $days);
$games = stats_counts($conn, 'SELECT DATE(createddate) AS d, COUNT(*) AS c FROM games WHERE createddate >= :start GROUP BY DATE(createddate)', $start, $days);
$comments = stats_counts($conn, 'SELECT DATE(created_date) AS d, COUNT(*) AS c FROM comments WHERE created_date >= :start GROUP BY DATE(created_date)', $start, $days);

echo json_encode([
	'labels' => array_map(function ($d) { return date('M j', strtotime($d)); }, $days),
	'datasets' => [
		['label' => 'Users', 'data' => $users],
		['label' => 'Games', 'data' => $games],
		['label' => 'Comments', 'data' => $comments],
	],
]);
