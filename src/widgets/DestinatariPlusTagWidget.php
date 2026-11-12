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

namespace open20\amos\cwh\widgets;

use yii\base\Widget;

/**
 * Class DestinatariPlusTagWidget
 * @package open20\amos\cwh\widgets
 */
class DestinatariPlusTagWidget extends Widget
{
    public
        $model,
        $moduleCwh,
        $scope;

    /**
     * @var int|array $singleFixedTreeId
     */
    public $singleFixedTreeId;

    /**
     * @return string
     */
    public function run()
    {
        return $this->render(
            'destinatari-plus-tag',
            [
                'singleFixedTreeId' => $this->singleFixedTreeId,
                'model' => $this->model,
                'moduleCwh' => $this->moduleCwh
            ]
        );
    }

    /**
     * @return \yii\db\ActiveRecord
     */
    public function getModel()
    {
        return $this->model;
    }

    /**
     * @param \yii\db\ActiveRecord $model
     */
    public function setModel($model)
    {
        $this->model = $model;
    }
}
