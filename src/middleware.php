<?php
declare(strict_types=1);

// Fungsi middleware sederhana untuk memaksa header JSON
function jsonMiddleware(): void {
    header('Content-Type: application/json; charset=utf-8');
}
