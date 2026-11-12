<?php

/**
 * Aria S.p.A.
 * OPEN 2.0
 *
 * @package   open20\amos\cwh\migrations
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

class m171007_133644_add_cwh_tag_owner_interest_mm_index extends Migration
{
    const TABLE = '{{%cwh_tag_owner_interest_mm}}';

    public function up()
    {
        try{
            $this->createIndex('fk_cwh_tag_owner_interest_mm_interest_classname_idx', self::TABLE, 'interest_classname');
            $this->createIndex('fk_cwh_tag_owner_interest_mm_tag_id_idx', self::TABLE, 'tag_id');
            $this->createIndex('fk_cwh_tag_owner_interest_mm_classname_idx', self::TABLE, 'classname');
            $this->createIndex('fk_cwh_tag_owner_interest_mm_record_id_idx', self::TABLE, 'record_id');
            $this->createIndex('fk_cwh_tag_owner_interest_mm_root_id_idx', self::TABLE, 'root_id');
        }catch(\yii\base\Exception $ex){
            echo $ex->getMessage();
        }
    }

    public function down()
    {
        try{
            $this->dropIndex('fk_cwh_tag_owner_interest_mm_interest_classname_idx', self::TABLE);
            $this->dropIndex('fk_cwh_tag_owner_interest_mm_tag_id_idx', self::TABLE);
            $this->dropIndex('fk_cwh_tag_owner_interest_mm_classname_idx', self::TABLE);
            $this->dropIndex('fk_cwh_tag_owner_interest_mm_record_id_idx', self::TABLE);
            $this->dropIndex('fk_cwh_tag_owner_interest_mm_root_id_idx', self::TABLE);
        }catch(\yii\base\Exception $ex){
            echo $ex->getMessage();
        }

    }
}
