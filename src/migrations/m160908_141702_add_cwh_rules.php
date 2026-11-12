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
use yii\db\Migration;

class m160908_141702_add_cwh_rules extends Migration {

    public $rules = [
        [
            'label' => 'Create',
            'name' => 'CREATE'
        ],
        [
            'label' => 'Validate',
            'name' => 'VALIDATE'
        ],
    ];

    public function safeUp() {
        $cwhModule = Yii::$app->getModule('cwh');

        if (!$cwhModule || !count(Yii::$app->getModule('cwh')->modelsEnabled)) {
            //throw new \yii\base\InvalidConfigException(\open20\amos\cwh\AmosCwh::t('amoscwh', 'Impossibile configurare le regole della CWH : modelsEnabled deve essere valorizzato'));
        }

        $auth = \Yii::$app->getAuthManager();
        if (!empty($cwhModule)) {
            foreach ((array) $cwhModule->modelsEnabled as $model) {
                foreach ($this->rules as $rule) {
                    $permissionName = $cwhModule->permissionPrefix . "_" . $rule['name'] . "_" . $model;
                    if (is_null($auth->getPermission($permissionName))) {
                        echo "\nCreating cwh rule " . $permissionName;
                        $permissionCwhModel = $auth->createPermission($permissionName);
                        $permissionCwhModel->description = "{$rule['label']} {$model}";

                        $auth->add($permissionCwhModel);
                    } else {
                        echo "\nAlready exists cwh rule " . $permissionName;
                    }
                }
            }
        }
        echo "\n";
        return true;
    }

    public function safeDown() {
        return true;
    }

}
