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

class m150803_000002_insert_cwh_regole_pubblicazione extends \yii\db\Migration
{

    const TABLE = '{{%cwh_regole_pubblicazione}}';

    public function safeUp()
    {
        $this->insert(self::TABLE, [
            'id' => '1',
            'nome' => 'Tutti gli utenti',
            'codice' => 'PUBLIC'
        ]);
        $this->insert(self::TABLE, [
            'id' => '2',
            'nome' => 'Tutti gli utenti in base ai loro interessi',
            'codice' => 'PUBLIC_TAG'
        ]);
        $this->insert(self::TABLE, [
            'id' => '3',
            'nome' => 'Tutti utenti della rete indicata',
            'codice' => 'NETWORK'
        ]);
        $this->insert(self::TABLE, [
            'id' => '4',
            'nome' => 'Tutti gli utenti della rete indicata in base ai loro interessi',
            'codice' => 'NETWORK_TAG'
        ]);

    }

    public function safeDown()
    {
        $this->delete(self::TABLE, ['id' => '1']);
        $this->delete(self::TABLE, ['id' => '2']);
        $this->delete(self::TABLE, ['id' => '3']);
        $this->delete(self::TABLE, ['id' => '4']);
    }

}