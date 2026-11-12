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

class m160908_161202_alter_auth_assignments extends Migration
{

    const TABLE = '{{%cwh_auth_assignment}}';

    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            // http://stackoverflow.com/questions/766809/whats-the-difference-between-utf8-general-ci-and-utf8-unicode-ci
            $tableOptions = 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB';
        }

        $this->dropTable(self::TABLE);

        $this->createTable(self::TABLE, [
            'id' => $this->primaryKey(),
            'item_name' => $this->string(255)->notNull(),
            'user_id' => $this->string(255)->notNull(),
            'cwh_nodi_id' => $this->string(255)->notNull(),
            'created_at' => $this->dateTime()->null()->comment("Creato il"),
            'updated_at' => $this->dateTime()->null()->comment("Aggiornato il"),
            'deleted_at' => $this->dateTime()->null()->comment("Cancellato il"),
            'created_by' => $this->dateTime()->null()->comment("Creato da"),
            'updated_by' => $this->dateTime()->null()->comment("Aggiornato da"),
            'deleted_by' => $this->dateTime()->null()->comment("Cancellato da"),
        ], $tableOptions);

        return true;
    }

    public function safeDown()
    {
        $this->dropTable(self::TABLE);
        return true;
    }


}
