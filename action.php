<?php

use dokuwiki\Extension\ActionPlugin;
use dokuwiki\Extension\EventHandler;
use dokuwiki\Extension\Event;

class action_plugin_camp extends ActionPlugin
{
    /** @inheritDoc */
    public function register(EventHandler $controller)
    {
        $controller->register_hook('DOKUWIKI_STARTED', 'AFTER', $this, 'testAction');
    }

    public function testAction(Event $event, $param)
    {
        global $ID, $ACT;

        if ($ACT != 'show' || empty($ID)) {
            return;
        }

        $storedData = p_get_metadata($ID, 'camp_data', METADATA_DONT_RENDER);
        $defaultData = require(__DIR__ . '/lang/defaults.php');

        if ($storedData) {
            $data = array_merge($defaultData, $storedData);
        } else {
            $data = $defaultData;
        }

        if (empty($data['use_view'])) {
            return;
        }

        $value = function ($name) use ($data) {
            return $data[$name] ?: '';
        };

        include __DIR__ . '/tpl/view.php';
        exit;
    }
}
