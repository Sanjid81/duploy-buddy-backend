<?php

defined('ABSPATH') || exit;

use Carbon_Fields\Container;
use Carbon_Fields\Field;

add_action('carbon_fields_register_fields', 'headless_register_theme_options');

function headless_register_theme_options()
{
    Container::make('theme_options', __('Theme Options', 'headless'))
        ->add_tab(__('General', 'headless'), [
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
        ])
        ->add_tab(__('Footer Edit', 'headless'), [
            Field::make('html', 'footer_menus_help')
                ->set_html(
                    '<p style="margin:0 0 12px;">'
                    . esc_html__(
                        'Footer link columns are managed under Appearance → Menus. Assign menus to: Footer — Products, Footer — Quick Links, and Footer — License. Optional badge: add CSS class badge-New (or badge-YourText) on a menu item.',
                        'headless'
                    )
                    . '</p>'
                ),

            Field::make('separator', 'footer_newsletter_sep', __('Newsletter', 'headless')),
            Field::make('text', 'footer_newsletter_title', __('Newsletter title', 'headless'))
                ->set_default_value('Join Our Newsletter'),
            Field::make('textarea', 'footer_newsletter_description', __('Newsletter description', 'headless'))
                ->set_default_value(
                    'Product updates, guides, and release notes—straight to your inbox.'
                ),
            Field::make('text', 'footer_newsletter_placeholder', __('Email placeholder', 'headless'))
                ->set_default_value('Your mail here'),
            Field::make('text', 'footer_newsletter_submit_label', __('Submit button label', 'headless'))
                ->set_default_value('Join Now'),

            Field::make('separator', 'footer_columns_sep', __('Link column titles', 'headless')),
            Field::make('text', 'footer_products_column_title', __('Products column title', 'headless'))
                ->set_default_value('Products'),
            Field::make('text', 'footer_quick_links_column_title', __('Quick Links column title', 'headless'))
                ->set_default_value('Quick Links'),
            Field::make('text', 'footer_license_column_title', __('License column title', 'headless'))
                ->set_default_value('License'),

            Field::make('separator', 'footer_wordmark_sep', __('Wordmark', 'headless')),
            Field::make('image', 'footer_wordmark_image', __('Footer wordmark (optional)', 'headless'))
                ->set_value_type('url')
                ->set_help_text(__('Large DeployBuddy wordmark above the bottom gradient.', 'headless')),

            Field::make('separator', 'footer_partners_sep', __('Partners & social', 'headless')),
            Field::make('text', 'footer_covered_by_label', __('Partners section label', 'headless'))
                ->set_default_value('Covered By'),
            Field::make('complex', 'footer_partner_logos', __('Partner logos', 'headless'))
                ->set_layout('grid')
                ->add_fields([
                    Field::make('image', 'logo', __('Logo', 'headless'))
                        ->set_value_type('url'),
                    Field::make('text', 'alt', __('Alt text', 'headless')),
                    Field::make('text', 'href', __('Link URL (optional)', 'headless')),
                ])
                ->set_header_template('<%- alt || "Logo" %>'),

            Field::make('text', 'footer_instagram_label', __('Social label', 'headless'))
                ->set_default_value('Instagram'),
            Field::make('text', 'footer_instagram_handle', __('Instagram handle', 'headless'))
                ->set_default_value('@DeployBuddy'),
            Field::make('text', 'footer_instagram_url', __('Instagram URL', 'headless'))
                ->set_default_value('https://www.instagram.com/deploybuddy'),

            Field::make('text', 'footer_supported_by_label', __('Supported by label', 'headless'))
                ->set_default_value('Supported By'),
            Field::make('complex', 'footer_support_links', __('Support links', 'headless'))
                ->set_layout('grid')
                ->add_fields([
                    Field::make('text', 'label', __('Label', 'headless')),
                    Field::make('text', 'href', __('URL', 'headless')),
                ])
                ->set_header_template('<%- label || "Link" %>')
                ->set_default_value(deploybuddy_default_footer_support_links()),
        ]);
}
