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

/** @var $profile \open20\amos\admin\models\UserProfile */
$js = <<<JS
$('#validatori-cwh').on('select2:select', function() {
    $.ajax({
        url: '/cwh/cwh-ajax/get-network',
        type: 'get',
        data: {cwhNodiId: $(this).val()},
        success: function (data) {
            if($('#sign-inserted').length > 0) {
                $('#sign-inserted strong').text(data);
            } else {
                var p = $("<p id='sign-inserted'></p>")
                    .addClass('card-creator-targets');
                $(p).append("<strong>"+data+"</strong>");

                var last_child = $("#preview-sign .post-header > p").last();
                $(last_child).append(p);
            }
        }
    });
});

JS;
$this->registerJs($js);

if ($model->isNewRecord) {
    $model->created_by = \Yii::$app->user->id;
//  $profile = \open20\amos\admin\models\UserProfile::findOne(['user_id' => $model->created_by]);

    $contentCreatorTargets = \open20\amos\core\forms\ItemAndCardHeaderWidget::getValidatorNameGeneral([\open20\amos\cwh\utility\CwhUtil::getCwhNodeFromScope()]);

    $model->validatori = [\open20\amos\cwh\utility\CwhUtil::getCwhNodeFromScope()];
}
?>

<div class="form-group" id="preview-sign">
    <div id="profile-image-preview" class="signature-preview">
        <label class="control-label"><?= \open20\amos\cwh\AmosCwh::t('amoscwh', 'Example sign') ?></label>
        <?php
        echo \open20\amos\core\forms\ItemAndCardHeaderWidget::widget([
                'model' => $model,
                'publicationDateNotPresent' => true,
                'showPrevalentPartnershipAndTargets' => true,
            ]
        );
        ?>
    </div>
</div>
