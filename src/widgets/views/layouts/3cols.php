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
if (!empty(\Yii::$app->params['bsVersion']) && \Yii::$app->params['bsVersion'] == '4.x') {

} else {
    \open20\amos\cwh\assets\CwhAsset::register($this);
}

use open20\amos\cwh\AmosCwh;

?>


<div class='row'>
    <h3 class="subtitle-section-form"><?= AmosCwh::t('amoscwh', '#subtitle_section_form'); ?></h3>
    <div class="col-md-6">{validatori}</div>
    <div class='col-md-6'>{previewSign}</div>
    <div class="clearfix"></div>
    <div class="col-md-6">{destinatari}</div>
    <div class='col-md-6'>{regolaPubblicazione}</div>
</div>
<?php if (!empty($enableIgnoreNotifyFromEditorialStaff)) { ?>
    <div class='row'>
        <div class='col-md-6'>{ignore_notify_from_editorial_staff}</div>
    </div>
<?php }

