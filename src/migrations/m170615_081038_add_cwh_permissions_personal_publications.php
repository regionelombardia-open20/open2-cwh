<?php
/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos-cwh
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
use open20\amos\core\user\User;
use open20\amos\cwh\models\CwhAuthAssignment;

/**
 * For each platform user add cwh permissions to create contents in personal scope; redactor user will be the validator of all these contents
 *
 * Class m170615_081038_add_cwh_permissions_personal_publications
 */
class m170615_081038_add_cwh_permissions_personal_publications extends Migration
{
    public function safeUp()
    {
        /** @var open20\amos\cwh\AmosCwh $moduleCwh */
        $moduleCwh = Yii::$app->getModule('cwh');
        if(!empty($moduleCwh)){
            $userIds = User::find()->select('id')->all();
            foreach ($userIds as $userId){
                $cwhNodiId = 'user-'.$userId->id;
                foreach ($moduleCwh->modelsEnabled as $contentModel){
                    $permissionCreateArray = [
                        'item_name' => $moduleCwh->permissionPrefix . "_CREATE_".$contentModel,
                        'user_id' => $userId->id,
                        'cwh_nodi_id' => $cwhNodiId
                    ];
                    $cwhAssignCreate = CwhAuthAssignment::findOne($permissionCreateArray);
                    if(empty($cwhAssignCreate)){
                        $cwhAssignCreate = new CwhAuthAssignment($permissionCreateArray);
                        $cwhAssignCreate->detachBehaviors();
                        $cwhAssignCreate->save(false);
                    }
                }
            }
            return true;
        } else {
            echo "cwh module not found";
            return false;
        }

    }

    public function safeDown()
    {
        echo "m170615_081038_add_cwh_permissions_personal_pubblications cannot be reverted.\n";

        return false;
    }
}
