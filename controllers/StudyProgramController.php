<?php

namespace app\controllers;

use app\models\StudyPrograms;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\IntegrityException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class StudyProgramController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => ['class' => AccessControl::class, 'rules' => [['allow' => true, 'roles' => ['@']]]],
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['delete' => ['post']]],
        ];
    }

    public function actionIndex(): string
    {
        return $this->render('index', [
            'dataProvider' => new ActiveDataProvider(['query' => StudyPrograms::find()]),
        ]);
    }

    public function actionView($id): string
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate(): Response|string
    {
        $model = new StudyPrograms();
        if ($model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('form', ['model' => $model]);
    }

    public function actionUpdate($id): Response|string
    {
        $model = $this->findModel($id);
        if ($model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('form', ['model' => $model]);
    }

    public function actionDelete($id): Response
    {
        try {
            $this->findModel($id)->delete();
        } catch (IntegrityException) {
            Yii::$app->session->setFlash('error', 'Program studi masih digunakan dan tidak dapat dihapus.');
        }

        return $this->redirect(['index']);
    }

    protected function findModel($id): StudyPrograms
    {
        $model = StudyPrograms::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('Program studi tidak ditemukan.');
        }

        return $model;
    }
}
