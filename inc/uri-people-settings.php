<?php

/**
 * Create admin settings menu for the People Tool Plugin
 *
 * @package uri-people-tool
 */

/**
 * Register settings
 */

function uri_people_tool_register_settings()
{

    register_setting(
        'uri_people_tool', // option group - matches settings page slug
        'uri_people_tool_credentials', //option name saved in wp options
        [
            'type' => 'boolean',
            'sanitize_callback' => 'rest_sanitize_boolean',
            'default' => 0,
        ]
    );

    add_settings_section(
        'uri_people_tool_settings_section', // id
        __('Include Credentials Field', 'uri'), // title
        'uri_people_tool_settings_output', //callback for settings output function
        'uri_people_tool' // page
    );

    add_settings_field(
        'uri_people_tool_credentials', // HTML ID attribute
        __('Turn on credentials field', 'uri'), // title
        'uri_people_tool_credentials_field', // callback 
        'uri_people_tool', // page
        'uri_people_tool_settings', //section
        array( // args
            'label_for' => 'uri-people-tool-field-credentials',
            'class' => 'uri_people_tool_row',
        )
    );
}

add_action('admin_init', 'uri_people_tool_register_settings');

/**
 * Add the settings page to the settings menu
 */
function uri_people_tool_settings_page()
{
    add_submenu_page(
        'options-general.php', // parent slug
        __('URI People Tool Settings', 'uri'), // page title
        __('URI People Tool', 'uri'), // menu title
        'manage_options', // capabilities
        'uri-people-tool-settings', // menu slug
        'uri_people_tool_settings_page_html', // callback
    );
}
add_action('admin_menu', 'uri_people_tool_settings_page');

/**
 * Callback to render the HTML of the settings page.
 * renders the HTML on the settings page
 */
function uri_people_tool_settings_page_html()
{
    // check user capabilities
    // on web.uri, we have to leave this pretty loose
    // because web com doesn't have admin privileges.
    if (! current_user_can('manage_options')) {
        echo '<div id="setting-message-denied" class="updated settings-error notice is-dismissible">
<p><strong>You do not have permission to save this form.</strong></p>
<button type="button" class="notice-dismiss"><span class="screen-reader-text">Dismiss this notice.</span></button></div>';
        return;
    }

?>
    <div class="wrap">
        <h1><?php echo esc_html(get_admin_page_title()); ?></h1>

        <form action="options.php?action=save_people_tool" method="post">
            <?php
            // output security fields for the registered setting 'uri_people_tool'
            settings_fields('uri_people_tool');

            // output setting sections and their fields
            do_settings_sections('uri_people_tool');

            // output save settings button
            submit_button('Save Settings');
            ?>
        </form>
    </div>
<?php
}


/**
 * Field callback
 * outputs the field
 * @see add_settings_field()
 */
function uri_people_tool_settings_output($args)
{
    //get the value of the setting we've registered with register_setting() 
    $setting = get_option('uri_people_tool_credentials', false);
    //output the field 

?>
    <p>Display field for non-degree professional credentials and/or licenses.</p>

    <input type="checkbox" class="" name="uri_people_tool_credentials" id="uri-people-tool-credentials" value="1" <?php checked(1, $setting, true); ?> />

<?php

}

/**
 * Save the Settings
 * @param arr field settings
 * @see https://www.advancedcustomfields.com/resources/acf-prepare_field/
 */

function uri_people_tool_save_options($field)
{
    
    $setting = get_option('uri_people_tool_credentials', false);
    if ($setting  === '1') {
        return $field;
    }
    return false;
}


add_filter('acf/prepare_field/name=peoplecredentials', 'uri_people_tool_save_options');
