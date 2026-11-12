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
use open20\amos\cwh\models\CwhConfig;
use yii\db\Migration;

/**
 * Class m170406_131416_add_cwh_nodi_view_visibility_drop_cwh_nodi_table
 */
class m170406_131416_add_cwh_nodi_view_visibility_drop_cwh_nodi_table extends Migration
{
    const TABLE = '{{%cwh_nodi}}';

    public function safeUp()
    {

        if(Yii::$app->db->schema->getTableSchema(self::TABLE) !== null) { // IF cwh_nodi exists
            $this->execute("SET FOREIGN_KEY_CHECKS=0;");
            $this->dropTable(self::TABLE);
            $this->execute("SET FOREIGN_KEY_CHECKS=1;");
        }

        $listaConf = CwhConfig::find()->asArray()->all();

        $sqlSelect = '( ';
        $numeroConf = count($listaConf);
        $i = 1;
        foreach ($listaConf as $conf){
            $sqlSelect .= $conf['raw_sql'];
            if ($i < $numeroConf) {
                $sqlSelect .= ' ) UNION ( ';
            }
            $i++;
        }
        $sqlSelect .= ' );';

        $sql = 'CREATE OR REPLACE VIEW cwh_nodi_view AS ' . $sqlSelect;

        $commandSql = Yii::$app->getDb()->createCommand($sql);
        $commandSql->execute();

        return true;
    }

    public function safeDown()
    {

        return true;
    }

}
