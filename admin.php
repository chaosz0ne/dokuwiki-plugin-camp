<?php

use dokuwiki\Extension\AdminPlugin;
use dokuwiki\Extension\AuthPlugin;
use dokuwiki\Utf8\Clean;
use dokuwiki\Utf8\Conversion;

/*
 *  User Manager
 *
 *  Dokuwiki Admin Plugin
 *
 *  This version of the user manager has been modified to only work with
 *  objectified version of auth system
 *
 *  @author  neolao <neolao@neolao.com>
 *  @author  Chris Smith <chris@jalakai.co.uk>
 */

/**
 * All DokuWiki plugins to extend the admin function
 * need to inherit from this class
 */
class admin_plugin_camp extends AdminPlugin
{


    public function handle()
    {
        global $ID;
        global $INPUT;

        if ($INPUT->has('data')) {
            p_set_metadata($ID, ['camp_data' => $INPUT->arr('data')]);
        }
    }


    public function html()
    {
        global $ID;

        if (empty($ID)) {
            echo "Zur Konfiguration bitte von einem Beitrag hierher navigieren.";
            return;
        }

        $storedData = p_get_metadata($ID, 'camp_data', METADATA_DONT_RENDER);
        $defaultData = require(__DIR__ . '/lang/defaults.php');

        if ($storedData) {
            $data = array_merge($defaultData, $storedData);
        } else {
            $data = $defaultData;
        }


        include __DIR__ . '/tpl/admin.php';
    }
}
