<?php
/**
 * Public-safe example only.
 * This is a minimal module convention sample for Pocket CMS style projects.
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!class_exists('Pocket_Example_Module')) {
    class Pocket_Example_Module
    {
        const MENU_SLUG = 'pocket-example-module';

        public function __construct()
        {
            add_action('admin_menu', array($this, 'register_menu'));
            add_action('admin_init', array($this, 'bootstrap'));
        }

        public function bootstrap()
        {
            // Keep initialization lightweight and capability-aware.
            if (!current_user_can('manage_options')) {
                return;
            }
        }

        public function register_menu()
        {
            if (!current_user_can('manage_options')) {
                return;
            }

            add_submenu_page(
                'index.php',
                'Example Module',
                'Example Module',
                'manage_options',
                self::MENU_SLUG,
                array($this, 'render_page')
            );
        }

        public function render_page()
        {
            echo '<div class="wrap">';
            echo '<h1>Example Module</h1>';
            echo '<p>This is a public-safe module convention example.</p>';
            echo '</div>';
        }
    }
}

new Pocket_Example_Module();
