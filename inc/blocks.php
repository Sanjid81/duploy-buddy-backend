<?php

use Carbon_Fields\Field;
use Carbon_Fields\Block;

defined( 'ABSPATH' ) || exit;

add_action( 'carbon_fields_register_fields', 'headless_register_components' );

/**
 * Custom inserter category so DeployBuddy blocks appear under "Browse all".
 */
add_filter(
	'block_categories_all',
	static function ( $categories ) {
		$exists = array_filter(
			$categories,
			static fn( $cat ) => isset( $cat['slug'] ) && $cat['slug'] === 'deploybuddy'
		);

		if ( $exists ) {
			return $categories;
		}

		return array_merge(
			[
				[
					'slug'  => 'deploybuddy',
					'title' => __( 'DeployBuddy', 'headless' ),
					'icon'  => null,
				],
			],
			$categories
		);
	},
	10,
	1
);

/**
 * Carbon blocks for the headless Next.js landing page.
 * GraphQL: wp-graphql-gutenberg exposes `blocks { name attributesJSON }`.
 */
function headless_register_components() {
	// DeployBuddy Hero
	Block::make( 'deploybuddy-hero', __( 'DeployBuddy Hero', 'headless' ) )
		->set_category( 'deploybuddy', __( 'DeployBuddy', 'headless' ), 'cover-image' )
		->add_fields(
			[
				Field::make( 'text', 'headline_line_1', __( 'Headline line 1', 'headless' ) )
					->set_default_value( 'Manage WordPress' )
					->set_help_text( __( 'First line of the hero title.', 'headless' ) ),
				Field::make( 'text', 'headline_line_2_prefix', __( 'Headline line 2 (before accent)', 'headless' ) )
					->set_default_value( 'servers' ),
				Field::make( 'text', 'headline_line_2_accent', __( 'Headline line 2 (accent, blue)', 'headless' ) )
					->set_default_value( 'without SSH.' ),
				Field::make( 'textarea', 'description', __( 'Description', 'headless' ) )
					->set_default_value( 'Connect DigitalOcean, set up a server, deploy WordPress, manage files, run backups, optimize speed, and monitor uptime—all from one dashboard.' ),
				Field::make( 'text', 'primary_cta_label', __( 'Primary CTA label', 'headless' ) )
					->set_default_value( 'Deploy Now' ),
				Field::make( 'text', 'primary_cta_url', __( 'Primary CTA URL', 'headless' ) )
					->set_default_value( '#get-started' ),
				Field::make( 'text', 'secondary_cta_label', __( 'Secondary CTA label', 'headless' ) )
					->set_default_value( 'View Demo' ),
				Field::make( 'text', 'secondary_cta_url', __( 'Secondary CTA URL', 'headless' ) )
					->set_default_value( '#get-started' ),
				Field::make( 'image', 'hero_image', __( 'Hero image (optional)', 'headless' ) )
					->set_value_type( 'url' ),
			]
		)
		->set_icon( 'welcome-view-site' )
		->set_keywords(
			[
				__( 'DeployBuddy', 'headless' ),
				__( 'Hero', 'headless' ),
				__( 'Homepage', 'headless' ),
			]
		)
		->set_description( __( 'Hero section for the DeployBuddy landing page (headless frontend).', 'headless' ) )
		->set_render_callback( static function () {} );



	// DeployBuddy Trusted Logos
	Block::make( 'deploybuddy-trusted-logos', __( 'DeployBuddy Trusted Logos', 'headless' ) )
		->set_category( 'deploybuddy', __( 'DeployBuddy', 'headless' ), 'images-alt2' )
		->add_fields(
			[
				Field::make( 'text', 'section_label', __( 'Section label', 'headless' ) )
					->set_default_value( 'Trusted by 1000+ Companies of all Sizes' ),
				Field::make( 'complex', 'logos', __( 'Logos', 'headless' ) )
					->set_layout( 'tabbed-horizontal' )
					->add_fields(
						[
							Field::make( 'text', 'name', __( 'Company name (alt text)', 'headless' ) )
								->set_default_value( 'Company' ),
							Field::make( 'image', 'logo', __( 'Logo image', 'headless' ) )
								->set_value_type( 'url' ),
							Field::make( 'text', 'link', __( 'Link URL (optional)', 'headless' ) ),
						]
					)
					->set_default_value( deploybuddy_default_trusted_logos() )
					->set_help_text(
						__( 'Upload a logo image for each row. Until images are set, the frontend shows the built-in SVG marquee.', 'headless' )
					),
			]
		)
		->set_icon( 'images-alt2' )
		->set_keywords(
			[
				__( 'DeployBuddy', 'headless' ),
				__( 'Logos', 'headless' ),
				__( 'Trusted', 'headless' ),
				__( 'Marquee', 'headless' ),
			]
		)
		->set_description( __( 'Trusted-by logo marquee for the DeployBuddy landing page.', 'headless' ) )
		->set_render_callback( static function () {} );




	// DeployBuddy How It Works
	Block::make( 'deploybuddy-how-it-works', __( 'DeployBuddy How It Works', 'headless' ) )
		->set_category( 'deploybuddy', __( 'DeployBuddy', 'headless' ), 'list-view' )
		->add_fields(
			[
				Field::make( 'text', 'headline_line_1', __( 'Headline line 1', 'headless' ) )
					->set_default_value( 'Do token to live WordPress in' ),
				Field::make( 'text', 'headline_line_2', __( 'Headline line 2', 'headless' ) )
					->set_default_value( 'under five minutes.' ),
				Field::make( 'select', 'accent_line_index', __( 'Accent line (blue)', 'headless' ) )
					->add_options(
						[
							'1' => __( 'Line 1', 'headless' ),
							'2' => __( 'Line 2', 'headless' ),
						]
					)
					->set_default_value( '2' ),
				Field::make( 'textarea', 'scroll_hint', __( 'Desktop scroll hint', 'headless' ) )
					->set_default_value(
						"Scroll to explore each step. Pause anytime—we'll continue automatically if you stop."
					),
				Field::make( 'complex', 'steps', __( 'Steps', 'headless' ) )
					->set_layout( 'tabbed-horizontal' )
					->add_fields(
						[
							Field::make( 'text', 'title', __( 'Step title', 'headless' ) )
								->set_default_value( 'Step title' ),
							Field::make( 'textarea', 'description', __( 'Step description', 'headless' ) )
								->set_default_value( 'Describe this step for visitors.' ),
							Field::make( 'image', 'image', __( 'Step image', 'headless' ) )
								->set_value_type( 'url' ),
							Field::make( 'text', 'image_alt', __( 'Image alt text', 'headless' ) )
								->set_default_value( 'Step illustration' ),
							Field::make( 'text', 'title_gap', __( 'Title gap (px, optional)', 'headless' ) )
								->set_help_text(
									__( 'Advanced: left padding tweak for long titles (e.g. 18).', 'headless' )
								),
						]
					)
					->set_default_value( deploybuddy_default_how_it_works_steps() ),
			]
		)
		->set_icon( 'list-view' )
		->set_keywords(
			[
				__( 'DeployBuddy', 'headless' ),
				__( 'How It Works', 'headless' ),
				__( 'How it works', 'headless' ),
				__( 'Steps', 'headless' ),
				__( 'Timeline', 'headless' ),
			]
		)
		->set_description(
			__( 'Timeline / how-it-works section for the DeployBuddy landing page.', 'headless' )
		)
		->set_render_callback( static function () {} );





	// DeployBuddy Features Slider (dual marquee)
	$features_card_fields = [
		Field::make( 'select', 'card_type', __( 'Card type', 'headless' ) )
			->add_options(
				[
					'feature'     => __( 'Feature', 'headless' ),
					'testimonial' => __( 'Testimonial', 'headless' ),
				]
			)
			->set_default_value( 'feature' ),
		Field::make( 'image', 'image', __( 'Image', 'headless' ) )
			->set_value_type( 'url' ),
		Field::make( 'text', 'title', __( 'Title (feature)', 'headless' ) )
			->set_default_value( 'Feature title' ),
		Field::make( 'textarea', 'description', __( 'Description (feature)', 'headless' ) )
			->set_default_value( 'Short feature description for the marquee card.' ),
		Field::make( 'textarea', 'quote', __( 'Quote (testimonial)', 'headless' ) )
			->set_default_value( 'Customer quote about DeployBuddy.' ),
		Field::make( 'text', 'author', __( 'Author (testimonial)', 'headless' ) )
			->set_default_value( 'Customer name' ),
		Field::make( 'text', 'role', __( 'Role (testimonial)', 'headless' ) )
			->set_default_value( 'Job title, Company' ),
	];




	Block::make( 'deploybuddy-features-slider', __( 'DeployBuddy Features Slider', 'headless' ) )
		->set_category( 'deploybuddy', __( 'DeployBuddy', 'headless' ), 'slides' )
		->add_fields(
			[
				Field::make( 'text', 'headline_line_1', __( 'Headline line 1', 'headless' ) )
					->set_default_value( 'Everything you need to run' ),
				Field::make( 'text', 'headline_line_2', __( 'Headline line 2', 'headless' ) )
					->set_default_value( 'WordPress on your own cloud.' ),
				Field::make( 'textarea', 'subheadline', __( 'Subheadline', 'headless' ) )
					->set_default_value(
						'Replace the SSH + FTP + cPanel + spreadsheet stack with one focused control panel.'
					),
				Field::make( 'complex', 'top_cards', __( 'Top marquee cards', 'headless' ) )
					->set_layout( 'tabbed-horizontal' )
					->add_fields( $features_card_fields )
					->set_default_value( deploybuddy_default_features_top_cards() ),
				Field::make( 'complex', 'bottom_cards', __( 'Bottom marquee cards', 'headless' ) )
					->set_layout( 'tabbed-horizontal' )
					->add_fields( $features_card_fields )
					->set_default_value( deploybuddy_default_features_bottom_cards() ),
			]
		)
		->set_icon( 'slides' )
		->set_keywords(
			[
				__( 'DeployBuddy', 'headless' ),
				__( 'Features', 'headless' ),
				__( 'Slider', 'headless' ),
				__( 'Marquee', 'headless' ),
			]
		)
		->set_description(
			__( 'Features + testimonials dual marquee section for the DeployBuddy landing page.', 'headless' )
		)
		->set_render_callback( static function () {} );





	// DeployBuddy Safety Carousel
	Block::make( 'deploybuddy-safety-carousel', __( 'DeployBuddy Safety Carousel', 'headless' ) )
		->set_category( 'deploybuddy', __( 'DeployBuddy', 'headless' ), 'lock' )
		->add_fields(
			[
				Field::make( 'text', 'headline', __( 'Headline', 'headless' ) )
					->set_default_value( 'Built with control and safety in mind.' ),
				Field::make( 'textarea', 'intro_text', __( 'Intro text (beside headline)', 'headless' ) )
					->set_default_value(
						'You stay in control of your servers. DeployBuddy helps you manage them safely.'
					),
				Field::make( 'text', 'slide_hint', __( 'Slide progress hint', 'headless' ) )
					->set_default_value( 'Swipe or scroll to explore' ),
				Field::make( 'complex', 'slides', __( 'Safety slides', 'headless' ) )
					->set_classes( 'deploybuddy-cf-complex-editable' )
					->add_fields(
						[
							Field::make( 'text', 'slide_title', __( 'Title', 'headless' ) ),
							Field::make( 'textarea', 'slide_description', __( 'Description', 'headless' ) ),
							Field::make( 'image', 'slide_image', __( 'Image', 'headless' ) )
								->set_value_type( 'url' )
								->set_help_text( __( 'Mockup or photo for this slide.', 'headless' ) ),
						]
					)
					->set_layout( 'grid' )
					->set_header_template( '<%- slide_title || "New slide" %>' )
					->set_min( 0 )
					->set_help_text(
						__( 'Use + to add a slide, trash icon to remove. Click a row to expand and edit.', 'headless' )
					)
					->set_default_value( deploybuddy_default_safety_cards() ),
			]
		)
		->set_icon( 'lock' )
		->set_keywords(
			[
				'DeployBuddy',
				'DeployBuddy Safety Carousel',
				'Safety Carousel',
				'Safety',
				'Security',
				'Carousel',
				'deploybuddy-safety-carousel',
			]
		)
		->set_description(
			__( 'Horizontal safety / security carousel for the DeployBuddy landing page.', 'headless' )
		)
		->set_render_callback( static function () {} );

	$comparison_cell_options = [
		'average' => __( 'Average', 'headless' ),
		'high'    => __( 'High', 'headless' ),
	];

	// DeployBuddy Deep Control (hosting comparison table)
	Block::make( 'deploybuddy-deep-control', __( 'DeployBuddy Deep Control', 'headless' ) )
		->set_category( 'deploybuddy', __( 'DeployBuddy', 'headless' ), 'editor-table' )
		->add_fields(
			[
				Field::make( 'text', 'headline_line_1', __( 'Headline line 1', 'headless' ) )
					->set_default_value( 'Managed hosting simplicity' ),
				Field::make( 'text', 'headline_line_2', __( 'Headline line 2', 'headless' ) )
					->set_default_value( 'VPS-level control' ),
				Field::make( 'select', 'accent_line_index', __( 'Accent line (blue)', 'headless' ) )
					->add_options(
						[
							'1' => __( 'Line 1', 'headless' ),
							'2' => __( 'Line 2', 'headless' ),
						]
					)
					->set_default_value( '2' ),
				Field::make( 'textarea', 'intro_text', __( 'Intro text', 'headless' ) )
					->set_default_value(
						'You stay in control of your servers. DeployBuddy helps you manage them safely.'
					),
				Field::make( 'separator', 'table_headers_sep', __( 'Table column headers', 'headless' ) ),
				Field::make( 'text', 'col_capability', __( 'Capability column', 'headless' ) )
					->set_default_value( 'Capability' ),
				Field::make( 'text', 'col_vps', __( 'VPS column', 'headless' ) )
					->set_default_value( 'Traditional VPS' ),
				Field::make( 'text', 'col_wp_hosting', __( 'Managed WP column', 'headless' ) )
					->set_default_value( 'Managed WP Hosting' ),
				Field::make( 'text', 'col_deploybuddy', __( 'DeployBuddy column', 'headless' ) )
					->set_default_value( 'DeployBuddy' ),
				Field::make( 'complex', 'rows', __( 'Comparison rows', 'headless' ) )
					->set_classes( 'deploybuddy-cf-complex-editable' )
					->add_fields(
						[
							Field::make( 'text', 'capability', __( 'Capability', 'headless' ) ),
							Field::make( 'select', 'vps', __( 'Traditional VPS', 'headless' ) )
								->add_options( $comparison_cell_options )
								->set_default_value( 'average' ),
							Field::make( 'select', 'wp_hosting', __( 'Managed WP Hosting', 'headless' ) )
								->add_options( $comparison_cell_options )
								->set_default_value( 'average' ),
							Field::make( 'select', 'deploy_buddy', __( 'DeployBuddy', 'headless' ) )
								->add_options( $comparison_cell_options )
								->set_default_value( 'high' ),
						]
					)
					->set_layout( 'grid' )
					->set_header_template( '<%- capability || "Row" %>' )
					->set_min( 0 )
					->set_help_text(
						__( 'Use + to add rows, trash to remove. Expand a row to edit.', 'headless' )
					)
					->set_default_value( deploybuddy_default_deep_control_rows() ),
			]
		)
		->set_icon( 'editor-table' )
		->set_keywords(
			[
				'DeployBuddy',
				'Deep Control',
				'Comparison',
				'Hosting',
				'Table',
				'deploybuddy-deep-control',
			]
		)
		->set_description(
			__( 'Hosting capability comparison table (VPS vs managed WP vs DeployBuddy).', 'headless' )
		)
		->set_render_callback( static function () {} );

	// DeployBuddy Teams Pin

	Block::make( 'deploybuddy-teams-pin', __( 'DeployBuddy Teams Pin', 'headless' ) )
		->set_category( 'deploybuddy', __( 'DeployBuddy', 'headless' ), 'groups' )
		->add_fields(
			[
				Field::make( 'text', 'header_line_1', __( 'Header line 1', 'headless' ) )
					->set_default_value( 'Designed for teams thattttttt' ),
				Field::make( 'text', 'header_line_2', __( 'Header line 2', 'headless' ) )
					->set_default_value( 'deliver WordPress projects.' ),
				Field::make( 'textarea', 'header_intro', __( 'Header intro (right column)', 'headless' ) )
					->set_default_value(
						'Optimize site speed, manage files in the browser, and restore backups—everything your team needs to ship WordPress projects from one dashboard.'
					),
				Field::make( 'separator', 'card1_sep', __( 'Card 1 — Performance', 'headless' ) ),
				Field::make( 'text', 'card1_title', __( 'Card 1 title', 'headless' ) )
					->set_default_value( 'Fix common speed issues with one click.' ),
				Field::make( 'textarea', 'card1_description', __( 'Card 1 description', 'headless' ) )
					->set_default_value(
						'Run a performance analysis, review recommendations, take a backup, apply the safe optimizations, then compare the before/after PageSpeed score side-by-side.'
					),
				Field::make( 'image', 'card1_image', __( 'Card 1 visual image', 'headless' ) )
					->set_value_type( 'url' )
					->set_help_text( __( 'Full mockup/screenshot for the performance card.', 'headless' ) ),
				Field::make( 'separator', 'card2_left_sep', __( 'Card 2 — Left panel', 'headless' ) ),
				Field::make( 'text', 'card2_left_title', __( 'Left panel title', 'headless' ) )
					->set_default_value( 'Stop switching between FTP, SSH, and hosting panels.' ),
				Field::make( 'textarea', 'card2_left_description', __( 'Left panel description', 'headless' ) )
					->set_default_value(
						"Edit files, upload assets, view logs, and run WP-CLI from each site's dashboard. Access server-level and per-site container shells, all session-logged."
					),
				Field::make( 'image', 'card2_left_image', __( 'Left panel visual image', 'headless' ) )
					->set_value_type( 'url' )
					->set_help_text( __( 'Full mockup/screenshot for the file manager card.', 'headless' ) ),
				Field::make( 'separator', 'card2_right_sep', __( 'Card 2 — Right panel', 'headless' ) ),
				Field::make( 'text', 'card2_right_title', __( 'Right panel title', 'headless' ) )
					->set_default_value( 'Backups that are easy to trust.' ),
				Field::make( 'textarea', 'card2_right_description', __( 'Right panel description', 'headless' ) )
					->set_default_value(
						'Create local or remote backups, schedule recurring runs, restore in one click, and keep an honest backup history for every project.'
					),
				Field::make( 'image', 'card2_right_image', __( 'Right panel visual image', 'headless' ) )
					->set_value_type( 'url' )
					->set_help_text( __( 'Full mockup/screenshot for the backups card.', 'headless' ) ),
			]
		)
		->set_icon( 'groups' )
		->set_keywords(
			[
				__( 'DeployBuddy', 'headless' ),
				__( 'Teams', 'headless' ),
				__( 'Pin', 'headless' ),
				__( 'Performance', 'headless' ),
			]
		)
		->set_description(
			__( 'Pinned scroll section (performance, file manager, backups) for the DeployBuddy landing page.', 'headless' )
		)
		->set_render_callback( 'deploybuddy_teams_pin_block_preview' );

	// DeployBuddy Team Carousel
	Block::make( 'deploybuddy-team-carousel', __( 'DeployBuddy Team Carousel', 'headless' ) )
		->set_category( 'deploybuddy', __( 'DeployBuddy', 'headless' ), 'images-alt' )
		->add_fields(
			[
				Field::make( 'image', 'background_image', __( 'Section background', 'headless' ) )
					->set_value_type( 'url' )
					->set_help_text( __( 'Full-bleed textured background (950px stage).', 'headless' ) ),
				Field::make( 'complex', 'slides', __( 'Carousel slides', 'headless' ) )
					->set_classes( 'deploybuddy-cf-complex-editable' )
					->add_fields(
						[
							Field::make( 'text', 'heading', __( 'Heading', 'headless' ) ),
							Field::make( 'textarea', 'description', __( 'Description', 'headless' ) ),
							Field::make( 'image', 'panel_image', __( 'Panel image (right)', 'headless' ) )
								->set_value_type( 'url' )
								->set_help_text( __( 'Dashboard mockup shown on the right.', 'headless' ) ),
							Field::make( 'text', 'panel_alt', __( 'Panel image alt text', 'headless' ) )
								->set_default_value( 'DeployBuddy dashboard preview' ),
						]
					)
					->set_layout( 'grid' )
					->set_header_template( '<%- heading || "Slide" %>' )
					->set_min( 1 )
					->set_help_text(
						__( 'Use + to add slides, trash to remove. Segmented bar below matches slide count.', 'headless' )
					)
					->set_default_value( deploybuddy_default_team_carousel_slides() ),
			]
		)
		->set_icon( 'images-alt' )
		->set_keywords(
			[
				'DeployBuddy',
				'DeployBuddy Team Carousel',
				'Team Carousel',
				'TeamCarouselSection',
				'Team Carousel Section',
				'Teams',
				'Carousel',
				'Build for Different Type of Team',
				'deploybuddy-team-carousel',
				'carbon-fields/deploybuddy-team-carousel',
			]
		)
		->set_description(
			__( 'Dark team carousel with right panel image and segmented progress (no scrollbar).', 'headless' )
		)
		->set_render_callback( static function () {} );




	// DeployBuddy Get Started (CTA footer section)
	Block::make( 'deploybuddy-get-started', __( 'DeployBuddy Get Started', 'headless' ) )
		->set_category( 'deploybuddy', __( 'DeployBuddy', 'headless' ), 'megaphone' )
		->add_fields(
			[
				Field::make( 'text', 'headline_line_1', __( 'Headline line 1', 'headless' ) )
					->set_default_value( 'Ready to manage' ),
				Field::make( 'text', 'headline_line_2', __( 'Headline line 2', 'headless' ) )
					->set_default_value( 'WordPress servers?' ),
				Field::make( 'textarea', 'description', __( 'Description', 'headless' ) )
					->set_default_value(
						'Connect DigitalOcean, launch your first server, and run every WordPress site on it from one dashboard.'
					),
				Field::make( 'image', 'background_image', __( 'Background image', 'headless' ) )
					->set_value_type( 'url' )
					->set_help_text( __( 'Full-bleed background behind the CTA section.', 'headless' ) ),
				Field::make( 'text', 'primary_cta_label', __( 'Primary CTA label', 'headless' ) )
					->set_default_value( 'Deploy Now' ),
				Field::make( 'text', 'primary_cta_url', __( 'Primary CTA URL', 'headless' ) )
					->set_default_value( '#get-started' ),
				Field::make( 'text', 'secondary_cta_label', __( 'Secondary CTA label', 'headless' ) )
					->set_default_value( 'View Demo' ),
				Field::make( 'text', 'secondary_cta_url', __( 'Secondary CTA URL', 'headless' ) )
					->set_default_value( '#get-started' ),
			]
		)
		->set_icon( 'megaphone' )
		->set_keywords(
			[
				__( 'DeployBuddy', 'headless' ),
				__( 'Get Started', 'headless' ),
				__( 'CTA', 'headless' ),
				__( 'Newsletter', 'headless' ),
			]
		)
		->set_description(
			__( 'Bottom CTA section with headline, description, and action buttons.', 'headless' )
		)
		->set_render_callback( static function () {} );
}
