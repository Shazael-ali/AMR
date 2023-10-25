<?php

namespace app\tiers\website\controllers;

use app\components\inherits\web\Controller;
use app\enums\CategoryStatus;
use app\enums\ContentStatus;
use app\models\Category;
use app\models\Content;
use app\models\Setting;
use Yii;
use yii\helpers\Url;

class DefaultController extends Controller
{

    public function beforeAction($action)
    {
        if (in_array($action->id, ['login', 'logout'])) {
            $this->enableCsrfValidation = false;
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        return $this->render("home.twig");
    }

    public function actionLogin()
    {

        if (isAuth()) {
            return $this->redirect(['/default/index']);
        }

        if (isPost()) {
            $redirectUrl = login(['/default/index']);
            if ($redirectUrl) {
                return $this->redirect($redirectUrl);
            }
            flash("error", "Login Failed!");
            return $this->redirect(['/default/login']);
        }
        return $this->render('login.twig');
    }


    public function actionProfile()
    {
        if (!isAuth()) {
            return $this->redirect(['/default/index']);
        }
        $user = identity();
        return $this->render('profile.twig', ['user' => $user]);
    }

    public function actionLogout()
    {
        logout();
        return $this->redirect(['/default/index']);
    }

    public function actionSignup()
    {
        return $this->render("signup.twig");
    }

    public function actionAbout()
    {
        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.about"',
        ]);

        $default = Content::find()->where(['type' => 'default.about', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency)->one();

        return $this->render("about.twig", ['default' => $default]);
    }

    public function actionContact()
    {
        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.contact"',
        ]);

        $default = Content::find()->where(['type' => 'default.contact', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency)->one();

        return $this->render("contact.twig", ['default' => $default]);
    }

    public function actionOurTeam()
    {
        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.team"',
        ]);

        $default = Content::find()->where(['type' => 'default.team', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency)->one();

        return $this->render("team.twig", ['default' => $default]);
    }

    public function actionCareers()
    {
        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.career"',
        ]);

        $default = Content::find()->where(['type' => 'default.career', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency)->one();
        $currentUrl = Url::to('', true);

        return $this->render("careers.twig", ['default' => $default, 'currentUrl' => $currentUrl]);
    }

    public function actionWishlist()
    {
        if (!isAuth()) {
            return $this->redirect(['/default/index']);
        }
   
        $wishlist= getWishlist(identity()->id);
        $items= $wishlist->items;
        $contents=[];
        foreach ($items as $item) {
            $contents[]= $item->content;
        }

        return $this->render("wishlist.twig", ['wishlistItemsModels'=> $contents]);
    }

    public function actionPropertyManagement()
    {
        $dependency = createObject([
            'class' => 'yii\caching\DbDependency',
            'sql' => 'SELECT updated_at FROM `content` WHERE `type` = "default.management"',
        ]);

        $default = Content::find()->where(['type' => 'default.management', 'status' => ContentStatus::ACTIVE->value])->cache(true, $dependency)->one();

        return $this->render("property-management.twig", ['default' => $default]);
    }

    public function actionRent()
    {
        return $this->render("home.twig");
    }

    public function actionMortageCalculator()
    {
        return $this->render("mortage-calculator.twig");
    }


    public function actionContent(string | int $id)
    {
        if (is_string($id) && str_starts_with($id, "cms.contents.")) {
            $id = Setting::reference($id)->value;
        }
        $model = Content::find()->where(['id' => $id, 'status' => ContentStatus::ACTIVE->value])->one();
        if (!$model) {
            flash("error", "No Content Found");
            return $this->redirect(['/default/index']);
        }
        return $this->render("content.twig", ['model' => $model]);
    }

    public function actionContents(string $type)
    {
        return $this->render("contents.twig", ['type' => $type]);
    }

    public function actionCategory(string | int $id)
    {
        if (is_string($id) && str_starts_with($id, "cms.categories.")) {
            $id = Setting::reference($id)->value;
        }
        $model = Category::find()->where(['id' => $id, 'status' => CategoryStatus::ACTIVE->value])->one();
        if (!$model) {
            flash("error", "No Category Found");
            return $this->redirect(['/default/index']);
        }
        return $this->render("category.twig", ['model' => $model]);
    }

    public function actionCategories(string $type)
    {
        return $this->render("categories.twig", ['type' => $type]);
    }
}
