<?php

declare(strict_types=1);

namespace MotoGear\Modules\Elementor\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Class HeroBannerWidget
 *
 * Provides a dynamic Hero Banner widget for the homepage.
 */
class HeroBannerWidget extends Widget_Base
{
    public function get_name(): string
    {
        return 'motogear_hero_banner';
    }

    public function get_title(): string
    {
        return esc_html__('MG Hero Banner', 'motogear');
    }

    public function get_icon(): string
    {
        return 'eicon-image-rollover';
    }

    public function get_categories(): array
    {
        return ['general'];
    }

    protected function register_controls(): void
    {
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Content', 'motogear'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'title',
            [
                'label'       => esc_html__('Title', 'motogear'),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__('জনপ্রিয় হেলমেট কালেকশন', 'motogear'),
                'placeholder' => esc_html__('Enter title', 'motogear'),
            ]
        );

        $this->add_control(
            'subtitle',
            [
                'label'       => esc_html__('Subtitle', 'motogear'),
                'type'        => Controls_Manager::TEXTAREA,
                'default'     => esc_html__('নিরাপত্তা এবং স্টাইল, দুটোই একসাথে। আমাদের লেটেস্ট বাইক গিয়ার এক্সপ্লোর করুন।', 'motogear'),
                'placeholder' => esc_html__('Enter subtitle', 'motogear'),
            ]
        );

        $this->add_control(
            'btn_text',
            [
                'label'   => esc_html__('Button Text', 'motogear'),
                'type'    => Controls_Manager::TEXT,
                'default' => esc_html__('Shop Now', 'motogear'),
            ]
        );
        
        $this->add_control(
            'btn_link',
            [
                'label'   => esc_html__('Button Link', 'motogear'),
                'type'    => Controls_Manager::URL,
                'default' => [
                    'url' => '#',
                    'is_external' => false,
                    'nofollow' => false,
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render(): void
    {
        $settings = $this->get_settings_for_display();
        
        $title = !empty($settings['title']) ? $settings['title'] : '';
        $subtitle = !empty($settings['subtitle']) ? $settings['subtitle'] : '';
        $btn_text = !empty($settings['btn_text']) ? $settings['btn_text'] : '';
        $btn_link = !empty($settings['btn_link']['url']) ? $settings['btn_link']['url'] : '';
        $target = $settings['btn_link']['is_external'] ? 'target="_blank"' : '';
        $nofollow = $settings['btn_link']['nofollow'] ? 'rel="nofollow"' : '';
        ?>
        <div class="motogear-hero text-center mb-12 py-10 bg-gray-50 rounded-2xl border border-gray-100 px-4">
            <h1 class="text-4xl md:text-5xl font-heading font-bold text-dark mb-4"><?php echo esc_html($title); ?></h1>
            
            <?php if ($subtitle) : ?>
                <p class="text-gray-500 max-w-2xl mx-auto mb-8 text-sm md:text-base leading-relaxed bangla-text">
                    <?php echo esc_html($subtitle); ?>
                </p>
            <?php endif; ?>
            
            <?php if ($btn_text && $btn_link) : ?>
                <a href="<?php echo esc_url($btn_link); ?>" <?php echo $target; ?> <?php echo $nofollow; ?> class="btn-primary inline-block min-w-[200px]">
                    <?php echo esc_html($btn_text); ?>
                </a>
            <?php endif; ?>
        </div>
        <?php
    }
}
