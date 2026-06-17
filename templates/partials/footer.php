<?php
/**
 * Partial: Main Footer Layout
 *
 * @package MotoGear
 */
?>
<div class="bg-dark text-white pt-16 pb-8 mt-12 border-t-4 border-primary">
    <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
        <!-- Brand Info -->
        <div class="md:col-span-1">
            <h3 class="text-2xl font-display font-bold mb-4 tracking-tight uppercase text-white">
                <?php echo esc_html(get_bloginfo('name')); ?>
            </h3>
            <p class="text-gray-400 text-sm mb-6 leading-relaxed">
                <?php echo esc_html(get_bloginfo('description') ?: 'বাংলাদেশের সবচেয়ে বড় প্রিমিয়াম রাইডিং গিয়ার শপ। অরিজিনাল প্রোডাক্টের গ্যারান্টি।'); ?>
            </p>
            <!-- Social Icons -->
            <div class="flex gap-4">
                <a href="#" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition-colors text-white" title="Facebook">FB</a>
                <a href="#" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition-colors text-white" title="Instagram">IG</a>
                <a href="#" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-primary transition-colors text-white" title="YouTube">YT</a>
            </div>
        </div>

        <!-- Quick Links -->
        <div>
            <h4 class="font-bold font-heading text-lg mb-4 text-white uppercase"><?php esc_html_e('শপ (Shop)', 'motogear'); ?></h4>
            <?php
            if (has_nav_menu('footer-1')) {
                wp_nav_menu([
                    'theme_location' => 'footer-1',
                    'container'      => false,
                    'menu_class'     => 'flex flex-col gap-2 text-sm text-gray-400',
                ]);
            } else {
                echo '<p class="text-sm text-gray-500">Please assign "Footer 1" menu.</p>';
            }
            ?>
        </div>

        <!-- Support Links -->
        <div>
            <h4 class="font-bold font-heading text-lg mb-4 text-white uppercase"><?php esc_html_e('সাপোর্ট (Support)', 'motogear'); ?></h4>
            <?php
            if (has_nav_menu('footer-2')) {
                wp_nav_menu([
                    'theme_location' => 'footer-2',
                    'container'      => false,
                    'menu_class'     => 'flex flex-col gap-2 text-sm text-gray-400',
                ]);
            } else {
                echo '<p class="text-sm text-gray-500">Please assign "Footer 2" menu.</p>';
            }
            ?>
        </div>

        <!-- Contact Info -->
        <div>
            <h4 class="font-bold font-heading text-lg mb-4 text-white uppercase"><?php esc_html_e('যোগাযোগ (Contact)', 'motogear'); ?></h4>
            <ul class="flex flex-col gap-3 text-sm text-gray-400">
                <li class="flex items-start gap-2">
                    <span class="text-primary mt-1">📞</span>
                    <span><strong class="block text-white mb-1">ফোন:</strong> ০১৭XX-XXXXXX<br>সকাল ১০টা - রাত ১০টা</span>
                </li>
                <li class="flex items-center gap-2">
                    <span class="text-whatsapp">💬</span>
                    <span>WhatsApp Support</span>
                </li>
                <li class="flex items-start gap-2">
                    <span class="text-primary mt-1">📍</span>
                    <span><strong class="block text-white mb-1">অফিস:</strong> ঢাকা, বাংলাদেশ</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Security & Copyright -->
    <div class="container mx-auto px-4 pt-8 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-4">
        <p class="text-xs text-gray-500 text-center md:text-left">
            &copy; <?php echo esc_html(date('Y')); ?> <?php echo esc_html(get_bloginfo('name')); ?>. All rights reserved.
        </p>
        <div class="flex items-center gap-2">
            <span class="bg-white/10 text-white px-3 py-1 rounded text-xs font-bold border border-white/5 opacity-70 hover:opacity-100 transition-opacity">bKash</span>
            <span class="bg-white/10 text-white px-3 py-1 rounded text-xs font-bold border border-white/5 opacity-70 hover:opacity-100 transition-opacity">Nagad</span>
            <span class="bg-white/10 text-white px-3 py-1 rounded text-xs font-bold border border-white/5 opacity-70 hover:opacity-100 transition-opacity">Rocket</span>
            <span class="bg-white/10 text-white px-3 py-1 rounded text-xs font-bold border border-white/5 opacity-70 hover:opacity-100 transition-opacity">COD</span>
        </div>
    </div>
</div>
