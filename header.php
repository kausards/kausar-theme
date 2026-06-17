<?php
/**
 * Header template.
 *
 * @package MotoGear
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="light">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <!-- Google Fonts for Bangla (Hind Siliguri) & English (DM Sans, Barlow Condensed) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&family=DM+Sans:ital,opsz,wght@0,9..40,400..800;1,9..40,400..800&family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN for dev (Should be compiled in production) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#FF6B00',
                        'primary-dark': '#D95A00',
                        dark: '#0F1117',
                        'dark-soft': '#1C2030',
                        success: '#16A34A',
                    },
                    fontFamily: {
                        display: ['"Barlow Condensed"', 'sans-serif'],
                        heading: ['"DM Sans"', '"Hind Siliguri"', 'sans-serif'],
                        sans: ['"Hind Siliguri"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <header id="masthead" class="site-header">
        <?php MotoGear\Helpers\Template::render('partials', 'header'); ?>
    </header>

    <main id="primary" class="site-main">
