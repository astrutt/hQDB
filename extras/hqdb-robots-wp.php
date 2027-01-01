<?php
/**
 * Plugin Name: hQDB robots.txt rule
 * Description: Asks crawlers not to fetch hQDB's old vote links.
 * Version: 1.1.8
 *
 * For sites where hQDB lives under a WordPress install. WordPress generates
 * robots.txt itself, so the rule is added through its robots_txt filter.
 * Copy this file to wp-content/mu-plugins/ (create the folder if needed).
 * Remove the file to undo. Not needed without WordPress: put the Disallow
 * line below in your own robots.txt instead.
 */

defined('ABSPATH') || exit;

add_filter('robots_txt', function ($output) {
    $rule = "Disallow: /hqdb*vote=\n";
    if (strpos($output, $rule) !== false) {
        return $output;
    }
    // Put the rule inside the existing "User-agent: *" group.
    $new = preg_replace('/^(User-agent:\s*\*\s*\n)/mi', '$1' . $rule, $output, 1, $count);
    if ($count) {
        return $new;
    }
    return rtrim($output) . "\n\nUser-agent: *\n" . $rule;
}, 20);
