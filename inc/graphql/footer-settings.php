<?php

defined('ABSPATH') || exit;

/**
 * Expose Theme Options → Footer Edit fields to WPGraphQL.
 */

add_action('graphql_register_types', 'headless_register_footer_graphql_types');

function headless_register_footer_graphql_types()
{
    register_graphql_object_type(
        'FooterSupportLink',
        [
            'description' => __('Footer support link (Theme Options)', 'headless'),
            'fields'      => [
                'label' => ['type' => 'String'],
                'href'  => ['type' => 'String'],
            ],
        ]
    );

    register_graphql_object_type(
        'FooterPartnerLogo',
        [
            'description' => __('Footer partner logo (Theme Options)', 'headless'),
            'fields'      => [
                'logo' => ['type' => 'String'],
                'alt'  => ['type' => 'String'],
                'href' => ['type' => 'String'],
            ],
        ]
    );

    register_graphql_object_type(
        'FooterSettings',
        [
            'description' => __('Footer content from Theme Options → Footer Edit', 'headless'),
            'fields'      => [
                'newsletterTitle'           => ['type' => 'String'],
                'newsletterDescription'     => ['type' => 'String'],
                'newsletterPlaceholder'     => ['type' => 'String'],
                'newsletterSubmitLabel'     => ['type' => 'String'],
                'productsColumnTitle'       => ['type' => 'String'],
                'quickLinksColumnTitle'     => ['type' => 'String'],
                'licenseColumnTitle'        => ['type' => 'String'],
                'wordmarkImage'             => ['type' => 'String'],
                'coveredByLabel'            => ['type' => 'String'],
                'partnerLogos'              => ['type' => ['list_of' => 'FooterPartnerLogo']],
                'instagramLabel'            => ['type' => 'String'],
                'instagramHandle'           => ['type' => 'String'],
                'instagramUrl'              => ['type' => 'String'],
                'supportedByLabel'            => ['type' => 'String'],
                'supportLinks'              => ['type' => ['list_of' => 'FooterSupportLink']],
            ],
        ]
    );

    register_graphql_field(
        'RootQuery',
        'footerSettings',
        [
            'type'        => 'FooterSettings',
            'description' => __('Footer content configured in Theme Options → Footer Edit', 'headless'),
            'resolve'     => static function () {
                return headless_get_footer_settings_payload();
            },
        ]
    );
}

function headless_get_footer_settings_payload()
{
    $partner_logos = carbon_get_theme_option('footer_partner_logos');
    $support_links = carbon_get_theme_option('footer_support_links');

    return [
        'newsletterTitle'       => (string) carbon_get_theme_option('footer_newsletter_title'),
        'newsletterDescription' => (string) carbon_get_theme_option('footer_newsletter_description'),
        'newsletterPlaceholder' => (string) carbon_get_theme_option('footer_newsletter_placeholder'),
        'newsletterSubmitLabel' => (string) carbon_get_theme_option('footer_newsletter_submit_label'),
        'productsColumnTitle'   => (string) carbon_get_theme_option('footer_products_column_title'),
        'quickLinksColumnTitle' => (string) carbon_get_theme_option('footer_quick_links_column_title'),
        'licenseColumnTitle'    => (string) carbon_get_theme_option('footer_license_column_title'),
        'wordmarkImage'         => (string) carbon_get_theme_option('footer_wordmark_image'),
        'coveredByLabel'        => (string) carbon_get_theme_option('footer_covered_by_label'),
        'partnerLogos'          => headless_normalize_footer_partner_logos($partner_logos),
        'instagramLabel'        => (string) carbon_get_theme_option('footer_instagram_label'),
        'instagramHandle'       => (string) carbon_get_theme_option('footer_instagram_handle'),
        'instagramUrl'          => (string) carbon_get_theme_option('footer_instagram_url'),
        'supportedByLabel'      => (string) carbon_get_theme_option('footer_supported_by_label'),
        'supportLinks'          => headless_normalize_footer_support_links($support_links),
    ];
}

function headless_normalize_footer_partner_logos($rows)
{
    if (! is_array($rows)) {
        return [];
    }

    $logos = [];

    foreach ($rows as $row) {
        if (! is_array($row)) {
            continue;
        }

        $logos[] = [
            'logo' => isset($row['logo']) ? (string) $row['logo'] : '',
            'alt'  => isset($row['alt']) ? (string) $row['alt'] : '',
            'href' => isset($row['href']) ? (string) $row['href'] : '',
        ];
    }

    return $logos;
}

function headless_normalize_footer_support_links($rows)
{
    if (! is_array($rows)) {
        return [];
    }

    $links = [];

    foreach ($rows as $row) {
        if (! is_array($row)) {
            continue;
        }

        $label = isset($row['label']) ? trim((string) $row['label']) : '';
        $href  = isset($row['href']) ? trim((string) $row['href']) : '';

        if ($label === '' || $href === '') {
            continue;
        }

        $links[] = [
            'label' => $label,
            'href'  => $href,
        ];
    }

    return $links;
}
