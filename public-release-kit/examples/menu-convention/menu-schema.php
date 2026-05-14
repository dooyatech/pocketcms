<?php
/**
 * Public-safe schema example for admin menu customization.
 * This demonstrates data shape only, not production implementation.
 */

return array(
    'menu' => array(
        'index.php' => array(
            'title' => 'Dashboard',
            'index' => 2,
            'hide' => false,
        ),
        'edit.php?post_type=page' => array(
            'title' => 'Pages',
            'index' => 15,
            'hide' => false,
        ),
    ),
    'submenu' => array(
        'index.php' => array(
            'index.php' => array(
                'title' => 'Overview',
                'index' => 1,
                'hide' => false,
                'parent' => 'index.php',
            ),
        ),
    ),
    'meta' => array(
        'version' => 1,
        'scope' => 'admin-menu-only',
    ),
);
