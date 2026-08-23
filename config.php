<?php
/**
 * App configuration.
 *
 * Default password is "changeme" — CHANGE THIS before you deploy anywhere
 * public. Generate a new hash with:
 *   printf '%s' 'your-new-password' | sha256sum
 * then paste the first field (the hex digest) below.
 */
define('APP_PASSWORD_HASH', '057ba03d6c44104863dc7361fe4578965d1887360f90a0895882e58a6248fc86');

define('DB_PATH', __DIR__ . '/data/funnel.sqlite');

// Used to sign the PHP session cookie. Change to any random string.
define('SESSION_NAME', 'funnel_session');
