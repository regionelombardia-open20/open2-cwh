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

use open20\amos\cwh\assets\MaterialDesignAsset;
use yii\web\View;
use open20\design\Module;

$materialDesignAsset = MaterialDesignAsset::register($this);
if(empty($selected)){
    $selected = [];
}
$this->registerJs(<<<JS

    $("input[id^='card-input-checkbox-']").click(function() {
        $("#card-preference-checkbox-id-" + $(this).val()).toggleClass("active");
   });

JS
, View::POS_READY);

?>

<div class="row">
    <?php
    foreach ($choices as $topic) :
        $topicId = $topic->getId();
    $selectedRootId = empty($selected[$topicId]) ? [] : $selected[$topicId];
        $checked = (in_array($topicId, $selectedRootId)) ? 'checked="checked"' : '';
    ?>

        <div class="<?= $classCardContainer ?>">
            <div class="card-wrapper card-preference card-preference-checkbox pb-3 <?= (!empty($checked))? 'active': '' ?>" id='card-preference-checkbox-id-<?= $topicId ?>'>
                <div class="card rounded bg-card-preference-bg">
                    
                    <div class="card-body flexbox">
                            <div class="icon-name flexbox">
                                <?php
                                    if(!empty($topic->getIcon())){
                                ?>
                                    <div class="categoryicon-top">
                                        <svg class="icon icon-sm icon-primary" role="img" aria-label="Icona per attivare una preferenza">
                                            <use xlink:href="<?= $materialDesignAsset->baseUrl . $baseIconsUrl . $topic->getIcon() ?>"></use>
                                        </svg>
                                    </div>
                                <?php
                                    }
                                ?>
                                <span class="h6 m-b-0 m-l-5"><?= $topic->getLabel() ?></span>
                            </div>
                            <div class=" p-icon p-toggle p-plain" id="card-input-toggle-<?= $topicId ?>">
                                <input type="checkbox" id="card-input-checkbox-<?= $topicId ?>" name="<?= $inputName ?>[simple-choice][<?=$rootId?>][]" value="<?= $topicId ?>" <?= $checked ?> />     
                            </div>
                        </div>
                </div>
            </div>
        </div>
    <?php
    endforeach;
    ?>
</div>
