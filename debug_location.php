<?php
require 'db_config.php';

echo "=== DELIVERY RECORDS DATA STRUCTURE ===\n\n";

// Show all unique company_name values
echo "All UNIQUE company_name values:\n";
$result = $conn->query("SELECT DISTINCT company_name FROM delivery_records WHERE company_name IS NOT NULL AND company_name != '' ORDER BY company_name");
$count = 0;
while($row = $result->fetch_assoc()) {
    $count++;
    $query = $conn->query("SELECT COUNT(*) as cnt FROM delivery_records WHERE company_name = '" . $conn->real_escape_string($row['company_name']) . "'");
    $cnt_row = $query->fetch_assoc();
    echo "[" . $cnt_row['cnt'] . "] '" . $row['company_name'] . "'\n";
}
echo "Total unique values: $count\n\n";

// Show all unique sold_to values (top 20)
echo "Top 20 unique sold_to values:\n";
$result = $conn->query("SELECT DISTINCT sold_to FROM delivery_records WHERE sold_to IS NOT NULL AND sold_to != '' ORDER BY sold_to LIMIT 20");
while($row = $result->fetch_assoc()) {
    $query = $conn->query("SELECT COUNT(*) as cnt FROM delivery_records WHERE sold_to = '" . $conn->real_escape_string($row['sold_to']) . "'");
    $cnt_row = $query->fetch_assoc();
    echo "[" . $cnt_row['cnt'] . "] '" . $row['sold_to'] . "'\n";
}

// Show data distribution
echo "\n\n=== DATA DISTRIBUTION ===\n";
$result = $conn->query("SELECT COUNT(*) as cnt FROM delivery_records WHERE company_name = 'to Andison Manila'");
$row = $result->fetch_assoc();
echo "Records with company_name 'to Andison Manila': " . $row['cnt'] . "\n";

$result = $conn->query("SELECT COUNT(*) as cnt FROM delivery_records WHERE company_name = 'Stock Addition'");
$row = $result->fetch_assoc();
echo "Records with company_name 'Stock Addition': " . $row['cnt'] . "\n";

$result = $conn->query("SELECT COUNT(*) as cnt FROM delivery_records WHERE company_name NOT IN ('to Andison Manila', 'Stock Addition', '') AND company_name IS NOT NULL");
$row = $result->fetch_assoc();
echo "Records with OTHER company_name values: " . $row['cnt'] . "\n";

$result = $conn->query("SELECT COUNT(*) as cnt FROM delivery_records WHERE company_name IS NULL OR company_name = ''");
$row = $result->fetch_assoc();
echo "Records with NULL/empty company_name: " . $row['cnt'] . "\n";

$result = $conn->query("SELECT COUNT(*) as cnt FROM delivery_records");
$row = $result->fetch_assoc();
echo "TOTAL RECORDS: " . $row['cnt'] . "\n";
?>


