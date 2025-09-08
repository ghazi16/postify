<?php
/**
 * Plugin Name: Postify AI
 * Description: One-click, high-quality long-form article generator with CQS publish gate, Suggestions, Brand Identity, live progress/logs, SEO plugin write-through, and optional GSC sitemap autosubmit — v1.35.0.
 * Version: 1.35.0
 * Author: Postify
 * Requires PHP: 8.1
 * Requires at least: 6.4
 * Text Domain: postify-ai
 */
if (!defined('ABSPATH')) { exit; }

define('POSTIFY_AI_VERSION', '1.35.0');
define('POSTIFY_AI_FILE', __FILE__);
define('POSTIFY_AI_PATH', plugin_dir_path(__FILE__));
define('POSTIFY_AI_URL', plugin_dir_url(__FILE__));

require_once POSTIFY_AI_PATH.'includes/Polyfills.php';
require_once POSTIFY_AI_PATH.'includes/Utils.php';
require_once POSTIFY_AI_PATH.'includes/Logger.php';

spl_autoload_register(function($class){
    if (strpos($class, 'PostifyAI\\') !== 0) return;
    $rel = str_replace('PostifyAI\\', '', $class);
    $rel = str_replace('\\', DIRECTORY_SEPARATOR, $rel);
    $file = POSTIFY_AI_PATH . 'includes/' . $rel . '.php';
    if (is_file($file)) require $file;
});

register_activation_hook(__FILE__, ['PostifyAI\\Plugin','activate']);
register_deactivation_hook(__FILE__, ['PostifyAI\\Plugin','deactivate']);

add_action('plugins_loaded', function(){
    PostifyAI\Logger::init(); // logger + fatal hooks
    PostifyAI\Plugin::boot();
});
