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
use yii\db\Schema;

class m160907_085708_insert_cwh_config extends Migration
{
    const TABLE = '{{%cwh_config}}';

    public function safeUp()
    {
        $classname = 'backend\modules\enti\models\Enti';
        $raw_sql = 'select 
concat(\'enti-\',`enti`.`id`) AS `id`,
1 AS `cwh_config_id`,
`enti`.`id` AS `record_id`,
\'backend\\\\modules\\\\enti\\\\models\\\\Enti\' AS `classname`,
`enti`.`created_at` AS `created_at`,
`enti`.`updated_at` AS `updated_at`,
`enti`.`deleted_at` AS `deleted_at`,
`enti`.`created_by` AS `created_by`,
`enti`.`updated_by` AS `updated_by`,
`enti`.`deleted_by` AS `deleted_by` 

from `enti`';
        $this->insert(self::TABLE, [
            'id' => '1',
            'classname' => $classname,
            'raw_sql' => $raw_sql,
            'tablename' => 'enti',
            'created_at' => null,
            'updated_at' => null,
            'deleted_at' => null,
            'created_by' => null,
            'updated_by' => null,
            'deleted_by' => null,
            'version' => null
        ]);
    }

    public function safeDown()
    {
        $this->delete(self::TABLE, ['id' => '1']);
    }
}