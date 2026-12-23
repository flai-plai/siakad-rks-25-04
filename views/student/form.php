<?php

use app\models\StudyPrograms;
use yii\bootstrap5\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Students $model */

$this->title = ($model->isNewRecord ? 'Tambah' : 'Ubah') . ' Mahasiswa';
$this->params['breadcrumbs'][] = ['label' => 'Mahasiswa', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<h1><?= Html::encode($this->title) ?></h1>
<?php $form = ActiveForm::begin() ?>
<?= $form->field($model, 'study_program_id')->dropDownList(
    ArrayHelper::map(StudyPrograms::find()->orderBy('name')->all(), 'id', 'name'),
    ['prompt' => 'Pilih Program Studi'],
) ?>
<?= $form->field($model, 'nim')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
<?= $form->field($model, 'email')->input('email') ?>
<?= Html::submitButton('Simpan', ['class' => 'btn btn-success']) ?>
<?php ActiveForm::end() ?>
