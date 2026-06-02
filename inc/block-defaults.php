<?php

defined( 'ABSPATH' ) || exit;

/**
 * Default content for DeployBuddy Carbon blocks (pre-filled when inserting a block).
 * Matches the Next.js landing page Figma / static fallbacks.
 */

/** Unsplash — step & feature card placeholders in the editor */
function deploybuddy_unsplash( $photo_id, $w = 1940, $h = 1540 ) {
	return sprintf(
		'https://images.unsplash.com/%s?auto=format&fit=crop&w=%d&h=%d&q=80',
		$photo_id,
		$w,
		$h
	);
}

/**
 * Minimal admin preview for Carbon blocks (avoids Gutenberg preview errors).
 *
 * @param array  $fields Block field values.
 * @param array  $attributes Block attributes.
 * @param array  $inner_blocks Inner blocks.
 */
function deploybuddy_teams_pin_block_preview( $fields, $attributes, $inner_blocks ) {
	$line1 = isset( $fields['header_line_1'] ) ? $fields['header_line_1'] : '';
	$line2 = isset( $fields['header_line_2'] ) ? $fields['header_line_2'] : '';

	echo '<div class="deploybuddy-block-preview" style="padding:12px;border:1px dashed #c3c4c7;background:#f6f7f7;">';
	echo '<strong>DeployBuddy Teams Pin</strong>';
	if ( $line1 || $line2 ) {
		echo '<p style="margin:8px 0 0;">' . esc_html( trim( $line1 . ' ' . $line2 ) ) . '</p>';
	}
	echo '<p style="margin:8px 0 0;color:#646970;">Pinned scroll section — rendered on the Next.js frontend.</p>';
	echo '</div>';
}

function deploybuddy_safety_block_preview( $fields, $attributes, $inner_blocks ) {
	$headline = isset( $fields['headline'] ) ? $fields['headline'] : '';
	$titles   = [];

	if ( ! empty( $fields['slides'] ) && is_array( $fields['slides'] ) ) {
		foreach ( $fields['slides'] as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$title = ! empty( $row['slide_title'] ) ? $row['slide_title'] : ( $row['title'] ?? '' );
			if ( $title ) {
				$titles[] = $title;
			}
		}
	}

	echo '<div class="deploybuddy-block-preview" style="padding:12px;border:1px dashed #c3c4c7;background:#f6f7f7;">';
	echo '<strong>DeployBuddy Safety Carousel</strong>';
	if ( $headline ) {
		echo '<p style="margin:8px 0 0;">' . esc_html( $headline ) . '</p>';
	}
	echo '<p style="margin:8px 0 0;color:#646970;">' . esc_html( count( $titles ) ) . ' slide(s):</p>';
	if ( $titles ) {
		echo '<ul style="margin:4px 0 0 1.2em;color:#1d2327;">';
		foreach ( $titles as $title ) {
			echo '<li>' . esc_html( $title ) . '</li>';
		}
		echo '</ul>';
	}
	echo '<p style="margin:8px 0 0;color:#646970;">Rendered on the Next.js frontend.</p>';
	echo '</div>';
}

function deploybuddy_default_how_it_works_steps() {
	return [
		[
			'title'       => 'Connect DigitalOcean',
			'description' => 'Link your DigitalOcean account with an encrypted API token—authorize DeployBuddy to manage droplets for you.',
			'image'       => deploybuddy_unsplash( 'photo-1451187580459-43490279c0fa' ),
			'image_alt'   => 'Global network and cloud infrastructure',
		],
		[
			'title'       => 'Create a server',
			'description' => 'Create and manage DigitalOcean droplets from one dashboard—pick the region and size you need.',
			'image'       => deploybuddy_unsplash( 'photo-1558494949-ef010cbdcc31' ),
			'image_alt'   => 'Server room with racks and networking equipment',
		],
		[
			'title'       => 'Launch WordPress',
			'description' => 'Deploy a Dockerized WordPress site with SSL, MariaDB, Redis, and nginx/php-fpm pre-wired.',
			'image'       => deploybuddy_unsplash( 'photo-1555066931-4365d14bab8c' ),
			'image_alt'   => 'Developer workspace with code on screen',
		],
		[
			'title'       => 'Collaborate',
			'description' => 'Invite your team with Owner, Admin, Developer, and Viewer roles so everyone ships from one place.',
			'image'       => deploybuddy_unsplash( 'photo-1522071820081-009f0129c71c' ),
			'image_alt'   => 'Team collaborating around a laptop',
			'title_gap'   => '18',
		],
	];
}

