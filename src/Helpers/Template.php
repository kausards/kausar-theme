<?php

declare(strict_types=1);

namespace MotoGear\Helpers;

/**
 * Class Template
 *
 * Wrapper for WP get_template_part allowing strict variable extraction.
 */
final class Template
{
    /**
     * Render a template part and inject variables cleanly.
     *
     * @param string $slug The slug name for the generic template.
     * @param string|null $name The name of the specialized template.
     * @param array  $args Array of arguments to pass to the template.
     * @return void
     */
    public static function render(string $slug, ?string $name = null, array $args = []): void
    {
        if (!empty($args)) {
            // WP 5.5+ get_template_part supports passing args natively.
            // These will be available in the template file as $args.
            get_template_part('templates/' . $slug, $name, $args);
            return;
        }

        get_template_part('templates/' . $slug, $name);
    }
}
