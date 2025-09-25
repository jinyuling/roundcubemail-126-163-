<?php

/**
 * IMAP ID Extension Plugin for Roundcube
 *
 * This plugin adds support for IMAP ID extension which is required
 * for connecting to 163.com and 126.com email servers.
 *
 * @version 1.1
 * @author Roundcube Team
 */

class imap_id extends rcube_plugin
{
    public $task = 'mail|settings';

    private $imap_id_enabled = false;
    private $imap_id_ident = array();

    /**
     * Plugin initialization
     */
    function init()
    {
        $this->load_config();
        
        // Check if IMAP ID is enabled
        $this->imap_id_enabled = $this->rc()->config->get('imap_id_enabled', true);
        $this->imap_id_ident = $this->rc()->config->get('imap_id_ident', array(
            'name' => 'Roundcube Webmail',
            'version' => RCUBE_VERSION,
            'vendor' => 'Roundcube',
            'support-url' => 'https://roundcube.net',
        ));
        
        if ($this->imap_id_enabled) {
            $this->add_hook('storage_connect', array($this, 'storage_connect'));
            $this->add_hook('storage_connected', array($this, 'storage_connected'));
        }
    }

    /**
     * Hook to modify storage connection parameters
     */
    function storage_connect($args)
    {
        // Add IMAP ID information for 163/126 email accounts
        if (!empty($args['host'])) {
            $host = $args['host'];
            
            // Check if this is a 163 or 126 email server
            if (strpos($host, '163.com') !== false || strpos($host, '126.com') !== false) {
                // Set identification based on domain
                if (strpos($host, '163.com') !== false) {
                    $ident = $this->rc()->config->get('imap_id_163', $this->imap_id_ident);
                } else {
                    $ident = $this->rc()->config->get('imap_id_126', $this->imap_id_ident);
                }
                
                // Set pre-authentication identification
                $args['preauth_ident'] = $ident;
                
                // Set post-authentication identification
                $args['ident'] = $ident;
                
                // Log the identification being sent
                $this->rc()->write_log('imap', 'Sending IMAP ID for ' . $host . ': ' . print_r($ident, true));
            }
        }
        
        return $args;
    }

    /**
     * Hook called after storage connection is established
     */
    function storage_connected($args)
    {
        // Log IMAP ID information if available
        if (!empty($args['storage']->conn->data['ID'])) {
            $this->rc()->write_log('imap', 'IMAP ID response: ' . print_r($args['storage']->conn->data['ID'], true));
        }
        
        return $args;
    }
    
    /**
     * Get RC instance
     */
    private function rc()
    {
        return rcmail::get_instance();
    }
}