function deploybuddy_default_features_top_cards() {
	return [
		[
			'card_type'    => 'feature',
			'title'        => 'One-click WordPress deploy',
			'description'  => 'Dockerized WP sites with SSL, MariaDB, Redis, and Caddy out of the box.',
			'image'        => deploybuddy_unsplash( 'photo-1555066931-4365d14bab8c', 800, 500 ),
		],
		[
			'card_type'    => 'feature',
			'title'        => 'Cloud server management',
			'description'  => 'Create + manage DigitalOcean droplets from one dashboard.',
			'image'        => deploybuddy_unsplash( 'photo-1558494949-ef010cbdcc31', 800, 500 ),
		],
		[
			'card_type'    => 'feature',
			'title'        => 'Automated backups',
			'description'  => 'Daily encrypted backups with one-click restore for every site.',
			'image'        => deploybuddy_unsplash( 'photo-1451187580459-43490279c0fa', 800, 500 ),
		],
		[
			'card_type'    => 'feature',
			'title'        => 'Custom domains & SSL',
			'description'  => 'Point any domain, auto-provision SSL — zero manual configuration.',
			'image'        => deploybuddy_unsplash( 'photo-1460925895917-afdab827c52f', 800, 500 ),
		],
		[
			'card_type'    => 'feature',
			'title'        => 'PHP & plugin updates',
			'description'  => 'Keep WordPress core and plugins in sync with a single click.',
			'image'        => deploybuddy_unsplash( 'photo-1498050108023-c5249f4df085', 800, 500 ),
		],
	];
}

function deploybuddy_default_features_bottom_cards() {
	return [
		[
			'card_type' => 'testimonial',
			'quote'     => "We chose DeployBuddy right off the bat because it's super flexible.",
			'author'    => 'Sabbir Ali Khan',
			'role'      => 'Founder & CEO – Bilkis Tours',
			'image'     => deploybuddy_unsplash( 'photo-1560250097-0b93528c311a', 800, 500 ),
		],
		[
			'card_type'    => 'feature',
			'title'        => 'Team access',
			'description'  => 'Owner / Admin / Developer / Viewer roles per team.',
			'image'        => deploybuddy_unsplash( 'photo-1522071820081-009f0129c71c', 800, 500 ),
		],
		[
			'card_type'    => 'feature',
			'title'        => 'Uptime & monitoring',
			'description'  => 'Track uptime, response time, CPU, memory, disk, and Docker health.',
			'image'        => deploybuddy_unsplash( 'photo-1551288049-bebda4e38f71', 800, 500 ),
		],
		[
			'card_type' => 'testimonial',
			'quote'     => 'Switching to DeployBuddy cut our deployment time from 2 hours.',
			'author'    => 'Rafi Hasan',
			'role'      => 'CTO – Pixel Labs',
			'image'     => deploybuddy_unsplash( 'photo-1573496359142-b8d87734a5a2', 800, 500 ),
		],
	];
}

/**
 * Optional trusted-by rows (upload logos in the editor to replace placeholders).
 */
function deploybuddy_default_trusted_logos() {
	return [
		[ 'name' => 'Company 1' ],
		[ 'name' => 'Company 2' ],
		[ 'name' => 'Company 3' ],
		[ 'name' => 'Company 4' ],
		[ 'name' => 'Company 5' ],
		[ 'name' => 'Company 6' ],
	];
}

function deploybuddy_default_deep_control_rows() {
	return [
		[
			'capability'   => 'Own cloud server',
			'vps'          => 'high',
			'wp_hosting'   => 'average',
			'deploy_buddy' => 'high',
		],
		[
			'capability'   => 'Easy WordPress deploy',
			'vps'          => 'average',
			'wp_hosting'   => 'high',
			'deploy_buddy' => 'high',
		],
		[
			'capability'   => 'File manager',
			'vps'          => 'average',
			'wp_hosting'   => 'average',
			'deploy_buddy' => 'high',
		],
		[
			'capability'   => 'Terminal access',
			'vps'          => 'high',
			'wp_hosting'   => 'average',
			'deploy_buddy' => 'high',
		],
		[
			'capability'   => 'Backups',
			'vps'          => 'average',
			'wp_hosting'   => 'high',
			'deploy_buddy' => 'high',
		],
		[
			'capability'   => 'Database manager',
			'vps'          => 'average',
			'wp_hosting'   => 'average',
			'deploy_buddy' => 'high',
		],
		[
			'capability'   => 'Speed optimization',
			'vps'          => 'average',
			'wp_hosting'   => 'high',
			'deploy_buddy' => 'high',
		],
		[
			'capability'   => 'Uptime monitor',
			'vps'          => 'average',
			'wp_hosting'   => 'average',
			'deploy_buddy' => 'high',
		],
		[
			'capability'   => 'Cloudflare DNS integration',
			'vps'          => 'average',
			'wp_hosting'   => 'high',
			'deploy_buddy' => 'high',
		],
		[
			'capability'   => 'Full infrastructure control',
			'vps'          => 'high',
			'wp_hosting'   => 'average',
			'deploy_buddy' => 'high',
		],
	];
}

