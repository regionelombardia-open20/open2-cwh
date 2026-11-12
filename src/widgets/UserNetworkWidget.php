<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\cwh
 * @author    Aria S.p.A. <protocollo@pec.ariaspa.it>
 * @license   GNU General Public License v3.0 <https://www.gnu.org/licenses/gpl-3.0.html>
 * @link      https://www.ariaspa.it/
 *
 * This file is part of OPEN 2.0.
 *
 * OPEN 2.0 is free software: you can redistribute it and/or modify it
 * under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * OPEN 2.0 is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with OPEN 2.0. If not, see <https://www.gnu.org/licenses/>.
 */

namespace open20\amos\cwh\widgets;

use open20\amos\core\module\BaseAmosModule;
use open20\amos\cwh\models\CwhConfig;
use yii\base\Widget;

/**
 * Class UserNetworkWidget
 * @package open20\amos\cwh\widgets
 *
 * Get User networks as table list
 * Foreach network type configured in cwh_config (except user), prints the list of networks of which the user is member
 */
class UserNetworkWidget extends Widget {

    /**
     * @var int $userId - if null, logged user Id is considered
     */
    public $userId = null;

    /** @var bool|false $isUpdate - true if it edit mode, false otherwise */
    public $isUpdate = false;

    /**
     * widget initialization
     */
    public function init() {
        parent::init();

        if (is_null($this->userId)) {
            $this->userId = \Yii::$app->user->id;
        }

        if (is_null($this->userId)) {
            throw new \Exception(BaseAmosModule::t('amoscwh', 'Missing user id'));
        }
    }

    /**
     * @return string
     * @throws \yii\base\InvalidConfigException
     */
    public function run() {
        $networks = CwhConfig::find()->andWhere(['<>', 'tablename', 'user'])->all();

        $html = '';
        $already = [];
        //foreach enabled network (cwhConfig) except user
        foreach ($networks as $network) {
            $networkClassname = $network->classname;
            $already[] = $network->classname;
            $networkObject = \Yii::createObject($networkClassname);
            //find network widget printing the list of user networks (of which user is member of)
            if ($networkObject->hasMethod('getUserNetworkWidget')) {
                $html .= $networkObject->getUserNetworkWidget($this->userId, $this->isUpdate);
            }
        }
        if (!empty(\Yii::$app->getModule('organizzazioni'))) {
            if (!in_array('open20\amos\organizzazioni\models\Profilo', $already)) {
                $networkObject = \Yii::createObject('open20\amos\organizzazioni\models\Profilo');
                if ($networkObject->hasMethod('getUserNetworkWidget')) {
                    $html .= $networkObject->getUserNetworkWidget($this->userId, $this->isUpdate);
                }
            }
        }
        return $html;
    }
}
