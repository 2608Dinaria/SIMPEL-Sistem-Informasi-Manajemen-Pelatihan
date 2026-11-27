<?php
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=template_ak1_disnaker.csv');

$output = fopen('php://output', 'w');
fputcsv($output, array('nik', 'no_ak1', 'status_ak1', 'ak1_berlaku_sampai'));
fputcsv($output, array('1234567890123456', 'AK1-2023-0001', 'aktif', '2026-12-31'));
fputcsv($output, array('1000000000000001', 'AK1-2023-0002', 'tidak aktif', '2024-01-01'));
fclose($output);
exit;
