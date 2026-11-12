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

/**
 * Class m170411_153117_fix_create_by_type
 */
class m170411_153117_fix_create_by_type extends Migration
{
    public function safeUp()
    {
        $this->alterColumn('cwh_config_contents','created_by',$this->integer()->null());
        $this->alterColumn('cwh_config_contents','updated_by',$this->integer()->null());
        $this->alterColumn('cwh_config_contents','deleted_by',$this->integer()->null());
        return true;
    }

    public function safeDown()
    {
        $this->alterColumn('cwh_config_contents','created_by',$this->dateTime()->null());
        $this->alterColumn('cwh_config_contents','updated_by',$this->dateTime()->null());
        $this->alterColumn('cwh_config_contents','deleted_by',$this->dateTime()->null());

        return true;
    }
}
