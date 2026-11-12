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

namespace open20\amos\cwh\models;

use open20\amos\cwh\AmosCwh;

/**
 * This is the model class for table "cwh_config".
 */
class CwhConfig extends \open20\amos\cwh\models\base\CwhConfig
{
    
    const RAW_SQL_EXAMPLE = 'select 
concat(\'tablename-\',`tablename`.`id`) AS `id`,
cwh_config_id AS `cwh_config_id`,
`tablename`.`id` AS `record_id`,
\'ModelClassName\' AS `classname`, 
-- use \'\\\\\' separator in classname to get sql code ok
1 AS `visibility`, 
-- 1 if no constraint on visibility of the network, otherwise put your condition 
-- eg. (CASE `tablename`.`visibility_attribute` WHEN 1 THEN 1 ELSE  0 END) AS `visibility`,
`tablename`.`created_at` AS `created_at`,
`tablename`.`updated_at` AS `updated_at`,
`tablename`.`deleted_at` AS `deleted_at`,
`tablename`.`created_by` AS `created_by`,
`tablename`.`updated_by` AS `updated_by`,
`tablename`.`deleted_by` AS `deleted_by` 

from `tablename`';

    public static function getConfig($className)
    {
        return self::findOne(['classname' => $className]);
    }

    public static function getConfigs()
    {
        return self::find()->all();
    }

    public function attributeHints()
    {
        return [
            'raw_sql' => AmosCwh::t('amoscwh', '#raw_sql_hint') . self::RAW_SQL_EXAMPLE,
            'visibility' => AmosCwh::t('amoscwh', '#visibility_hint')
        ];
    }

    public function getRawSql()
    {
        $table = \Yii::$app->db->schema->getTableSchema(self::tableName());
        //if exists and it's not set in model, calculate and set it before save
        if (isset($table->columns['visibility'])) {
            return 'select concat (\'' . $this->tablename . '-\',`' . $this->tablename . '`.`id`) AS `id`, ' .
                $this->id . ' AS `cwh_config_id`, ' .
                '`' . $this->tablename . '`.`id` AS `record_id`, ' .
                '\'' . addslashes($this->classname) . '\' AS `classname`, ' .
                $this->visibility . ' AS `visibility`, ' .
                '`' . $this->tablename . '`.`created_at` AS `created_at`, ' .
                '`' . $this->tablename . '`.`updated_at` AS `updated_at`, ' .
                '`' . $this->tablename . '`.`deleted_at` AS `deleted_at`, ' .
                '`' . $this->tablename . '`.`created_by` AS `created_by`, ' .
                '`' . $this->tablename . '`.`updated_by` AS `updated_by`, ' .
                '`' . $this->tablename . '`.`deleted_by` AS `deleted_by` ' .
                'from '.'`' . $this->tablename . '`';
        } else {
            return $this->raw_sql;
        }
    }

}
