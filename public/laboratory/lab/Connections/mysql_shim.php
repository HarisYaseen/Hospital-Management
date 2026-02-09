<?php
/**
 * Simple compatibility shim for legacy mysql_* functions using mysqli.
 * Targets the specific needs of the Laboratory (SmartLab) module.
 */

if (!function_exists('get_magic_quotes_gpc')) {
    function get_magic_quotes_gpc() {
        return false;
    }
}

if (!function_exists('mysql_connect')) {
    function mysql_connect($hostname, $username, $password, $new_link = false, $client_flags = 0) {
        $link = mysqli_connect($hostname, $username, $password);
        if (!$link) {
            trigger_error("mysql_connect(): " . mysqli_connect_error(), E_USER_ERROR);
        }
        $GLOBALS['__mysql_link'] = $link;
        return $link;
    }
}

if (!function_exists('mysql_pconnect')) {
    function mysql_pconnect($hostname, $username, $password, $client_flags = 0) {
        return mysql_connect($hostname, $username, $password);
    }
}

if (!function_exists('mysql_select_db')) {
    function mysql_select_db($database_name, $link_identifier = null) {
        if ($link_identifier === null) $link_identifier = $GLOBALS['__mysql_link'] ?? null;
        return mysqli_select_db($link_identifier, $database_name);
    }
}

if (!function_exists('mysql_query')) {
    function mysql_query($query, $link_identifier = null) {
        if ($link_identifier === null) $link_identifier = $GLOBALS['__mysql_link'] ?? null;
        return mysqli_query($link_identifier, $query);
    }
}

if (!function_exists('mysql_fetch_assoc')) {
    function mysql_fetch_assoc($result) {
        if ($result === null || $result === false) return false;
        return mysqli_fetch_assoc($result);
    }
}

if (!function_exists('mysql_fetch_array')) {
    function mysql_fetch_array($result, $result_type = MYSQLI_BOTH) {
        return mysqli_fetch_array($result, $result_type);
    }
}

if (!function_exists('mysql_num_rows')) {
    function mysql_num_rows($result) {
        return mysqli_num_rows($result);
    }
}

if (!function_exists('mysql_insert_id')) {
    function mysql_insert_id($link_identifier = null) {
        if ($link_identifier === null) $link_identifier = $GLOBALS['__mysql_link'] ?? null;
        return mysqli_insert_id($link_identifier);
    }
}

if (!function_exists('mysql_error')) {
    function mysql_error($link_identifier = null) {
        if ($link_identifier === null) $link_identifier = $GLOBALS['__mysql_link'] ?? null;
        return mysqli_error($link_identifier);
    }
}

if (!function_exists('mysql_real_escape_string')) {
    function mysql_real_escape_string($unescaped_string, $link_identifier = null) {
        if ($link_identifier === null) $link_identifier = $GLOBALS['__mysql_link'] ?? null;
        return mysqli_real_escape_string($link_identifier, $unescaped_string);
    }
}

if (!function_exists('mysql_escape_string')) {
    function mysql_escape_string($unescaped_string) {
        $link_identifier = $GLOBALS['__mysql_link'] ?? null;
        if ($link_identifier) {
            return mysqli_real_escape_string($link_identifier, $unescaped_string);
        }
        return addslashes($unescaped_string);
    }
}

if (!function_exists('mysql_result')) {
    function mysql_result($result, $row, $field = 0) {
        mysqli_data_seek($result, $row);
        $data = mysqli_fetch_array($result);
        return $data[$field];
    }
}

if (!function_exists('mysql_data_seek')) {
    function mysql_data_seek($result, $row_number) {
        return mysqli_data_seek($result, $row_number);
    }
}

if (!function_exists('mysql_fetch_row')) {
    function mysql_fetch_row($result) {
        return mysqli_fetch_row($result);
    }
}

if (!function_exists('mysql_free_result')) {
    function mysql_free_result($result) {
        return mysqli_free_result($result);
    }
}

if (!function_exists('mysql_close')) {
    function mysql_close($link_identifier = null) {
        if ($link_identifier === null) $link_identifier = $GLOBALS['__mysql_link'] ?? null;
        return mysqli_close($link_identifier);
    }
}

/**
 * Aliases for common legacy variations
 */
if (!function_exists('mysql_numrows')) {
    function mysql_numrows($result) {
        return mysql_num_rows($result);
    }
}

if (!function_exists('mysql_field_name')) {
    function mysql_field_name($result, $field_offset) {
        $props = mysqli_fetch_field_direct($result, $field_offset);
        return $props->name;
    }
}

if (!function_exists('mysql_tablename')) {
    function mysql_tablename($result, $i) {
        mysqli_data_seek($result, $i);
        $row = mysqli_fetch_row($result);
        return $row[0];
    }
}

/**
 * Other legacy functions
 */
if (!function_exists('split')) {
    function split($pattern, $string, $limit = -1) {
        return explode($pattern, $string, $limit === -1 ? PHP_INT_MAX : $limit);
    }
}
