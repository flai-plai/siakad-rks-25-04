<?php

use app\models\StudyPrograms;
use yii\bootstrap5\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Lecturers $model */

$this->title = ($model->isNewRecord ? 'Tambah' : 'Ubah') . ' Dosen';
$this->params['breadcrumbs'][] = ['label' => 'Dosen', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<h1><?= Html::encode($this->title) ?></h1>
<?php $form = ActiveForm::begin() ?>
<?= $form->field($model, 'study_program_id')->dropDownList(
    ArrayHelper::map(StudyPrograms::find()->orderBy('name')->all(), 'id', 'name'),
    ['prompt' => 'Pilih Program Studi'],
) ?>
<?= $form->field($model, 'nidn')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'email')->input('email') ?>
<?php if (!$model->isNewRecord && Yii::$app->user->identity?->username === 'admin'): ?>
    <?= $form->field($model, 'is_active')->dropDownList([0 => 'Nonaktif', 1 => 'Aktif']) ?>
<?php endif ?>
<?= Html::submitButton('Simpan', ['class' => 'btn btn-success']) ?>
<?php ActiveForm::end() ?>
