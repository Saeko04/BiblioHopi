<?php

class CSRFToken {
    const TOKEN_LENGTH = 32;
    const TOKEN_SESSION_KEY = '_csrf_token';
    const TOKEN_FIELD_NAME = 'csrf_token';

    /**
     * Generate a secure CSRF token
     */
    public static function generate() {
        if (!isset($_SESSION[self::TOKEN_SESSION_KEY])) {
            $_SESSION[self::TOKEN_SESSION_KEY] = bin2hex(random_bytes(self::TOKEN_LENGTH));
        }
        return $_SESSION[self::TOKEN_SESSION_KEY];
    }

    /**
     * Get the current token (generates if not exists)
     */
    public static function getToken() {
        return self::generate();
    }

    /**
     * Validate CSRF token from form submission
     */
    public static function validate($token = null) {
        // Get token from parameter or POST data
        if ($token === null) {
            $token = $_POST[self::TOKEN_FIELD_NAME] ?? null;
        }

        // Check if token exists in session
        if (!isset($_SESSION[self::TOKEN_SESSION_KEY])) {
            return false;
        }

        // Use hash_equals for timing-safe comparison
        return hash_equals($_SESSION[self::TOKEN_SESSION_KEY], $token ?? '');
    }

    /**
     * Regenerate token after successful actions (optional but recommended)
     */
    public static function regenerate() {
        unset($_SESSION[self::TOKEN_SESSION_KEY]);
        return self::generate();
    }

    /**
     * Get the form field name for templates
     */
    public static function getFieldName() {
        return self::TOKEN_FIELD_NAME;
    }
}

?>