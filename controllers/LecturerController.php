<?php

namespace app\controllers;

use app\models\Lecturers;
use app\models\LecturerSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class LecturerController extends Controller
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
        $searchModel = new LecturerSearch();
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $searchModel->search($this->request->queryParams),
        ]);
    }

    public function actionView($id): string
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate(): Response|string
    {
        $model = new Lecturers();
        if ($model->load($this->request->post())) {
            $model->is_active = 0;
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('form', ['model' => $model]);
    }

    public function actionUpdate($id): Response|string
    {
        $model = $this->findModel($id);
        $isActive = $model->is_active;
        if ($model->load($this->request->post())) {
            // shortcut: only the built-in admin account can activate lecturers; use roles when more accounts are added.
            if (Yii::$app->user->identity?->username !== 'admin') {
                $model->is_active = $isActive;
            }
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('form', ['model' => $model]);
    }

    public function actionDelete($id): Response
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    protected function findModel($id): Lecturers
    {
        $model = Lecturers::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('Dosen tidak ditemukan.');
        }

        return $model;
    }
}
