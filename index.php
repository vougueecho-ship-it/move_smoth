<?php

/**
 * Shared-hosting fallback when document root is the project folder
 * (not /public). Prefer fixing document root in cPanel when possible.
 */
require __DIR__ . '/public/index.php';
