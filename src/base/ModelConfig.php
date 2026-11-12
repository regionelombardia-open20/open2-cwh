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

namespace open20\amos\cwh\base;

use open20\amos\cwh\AmosCwh;
use yii\base\Model;
use yii\helpers\ArrayHelper;

/**
 * Class ModelConfig
 *
 * @package open20\amos\cwh\base
 * @var string classname
 * @var string label
 * @var string module_id
 * @var boolean configured
 *
 */
class ModelConfig extends Model
{
    public $classname;
    public $label;
    public $tablename;
    public $module_id;
    public $configured;
    public $config_class;
    public $base_url_config;
    public $configWrapper;

    public function attributeLabels()
    {
        return [
            'classname' => AmosCwh::t('amoscwh', 'Classname'),
            'label' => AmosCwh::t('amoscwh', 'Label'),
            'tablename' => AmosCwh::t('amoscwh', 'Table Name'),
            'module_id' => AmosCwh::t('amoscwh', 'Modulo'),
            'configured' => AmosCwh::t('amoscwh', 'Configurato'),
        ];
    }

    /*
        public function init()
        {
            parent::init();
            $this->configured = $this->isConfigured();
        }
    */

    public function composeUrl()
    {
        $attributes = ['classname' => $this->classname, 'label' => $this->label, 'tablename' => $this->tablename
                , 'module_id' => $this->module_id, 'configured' => $this->configured];
        return ArrayHelper::merge(
            [
                $this->base_url_config
            ],
            $attributes
        );
    }

    public function isConfigured()
    {
        $configClass = $this->getConfigWrapper();
        return $configClass::getConfig($this->classname) ? true : false;
    }

    public function getConfigWrapper()
    {
        return $this->configWrapper = \Yii::createObject($this->config_class);
    }

    function __toString()
    {
        return ($this->label) ? $this->label : '';
    }


}