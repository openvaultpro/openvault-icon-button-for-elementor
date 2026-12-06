<?php
/**
 * Icon Button: Elementor's atomic Button with an icon slot and motion presets.
 *
 * Colours, typography, padding, radius, border and states (hover, focus) stay in
 * Elementor's own Style tab: the widget only adds what that tab cannot express,
 * the icon and the effects. The effects take their colour from the button text
 * (currentColor) unless an effect colour is set.
 */

namespace OpenVault\IconButton;

use Elementor\Modules\AtomicWidgets\Controls\Section;
use Elementor\Modules\AtomicWidgets\Controls\Types\Inline_Editing_Control;
use Elementor\Modules\AtomicWidgets\Controls\Types\Link_Control;
use Elementor\Modules\AtomicWidgets\Controls\Types\Number_Control;
use Elementor\Modules\AtomicWidgets\Controls\Types\Select_Control;
use Elementor\Modules\AtomicWidgets\Controls\Types\Svg_Control;
use Elementor\Modules\AtomicWidgets\Controls\Types\Text_Control;
use Elementor\Modules\AtomicWidgets\Elements\Base\Atomic_Widget_Base;
use Elementor\Modules\AtomicWidgets\Elements\Base\Has_Template;
use Elementor\Modules\AtomicWidgets\Elements\Base\Html_Tag_Computer;
use Elementor\Modules\AtomicWidgets\Module as Atomic_Widgets_Module;
use Elementor\Modules\AtomicWidgets\PropTypes\Attributes_Prop_Type;
use Elementor\Modules\AtomicWidgets\PropTypes\Background_Prop_Type;
use Elementor\Modules\AtomicWidgets\PropTypes\Classes_Prop_Type;
use Elementor\Modules\AtomicWidgets\PropTypes\Color_Prop_Type;
use Elementor\Modules\AtomicWidgets\PropTypes\Dimensions_Prop_Type;
use Elementor\Modules\AtomicWidgets\PropTypes\Escaped_Html_Prop_Type;
use Elementor\Modules\AtomicWidgets\PropTypes\Icon_Prop_Type;
use Elementor\Modules\AtomicWidgets\PropTypes\Link_Prop_Type;
use Elementor\Modules\AtomicWidgets\PropTypes\Primitives\Number_Prop_Type;
use Elementor\Modules\AtomicWidgets\PropTypes\Primitives\String_Prop_Type;
use Elementor\Modules\AtomicWidgets\PropTypes\Size_Prop_Type;
use Elementor\Modules\AtomicWidgets\PropTypes\Svg_Src_Prop_Type;
use Elementor\Modules\AtomicWidgets\PropTypes\Union_Prop_Type;
use Elementor\Modules\AtomicWidgets\Styles\Style_Definition;
use Elementor\Modules\AtomicWidgets\Styles\Style_Variant;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Icon_Button_Widget extends Atomic_Widget_Base {
	use Has_Template;

	/** Effects that need the pointer script. The rest are pure CSS. */
	const POINTER_EFFECTS = array( 'magnetic', 'spotlight', 'ripple' );

	public static function get_element_type(): string {
		// Stored in every page that uses the widget: renaming it would break them.
		return 'ov-icon-button';
	}

	public function get_title() {
		return esc_html__( 'Icon Button', 'openvault-icon-button-for-elementor' );
	}

	public function get_keywords() {
		return array( 'button', 'icon', 'cta', 'link', 'arrow', 'animated', 'effect', 'atomic', 'openvault' );
	}

	public function get_categories(): array {
		// In the OpenVault tab and next to Elementor's own Button.
		return array( 'openvault', 'v4-elements' );
	}

	public function get_icon() {
		return 'eicon-button';
	}

	public static function get_computed_html_tag( array $settings ): string {
		return Html_Tag_Computer::compute( $settings, 'button' );
	}

	private static function effects(): array {
		return array(
			'none'      => __( 'None', 'openvault-icon-button-for-elementor' ),
			'shine'     => __( 'Shine sweep', 'openvault-icon-button-for-elementor' ),
			'fill'      => __( 'Fill slide', 'openvault-icon-button-for-elementor' ),
			'glow'      => __( 'Glow', 'openvault-icon-button-for-elementor' ),
			'lift'      => __( 'Lift', 'openvault-icon-button-for-elementor' ),
			'border'    => __( 'Flowing border', 'openvault-icon-button-for-elementor' ),
			'pulse'     => __( 'Pulse (attention)', 'openvault-icon-button-for-elementor' ),
			'spotlight' => __( 'Spotlight (follows pointer)', 'openvault-icon-button-for-elementor' ),
			'magnetic'  => __( 'Magnetic', 'openvault-icon-button-for-elementor' ),
			'ripple'    => __( 'Click ripple', 'openvault-icon-button-for-elementor' ),
		);
	}

	private static function icon_motions(): array {
		return array(
			'none'   => __( 'None', 'openvault-icon-button-for-elementor' ),
			'slide'  => __( 'Nudge', 'openvault-icon-button-for-elementor' ),
			'swap'   => __( 'Slide through', 'openvault-icon-button-for-elementor' ),
			'reveal' => __( 'Reveal on hover', 'openvault-icon-button-for-elementor' ),
			'spin'   => __( 'Spin', 'openvault-icon-button-for-elementor' ),
			'bounce' => __( 'Bounce', 'openvault-icon-button-for-elementor' ),
			'wiggle' => __( 'Wiggle', 'openvault-icon-button-for-elementor' ),
		);
	}

	private static function options( array $map ): array {
		$out = array();
		foreach ( $map as $value => $label ) {
			$out[] = array(
				'value' => $value,
				'label' => $label,
			);
		}
		return $out;
	}

	protected static function define_props_schema(): array {
		return array(
			'classes'       => Classes_Prop_Type::make()->default( array() ),
			'text'          => Escaped_Html_Prop_Type::make()
				->default( __( 'Get started', 'openvault-icon-button-for-elementor' ) )
				->description( 'The text displayed on the button.' ),
			'icon'          => Union_Prop_Type::create_from(
				Svg_Src_Prop_Type::make()->default_url( plugins_url( 'assets/arrow.svg', OPENVAULT_ICON_BUTTON_FILE ) )
			)->add_prop_type( Icon_Prop_Type::make() ),
			'icon_position' => String_Prop_Type::make()->enum( array( 'after', 'before' ) )->default( 'after' ),
			'icon_size'     => Number_Prop_Type::make()->default( 110 ),
			'icon_motion'   => String_Prop_Type::make()->enum( array_keys( self::icon_motions() ) )->default( 'slide' ),
			'effect'        => String_Prop_Type::make()->enum( array_keys( self::effects() ) )->default( 'shine' ),
			// Only a hex colour reaches the inline style: nothing else can be injected there.
			'effect_color'  => String_Prop_Type::make()->regex( '/^(#[0-9a-fA-F]{3,8})?$/' )->default( '' ),
			'link'          => Link_Prop_Type::make(),
			'tag'           => String_Prop_Type::make()->default( 'button' ),
			'attributes'    => Attributes_Prop_Type::make(),
		);
	}

	protected function define_atomic_controls(): array {
		$icon_control = Svg_Control::bind_to( 'icon' )
			->set_label( __( 'Icon', 'openvault-icon-button-for-elementor' ) );
		// Elementor 4.4 dropped set_show_icon_library(); older 4.x still needs it.
		if ( method_exists( $icon_control, 'set_show_icon_library' ) ) {
			$icon_control->set_show_icon_library( Atomic_Widgets_Module::is_svg_library_active() );
		}

		return array(
			Section::make()
				->set_label( __( 'Content', 'openvault-icon-button-for-elementor' ) )
				->set_id( 'content' )
				->set_items(
					array(
						Inline_Editing_Control::bind_to( 'text' )
							->set_placeholder( __( 'Type your button text here', 'openvault-icon-button-for-elementor' ) )
							->set_label( __( 'Button text', 'openvault-icon-button-for-elementor' ) ),
						$icon_control,
						Select_Control::bind_to( 'icon_position' )
							->set_label( __( 'Icon position', 'openvault-icon-button-for-elementor' ) )
							->set_options(
								self::options(
									array(
										'after'  => __( 'After the text', 'openvault-icon-button-for-elementor' ),
										'before' => __( 'Before the text', 'openvault-icon-button-for-elementor' ),
									)
								)
							),
						Number_Control::bind_to( 'icon_size' )
							->set_label( __( 'Icon size (% of the text)', 'openvault-icon-button-for-elementor' ) )
							->set_min( 50 )
							->set_max( 400 )
							->set_step( 5 ),
					)
				),
			Section::make()
				->set_label( __( 'Effects', 'openvault-icon-button-for-elementor' ) )
				->set_id( 'effects' )
				->set_items(
					array(
						Select_Control::bind_to( 'effect' )
							->set_label( __( 'Button effect', 'openvault-icon-button-for-elementor' ) )
							->set_options( self::options( self::effects() ) ),
						Select_Control::bind_to( 'icon_motion' )
							->set_label( __( 'Icon animation on hover', 'openvault-icon-button-for-elementor' ) )
							->set_options( self::options( self::icon_motions() ) ),
						Text_Control::bind_to( 'effect_color' )
							->set_label( __( 'Effect colour (hex, optional)', 'openvault-icon-button-for-elementor' ) )
							->set_placeholder( '#c8ff3e' ),
					)
				),
			Section::make()
				->set_label( __( 'Settings', 'openvault-icon-button-for-elementor' ) )
				->set_id( 'settings' )
				->set_items(
					array(
						Link_Control::bind_to( 'link' )
							->set_placeholder( __( 'Type or paste your URL', 'openvault-icon-button-for-elementor' ) )
							->set_label( __( 'Link', 'openvault-icon-button-for-elementor' ) ),
						Text_Control::bind_to( '_cssid' )
							->set_label( __( 'ID', 'openvault-icon-button-for-elementor' ) )
							->set_meta( $this->get_css_id_control_meta() ),
					)
				),
		);
	}

	/** Same defaults as Elementor's Button, as a flex row so the icon aligns. All editable in the Style tab. */
	protected function define_base_styles(): array {
		$px = static function ( $n ) {
			return Size_Prop_Type::generate(
				array(
					'size' => $n,
					'unit' => 'px',
				)
			);
		};

		return array(
			'base' => Style_Definition::make()
				->add_variant(
					Style_Variant::make()
						->add_prop( 'background', Background_Prop_Type::generate( array( 'color' => Color_Prop_Type::generate( '#375EFB' ) ) ) )
						->add_prop( 'color', Color_Prop_Type::generate( '#ffffff' ) )
						->add_prop( 'display', String_Prop_Type::generate( 'inline-flex' ) )
						->add_prop( 'align-items', String_Prop_Type::generate( 'center' ) )
						->add_prop( 'justify-content', String_Prop_Type::generate( 'center' ) )
						->add_prop( 'gap', $px( 10 ) )
						->add_prop(
							'padding',
							Dimensions_Prop_Type::generate(
								array(
									'block-start'  => $px( 12 ),
									'inline-end'   => $px( 24 ),
									'block-end'    => $px( 12 ),
									'inline-start' => $px( 24 ),
								)
							)
						)
						->add_prop( 'border-radius', $px( 10 ) )
						->add_prop( 'font-weight', String_Prop_Type::generate( '600' ) )
						->add_prop( 'border-width', $px( 0 ) )
						->add_prop( 'text-align', String_Prop_Type::generate( 'center' ) )
				),
		);
	}

	public function get_style_depends(): array {
		return array( 'openvault-icon-button' );
	}

	/** The script only loads on pages where a button uses a pointer effect. */
	public function get_script_depends(): array {
		// Elementor also asks the widget type itself (editor preview), which has no settings to read.
		if ( ! $this->get_id() ) {
			return array( 'openvault-icon-button' );
		}
		try {
			$settings = $this->get_atomic_settings();
		} catch ( \Throwable $e ) {
			return array( 'openvault-icon-button' );
		}
		return in_array( $settings['effect'] ?? '', self::POINTER_EFFECTS, true ) ? array( 'openvault-icon-button' ) : array();
	}

	protected function get_templates(): array {
		return array(
			'openvault/icon-button' => dirname( __DIR__ ) . '/templates/icon-button.html.twig',
		);
	}

	public function render_markdown(): string {
		$settings = $this->get_atomic_settings();
		$text     = wp_strip_all_tags( $settings['text'] ?? '' );
		if ( '' === $text ) {
			return '';
		}
		return empty( $settings['link']['href'] ) ? '**' . $text . '**' : '[' . $text . '](' . esc_url( $settings['link']['href'] ) . ')';
	}
}
