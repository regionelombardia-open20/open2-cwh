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

/**
 * Class m180801_093949_alter_cwh_config_add_field_visibility
 */
class m180801_093949_alter_cwh_config_add_field_visibility extends Migration
{
    const TABLENAME = '{{%cwh_config}}';

    const TABLENAME_BK = '{{%cwh_config_bk}}';

    const CWH_NODI_VIEW = '{{%cwh_nodi_view}}';

    const COMMUNITY = 'community';

    /**
     * @inheritdoc
     */
    public function safeUp()
    {
        $this->execute('CREATE TABLE ' . self::TABLENAME_BK . ' LIKE ' . self::TABLENAME);
        $this->execute('INSERT INTO ' . self::TABLENAME_BK . ' (SELECT * FROM ' . self::TABLENAME . ')');

        $this->addColumn(self::TABLENAME, 'visibility',
            $this->string(255)->defaultValue('1')->comment('Network visibility condition')->after('tablename'));

        //set correct value of contents visibility for community if present
        $tableCommunity = \Yii::$app->db->schema->getTableSchema(self::COMMUNITY);
        if (!is_null($tableCommunity)) {
            if (isset($tableCommunity->columns['contents_visibility'])) {
                $this->update(self::TABLENAME, ['visibility' => '`community`.`contents_visibility`'],
                    ['tablename' => 'community']);
            } else {
                $this->update(self::TABLENAME, ['visibility' => '0'],
                    ['tablename' => 'community']);
            }
        }

        $this->dropColumn(self::TABLENAME, 'raw_sql');

        \open20\amos\cwh\utility\CwhUtil::createCwhView();

        return true;
    }

    /**
     *
     * @inheritdoc
     */
    public function safeDown()
    {

        $this->execute("SET foreign_key_checks = 0;");
        $this->execute("DROP VIEW " . self::CWH_NODI_VIEW);
        $this->dropTable(self::TABLENAME);

        $this->renameTable(self::TABLENAME_BK, self::TABLENAME);
        $this->execute("SET foreign_key_checks = 1;");
        \open20\amos\cwh\utility\CwhUtil::createCwhView();

        return true;
    }
}
