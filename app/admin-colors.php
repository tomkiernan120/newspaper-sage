<?php

namespace App;

/**
 * Add Theme Colors admin page
 */
add_action('admin_menu', function () {
    add_theme_page(
        'Theme Colors',
        'Theme Colors',
        'edit_theme_options',
        'newspaper-theme-colors',
        __NAMESPACE__ . '\\render_colors_page'
    );
});

/**
 * Register settings
 */
add_action('admin_init', function () {
    register_setting('newspaper_theme_colors', 'newspaper_primary_color', [
        'default' => '#1a1a2e',
        'sanitize_callback' => 'sanitize_hex_color',
    ]);
    
    register_setting('newspaper_theme_colors', 'newspaper_secondary_color', [
        'default' => '#d4af37',
        'sanitize_callback' => 'sanitize_hex_color',
    ]);
    
    register_setting('newspaper_theme_colors', 'newspaper_cream_color', [
        'default' => '#f5f5dc',
        'sanitize_callback' => 'sanitize_hex_color',
    ]);
});

/**
 * Render the colors admin page
 */
function render_colors_page()
{
    if (!current_user_can('edit_theme_options')) {
        return;
    }
    
    // Save notice
    if (isset($_GET['settings-updated'])) {
        add_settings_error('newspaper_theme_colors_messages', 'newspaper_theme_colors_message', 
            'Colors saved successfully! Your changes are now live on the site.', 'updated');
    }
    
    settings_errors('newspaper_theme_colors_messages');
    
    $primary = get_option('newspaper_primary_color', '#1a1a2e');
    $secondary = get_option('newspaper_secondary_color', '#d4af37');
    $cream = get_option('newspaper_cream_color', '#f5f5dc');
    ?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
        
        <form action="options.php" method="post">
            <?php settings_fields('newspaper_theme_colors'); ?>
            
            <table class="form-table" role="presentation">
                <tbody>
                    <tr>
                        <th scope="row">
                            <label for="newspaper_primary_color">Primary Color (Dark)</label>
                        </th>
                        <td>
                            <input type="text" 
                                   id="newspaper_primary_color" 
                                   name="newspaper_primary_color" 
                                   value="<?php echo esc_attr($primary); ?>" 
                                   class="newspaper-color-picker" 
                                   data-default-color="#1a1a2e" />
                            <p class="description">Used for headers, navigation, and dark backgrounds. Default: Deep Navy (#1a1a2e)</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="newspaper_secondary_color">Secondary Color (Accent)</label>
                        </th>
                        <td>
                            <input type="text" 
                                   id="newspaper_secondary_color" 
                                   name="newspaper_secondary_color" 
                                   value="<?php echo esc_attr($secondary); ?>" 
                                   class="newspaper-color-picker" 
                                   data-default-color="#d4af37" />
                            <p class="description">Used for buttons, links, and accents. Default: Art Deco Gold (#d4af37)</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="newspaper_cream_color">Cream Color (Light)</label>
                        </th>
                        <td>
                            <input type="text" 
                                   id="newspaper_cream_color" 
                                   name="newspaper_cream_color" 
                                   value="<?php echo esc_attr($cream); ?>" 
                                   class="newspaper-color-picker" 
                                   data-default-color="#f5f5dc" />
                            <p class="description">Used for light text and backgrounds. Default: Cream (#f5f5dc)</p>
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <h2>Color Presets</h2>
            <div class="newspaper-color-presets" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; margin: 1rem 0 2rem;">
                <button type="button" class="newspaper-preset button" data-primary="#1a1a2e" data-secondary="#d4af37" data-cream="#f5f5dc" style="padding: 1rem; text-align: left; border: 2px solid #ddd;">
                    <strong>Art Deco (Default)</strong><br>
                    <small>Navy & Gold</small><br>
                    <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
                        <span style="width: 30px; height: 30px; background: #1a1a2e; border: 1px solid #999; display: inline-block;"></span>
                        <span style="width: 30px; height: 30px; background: #d4af37; border: 1px solid #999; display: inline-block;"></span>
                        <span style="width: 30px; height: 30px; background: #f5f5dc; border: 1px solid #999; display: inline-block;"></span>
                    </div>
                </button>
                
                <button type="button" class="newspaper-preset button" data-primary="#1B4332" data-secondary="#FFB703" data-cream="#FFF8E7" style="padding: 1rem; text-align: left; border: 2px solid #ddd;">
                    <strong>Forest & Gold</strong><br>
                    <small>Deep Green & Bright Gold</small><br>
                    <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
                        <span style="width: 30px; height: 30px; background: #1B4332; border: 1px solid #999; display: inline-block;"></span>
                        <span style="width: 30px; height: 30px; background: #FFB703; border: 1px solid #999; display: inline-block;"></span>
                        <span style="width: 30px; height: 30px; background: #FFF8E7; border: 1px solid #999; display: inline-block;"></span>
                    </div>
                </button>
                
                <button type="button" class="newspaper-preset button" data-primary="#2C3E50" data-secondary="#E74C3C" data-cream="#FDF6EC" style="padding: 1rem; text-align: left; border: 2px solid #ddd;">
                    <strong>Navy & Coral</strong><br>
                    <small>Deep Blue & Coral</small><br>
                    <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
                        <span style="width: 30px; height: 30px; background: #2C3E50; border: 1px solid #999; display: inline-block;"></span>
                        <span style="width: 30px; height: 30px; background: #E74C3C; border: 1px solid #999; display: inline-block;"></span>
                        <span style="width: 30px; height: 30px; background: #FDF6EC; border: 1px solid #999; display: inline-block;"></span>
                    </div>
                </button>
                
                <button type="button" class="newspaper-preset button" data-primary="#2D3142" data-secondary="#4ECDC4" data-cream="#F7FFF7" style="padding: 1rem; text-align: left; border: 2px solid #ddd;">
                    <strong>Charcoal & Teal</strong><br>
                    <small>Dark Gray & Teal</small><br>
                    <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
                        <span style="width: 30px; height: 30px; background: #2D3142; border: 1px solid #999; display: inline-block;"></span>
                        <span style="width: 30px; height: 30px; background: #4ECDC4; border: 1px solid #999; display: inline-block;"></span>
                        <span style="width: 30px; height: 30px; background: #F7FFF7; border: 1px solid #999; display: inline-block;"></span>
                    </div>
                </button>
                
                <button type="button" class="newspaper-preset button" data-primary="#6C0E23" data-secondary="#FFB703" data-cream="#FFF8E7" style="padding: 1rem; text-align: left; border: 2px solid #ddd;">
                    <strong>Burgundy & Gold</strong><br>
                    <small>Wine Red & Gold</small><br>
                    <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
                        <span style="width: 30px; height: 30px; background: #6C0E23; border: 1px solid #999; display: inline-block;"></span>
                        <span style="width: 30px; height: 30px; background: #FFB703; border: 1px solid #999; display: inline-block;"></span>
                        <span style="width: 30px; height: 30px; background: #FFF8E7; border: 1px solid #999; display: inline-block;"></span>
                    </div>
                </button>
                
                <button type="button" class="newspaper-preset button" data-primary="#264653" data-secondary="#E76F51" data-cream="#F4F1DE" style="padding: 1rem; text-align: left; border: 2px solid #ddd;">
                    <strong>Ocean & Terracotta</strong><br>
                    <small>Deep Teal & Orange</small><br>
                    <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
                        <span style="width: 30px; height: 30px; background: #264653; border: 1px solid #999; display: inline-block;"></span>
                        <span style="width: 30px; height: 30px; background: #E76F51; border: 1px solid #999; display: inline-block;"></span>
                        <span style="width: 30px; height: 30px; background: #F4F1DE; border: 1px solid #999; display: inline-block;"></span>
                    </div>
                </button>
            </div>
            
            <?php submit_button('Save Colors'); ?>
        </form>
        
        <div class="card" style="max-width: 800px; margin-top: 2rem;">
            <h2>How It Works</h2>
            <p>Your color changes take effect immediately when you save them - no rebuild required!</p>
            
            <h3>Steps:</h3>
            <ol>
                <li>Choose colors using the pickers above or select a preset</li>
                <li>Click "Save Colors"</li>
                <li>Refresh your website to see the changes instantly</li>
            </ol>
            
            <p><strong>Tip:</strong> The colors are applied as CSS overrides, so they work instantly without needing to rebuild the theme.</p>
        </div>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        // Initialize WordPress color picker
        $('.newspaper-color-picker').wpColorPicker();
        
        // Handle preset clicks
        $('.newspaper-preset').on('click', function(e) {
            e.preventDefault();
            var primary = $(this).data('primary');
            var secondary = $(this).data('secondary');
            var cream = $(this).data('cream');
            
            $('#newspaper_primary_color').wpColorPicker('color', primary);
            $('#newspaper_secondary_color').wpColorPicker('color', secondary);
            $('#newspaper_cream_color').wpColorPicker('color', cream);
        });
    });
    </script>
    <?php
}

/**
 * Enqueue color picker
 */
add_action('admin_enqueue_scripts', function ($hook) {
    if ('appearance_page_newspaper-theme-colors' !== $hook) {
        return;
    }
    
    wp_enqueue_style('wp-color-picker');
    wp_enqueue_script('wp-color-picker');
});

/**
 * Update theme.json when colors are saved
 */
add_action('update_option_newspaper_primary_color', __NAMESPACE__ . '\\update_theme_json_colors', 10, 2);
add_action('update_option_newspaper_secondary_color', __NAMESPACE__ . '\\update_theme_json_colors', 10, 2);
add_action('update_option_newspaper_cream_color', __NAMESPACE__ . '\\update_theme_json_colors', 10, 2);

function update_theme_json_colors($old_value, $new_value)
{
    $theme_json_path = get_stylesheet_directory() . '/theme.json';
    
    if (!file_exists($theme_json_path)) {
        return;
    }
    
    $theme_json = json_decode(file_get_contents($theme_json_path), true);
    
    if (!$theme_json) {
        return;
    }
    
    $primary = get_option('newspaper_primary_color', '#1a1a2e');
    $secondary = get_option('newspaper_secondary_color', '#d4af37');
    $cream = get_option('newspaper_cream_color', '#f5f5dc');
    
    // Update color palette
    foreach ($theme_json['settings']['color']['palette'] as &$color) {
        if ($color['slug'] === 'primary') {
            $color['color'] = $primary;
        } elseif ($color['slug'] === 'secondary') {
            $color['color'] = $secondary;
        } elseif ($color['slug'] === 'cream') {
            $color['color'] = $cream;
        }
    }
    
    // Update gradients
    foreach ($theme_json['settings']['color']['gradients'] as &$gradient) {
        if ($gradient['slug'] === 'primary-to-secondary') {
            $gradient['gradient'] = "linear-gradient(135deg, {$primary} 0%, {$secondary} 100%)";
        }
    }
    
    // Update duotone
    if (isset($theme_json['settings']['color']['duotone'])) {
        foreach ($theme_json['settings']['color']['duotone'] as &$duotone) {
            if ($duotone['slug'] === 'navy-gold') {
                $duotone['colors'] = [$primary, $secondary];
            }
        }
    }
    
    file_put_contents($theme_json_path, json_encode($theme_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
}

/**
 * Inject custom colors into the site
 */
add_action('wp_head', function () {
    $primary = get_option('newspaper_primary_color', '#1a1a2e');
    $secondary = get_option('newspaper_secondary_color', '#d4af37');
    $cream = get_option('newspaper_cream_color', '#f5f5dc');
    
    // Calculate derived colors
    $charcoal = adjustBrightness($primary, -20);
    $lightGold = adjustBrightness($secondary, 30);
    $accent = adjustBrightness($secondary, -10);
    
    echo '<style id="newspaper-custom-colors">' . "\n";
    echo ':root {' . "\n";
    echo '  --color-primary: ' . esc_attr($primary) . ';' . "\n";
    echo '  --color-secondary: ' . esc_attr($secondary) . ';' . "\n";
    echo '  --color-charcoal: ' . esc_attr($charcoal) . ';' . "\n";
    echo '  --color-cream: ' . esc_attr($cream) . ';' . "\n";
    echo '  --color-light-gold: ' . esc_attr($lightGold) . ';' . "\n";
    echo '  --color-accent: ' . esc_attr($accent) . ';' . "\n";
    echo '}' . "\n";
    
    // Override Tailwind CSS variables
    echo '.bg-primary { background-color: ' . esc_attr($primary) . ' !important; }' . "\n";
    echo '.text-primary { color: ' . esc_attr($primary) . ' !important; }' . "\n";
    echo '.border-primary { border-color: ' . esc_attr($primary) . ' !important; }' . "\n";
    echo '.bg-secondary { background-color: ' . esc_attr($secondary) . ' !important; }' . "\n";
    echo '.text-secondary { color: ' . esc_attr($secondary) . ' !important; }' . "\n";
    echo '.border-secondary { border-color: ' . esc_attr($secondary) . ' !important; }' . "\n";
    echo '.bg-cream { background-color: ' . esc_attr($cream) . ' !important; }' . "\n";
    echo '.text-cream { color: ' . esc_attr($cream) . ' !important; }' . "\n";
    echo '.bg-charcoal { background-color: ' . esc_attr($charcoal) . ' !important; }' . "\n";
    echo '.text-charcoal { color: ' . esc_attr($charcoal) . ' !important; }' . "\n";
    echo '.bg-light-gold { background-color: ' . esc_attr($lightGold) . ' !important; }' . "\n";
    echo '.text-light-gold { color: ' . esc_attr($lightGold) . ' !important; }' . "\n";
    echo '.border-light-gold { border-color: ' . esc_attr($lightGold) . ' !important; }' . "\n";
    
    // Gradients
    echo '.bg-gradient-to-r.from-secondary.via-light-gold.to-secondary {' . "\n";
    echo '  background-image: linear-gradient(to right, ' . esc_attr($secondary) . ', ' . esc_attr($lightGold) . ', ' . esc_attr($secondary) . ') !important;' . "\n";
    echo '}' . "\n";
    
    echo '</style>' . "\n";
}, 100);

/**
 * Helper function to adjust color brightness
 */
function adjustBrightness($hexCode, $adjustPercent) {
    $hexCode = ltrim($hexCode, '#');

    if (strlen($hexCode) == 3) {
        $hexCode = $hexCode[0] . $hexCode[0] . $hexCode[1] . $hexCode[1] . $hexCode[2] . $hexCode[2];
    }

    $hexCode = array_map('hexdec', str_split($hexCode, 2));

    foreach ($hexCode as & $color) {
        $adjustableLimit = $adjustPercent < 0 ? $color : 255 - $color;
        $adjustAmount = ceil($adjustableLimit * $adjustPercent / 100);

        $color = str_pad(dechex($color + $adjustAmount), 2, '0', STR_PAD_LEFT);
    }

    return '#' . implode('', $hexCode);
}
