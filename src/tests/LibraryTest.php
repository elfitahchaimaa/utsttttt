<?php
require_once '../src/Services/LibraryService.php';

$service = new LibraryService();
$service->addBook("Test Book", "Tester", 10, 1);

$result = $service->findBook("Test Book");

echo "Test réussi \n";
