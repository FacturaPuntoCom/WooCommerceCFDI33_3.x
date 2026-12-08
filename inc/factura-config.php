<?php

class FacturaConfig {

    static $api_mode   = '';
    static $apiUrl      = '';
    static $apiKey      = '';
	static $apiSecret   = '';
	static $serie       = '';
	static $dayOff      = '';
    static $title       = '';
    static $description = '';
    static $colorheader = '';
    static $colorfont   = '';
    static $uso   = '';
    static $sitax   = '';

    const OPTION_NAME = 'facturacom_settings';

    static $fields = array(
        'api_mode', 'apikey', 'apisecret', 'serie', 'dayoff', 'apiurl', 'title',
        'description', 'colorheader', 'colorfont', 'emisor_name', 'emisor_rfc',
        'emisor_address1', 'emisor_address2', 'emisor_address3', 'UsoCFDI', 'sitax',
    );

    /**
     * Saving configuration in wp_options (not autoloaded)
     *
     */
    static function saveConf($settings){
        $config = array();
        foreach (self::$fields as $field) {
            $config[$field] = isset($settings[$field]) ? wp_unslash($settings[$field]) : '';
        }

        update_option(self::OPTION_NAME, $config, false);

        return true;
    }

    /**
     * Getting local vars to use globally
     *
     * @return Array
     */
    static function configEntity(){
        $config = get_option(self::OPTION_NAME);

        if (!is_array($config)) {
            $config = self::migrateLegacyConf();
        }

        $entity = array();
        foreach (self::$fields as $field) {
            $entity[$field] = isset($config[$field]) ? $config[$field] : '';
        }

        return $entity;
    }

    /**
     * Moves the settings from the old inc/facturacom.conf file (publicly
     * reachable inside the plugin folder) to wp_options and removes the
     * legacy file and logs, which contained the API keys.
     *
     * @return Array
     */
    static function migrateLegacyConf(){
        $config = array();
        $legacyFile = dirname(__FILE__) . '/facturacom.conf';
        $files = array(dirname(__FILE__) . '/logs/apilog.txt', dirname(__FILE__) . '/logs/errorlog.txt');

        if (is_readable($legacyFile)) {
            $configVars = explode("\n", (string) file_get_contents($legacyFile));
            foreach (self::$fields as $index => $field) {
                $config[$field] = isset($configVars[$index]) ? (string) ApiHelper::strDecode($configVars[$index]) : '';
            }
            update_option(self::OPTION_NAME, $config, false);
            if (is_multisite()) {
                foreach (get_sites(array('fields' => 'ids', 'number' => 0)) as $siteId) {
                    switch_to_blog($siteId);
                    add_option(self::OPTION_NAME, $config, '', false);
                    restore_current_blog();
                }
            }
            if (get_option(self::OPTION_NAME) === $config) {
                $files[] = $legacyFile;
            }
        }

        foreach ($files as $file) {
            if (file_exists($file) && !@unlink($file)) {
                @file_put_contents($file, '');
            }
        }

        return $config;
    }

}