function deploybuddy_default_team_carousel_slides() {
	return [
		[
			'heading'     => 'Build for Different Type of Team',
			'description' => 'Find everything you need to start building, from API access to deep technical docs, and try our models in the Playground.',
			'panel_image' => deploybuddy_unsplash( 'photo-1551288049-bebda4e38f71', 1430, 783 ),
			'panel_alt'   => 'DeployBuddy dashboard preview',
		],
		[
			'heading'     => 'Deploy WordPress in Minutes',
			'description' => 'Launch Dockerized WordPress sites with SSL, Redis, and MariaDB pre-configured — no SSH or command-line knowledge needed.',
			'panel_image' => deploybuddy_unsplash( 'photo-1542831371-d531d36971e6', 1430, 783 ),
			'panel_alt'   => 'Code editor on a laptop screen',
		],
		[
			'heading'     => 'Manage Servers with Ease',
			'description' => 'Create, resize, and monitor DigitalOcean droplets from a single dashboard. Full VPS control without the complexity.',
			'panel_image' => deploybuddy_unsplash( 'photo-1551288049-bebda4e38f71', 1430, 783 ),
			'panel_alt'   => 'Analytics dashboard on screen',
		],
		[
			'heading'     => 'Automated Backups & Restores',
			'description' => 'Daily encrypted backups with one-click restore. Never lose your WordPress data — all stored securely in the cloud.',
			'panel_image' => deploybuddy_unsplash( 'photo-1460925895917-afdab827c52f', 1430, 783 ),
			'panel_alt'   => 'Data charts and business metrics',
		],
		[
			'heading'     => 'Team Collaboration Built In',
			'description' => 'Assign Owner, Admin, Developer, or Viewer roles. Every action is tracked in the audit log for full accountability.',
			'panel_image' => deploybuddy_unsplash( 'photo-1504384308090-c894fdcc538d', 1430, 783 ),
			'panel_alt'   => 'People working together at a desk',
		],
	];
}

function deploybuddy_default_footer_link_columns() {
	return [
		[
			'column_title' => 'Products',
			'links'        => [
				[ 'label' => 'Updates', 'href' => '#features', 'badge' => 'New' ],
				[ 'label' => 'Performance', 'href' => '#features' ],
				[ 'label' => 'Hosting', 'href' => '#hosting' ],
				[ 'label' => 'CMS', 'href' => '#features' ],
				[ 'label' => 'Converts', 'href' => '#use-cases' ],
			],
		],
		[
			'column_title' => 'Quick Links',
			'links'        => [
				[ 'label' => 'Pricing', 'href' => '#get-started' ],
				[ 'label' => 'Switch', 'href' => '#how-it-works' ],
				[ 'label' => 'Startups', 'href' => '#use-cases' ],
				[ 'label' => 'Agencies', 'href' => '#use-cases' ],
				[ 'label' => 'Enterprise', 'href' => '#teams' ],
			],
		],
		[
			'column_title' => 'License',
			'links'        => [
				[ 'label' => 'Privacy', 'href' => '/privacy' ],
				[ 'label' => 'Terms', 'href' => '/terms' ],
				[ 'label' => 'Legal', 'href' => '/legal' ],
				[ 'label' => 'Security', 'href' => '#security' ],
			],
		],
	];
}

function deploybuddy_default_footer_support_links() {
	return [
		[ 'label' => 'Riseo', 'href' => 'https://riseo.com' ],
		[ 'label' => 'Notionhive', 'href' => 'https://notionhive.com' ],
	];
}

function deploybuddy_default_safety_cards() {
	return [
		[
			'slide_title'       => 'Encrypted API & SSH keys',
			'slide_description' => 'DigitalOcean + Cloudflare tokens encrypted at rest. Private keys stored with Laravel encrypted casts; never logged.',
			'slide_image'       => deploybuddy_unsplash( 'photo-1563986768609-322da13575f3', 600, 450 ),
		],
		[
			'slide_title'       => 'Role-based team access',
			'slide_description' => 'Owner, Admin, Developer, and Viewer roles follow least privilege—users get only the access they need.',
			'slide_image'       => deploybuddy_unsplash( 'photo-1522071820081-009f0129c71c', 600, 450 ),
		],
		[
			'slide_title'       => 'Audit logs',
			'slide_description' => 'Every sensitive action recorded with user, IP, and metadata.',
			'slide_image'       => deploybuddy_unsplash( 'photo-1551288049-bebda4e38f71', 600, 450 ),
		],
	];
}

