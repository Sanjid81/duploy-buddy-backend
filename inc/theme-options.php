<?php

defined('ABSPATH') || exit;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', 'headless_register_theme_options');

function headless_register_theme_options()
{
    Container::make('theme_options', __('Theme Options', 'headless'))
        ->add_fields([
            Field::make('text', 'url', __('Frontend URL', 'headless'))
                ->set_help_text(__('Public Next.js site URL. Used for admin “Visit site” and cache revalidation webhooks.', 'headless'))
                ->set_default_value('http://localhost:3000'),

            Field::make('text', 'smtp-email', __('Contact form admin email', 'headless'))
                ->set_help_text(__('Receives submissions from POST /wp-json/nh/v1/contact-form/', 'headless')),

            Field::make('text', 'revalidate_secret', __('Revalidate secret', 'headless'))
                ->set_help_text(__('Must match REVALIDATE_SECRET on the Next.js app.', 'headless'))
                ->set_default_value('12345678'),

            Field::make('select', 'view_mode', __('Admin view mode', 'headless'))
                ->set_options([
                    'default' => __('Default (full admin)', 'headless'),
                    'content_management' => __('Content management (restricted)', 'headless'),
                ])
                ->set_default_value('default'),
        ]);
}
