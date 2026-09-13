<?php
/**
 * Vercel PHP Entry Point for Laravel
 *
 * This file serves as the entry point for Vercel's PHP serverless runtime.
 * It bootstraps the Laravel application from the project root.
 */

// Set the document root to the /public directory so Laravel can find assets
$_SERVER['DOCUMENT_ROOT'] = __DIR__ . '/../public';

// Change working directory context if needed
chdir(__DIR__ . '/..');

// Bootstrap the Laravel application via public/index.php
require __DIR__ . '/../public/index.php';
