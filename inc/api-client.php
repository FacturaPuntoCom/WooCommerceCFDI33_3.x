<?php

class WrapperApi{

    /**
     * Execute curl call to Factura.com's API
     *
     * @param String $url
     * @param String $request
     * @param Array $params
     * @return Object
     */
    static function callCurl($url, $request, $params = null, $file_option = null){

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $request);

        if(!isset($params)){
            $params = 'no data';
        }

        $configEntity = FacturaConfig::configEntity();

        if($request == 'POST'){
            $dataString = json_encode($params);

            curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'Content-Length:' . strlen($dataString),
                'F-PLUGIN: b2b0f61828f85dedb83c08e6d07cf71ce964a99c',
                'F-API-KEY:' . $configEntity['apikey'],
                'F-SECRET-KEY:' . $configEntity['apisecret']
            ));
        }else{
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'F-PLUGIN: b2b0f61828f85dedb83c08e6d07cf71ce964a99c',
                'F-API-KEY:' . $configEntity['apikey'],
                'F-SECRET-KEY:' . $configEntity['apisecret']
            ));
        }

        $data = curl_exec($ch);
        $curlError = curl_error($ch);
        curl_close($ch);

        //Api Logs (sin llaves de API)
        $apiLogFile = self::logFile();
        if ($apiLogFile) {
            $logRow = '[' . date('d-m-Y H:i:s') . '] api_url: ' . $url
                            . ' | api_request: ' . $request
                            . ' | api_params: ' . json_encode($params)
                            . ' | api_mode: ' . $configEntity['api_mode']
                            . ($curlError ? ' | curl_error: ' . $curlError : '')
                            . ' | api_response: ' . $data . "\n";
            @file_put_contents($apiLogFile, $logRow, FILE_APPEND);
        }

        //return array
        if($file_option != null)
          return $data;
          
        return json_decode($data);
    }

    /**
     * Log file inside uploads, protected from web access and with a
     * non-guessable name (for servers that ignore .htaccess, e.g. Nginx).
     *
     * @return String|false
     */
    static function logFile(){
        $uploads = wp_upload_dir(null, false);
        if (empty($uploads['basedir'])) {
            return false;
        }

        $dir = trailingslashit($uploads['basedir']) . 'facturacom-logs';
        if (!is_dir($dir) && !wp_mkdir_p($dir)) {
            return false;
        }

        if (!file_exists($dir . '/.htaccess')) {
            @file_put_contents($dir . '/.htaccess', "Require all denied\nDeny from all\n");
        }
        if (!file_exists($dir . '/index.php')) {
            @file_put_contents($dir . '/index.php', "<?php // Silence is golden.\n");
        }
        if (!file_exists($dir . '/index.html')) {
            @file_put_contents($dir . '/index.html', '');
        }

        return $dir . '/apilog-' . substr(wp_hash('facturacom_apilog'), 0, 16) . '.txt';
    }

}
